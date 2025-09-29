<?php

class mmsadherence extends Controller
{
    public function getOrgUnitInfo($orgUnitId)
    {
        session_start();
        if (!isset($_SESSION['user_email'])) {
            header("Location: " . URL . "login/index");
            exit();
        }

        $orgUnitDetails = $this->model->getOrgUnitDetails($orgUnitId);

        // Render a view or return JSON as needed
        header('Content-Type: application/json');
        echo json_encode($orgUnitDetails);
        exit;
    }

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

        // Fetch events from your model
        $dataEvents = $this->model->MmsDataEvents($programId);

        // Optional: only send needed fields
        $events = [];
        foreach ($dataEvents['events'] as $event) {
            $events[] = [
                'event_id'      => $event['event'] ?? '',
                'orgUnit'       => $event['orgUnit'] ?? '',
                'completedBy'   => $event['completedBy'] ?? '',
                'lastUpdated'   => $event['lastUpdated'] ?? '',
                'eventDate'     => $event['eventDate'] ?? '',
                'dataValues'    => $event['dataValues'] ?? [],
            ];
        }

        header('Content-Type: application/json');
        echo json_encode(['events' => $events]);
        exit;
    }

    public function index($programId = 'jda00Y7FwvS')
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

        // Fetch the data events using your custom model function
        $dataEvents = $this->model->MmsDataEvents($programId);

        // Access only the events list
        $events = $dataEvents['events'];
        // $events = array_slice($dataEvents['events'], 0,5);

        // Load views
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/home_header.php';
        require APP . 'view/mms_adherence/index.php';
    }

}