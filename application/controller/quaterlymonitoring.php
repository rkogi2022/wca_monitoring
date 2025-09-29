<?php

class quaterlymonitoring extends Controller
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

  
    public function indexindex($programId = 'jda00Y7FwvS')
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
        $dataEvents = $this->model->QMT_ANC_Events($programId);

        // Access only the events list
        $events = $dataEvents['events'];
        // $events = array_slice($dataEvents['events'], 0,5);

        // Load views
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/quaterlymonitoring/index.php';
    }

        public function stock($programId = 'jda00Y7FwvS')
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
        $dataEvents = $this->model->QMT_STOCK_Events($programId);
        // Access only the events list
        $events = $dataEvents['events'];
        //  $events = array_slice($dataEvents['events'], 0,10);

        // Load views
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/quaterlymonitoring/stock.php';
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

        // Fetch HTC events
        $ancData = $this->model->QMT_HTC_Events($programId);
        $ancEvents = $ancData['events'] ?? [];

        // Fetch Stock events
        $stockData = $this->model->QMT_STOCK_Events($programId);
        $stockEvents = $stockData['events'] ?? [];

        // Pass to view
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/home_header.php';
        require APP . 'view/quaterlymonitoring/combined.php';
    }

}