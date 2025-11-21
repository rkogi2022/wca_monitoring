<?php

class mmssitesupervision extends Controller
{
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

    public function index($programId = 'gpkxBugayWk')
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

        // Step 0: Fetch from DHIS2 and save in batches
        $result = $this->model->Mms_Site_Sup_Events($programId);

        // Optional: Check if batch insert succeeded
        if (isset($result['success']) && !$result['success']) {
            error_log("DHIS2 events batch insert had some failures.");
        }

        // Handle month / date range filter
        $from = $_GET['from'] ?? null;
        $to = $_GET['to'] ?? null;

        // Pagination setup
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 50; 
        $offset = ($page - 1) * $perPage;

        // Get filtered events from DB with pagination
        $events = $this->model->getEventsFromDbPaginated($from, $to, $perPage, $offset);
        $totalCount = $this->model->getEventsCount($from, $to);

        $totalPages = ceil($totalCount / $perPage);

        // Load views
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/home_header.php';
        require APP . 'view/mmssitesupervision/index.php';
    }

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
        $searchValue = $_POST['search']['value'] ?? '';

        $orderColumn = $_POST['order'][0]['column'] ?? 0;
        $orderDir = $_POST['order'][0]['dir'] ?? 'ASC';
        $columns = $_POST['columns'] ?? [];
        $orderColumnName = $columns[$orderColumn]['data'] ?? 'lastUpdated';

        $from = $_POST['from'] ?? null;
        $to = $_POST['to'] ?? null;

        // Fetch paginated data
        $result = $this->model->getEventsFromDbPaginated(
            $length,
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

        $data = $this->model->getMmsSupervisionEvents($from, $to);

        header('Content-Type: application/json');
        echo json_encode(['data' => $data]);
    }


}
