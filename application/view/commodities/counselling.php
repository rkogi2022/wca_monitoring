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
        <h3 class="mt-4">Counselling & Testing Room Report</h3>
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
                            <th>Did you visit the Counselling & Testing room?</th>
                            <th>If No; Explain why not</th>
                            <th>HIV/Syphilis Dual Test</th>
                            <th>Syphilis Only Rapid Test</th>
                            <th>HIV Determine</th>
                            <th>HIV Bioline</th>
                            <th>HIV Unigold</th>
                            <th>BZP (benzathine penicillin)</th>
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
                                    <td><?= htmlspecialchars($event['visited_injection_room'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($event['explain_why_not'] ?? '') ?></td>

                                    <td>
                                        <?= htmlspecialchars($event['hiv_syphilis_dual_test'] ?? '') ?>
                                        <?php if (!empty($event['dual_test_expiry'])): ?>
                                            <br><small class="text-muted">Exp: <?= htmlspecialchars($event['dual_test_expiry']) ?></small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($event['syphilis_rapid_test'] ?? '') ?>
                                        <?php if (!empty($event['syphilis_test_expiry'])): ?>
                                            <br><small class="text-muted">Exp: <?= htmlspecialchars($event['syphilis_test_expiry']) ?></small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($event['hiv_determine'] ?? '') ?>
                                        <?php if (!empty($event['hiv_determine_expiry'])): ?>
                                            <br><small class="text-muted">Exp: <?= htmlspecialchars($event['hiv_determine_expiry']) ?></small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($event['hiv_bioline'] ?? '') ?>
                                        <?php if (!empty($event['hiv_bioline_expiry'])): ?>
                                            <br><small class="text-muted">Exp: <?= htmlspecialchars($event['hiv_bioline_expiry']) ?></small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($event['hiv_unigold'] ?? '') ?>
                                        <?php if (!empty($event['hiv_unigold_expiry'])): ?>
                                            <br><small class="text-muted">Exp: <?= htmlspecialchars($event['hiv_unigold_expiry']) ?></small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($event['bzp_penicillin'] ?? '') ?>
                                        <?php if (!empty($event['bzp_penicillin_expiry'])): ?>
                                            <br><small class="text-muted">Exp: <?= htmlspecialchars($event['bzp_penicillin_expiry']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="16" class="text-center">No events found.</td></tr>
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
