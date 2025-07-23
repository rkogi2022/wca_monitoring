<?php

class treatmentstatus extends Controller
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
    public function syphilistracing()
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

        // This returns ['events' => [...]]
        $result = $this->model->getSyphilisTracingEvents();

        // Extract events or default to empty array
        $syphilisEvents = $result['events'] ?? [];

        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';
        require APP . 'view/treatmentstatus/treatmentform.php';
    }

    public function viewsyphilisclients($eventId)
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

        $clients = $this->model->getClientsByEvent($eventId);
        
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/header.php';

        // Pass both $clients and $eventId to the view
        require APP . 'view/treatmentstatus/clientdetail.php';
    }



}