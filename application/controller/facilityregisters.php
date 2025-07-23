<?php

class facilityregisters extends Controller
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
    //anc report
    public function ancapril($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getAncAprilEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/facilityregisters/anc_april.php';
    }

    public function ancmay($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getAncMayEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/facilityregisters/anc_may.php';
    }

    public function ancjune($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getAncJuneEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/facilityregisters/anc_june.php';
    }
    //htc report
    public function htcapril($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getHtcAprilEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/facilityregisters/htc_april.php';
    }

    public function htcmay($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getHtcMayEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/facilityregisters/htc_may.php';
    }

    public function htcjune($programId = 'hjVPbjxcTZU')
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

        $events = $this->model->getHtcJuneEvents();
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/facilityregisters/htc_june.php';
    }


}