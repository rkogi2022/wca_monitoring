<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['role'] ?? null;
?>

<!-- CSS Files -->
<link rel="stylesheet" href="<?php echo URL; ?>css/tables.css">
<link rel="stylesheet" href="<?php echo URL; ?>css/style.css">
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />

<main>
    <div class="container-fluid px-4">
        <h3>Syphilis-Positive Clients</h3>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?php echo URL; ?>home">Home</a></li>
            <li class="breadcrumb-item active">Event Form</li>
        </ol>

        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-success btn-sm" onclick="downloadExcel()">Download Event Data (Excel)</button>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i> Event Data Elements
            </div>
            <div class="card-body table-responsive">

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']); ?></div>
                <?php elseif (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <?php if (!empty($clients)): ?>
                    <table id="datatablesSimple" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Initials</th>
                                <th>Reg. No</th>
                                <th>HTC Positive</th>
                                <th>ANC Positive</th>
                                <th>Test Date</th>
                                <th>Chart Traced?</th>
                                <th>Syphilis Mentioned?</th>
                                <th>BZP Written?</th>
                                <th>BZP Dosage?</th>
                                <th>Notes</th>
                                <th>Photo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td><?= htmlspecialchars($client['initials'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['reg_no'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['htc_positive'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['anc_positive'] ?? '') ?></td>
                                    <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['test_date'] ?? ''))) ?></td>
                                    <td><?= htmlspecialchars($client['chart_traced'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['chart_syphilis'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['bzp_written'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['bzp_dosage'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['notes'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['photo'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No syphilis-positive clients found for this event.</div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
<script>
    window.addEventListener('DOMContentLoaded', event => {
        const datatablesSimple = document.getElementById('datatablesSimple');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
    });

    function downloadExcel() {
        const table = document.getElementById('datatablesSimple');
        const wb = XLSX.utils.table_to_book(table, {sheet: "Event Data"});
        XLSX.writeFile(wb, 'event_data.xlsx');
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
