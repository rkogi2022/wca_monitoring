<!-- CSS Files -->
<link rel="stylesheet" href="<?php echo URL; ?>css/tables.css">
<link rel="stylesheet" href="<?php echo URL; ?>css/style.css">
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<main>
    <div class="container-fluid px-4">
        <h4>VSW HOUSEHOLD SURVEY</h4>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?php echo URL; ?>home">Home</a></li>
            <li class="breadcrumb-item active">VSW Data</li>
        </ol>

        <div class="d-flex justify-content-end mb-3 gap-2">
            <button class="add-btn" style="background-color: #05545a; border-color: #05545a;" onclick="openHeaderModal()">Customize Headers & Download</button>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i> VSW Data enrollments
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
                                <th>Organisation unit name</th>
                                <th>Last updated on</th>
                                <th>Visit Date</th>
                                <th>Please enter the MRN</th>
                                <th>Patient type</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>GPS record of the location of the facility</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td><?= htmlspecialchars($client['org_unit_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['last_updated'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['visit_date'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['mrn'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['patient_type'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['first_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['last_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($client['gps_location'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No events found for this program.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<!-- Modal -->
<div class="modal fade" id="headerModal" tabindex="-1" aria-labelledby="headerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form onsubmit="event.preventDefault(); saveAndDownload();">
                <div class="modal-header">
                    <h5 class="modal-title">Customize Column Headers</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="headerInputs">
                    <!-- dynamically generated inputs -->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Download Excel</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    const table = document.getElementById('datatablesSimple');

    //  Dummy predefined variable names
    const customHeaders = [
        "Organisation Unit Name",
        "Last Updated On",
        "Visit Date",
        "MRN",
        "Patient Type",
        "First Name",
        "Last Name",
        "GPS Location"
    ];

    window.addEventListener('DOMContentLoaded', () => {
        if (table) {
            new simpleDatatables.DataTable(table);
        }
    });

    function openHeaderModal() {
        const modalBody = document.getElementById('headerInputs');
        modalBody.innerHTML = '';

        const ths = table.querySelectorAll('thead th');

        ths.forEach((th, index) => {
            const headerText = th.textContent.trim();

            modalBody.innerHTML += `
                <div class="mb-3">
                    <label class="form-label">${headerText}</label>
                    <input type="text" class="form-control" value="${headerText}" data-index="${index}">
                </div>
            `;
        });

        const modal = new bootstrap.Modal(document.getElementById('headerModal'));
        modal.show();
    }


    function saveAndDownload() {
        const inputs = document.querySelectorAll('#headerInputs input');
        const newHeaders = Array.from(inputs).map(input => input.value.trim());

        // Clone the table to avoid altering the visible one
        const tempTable = table.cloneNode(true);
        const ths = tempTable.querySelectorAll('thead th');

        newHeaders.forEach((newHeader, i) => {
            if (ths[i]) ths[i].innerText = newHeader;
        });

        const wb = XLSX.utils.table_to_book(tempTable, { sheet: "Event Data" });
        XLSX.writeFile(wb, "VSW_data_enrollments.xlsx");

        const modal = bootstrap.Modal.getInstance(document.getElementById('headerModal'));
        modal.hide();
    }
</script>
