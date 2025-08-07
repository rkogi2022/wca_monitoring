<!-- CSS Files -->
<link rel="stylesheet" href="<?php echo URL; ?>css/tables.css">
<link rel="stylesheet" href="<?php echo URL; ?>css/style.css">
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<!-- <pre><?php print_r($events); ?></pre> -->
<main>
    <div class="container-fluid px-4">
        <h4>QUARTERLY MONITORING TOOL</h4>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?php echo URL; ?>home">Home</a></li>
            <li class="breadcrumb-item active">SFS-ANC/HTC Data</li>
        </ol>

        <div class="d-flex justify-content-end mb-3 gap-2">
            <button class="add-btn" style="background-color: #05545a; border-color: #05545a;" onclick="openHeaderModal()">Customize Headers & Download</button>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i> SFS Monitoring Data enrollments
            </div>
            <div class="card-body table-responsive">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']); ?></div>
                <?php elseif (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <?php if (!empty($events)): ?>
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
                                    <th>Created By</th>
                                    <th>National</th>
                                    <th>District</th>
                                    <th>Chiefdom</th>
                                    <th>Facility</th>
                                    <th>Event Date</th>
                                    <th>Master Trainer's Name</th>
                                    <th>Is this a back check survey?</th>
                                    <th>1.1. Does the facility have an ANC register available for review?</th>
                                    <th>1.1.a.i. How many syphilis-positive pregnant women are recorded in the ANC register in April, May, and June 2025</th>
                                    <th>1.1.b.i. Explain why not</th>
                                    <th>1.1.c.i. Explain what other tool is being used to record ANC visits</th>
                                    <th>1.2. Does the facility have an HTC register available for review? This should be the HTC register published in 2021 which contains columns for recording syphilis testing</th>
                                    <th>1.2.a.i. How many syphilis-positive pregnant women are recorded in the HTC register in April, May, and June 2025</th>
                                    <th>1.2.b.i. Explain why not</th>
                                    <th>1.2.c.i. Explain what other tool is being used to record syphilis testing</th>
                                    <th>2.0. Were there any syphilis-positive pregnant women recorded between April 2025 and June 2025</th>
                                    <th>2.1.A.i. Please record the client’s initials</th>
                                    <th>2.1.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.1.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.1.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.1.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.1.E. Were you able to trace the chart for this client?</th>
                                    <th>2.1.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.1.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.1.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.1.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.1.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.1.I. Any additional notes?</th>

                                    <th>2.2.A.i. Please record the client’s initials</th>
                                    <th>2.2.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.2.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.2.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.2.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.2.E. Were you able to trace the chart for this client?</th>
                                    <th>2.2.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.2.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.2.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.2.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.2.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.2.I. Any additional notes?</th>

                                    <th>2.3.A.i. Please record the client’s initials</th>
                                    <th>2.3.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.3.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.3.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.3.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.3.E. Were you able to trace the chart for this client?</th>
                                    <th>2.3.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.3.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.3.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.3.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.3.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.3.I. Any additional notes?</th>

                                    <th>2.4.A.i. Please record the client’s initials</th>
                                    <th>2.4.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.4.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.4.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.4.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.4.E. Were you able to trace the chart for this client?</th>
                                    <th>2.4.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.4.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.4.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.4.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.4.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.4.I. Any additional notes?</th>

                                    <th>2.5.A.i. Please record the client’s initials</th>
                                    <th>2.5.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.5.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.5.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.5.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.5.E. Were you able to trace the chart for this client?</th>
                                    <th>2.5.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.5.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.5.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.5.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.5.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.5.I. Any additional notes?</th>

                                    <th>2.6.A.i. Please record the client’s initials</th>
                                    <th>2.6.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.6.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.6.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.6.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.6.E. Were you able to trace the chart for this client?</th>
                                    <th>2.6.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.6.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.6.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.6.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.6.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.6.I. Any additional notes?</th>

                                    <th>2.7.A.i. Please record the client’s initials</th>
                                    <th>2.7.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.7.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.7.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.7.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.7.E. Were you able to trace the chart for this client?</th>
                                    <th>2.7.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.7.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.7.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.7.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.7.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.7.I. Any additional notes?</th>

                                    <th>2.8.A.i. Please record the client’s initials</th>
                                    <th>2.8.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.8.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.8.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.8.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.8.E. Were you able to trace the chart for this client?</th>
                                    <th>2.8.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.8.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.8.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.8.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.8.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.8.I. Any additional notes?</th>

                                    <th>2.9.A.i. Please record the client’s initials</th>
                                    <th>2.9.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.9.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.9.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.9.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.9.E. Were you able to trace the chart for this client?</th>
                                    <th>2.9.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.9.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.9.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.9.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.9.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.9.I. Any additional notes?</th>

                                    <th>2.10.A.i. Please record the client’s initials</th>
                                    <th>2.10.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.10.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.10.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.10.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.10.E. Were you able to trace the chart for this client?</th>
                                    <th>2.10.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.10.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.10.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.10.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.10.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.10.I. Any additional notes?</th>

                                    <th>2.11.A.i. Please record the client’s initials</th>
                                    <th>2.11.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.11.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.11.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.11.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.11.E. Were you able to trace the chart for this client?</th>
                                    <th>2.11.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.11.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.11.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.11.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.11.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.11.I. Any additional notes?</th>

                                    <th>2.12.A.i. Please record the client’s initials</th>
                                    <th>2.12.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.12.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.12.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.12.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.12.E. Were you able to trace the chart for this client?</th>
                                    <th>2.12.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.12.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.12.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.12.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.12.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.12.I. Any additional notes?</th>

                                </tr>
                            <tbody>
                                <?php if (!empty($events)): ?>
                                    <?php foreach ($events as $event): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($event['createdBy'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($event['national'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['district'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['chiefdom'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['facility'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['eventDate'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['master_trainer_name'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['is_back_check_survey'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_register_available'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['total_syphilis_pw_anc'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_register_unavailable_explanation'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_alternative_tool'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['htc_register_available'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['total_syphilis_pw_htc'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['htc_register_unavailable_explanation'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['htc_alternative_tool'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['syphilis_positive-pregnant_wom'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f1_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f1_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f2_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f2_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f2_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f2_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f3_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f3_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f3_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f4_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f4_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f4_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f4_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f5_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f5_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f5_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f5_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f6_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f6_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f6_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f6_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f7_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f7_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f7_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f7_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f8_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f8_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f8_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f8_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f9_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f9_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f9_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f9_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f10_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f10_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f10_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f10_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f11_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f11_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f11_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f11_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f12_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($client['f12_test_date'] ?? ''))) ?></td>
                                            <td><?= htmlspecialchars($client['f12_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_notes'] ?? '') ?></td>

                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="17" class="text-center">No events found.</td></tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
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
        XLSX.writeFile(wb, "Quartery_Monitoring_Tool_Data(sheet1).xlsx");

        const modal = bootstrap.Modal.getInstance(document.getElementById('headerModal'));
        modal.hide();
    }
</script>
