<?php

class commodities extends Controller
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

    //stock commodities report in the store
    public function index($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getStockRoomEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/storeroom.php';
    }

//stock commodities report in the lab
    public function labstock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getLabRoomEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/labstock.php';
    }
    //stock report for the pharmacy
    public function pharmacystock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getPharmacyEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/pharmacy.php';
    }
    //counselling & testing room report
    public function counsellingstock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getCounsellingEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/counselling.php';
    }
    //injection room report
    public function injectionstock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getInjectionEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/injection.php';
    }
    //ANC_ROOM 1
    public function ancroom1stock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getAncRoom1Events();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/anc_one.php';
    }
    //ANC_ROOM 2
    public function ancroom2stock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getAncRoom2Events();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/anc_two.php';
    }
    //ANC_ROOM 3
    public function ancroom3stock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getAncRoom3Events();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/anc_three.php';
    }
    //ANC_ROOM 4
    public function ancroom4stock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getAncRoom4Events();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/anc_four.php';
    }
    //other rooms report
    public function otherroomstock($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getOtherRoomEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/other_rooms.php';
    }
    //inventory managers report
    public function inventoryreport($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getInventoryReportEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/commodities/stockmanager_report.php';
    }

}