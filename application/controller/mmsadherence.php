<?php

class mmsadherence extends Controller
{
    protected $table = 'mms_events';
    // -------------------- Org Unit Info --------------------
    public function getOrgUnitInfo($orgUnitId)
    {
        session_start();
        if (!isset($_SESSION['user_email'])) {
            header("Location: " . URL . "login/index");
            exit();
        }

        $orgUnitDetails = $this->model->getOrgUnitDetails($orgUnitId);

        header('Content-Type: application/json');
        echo json_encode($orgUnitDetails);
        exit;
    }

    // -------------------- Fetch events from DHIS2 --------------------
    public function fetchEvents($programId = 'jda00Y7FwvS')
    {
        session_start();
        if (!isset($_SESSION['user_email'])) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(['error' => 'Unauthorized']);
            exit();
        }

        if ($this->model === null) {
            header('HTTP/1.1 500 Internal Server Error');
            echo json_encode(['error' => 'Model not loaded']);
            exit();
        }

        $from = $_GET['from'] ?? null;
        $to   = $_GET['to'] ?? null;

        $fromDate = $from ? date('Y-m-01', strtotime($from)) : null;
        $toDate   = $to ? date('Y-m-t', strtotime($to)) : null;

        $allEvents = [];

        if ($fromDate && $toDate) {
            $start = new DateTime($fromDate);
            $end   = new DateTime($toDate);

            while ($start <= $end) {
                $monthFrom = $start->format('Y-m-01');
                $monthTo   = $start->format('Y-m-t');

                $rawData = $this->model->fetchData($programId, $monthFrom, $monthTo);
                $events  = $rawData['events'] ?? [];

                $this->model->saveMmsEventsInBatches(['events' => $events], $silent = true);

                $flatEvents = $this->model->MmsDataEvents($events);
                $allEvents  = array_merge($allEvents, $flatEvents);

                $start->modify('+1 month');
            }
        } else {
            $rawData = $this->model->fetchData($programId);
            $events  = $rawData['events'] ?? [];

            $this->model->saveMmsEventsInBatches(['events' => $events], $silent = true);
            $allEvents = $this->model->MmsDataEvents($events);
        }

        header('Content-Type: application/json');
        echo json_encode(['events' => $allEvents]);
        exit;
    }

    public function index()
    {
        session_start();
        if (!isset($_SESSION['user_email'])) {
            header("Location: " . URL . "login/index");
            exit();
        }

        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }

        // -----------------------------
        // Trigger fetching and saving DHIS2 events
        // -----------------------------
        $programId = 'jda00Y7FwvS'; // default program ID
        $from = $_GET['from'] ?? null;
        $to   = $_GET['to'] ?? null;

        // Determine date range
        $fromDate = $from ? date('Y-m-01', strtotime($from)) : null;
        $toDate   = $to ? date('Y-m-t', strtotime($to)) : null;

        if ($fromDate && $toDate) {
            $start = new DateTime($fromDate);
            $end   = new DateTime($toDate);

            while ($start <= $end) {
                $monthFrom = $start->format('Y-m-01');
                $monthTo   = $start->format('Y-m-t');

                $rawData = $this->model->fetchData($programId, $monthFrom, $monthTo);
                $events  = $rawData['events'] ?? [];

                // Save in batches
                $this->model->saveMmsEventsInBatches($events);

                $start->modify('+1 month');
            }
        } else {
            $rawData = $this->model->fetchData($programId);
            $events  = $rawData['events'] ?? [];
            $this->model->saveMmsEventsInBatches($events);
        }

        // -----------------------------
        // Load views
        // -----------------------------
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/home_header.php';
        require APP . 'view/mms_adherence/index.php';
    }

    
    // -------------------- Flatten DHIS2 events --------------------
    public function MmsDataEvents(array $events)
    {
        $flat = [];
        foreach ($events as $e) {
            $flat[] = [
                'event_id' => $e['event'] ?? null,
                'org_unit' => $e['orgUnit'] ?? null,
                'org_unit_name' => $e['orgUnitName'] ?? null,
                'event_date' => $e['eventDate'] ?? null,
                'tracked_entity_instance' => $e['trackedEntityInstance'] ?? null,
                'program_stage' => $e['programStage'] ?? null,
                'status' => $e['status'] ?? null,
                'completed_by' => $e['completedBy'] ?? null,
                'data_values' => json_encode($e['dataValues'] ?? []),
            ];
        }
        return $flat;
    }

    // -------------------- Save events in batches dynamically --------------------
    public function saveMmsEventsInBatches(array $payload, $silent = false)
    {
        if (!isset($payload['events']) || empty($payload['events'])) return;

        $flatEvents = $this->MmsDataEvents($payload['events']);
        if (empty($flatEvents)) return;

        $batchSize = 200;
        $columns = array_keys($flatEvents[0]);
        $placeholders = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';

        $sql = "INSERT INTO mms_events (" . implode(',', $columns) . ") 
                VALUES " . $placeholders . "
                ON DUPLICATE KEY UPDATE event_date = VALUES(event_date)";

        $stmt = $this->db->prepare($sql);

        foreach (array_chunk($flatEvents, $batchSize) as $batch) {
            $this->db->beginTransaction();
            try {
                foreach ($batch as $row) {
                    $stmt->execute(array_values($row));
                }
                $this->db->commit();
            } catch (PDOException $e) {
                $this->db->rollBack();
                if (!$silent) {
                    throw $e;
                } else {
                    error_log("Batch insert failed: " . $e->getMessage());
                }
            }
        }
    }


    // -------------------- AJAX for DataTables --------------------
    public function ajaxMmsEvents()
    {
        session_start();
        if (!isset($_SESSION['user_email'])) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(['error' => 'Unauthorized']);
            exit();
        }

        header('Content-Type: application/json');

        $draw = intval($_POST['draw'] ?? 1);
        $start = intval($_POST['start'] ?? 0);
        $length = intval($_POST['length'] ?? 25);
        $searchValue = $_POST['search']['value'] ?? ''; // DataTables sends search value inside ['value']

        $orderColumn = $_POST['order'][0]['column'] ?? 0;
        $orderDir = $_POST['order'][0]['dir'] ?? 'ASC';

        $columns = $_POST['columns'] ?? [];
        $orderColumnName = $columns[$orderColumn]['data'] ?? 'event_id';

        // Get month filters from POST
        $from = $_POST['from'] ?? null; // yyyy-mm
        $to = $_POST['to'] ?? null;     // yyyy-mm

        // If length is -1 (download all), set to null to fetch all
        $lengthParam = ($length == -1) ? null : $length;

        // Fetch data from model
        $result = $this->model->getPaginatedMmsEvents(
            $lengthParam, 
            $start, 
            $searchValue, 
            $orderColumnName, 
            $orderDir,
            $from,
            $to
        );

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data' => $result['data']
        ]);
        exit;
    }


    public function downloadMmsEvents()
    {
        $from = $_GET['from'] ?? null;
        $to   = $_GET['to'] ?? null;

        $data = $this->model->getMmsEvents($from, $to);

        header('Content-Type: application/json');
        echo json_encode(['data' => $data]);
    }

}
