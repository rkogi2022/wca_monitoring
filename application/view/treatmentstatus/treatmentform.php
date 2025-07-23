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
        <h3 class="mt-4">TREATMENT STATUS FOR SYPHILIS-POSITIVE PREGNANT WOMEN</h3>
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
                <i class="fas fa-table me-1"></i> 
            </div>
            <div class="card-body table-responsive">

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']); ?></div>
                <?php elseif (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <?php if (count($syphilisEvents) > 0): ?>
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
                            <th>Syphilis Positive?</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($syphilisEvents as $event): ?>
                        <tr>
                            <td><?= htmlspecialchars($event['eventDate'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['createdBy'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($event['national'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['district'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['chiefdom'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['facility'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['master_trainer_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['is_back_check_survey'] ?? '') ?></td>
                            <td><?= htmlspecialchars($event['has_syphilis_positive'] ?? 'No') ?></td>
                            <td>
                            <?php
                            $syphilisPositive = strtolower($event['has_syphilis_positive'] ?? '');
                            if (in_array($syphilisPositive, ['yes', 'y'])):
                            ?>
                                <a href="<?= URL ?>treatmentstatus/viewsyphilisclients/<?= urlencode($event['eventId']) ?>" class="btn btn-sm btn-primary">
                                    View
                                </a>
                            <?php else: ?>
                                &mdash;
                            <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="alert alert-info">No syphilis-positive pregnant women were recorded in this period.</div>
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
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
