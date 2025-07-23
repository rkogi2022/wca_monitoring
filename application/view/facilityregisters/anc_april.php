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
        <h3 class="mt-4">ANC Register Report - April</h3>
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
                            <th>ANC Register Available?</th>
                            <th>If Unavailable, Explain</th>
                            <th>Alternative Tool in Use</th>
                            <th># First Visits </th>
                            <th># Missing Visit Number </th>
                            <th># Syphilis Cases </th>
                            <th># BZP Administered</th>
                            <th># Syphilis Cases Treated with BZP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($events['events'])): ?>
                            <?php foreach ($events['events'] as $event): ?>
                                <tr>
                                    <td><?= htmlspecialchars($event['eventDate'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['createdBy'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($event['national'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['district'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['chiefdom'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['facility'] ?? '') ?></td>

                                    <td><?= htmlspecialchars($event['master_trainer_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['is_back_check_survey'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['staff_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['anc_register_available'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['anc_register_unavailable_explanation'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['anc_alternative_tool'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['anc_april_first_visit_count'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['anc_april_missing_visit_number'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['anc_april_syphilis_cases'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['anc_april_bzp_cases'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['anc_april_syphilis_with_bzp'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="17" class="text-center">No events found.</td></tr>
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
