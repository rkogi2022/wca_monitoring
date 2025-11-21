<?php
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
?>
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
            <form method="GET" class="d-flex align-items-center mb-3 gap-2">
                <label for="fromDate" class="form-label mb-0">From:</label>
                <input type="date" name="from" id="fromDate" class="form-control" style="width:160px"
                    value="<?= htmlspecialchars($from ?? '') ?>">

                <label for="toDate" class="form-label mb-0">To:</label>
                <input type="date" name="to" id="toDate" class="form-control" style="width:160px"
                    value="<?= htmlspecialchars($to ?? '') ?>">

                <button type="submit" class="btn btn-primary">Search</button>

                <?php if (!empty($from) || !empty($to)): ?>
                    <a href="<?= URL ?>mmsadherence/index" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </form>
        </div>
        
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
                        <tbody></tbody>
                    </table>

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
                    <button type="button" class="btn btn-success" onclick="saveAndDownload(event)">Download Excel</button>
                    
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- jQuery (required by DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- XLSX for export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>


<script>
    const table = document.getElementById('datatablesSimple');

    const columns =[
            { data: "org_unit_name" },
            { data: "last_updated" },
            { data: "visit_date" },
            { data: "mrn" },
            { data: "patient_type" },
            { data: "first_name" },
            { data: "last_name" },
            { data: "gps_location" }
        ]
    const dataTable = $('#datatablesSimple').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        pageLength: 25,
        lengthMenu: [25, 50, 100, 500],
        ajax: {
            url: "<?= URL ?>vsw/fetch_vsw_paginated",
            type: 'POST',
            data: function(d) {
                return {
                    draw: d.draw,
                    start: d.start,
                    length: d.length,
                    search: d.search.value,
                    from: $('#fromMonth').val(),  // send month filter
                    to: $('#toMonth').val()       // send month filter
                };
            }
        },
        columns: columns,
        order: [[0, 'asc']]
    });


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

    function openHeaderModal() {
        const modalBody = document.getElementById('headerInputs');
        modalBody.innerHTML = '';

        $('#datatablesSimple thead th').each(function(index) {
            const labelText = $(this).text().trim() || '';
            const fieldValue = customHeaders[index] || labelText;

            modalBody.innerHTML += `
                <div class="mb-3">
                    <label class="form-label">${labelText}</label>
                    <input type="text" class="form-control" value="${fieldValue}" data-index="${index}">
                </div>
            `;
        });

        const modal = new bootstrap.Modal(document.getElementById('headerModal'));
        modal.show();
    }

    function saveAndDownload(event) 
    {
        event.preventDefault();

        // Collect custom headers from the modal
        const newHeaders = Array.from(document.querySelectorAll('#headerInputs input'))
                                .map(input => input.value.trim());

        // Get date filters
        const fromDate = $('#fromDate').val(); // e.g., "2025-10-01"
        const toDate   = $('#toDate').val();   // e.g., "2025-10-31"

        $.ajax({
            url: '<?= URL ?>vsw/downloadVswTrackedEntities', // new endpoint
            type: 'GET',
            data: {
                from: fromDate,
                to: toDate
            },
            success: function(response) {
                const data = response.data || [];

                if (!data.length) {
                    alert("No data available for the selected period.");
                    return;
                }

                // Map data according to your DataTable columns
                const arrayData = data.map(row => columns.map(col => row[col.data] ?? ''));

                // Prepend custom headers
                arrayData.unshift(newHeaders);

                // Generate Excel file
                const ws = XLSX.utils.aoa_to_sheet(arrayData);
                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, "VSW_Household_Survey");
                XLSX.writeFile(wb, "VSW_Household_Survey.xlsx");

                // Close header modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('headerModal'));
                modal.hide();
            },
            error: function(err) {
                console.error("Download failed", err);
                alert("Failed to fetch data for download.");
            }
        });
    }

</script>
