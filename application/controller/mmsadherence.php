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

  
public function index($page = 1, $pageSize = 50)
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

    // Get all client events (visits)
    $allClients = $this->model->MmsTrackedEntities(1, 10000); 

    // Total for pagination
    $totalClients = count($allClients);
    $totalPages = ceil($totalClients / $pageSize);

    // Slice current page
    $offset = ($page - 1) * $pageSize;
    $clients = array_slice($allClients, $offset, $pageSize);

    // Load views
    require APP . 'view/_templates/sessions.php';
    require APP . 'view/_templates/header.php';
    require APP . 'view/mms_adherence/index.php';
}






}