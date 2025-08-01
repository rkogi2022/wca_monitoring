<!-- CSS Files -->
<link rel="stylesheet" href="<?php echo URL; ?>css/tables.css">
<link rel="stylesheet" href="<?php echo URL; ?>css/style.css">
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<pre><?php print_r($clients); ?></pre>

<main>
    <div class="container-fluid px-4">
        <h4>MMS ADHERENCE FORM</h4>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?php echo URL; ?>home">Home</a></li>
            <li class="breadcrumb-item active">MMS Data</li>
        </ol>

        <div class="d-flex justify-content-end mb-3 gap-2">
            <button class="add-btn" style="background-color: #05545a; border-color: #05545a;" onclick="openHeaderModal()">Customize Headers & Download</button>
        </div>


<div class="card mb-4">
  <div class="card-header">
    <i class="fas fa-table me-1"></i> MMS Adherence Data
  </div>
  <div class="card-body table-responsive">
    <?php if (!empty($clients)): ?>
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <!-- Static fields -->
            <th>National</th>
            <th>State</th>
            <th>Lga</th>
            <th>Ward</th>
            <th>Facility</th>
            <th>MMS Registration Number</th>
            <th>Anemia Cohort</th>
            <th>7. Name of client</th>
            <th>8. Client/patient card number</th>
            <th>9. phone number</th>
            <th>10. age (years)</th>
            <th>11. antenatal clinic attendance</th>
            <th>12. antenatal clinic visit(s) to date</th>

            <!-- Grouped visit headers -->
            <?php for ($v = 1; $v <= 8; $v++): ?>
              <?php $fields = $visitMap["visit_$v"] ?? []; ?>
              <th colspan="<?= count($fields) ?>">Visit <?= $v ?></th>
            <?php endfor; ?>
          </tr>
          <tr>
            <!-- Empty placeholders for static columns -->
            <?php for ($i = 0; $i < 13; $i++): ?>
              <th></th>
            <?php endfor; ?>

            <!-- Per-field visit headers -->
            <?php for ($v = 1; $v <= 8; $v++): ?>
              <?php foreach ($visitMap["visit_$v"] ?? [] as $title => $deId): ?>
                <th><?= htmlspecialchars($title) ?></th>
              <?php endforeach; ?>
            <?php endfor; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($clients as $c): ?>
            <tr>
              <!-- Static values -->
              <td><?= htmlspecialchars($c['national'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['state'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['lga'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['ward'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['facility'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['mms_registration_number'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['anemia_cohort'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['client_name'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['card_number'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['phone_number'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['age'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['anc_attendance'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['anc_visits_to_date'] ?? '') ?></td>

              <!-- Visit values -->
              <?php for ($v = 1; $v <= 8; $v++): ?>
                <?php foreach ($visitMap["visit_$v"] ?? [] as $title => $deId): ?>
                  <td><?= htmlspecialchars($c["visit_$v"][$title] ?? '') ?></td>
                <?php endforeach; ?>
              <?php endfor; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert alert-info">No MMS adherence records found.</div>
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
