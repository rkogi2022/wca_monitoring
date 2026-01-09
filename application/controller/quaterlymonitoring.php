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

        // =====================================================
        // Step 1: HTC EVENTS
        // =====================================================
        $htcResult = $this->model->QMT_HTC_Events($programId);
        $htcInserted = $htcResult['inserted'] ?? 0;
        $htcSkipped = $htcResult['skipped'] ?? 0;
        $htcEvents = $htcResult['events'] ?? [];

        

        // // Debug output
        // echo "<pre style='padding:10px;background:#eef;border-left:4px solid #00f;'>";
        // echo "HTC EVENTS\n";
        // echo "Inserted: $htcInserted\n";
        // echo "Skipped:  $htcSkipped\n";
        // echo "</pre>";

        // error_log("HTC Events: Inserted = $htcInserted, Skipped = $htcSkipped");

        // =====================================================
        // Step 2: STOCK EVENTS
        // =====================================================
        $stockResult    = $this->model->QMT_STOCK_Events($programId);
        $stockEvents    = $stockResult['events'] ?? [];
        $stockInserted  = $stockResult['inserted'] ?? 0;
        $stockSkipped   = $stockResult['skipped'] ?? 0;

        // // Debug output
        // echo "<pre style='padding:10px;background:#efe;border-left:4px solid #090;'>";
        // echo "STOCK EVENTS\n";
        // echo "Fetched:   " . count($stockEvents) . "\n";
        // echo "Inserted:  $stockInserted\n";
        // echo "Skipped:   $stockSkipped\n";
        // echo "</pre>";

        // error_log("Stock Events: Fetched = " . count($stockEvents) . ", Inserted = $stockInserted, Skipped = $stockSkipped");

        // =====================================================
        // Step 3: LOAD VIEW
        // =====================================================
        require APP . 'view/_templates/sessions.php';
        require APP . 'view/_templates/home_header.php';
        require APP . 'view/quaterlymonitoring/combined.php';
    }


    public function ajaxHTCEvents()
    {
        $start = $_POST['start'] ?? 0;
        $length = $_POST['length'] ?? 10;
        $search = $_POST['search']['value'] ?? '';
        $from = $_POST['from'] ?? null;
        $to = $_POST['to'] ?? null;
        
        $result = $this->model->getQMTHTCEventsPaged($start, $length, $search, $from, $to);
        
        echo json_encode([
            "draw" => intval($_POST['draw'] ?? 1),
            "recordsTotal" => $result['recordsTotal'],
            "recordsFiltered" => $result['recordsFiltered'],
            "data" => $result['data']
        ]);
    }

    public function ajaxStockEvents()
    {
        $start = $_POST['start'] ?? 0;
        $length = $_POST['length'] ?? 10;
        $search = $_POST['search']['value'] ?? '';
        $from = $_POST['from'] ?? null;
        $to = $_POST['to'] ?? null;
        
        $result = $this->model->getStockEventsPaginated($start, $length, $search, $from, $to);
        
        echo json_encode([
            "draw" => intval($_POST['draw'] ?? 1),
            "recordsTotal" => $result['recordsTotal'],
            "recordsFiltered" => $result['recordsFiltered'],
            "data" => $result['data']
        ]);
    }

    // ---------------- Download JSON ----------------
    public function downloadCombinedEvents()
    {
        $from = $_GET['from'] ?? null;
        $to   = $_GET['to'] ?? null;

        // Fetch HTC events
        $htcData = $this->model->getQMTHTCEventsForDownload($from, $to);

        // Fetch Stock events
        $stockData = $this->model->getStockEvents($from, $to);

        // Return as JSON for client-side processing
        header('Content-Type: application/json');
        echo json_encode([
            'htc'   => $htcData,
            'stock' => $stockData
        ], JSON_PRETTY_PRINT);
        exit;
    }

}