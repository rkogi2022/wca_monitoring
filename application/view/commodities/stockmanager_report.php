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
        <h3 class="mt-4">Inventory's Manager Report</h3>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?php echo URL; ?>home">Home</a></li>
            <li class="breadcrumb-item active">Event Form</li>
        </ol>
                <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-success btn-sm" onclick="downloadExcel()">Download Event Data (Excel)</button>
                </div>

        <!-- Data Table -->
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
                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Event Date</th>
                            <th>Created By</th>
                            <th>National</th>
                            <th>District</th>
                            <th>Chiefdom</th>
                            <th>Facility</th>
                            <th>Master Trainer's Name</th>
                            <th>Is this a back check survey?</th>
                            <th>Staff Name</th>
                            <th>Signed Consent</th>
                            <th>Out‑of‑stock Dual Test Kits</th>
                            <th>Out‑of‑stock Syphilis‑only Kits</th>
                            <th>Unable to Test Pregnant Women</th>
                            <th>Unable to Treat (BZP)</th>
                            <th>Stockout Duration (BZP)</th>
                            <th>Reviewed Record?</th>
                            <th>Reason Not Reviewed</th>
                            <th>Record Type</th>
                            <th>Other Record Type</th>
                            <th>Record Confirms Stockout?</th>
                            <th>Stockout Start 1</th>
                            <th>Stockout End 1</th>
                            <th>Ongoing?</th>
                            <th>Second Stockout?</th>
                            <th>Start 2</th>
                            <th>End 2</th>
                            <th>Ongoing?</th>
                            <th>BZP Found Today?</th>
                            <th>Restock Date (BZP)</th>
                            <th>Stock Status Photo</th>
                            <th>Consent Page Photo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($events['events'])): ?>
                        <?php foreach ($events['events'] as $event): ?>
                        <tr>
                            <td><?= htmlspecialchars($event['eventDate']) ?></td>
                            <td><?= htmlspecialchars($event['createdBy'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($event['national']) ?></td>
                            <td><?= htmlspecialchars($event['district']) ?></td>
                            <td><?= htmlspecialchars($event['chiefdom']) ?></td>
                            <td><?= htmlspecialchars($event['facility']) ?></td>
                            <td><?= htmlspecialchars($event['master_trainer_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['is_back_check_survey'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['staff_name']) ?></td>
                            <td><?= htmlspecialchars($event['consent_signed']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_dual_test']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_syphilis_only']) ?></td>
                            <td><?= htmlspecialchars($event['unable_to_test_syphilis']) ?></td>
                            <td><?= htmlspecialchars($event['unable_to_treat_bzp']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_duration_bzp']) ?></td>
                            <td><?= htmlspecialchars($event['bzp_record_reviewed']) ?></td>
                            <td><?= htmlspecialchars($event['why_not_reviewed']) ?></td>
                            <td><?= htmlspecialchars($event['record_type']) ?></td>
                            <td><?= htmlspecialchars($event['record_type_other']) ?></td>
                            <td><?= htmlspecialchars($event['bzp_record_confirms_stockout']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_start_1']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_end_1']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_1_not_ended']) ?></td>
                            <td><?= htmlspecialchars($event['second_stockout_occurred']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_start_2']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_end_2']) ?></td>
                            <td><?= htmlspecialchars($event['stockout_2_not_ended']) ?></td>
                            <td><?= htmlspecialchars($event['bzp_found_today']) ?></td>
                            <td><?= htmlspecialchars($event['bzp_restock_date']) ?></td>
                            <td><?= htmlspecialchars($event['photo_stock_status']) ?></td>
                            <td><?= htmlspecialchars($event['photo_consent_page']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr><td colspan="26" class="text-center">No events found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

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
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
