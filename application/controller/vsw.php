<?php

class vsw extends Controller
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

  
    public function index($programId = 'DC4M6XYmWji')
    {
        session_start();

        // Ensure user is logged in
        if (!isset($_SESSION['user_email'])) {
            header("Location: " . URL . "login/index");
            exit();
        }

        // Ensure model is loaded
        if ($this->model === null) {
            echo "Model not loaded properly!";
            exit();
        }

        // Step 1: Sync API data to DB once in a while
        $this->model->VswTrackedEntities();

        // Step 2: Fetch from DB
        $clients = $this->model->getVswTrackedEntitiesFromDB();

        // Step 3: Filter by month or range if provided
        $from = isset($_GET['from']) ? $_GET['from'] : null;
        $to = isset($_GET['to']) ? $_GET['to'] : null;

        if ($from || $to) {
            $fromDate = $from ? date('Y-m-01', strtotime($from)) : null;
            $toDate = $to ? date('Y-m-t', strtotime($to)) : null;

            $clients = array_filter($clients, function ($client) use ($fromDate, $toDate) {
                if (empty($client['visit_date'])) return false;

                $visitDate = date('Y-m-d', strtotime($client['visit_date']));

                if ($fromDate && $toDate) {
                    return $visitDate >= $fromDate && $visitDate <= $toDate;
                } elseif ($fromDate) {
                    return $visitDate >= $fromDate;
                } elseif ($toDate) {
                    return $visitDate <= $toDate;
                }
                return true;
            });
        }

        // Load views
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/home_header.php';
        require APP . 'view/vsw/index.php';
    }

    public function fetch_vsw_paginated()
    {
        $start  = $_POST['start']  ?? 0;
        $length = $_POST['length'] ?? 10;
        $search = $_POST['search']['value'] ?? '';
        $startDate = $_POST['startDate'] ?? null; // e.g., '2025-11-01'
        $endDate   = $_POST['endDate']   ?? null; // e.g., '2025-11-20'

        $result = $this->model->getVswTrackedEntitiesPaged($start, $length, $search, $startDate, $endDate);

        echo json_encode([
            "draw"            => intval($_POST['draw']),
            "recordsTotal"    => $result['recordsTotal'],
            "recordsFiltered" => $result['recordsFiltered'],
            "data"            => $result['data']
        ]);
    }

    public function downloadVswTrackedEntities()
    {
        $from = $_GET['from'] ?? null;
        $to   = $_GET['to'] ?? null;

        $data = $this->model->getVswTrackedEntitiesForDownload($from, $to);

        header('Content-Type: application/json');
        echo json_encode(['data' => $data]);
    }



}