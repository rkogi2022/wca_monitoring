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
            <li class="breadcrumb-item active">QMT_Data</li>
        </ol>

        <div class="d-flex justify-content-end mb-3 gap-2">
           <button class="add-btn" style="background-color: #05545a; border-color: #05545a;"  onclick="openHeaderModal()"> Customize Headers & Download</button>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i> Sheet 1
            </div>
            <div class="card-body table-responsive">
                <?php if (!empty($ancEvents)): ?>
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
                        <table id="datatablesSimple1" class="table table-bordered table-striped">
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

                                    <th>1.1.a.i. Count the number of patients where ‘Female Pregnant’ (‘FP’) is indicated under ‘Sex/Pregnancy’, for April 2025.</th>
                                    <th>1.1.a.ii. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘Y’, for April 2025</th>
                                    <th>1.1.a.iii. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘N’, for April 2025</th>
                                    <th>1.1.a.iv. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘missing’ , for April 2025</th>
                                    <th>1.1.a.v. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘P’, for April 2025</th>
                                    <th>1.1.a.vi. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘N’ for April 2025</th>
                                    <th>1.1.a.vii. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘missing’, for April 2025</th>
                                    <th>1.1.b.i. Count the number of patients where ‘Female Pregnant’ (‘FP’) is indicated under ‘Sex/Pregnancy’, for May 2025.</th>
                                    <th>1.1.b.ii. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘Y’, for May 2025</th>
                                    <th>1.1.b.iii. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘N’, for May 2025</th>
                                    <th>1.1.b.iv. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘missing’ , for May 2025</th>
                                    <th>1.1.b.v. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘P’, for May 2025</th>
                                    <th>1.1.b.vi. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘N’ for May 2025</th>
                                    <th>1.1.b.vii. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘missing’, for May 2025</th>
                                    <th>1.1.c.i. Count the number of patients where ‘Female Pregnant’ (‘FP’) is indicated under ‘Sex/Pregnancy’, for June 2025.</th>
                                    <th>1.1.c.ii. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘Y’, for June 2025</th>
                                    <th>1.1.c.iii. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘N’, for June 2025</th>
                                    <th>1.1.c.iv. Count the number of ‘Female Pregnant’ women where the ‘Syphilis Test - Test Done’ entry is ‘missing’ , for June 2025</th>
                                    <th>1.1.c.v. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘P’, for June 2025</th>
                                    <th>1.1.c.vi. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘N’ for June 2025</th>
                                    <th>1.1.c.vii. Count the number of ‘Female Pregnant’ women where under ‘Syphilis Test - Test Result’ the entry is ‘missing’, for June 2025</th>
                                    
                                    <th>1.2.a.i. Count the number of patients where the ‘ANC visit number’ marked is ‘1st’, for April 2025</th>
                                    <th>1.2.a.ii. Count the number of patients where the ‘ANC visit number’ marked is missing (defined as the first date row is in the month of interest and none of the ANC visit numbers have dates or check marks), for April 2025</th>
                                    <th>1.2.a.iii. Count the number of patients where ‘Syphilis’ is listed under “Complications/Risk Factors” where the first date row is in April 2025</th>
                                    <th>1.2.a.iv. Count the number of patients where ‘benzathine penicillin’ or ‘BZP’ is listed under “Treatment/advice” where the first date row is in April 2025</th>
                                    <th>1.2.a.v. Out of the number of patients where ‘Syphilis’ is listed under “Complications/Risk Factors”, how many also had ‘benzathine penicillin’ or ‘BZP’ listed under “Treatment/advice” where the first date row is in April 2025</th>
                                    <th>1.2.b.i. Count the number of patients where the ‘ANC visit number’ marked is ‘1st’, for May 2025</th>
                                    <th>1.2.b.ii. Count the number of patients where the ‘ANC visit number’ marked is missing (defined as the first date row is in the month of interest and none of the ANC visit numbers have dates or check marks), for May 2025</th>
                                    <th>1.2.b.iii. Count the number of patients where ‘Syphilis’ is listed under “Complications/Risk Factors” where the first date row is in May 2025</th>
                                    <th>1.2.b.iv. Count the number of patients where ‘benzathine penicillin’ or ‘BZP’ is listed under “Treatment/advice” where the first date row is in May 2025</th>
                                    <th>1.2.b.v. Out of the number of patients where ‘Syphilis’ is listed under “Complications/Risk Factors”, how many also had ‘benzathine penicillin’ or ‘BZP’ listed under “Treatment/advice” where the first date row is in May 2025</th>
                                    <th>1.2.c.i. Count the number of patients where the ‘ANC visit number’ marked is ‘1st’, for June 2025</th>
                                    <th>1.2.c.ii. Count the number of patients where the ‘ANC visit number’ marked is missing (defined as the first date row is in the month of interest and none of the ANC visit numbers have dates or check marks), for June 2025</th>
                                    <th>1.2.c.iii. Count the number of patients where ‘Syphilis’ is listed under “Complications/Risk Factors” where the first date row is in June 2025</th>
                                    <th>1.2.c.iv. Count the number of patients where ‘benzathine penicillin’ or ‘BZP’ is listed under “Treatment/advice” where the first date row is in June 2025</th>
                                    <th>1.2.c.v. Out of the number of patients where ‘Syphilis’ is listed under “Complications/Risk Factors”, how many also had ‘benzathine penicillin’ or ‘BZP’ listed under “Treatment/advice” where the first date row is in June 2025</th>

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

                                    <th>2.13.A.i. Please record the client’s initials</th>
                                    <th>2.13.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.13.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.13.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.13.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.13.E. Were you able to trace the chart for this client?</th>
                                    <th>2.13.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.13.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.13.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.13.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.13.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.13.I. Any additional notes?</th>

                                    <th>2.14.A.i. Please record the client’s initials</th>
                                    <th>2.14.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.14.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.14.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.14.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.14.E. Were you able to trace the chart for this client?</th>
                                    <th>2.14.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.14.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.14.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.14.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.14.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.14.I. Any additional notes?</th>

                                    <th>2.15.A.i. Please record the client’s initials</th>
                                    <th>2.15.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.15.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.15.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.15.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.15.E. Were you able to trace the chart for this client?</th>
                                    <th>2.15.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.15.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.15.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.15.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.15.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.15.I. Any additional notes?</th>

                                    <th>2.16.A.i. Please record the client’s initials</th>
                                    <th>2.16.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.16.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.16.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.16.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.16.E. Were you able to trace the chart for this client?</th>
                                    <th>2.16.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.16.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.16.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.16.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.16.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.16.I. Any additional notes?</th>

                                    <th>2.17.A.i. Please record the client’s initials</th>
                                    <th>2.17.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.17.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.17.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.17.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.17.E. Were you able to trace the chart for this client?</th>
                                    <th>2.17.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.17.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.17.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.17.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.17.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.17.I. Any additional notes?</th>

                                    <th>2.18.A.i. Please record the client’s initials</th>
                                    <th>2.18.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.18.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.18.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.18.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.18.E. Were you able to trace the chart for this client?</th>
                                    <th>2.18.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.18.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.18.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.18.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.18.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.18.I. Any additional notes?</th>

                                    <th>2.19.A.i. Please record the client’s initials</th>
                                    <th>2.19.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.19.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.19.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.19.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.19.E. Were you able to trace the chart for this client?</th>
                                    <th>2.19.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.19.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.19.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.19.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.19.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.19.I. Any additional notes?</th>
     
                                    <th>2.20.A.i. Please record the client’s initials</th>
                                    <th>2.20.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.20.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.20.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.20.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.20.E. Were you able to trace the chart for this client?</th>
                                    <th>2.20.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.20.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.20.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.20.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.20.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.20.I. Any additional notes?</th>
                                    
                                    <th>2.21.A.i. Please record the client’s initials</th>
                                    <th>2.21.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.21.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.21.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.21.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.21.E. Were you able to trace the chart for this client?</th>
                                    <th>2.21.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.21.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.21.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.21.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.21.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.21.I. Any additional notes?</th>
                                    
                                    <th>2.22.A.i. Please record the client’s initials</th>
                                    <th>2.22.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.22.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.22.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.22.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.22.E. Were you able to trace the chart for this client?</th>
                                    <th>2.22.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.22.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.22.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.22.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.22.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.22.I. Any additional notes?</th>
                                    
                                    <th>2.23.A.i. Please record the client’s initials</th>
                                    <th>2.23.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.23.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.23.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.23.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.23.E. Were you able to trace the chart for this client?</th>
                                    <th>2.23.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.23.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.23.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.23.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.23.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.23.I. Any additional notes?</th>
                                    
                                    <th>2.24.A.i. Please record the client’s initials</th>
                                    <th>2.24.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.24.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.24.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.24.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.24.E. Were you able to trace the chart for this client?</th>
                                    <th>2.24.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.24.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.24.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.24.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.24.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.24.I. Any additional notes?</th>
                                    
                                    <th>2.25.A.i. Please record the client’s initials</th>
                                    <th>2.25.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.25.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.25.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.25.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.25.E. Were you able to trace the chart for this client?</th>
                                    <th>2.25.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.25.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.25.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.25.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.25.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.25.I. Any additional notes?</th>
                                    
                                    <th>2.26.A.i. Please record the client’s initials</th>
                                    <th>2.26.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.26.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.26.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.26.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.26.E. Were you able to trace the chart for this client?</th>
                                    <th>2.26.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.26.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.26.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.26.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.26.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.26.I. Any additional notes?</th>
                                    
                                    <th>2.27.A.i. Please record the client’s initials</th>
                                    <th>2.27.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.27.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.27.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.27.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.27.E. Were you able to trace the chart for this client?</th>
                                    <th>2.27.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.27.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.27.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.27.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.27.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.27.I. Any additional notes?</th>
                                    
                                    <th>2.28.A.i. Please record the client’s initials</th>
                                    <th>2.28.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.28.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.28.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.28.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.28.E. Were you able to trace the chart for this client?</th>
                                    <th>2.28.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.28.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.28.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.28.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.28.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.28.I. Any additional notes?</th>
                                    
                                    <th>2.29.A.i. Please record the client’s initials</th>
                                    <th>2.29.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.29.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.29.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.29.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.29.E. Were you able to trace the chart for this client?</th>
                                    <th>2.29.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.29.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.29.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.29.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.29.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.29.I. Any additional notes?</th>
                                    
                                    <th>2.30.A.i. Please record the client’s initials</th>
                                    <th>2.30.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.30.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.30.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.30.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.30.E. Were you able to trace the chart for this client?</th>
                                    <th>2.30.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.30.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.30.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.30.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.30.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.30.I. Any additional notes?</th>
                                                                        
                                    <th>2.31.A.i. Please record the client’s initials</th>
                                    <th>2.31.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.31.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.31.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.31.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.31.E. Were you able to trace the chart for this client?</th>
                                    <th>2.31.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.31.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.31.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.31.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.31.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.31.I. Any additional notes?</th>
                                                                        
                                    <th>2.32.A.i. Please record the client’s initials</th>
                                    <th>2.32.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.32.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.32.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.32.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.32.E. Were you able to trace the chart for this client?</th>
                                    <th>2.32.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.32.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.32.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.32.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.32.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.32.I. Any additional notes?</th>
                                                                        
                                    <th>2.33.A.i. Please record the client’s initials</th>
                                    <th>2.33.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.33.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.33.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.33.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.33.E. Were you able to trace the chart for this client?</th>
                                    <th>2.33.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.33.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.33.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.33.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.33.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.33.I. Any additional notes?</th>
                                                                        
                                    <th>2.34.A.i. Please record the client’s initials</th>
                                    <th>2.34.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.34.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.34.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.34.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.34.E. Were you able to trace the chart for this client?</th>
                                    <th>2.34.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.34.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.34.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.34.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.34.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.34.I. Any additional notes?</th>
                                                                        
                                    <th>2.35.A.i. Please record the client’s initials</th>
                                    <th>2.35.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.35.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.35.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.35.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.35.E. Were you able to trace the chart for this client?</th>
                                    <th>2.35.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.35.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.35.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.35.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.35.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.35.I. Any additional notes?</th>
                                                                        
                                    <th>2.36.A.i. Please record the client’s initials</th>
                                    <th>2.36.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.36.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.36.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.36.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.36.E. Were you able to trace the chart for this client?</th>
                                    <th>2.36.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.36.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.36.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.36.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.36.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.36.I. Any additional notes?</th>
                                                                        
                                    <th>2.37.A.i. Please record the client’s initials</th>
                                    <th>2.37.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.37.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.37.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.37.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.37.E. Were you able to trace the chart for this client?</th>
                                    <th>2.37.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.37.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.37.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.37.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.37.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.37.I. Any additional notes?</th>
                                                                        
                                    <th>2.38.A.i. Please record the client’s initials</th>
                                    <th>2.38.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.38.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.38.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.38.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.38.E. Were you able to trace the chart for this client?</th>
                                    <th>2.38.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.38.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.38.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.38.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.38.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.38.I. Any additional notes?</th>
                                                                        
                                    <th>2.39.A.i. Please record the client’s initials</th>
                                    <th>2.39.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.39.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.39.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.39.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.39.E. Were you able to trace the chart for this client?</th>
                                    <th>2.39.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.39.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.39.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.39.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.39.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.39.I. Any additional notes?</th>
                                                                        
                                    <th>2.40.A.i. Please record the client’s initials</th>
                                    <th>2.40.A.ii. Please record the client’s medical registration number</th>
                                    <th>2.40.B. This client was syphilis positive in the HTC register</th>
                                    <th>2.40.C. This client was syphilis positive in the ANC register</th>
                                    <th>2.40.D. What is the date on which the client tested positive for syphilis? DD-MM-YYYY</th>
                                    <th>2.40.E. Were you able to trace the chart for this client?</th>
                                    <th>2.40.F. Was it written on the clients chart that she was syphilis positive?</th>
                                    <th>2.40.F.i. Please ask the staff to explain the discrepancy between the register and the patient chart.</th>
                                    <th>2.40.G. Did the clients chart have BZP (benzathine penicillin) written down?</th>
                                    <th>2.40.G.i. If no, please ask the staff to recall what happened with this client.</th>
                                    <th>2.40.H. Did the clients chart have the dosage of BZP (2.4IU) written down?</th>
                                    <th>2.40.I. Any additional notes?</th>


                                </tr>
                            <tbody>
                                <?php if (!empty($ancEvents)): ?>
                                    <?php foreach ($ancEvents as $event): ?>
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

                                            <td><?= htmlspecialchars($event['fp_apr_total'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_apr_test_y'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_apr_test_n'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_apr_test_mis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_apr_res_p'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_apr_res_n'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_apr_res_mis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_may_total'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_may_test_y'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_may_test_n'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_may_test_mis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_may_res_p'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_may_res_n'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_may_res_mis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_jun_total'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_jun_test_y'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_jun_test_n'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_jun_test_mis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_jun_res_p'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_jun_res_n'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['fp_jun_res_mis'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['anc_apr_1st'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_apr_mis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_apr_syph'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_apr_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_apr_syph_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_may_1st'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_may_mis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_may_syph'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_may_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_may_syph_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_jun_1st'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_jun_mis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_jun_syph'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_jun_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc_jun_syph_bzp'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f1_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f1_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f2_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f3_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f3_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f4_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f5_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f6_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f7_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f8_test_date'] ?? '')?></td>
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
                                            <td><?= htmlspecialchars($client['f9_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f10_test_date'] ?? '')?></td>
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
                                            <td><?= htmlspecialchars($client['f11_test_date'] ?? '') ?></td>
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
                                            <td><?= htmlspecialchars($client['f12_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f12_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f13_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f13_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f14_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f14_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f15_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f15_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f16_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_test_date'] ?? '')?></td>
                                            <td><?= htmlspecialchars($client['f16_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f16_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f17_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f17_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f18_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_test_date'] ?? '')?></td>
                                            <td><?= htmlspecialchars($client['f18_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f18_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f19_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f19_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f20_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f20_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f21_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f21_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f22_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_test_date'] ?? '')?></td>
                                            <td><?= htmlspecialchars($client['f22_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f22_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f23_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f23_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f24_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f24_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f25_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f25_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f26_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f26_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f27_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_test_date'] ?? '')?></td>
                                            <td><?= htmlspecialchars($client['f27_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f27_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f28_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f28_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f29_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f29_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f30_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f30_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f31_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f31_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f32_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f32_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f33_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f33_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f34_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f34_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f35_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f35_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f36_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f36_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f37_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f37_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f38_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f38_notes'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($client['f39_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f39_notes'] ?? '') ?></td>
                                            
                                            <td><?= htmlspecialchars($client['f40_initials'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_reg_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_htc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_anc_positive'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_test_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_chart_traced'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_chart_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_discrepancy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_bzp_written'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_why_no_bzp'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_bzp_dosage'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($client['f40_notes'] ?? '') ?></td>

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

        <div class="container-fluid px-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i> Sheet 2
            </div>
            <div class="card-body table-responsive">

                <?php if (!empty($stockEvents)): ?>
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
                        <table id="datatablesSimple2" class="table table-bordered table-striped">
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

                                    <th>3.1. Did you visit the Stockroom or Store room</th>
                                    <th>3.1.0 If No; Explain why not</th>
                                    <th>3.1.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.1.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.1.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.1.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.1.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.1.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.1.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.1.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.1.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.1.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.1.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.1.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.2. Did you visit the Lab</th>
                                    <th>3.2.0 If No; Explain why not</th>
                                    <th>3.2.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.2.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.2.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.2.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.2.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.2.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.2.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.2.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.2.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.2.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.2.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.2.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.3. Did you visit the Pharmacy / dispensary</th>
                                    <th>3.3.0 If No; Explain why not</th>
                                    <th>3.3.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.3.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.3.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.3.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.3.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.3.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.3.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.3.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.3.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.3.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.3.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.3.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.4. Did you visit the Counseling & Testing Room</th>
                                    <th>3.4.0 If No; Explain why not</th>
                                    <th>3.4.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.4.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.4.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.4.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.4.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.4.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.4.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.4.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.4.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.4.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.4.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.4.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.5. Did you visit the Injection Room</th>
                                    <th>3.5.0 If No; Explain why not</th>
                                    <th>3.5.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.5.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.5.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.5.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.5.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.5.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.5.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.5.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.5.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.5.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.5.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.5.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.6. Did you visit the ANC Room #1</th>
                                    <th>3.6.0 If No; Explain why not</th>
                                    <th>3.6.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.6.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.6.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.6.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.6.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.6.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.6.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.6.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.6.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.6.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.6.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.6.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.7. Did you visit the ANC Room #2</th>
                                    <th>3.7.0 If No; Explain why not</th>
                                    <th>3.7.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.7.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.7.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.7.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.7.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.7.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.7.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.7.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.7.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.7.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.7.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.7.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.8. Did you visit the ANC Room #3</th>
                                    <th>3.8.0 If No; Explain why not</th>
                                    <th>3.8.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.8.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.8.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.8.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.8.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.8.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.8.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.8.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.8.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.8.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.8.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.8.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.9. Did you visit the ANC Room #4</th>
                                    <th>3.9.0 If No; Explain why not</th>
                                    <th>3.9.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.9.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.9.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.9.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.9.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.9.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.9.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.9.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.9.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.9.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.9.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.9.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>3.10.i. Did you visit any other rooms</th>
                                    <th>3.10.ii. Please Specify</th>
                                    <th>3.10.A. Is there any HIV/Syphilis Dual Test available in this room?</th>
                                    <th>3.10.A.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.10.B. Is there any Syphilis Only Rapid Test available in this room?</th>
                                    <th>3.10.B.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.10.C. Is there any HIV Determine available in this room?</th>
                                    <th>3.10.C.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.10.D. Is there any HIV Bioline available in this room?</th>
                                    <th>3.10.D.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.10.E. Is there any HIV Unigold available in this room?</th>
                                    <th>3.10.E.i. Expiry Date (DD-MM-YYYY)</th>
                                    <th>3.10.F. Is there any BZP (benzathine penicillin) available in this room?</th>
                                    <th>3.10.F.i. Expiry Date (DD-MM-YYYY)</th>

                                    <th>4.1 During the period from January 1, 2025 to March 31, 2025, was there ever a time when the facility was out of stock of HIV/syphilis dual test kits?</th>
                                    <th>4.2. From January 1, 2025 to March 31, 2025, was there ever a time when the facility was out of stock of rapid syphilis-only test kits?</th>
                                    <th>4.3. From January 1, 2025 to March 31, 2025, do you recall any time when the facility was unable to test pregnant women for syphilis because there was a stockout of rapid syphilis testing commodities?</th>
                                    <th>4.3.B.i Approximately how long did the stock out of syphilis  testing commodities last?</th>
                                    <th>5.1. From January 1, 2025 to March 31, 2025, do you recall any time when the facility was unable to treat pregnant women for syphilis because there was a stockout of benzathine penicillin?</th>
                                    <th>5.1.B.i. Approximately how long did the stock out of  benzathine penicillin last?</th>
                                    <th>5.2. Review the most recent written record of benzathine penicillin stock (e.g., stock/bin card, SSRR, or informal tool). Were you able to review it? Tick yes or no below.</th>
                                    <th>5.2.A. Explain why not</th>
                                    <th>5.2.B. Which record did you review? Tick one option below</th>
                                    <th>5.2.B.i. Other, specify</th>
                                    <th>5.3. Does the record you reviewed indicate there was a stock out of benzathine penicillin at any time between January 1, 2025 to March 31, 2025?</th>
                                    <th>5.3.A. Start date of stock out (DD-MM-YYYY)</th>
                                    <th>5.3.B. End date of stock out (DD-MM-YYYY)</th>
                                    <th>5.3.C. If the stock out has not ended, tick here</th>
                                    <th>5.3.i. Was there a second stockout period from 1 January 2025 to 31 March 2025?</th>
                                    <th>5.3.i. Please go back to COMMODITY AVAILABILITY ASSESSMENT. Did you find unexpired benzathine penicillin in any of the rooms you visited at the facility today?</th>
                                    <th>5.3.ii. Please ask the facility staff to clarify when they received new stock of benzathine penicillin</th>
                                    <th>5.3.D. Start date of 2nd stock out (DD-MM-YYYY)</th>
                                    <th>5.3.E. End date of 2nd stock out (DD-MM-YYYY)</th>
                                    <th>5.3.F. If the 2nd stock out has not ended, tick here</th>
                                    <th>6.0. Were you able to review a written record of stock for benzathine penicillin?</th>
                                    <th>7.1.A. Client’s initials and medical registration number</th>
                                    <th>7.1.B. Facility staff’s report of what took place with the  pregnant client:</th>
                                    <th>7.2.A. Client’s initials and medical registration number</th>
                                    <th>7.2.B. Facility staff’s report of what took place with the  pregnant client:</th>
                                    <th>7.3.A. Client’s initials and medical registration number</th>
                                    <th>7.3.B. Facility staff’s report of what took place with the  pregnant client:</th>
                                    <th>7.4.A. Client’s initials and medical registration number</th>
                                    <th>7.4.B. Facility staff’s report of what took place with the  pregnant client:</th>
                                    <th>7.5.A. Client’s initials and medical registration number</th>
                                    <th>7.5.B. Facility staff’s report of what took place with the  pregnant client:</th>
                                    <th>Last updated on</th>


                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($stockEvents)): ?>
                                    <?php foreach ($stockEvents as $event): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($event['createdBy'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($event['national'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['district'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['chiefdom'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['facility'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['eventDate'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['master_trainer_name'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['is_back_check_survey'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['visited_stockroom'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_dual_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stock_bzp_penicillin_expiry'] ?? '') ?></td>

                                             <td><?= htmlspecialchars($event['lab_visited_lab'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_dual_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lab_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['visited_pharmacy'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_dual_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['dis_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['visited_counselling_testing'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_dual_test_expiry'] ?? '') ?></td>                                
                                            <td><?= htmlspecialchars($event['couns_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['couns_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['visited_injection_room'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_dual_test_expiry'] ?? '') ?></td>                                
                                            <td><?= htmlspecialchars($event['inj_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['inj_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['visited_anc_room_1'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_dual_test_expiry'] ?? '') ?></td>                                
                                            <td><?= htmlspecialchars($event['anc1_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc1_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['visited_anc_room_2'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_dual_test_expiry'] ?? '') ?></td>                                
                                            <td><?= htmlspecialchars($event['anc2_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc2_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['visited_anc_room_3'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_dual_test_expiry'] ?? '') ?></td>                                
                                            <td><?= htmlspecialchars($event['anc3_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc3_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['visited_anc_room_4'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_dual_test_expiry'] ?? '') ?></td>                                
                                            <td><?= htmlspecialchars($event['anc4_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['anc4_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['please_specify_other_room'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_hiv_syphilis_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_dual_test_expiry'] ?? '') ?></td>                                
                                            <td><?= htmlspecialchars($event['other_syphilis_rapid_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_syphilis_test_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_hiv_determine'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_hiv_determine_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_hiv_bioline'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_hiv_bioline_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_hiv_unigold'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_hiv_unigold_expiry'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_bzp_penicillin'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_bzp_penicillin_expiry'] ?? '') ?></td>

                                            <td><?= htmlspecialchars($event['out_of_stock_dual_test'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['out_of_stock_syphilis_only'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['unable_to_test_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['syphilis_stockout_duration'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['unable_to_treat_syphilis'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['penicillin_stockout_duration'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['review_record_yes_no'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['explain_why_not'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['which_record_reviewed'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['other_record_specify'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['record_indicates_stockout'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stockout_start_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stockout_end_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['stockout_not_ended'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['second_stockout'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['unexpired_penicillin_found'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['new_stock_received_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['second_stockout_start_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['second_stockout_end_date'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['second_stockout_not_ended'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['review_written_record'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client1_initials_regno'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client1_facility_report'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client2_initials_regno'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client2_facility_report'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client3_initials_regno'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client3_facility_report'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client4_initials_regno'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client4_facility_report'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client5_initials_regno'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['client5_facility_report'] ?? '') ?></td>
                                            <td><?= htmlspecialchars($event['lastUpdated'] ?? '') ?></td>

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

<!-- ===== Modal ===== -->
<div class="modal fade" id="headerModal" tabindex="-1" aria-labelledby="headerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="headerForm" onsubmit="event.preventDefault(); saveAndDownload();">
                
                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="headerModalLabel">Customize Column Headers</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <!-- Modal Body -->
                <div class="modal-body">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="headerTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="sheet1-tab" data-bs-toggle="tab" data-bs-target="#sheet1" type="button" role="tab">Table 1 Headers</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="sheet2-tab" data-bs-toggle="tab" data-bs-target="#sheet2" type="button" role="tab">Table 2 Headers</button>
                        </li>
                    </ul>

                    <div class="tab-content mt-3">
                        <div class="tab-pane fade show active" id="sheet1" role="tabpanel" aria-labelledby="sheet1-tab">
                            <div id="headerInputsSheet1" class="row g-3"></div>
                        </div>
                        <div class="tab-pane fade" id="sheet2" role="tabpanel" aria-labelledby="sheet2-tab">
                            <div id="headerInputsSheet2" class="row g-3"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-download"></i> Download Excel
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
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
  // Customize these IDs if needed
  const T1_ID = 'datatablesSimple1';
  const T2_ID = 'datatablesSimple2';

  // Your custom headers
    const customHeadersT1 = [

        "qm001_creator",
        "qm002_country",
        "qm003_district",
        "qm004_chiefdom",
        "qm005_faclty",
        "qm006_event_date",
        "qm007_mt_name",
        "qm008_survey_type",
        "qm101_anc_reg_avail",
        "qm101ai_num_syppos_anc",
        "qm101a_explain_why_not",
        "qm101b_other_anc_tool",
        "qm102_htc_reg_avail",
        "qm102ai_num_syppos_htc",
        "qm102bi_explain_why_not",
        "qm102ci_other_anc_tool",
        "qm200_syppos_record",

        "qm111ai_num_fp_apr",
        "qm111aii_num_syp_test_y_a",
        "qm111aiii_num_syp_test_n_a",
        "qm111aiv_num_syp_test_miss_a",
        "qm111av_num_syp_rslt_p_a",
        "qm111avi_num_syp_rslt_n_a",
        "qm111avii_num_syp_rslt_miss_a",
        "qm111bi_num_fp_may",
        "qm111bii_num_syp_test_y_m",
        "qm111biii_num_syp_test_n_m",
        "qm111biv_num_syp_test_miss_m",
        "qm111bv_num_syp_rslt_p_m",
        "qm111bvi_num_syp_rslt_n_m",
        "qm111bvii_num_syp_rslt_miss_m",
        "qm111ci_num_fp_jun",
        "qm111cii_num_syp_test_y_j",
        "qm111ciii_num_syp_test_n_j",
        "qm111civ_num_syp_test_miss_j",
        "qm111cv_num_syp_rslt_p_j",
        "qm111cvi_num_syp_rslt_n_j",
        "qm111cvii_num_syp_rslt_miss_j",
        "qm121ai_num_anc_1st_a",
        "qm121aii_num_anc_miss_a",
        "qm121aiii_num_syp_risk_a",
        "qm121aiv_num_bzp_trmt_a",
        "qm121av_num_syp_bzp_trtd_a",
        "qm121bi_num_anc_1st_m",
        "qm121bii_num_anc_miss_m",
        "qm121biii_num_syp_risk_m",
        "qm121biv_num_bzp_trmt_m",
        "qm121bv_num_syp_bzp_trtd_m",
        "qm121ci_num_anc_1st_j",
        "qm121cii_num_anc_miss_j",
        "qm121ciii_num_syp_risk_j",
        "qm121civ_num_bzp_trmt_j",
        "qm121cv_num_syp_bzp_trtd_j",


        "qm21ai_initials",
        "qm21aii_reg_no",
        "qm21b_htc_syp_pos",
        "qm21c_anc_syp_pos",
        "qm21d_date_test_postv",
        "qm21e_chart_trace",
        "qm21f_syp_postv_chart",
        "qm21fi_expln_discrepancy",
        "qm21g_bzp_on_chart",
        "qm21gi_no_recal_event",
        "qm21h_bzp_dosage_onchart",
        "qm21i_comments",

        "qm22ai_initials",
        "qm22aii_reg_no",
        "qm22b_htc_syp_pos",
        "qm22c_anc_syp_pos",
        "qm22d_date_test_postv",
        "qm22e_chart_trace",
        "qm22f_syp_postv_chart",
        "qm22fi_expln_discrepancy",
        "qm22g_bzp_on_chart",
        "qm22gi_no_recal_event",
        "qm22h_bzp_dosage_onchart",
        "qm22i_comments",

        "qm23ai_initials",
        "qm23aii_reg_no",
        "qm23b_htc_syp_pos",
        "qm23c_anc_syp_pos",
        "qm23d_date_test_postv",
        "qm23e_chart_trace",
        "qm23f_syp_postv_chart",
        "qm23fi_expln_discrepancy",
        "qm23g_bzp_on_chart",
        "qm23gi_no_recal_event",
        "qm23h_bzp_dosage_onchart",
        "qm23i_comments",

        "qm24ai_initials",
        "qm24aii_reg_no",
        "qm24b_htc_syp_pos",
        "qm24c_anc_syp_pos",
        "qm24d_date_test_postv",
        "qm24e_chart_trace",
        "qm24f_syp_postv_chart",
        "qm24fi_expln_discrepancy",
        "qm24g_bzp_on_chart",
        "qm24gi_no_recal_event",
        "qm24h_bzp_dosage_onchart",
        "qm24i_comments",

        "qm25ai_initials",
        "qm25aii_reg_no",
        "qm25b_htc_syp_pos",
        "qm25c_anc_syp_pos",
        "qm25d_date_test_postv",
        "qm25e_chart_trace",
        "qm25f_syp_postv_chart",
        "qm25fi_expln_discrepancy",
        "qm25g_bzp_on_chart",
        "qm25gi_no_recal_event",
        "qm25h_bzp_dosage_onchart",
        "qm25i_comments",

        "qm26ai_initials",
        "qm26aii_reg_no",
        "qm26b_htc_syp_pos",
        "qm26c_anc_syp_pos",
        "qm26d_date_test_postv",
        "qm26e_chart_trace",
        "qm26f_syp_postv_chart",
        "qm26fi_expln_discrepancy",
        "qm26g_bzp_on_chart",
        "qm26gi_no_recal_event",
        "qm26h_bzp_dosage_onchart",
        "qm26i_comments",

        "qm27ai_initials",
        "qm27aii_reg_no",
        "qm27b_htc_syp_pos",
        "qm27c_anc_syp_pos",
        "qm27d_date_test_postv",
        "qm27e_chart_trace",
        "qm27f_syp_postv_chart",
        "qm27fi_expln_discrepancy",
        "qm27g_bzp_on_chart",
        "qm27gi_no_recal_event",
        "qm27h_bzp_dosage_onchart",
        "qm27i_comments",

        "qm28ai_initials",
        "qm28aii_reg_no",
        "qm28b_htc_syp_pos",
        "qm28c_anc_syp_pos",
        "qm28d_date_test_postv",
        "qm28e_chart_trace",
        "qm28f_syp_postv_chart",
        "qm28fi_expln_discrepancy",
        "qm28g_bzp_on_chart",
        "qm28gi_no_recal_event",
        "qm28h_bzp_dosage_onchart",
        "qm28i_comments",

        "qm29ai_initials",
        "qm29aii_reg_no",
        "qm29b_htc_syp_pos",
        "qm29c_anc_syp_pos",
        "qm29d_date_test_postv",
        "qm29e_chart_trace",
        "qm29f_syp_postv_chart",
        "qm29fi_expln_discrepancy",
        "qm29g_bzp_on_chart",
        "qm29gi_no_recal_event",
        "qm29h_bzp_dosage_onchart",
        "qm29i_comments",

        "qm210ai_initials",
        "qm210aii_reg_no",
        "qm210b_htc_syp_pos",
        "qm210c_anc_syp_pos",
        "qm210d_date_test_postv",
        "qm210e_chart_trace",
        "qm210f_syp_postv_chart",
        "qm210fi_expln_discrepancy",
        "qm210g_bzp_on_chart",
        "qm210gi_no_recal_event",
        "qm210h_bzp_dosage_onchart",
        "qm210i_comments",

        "qm211ai_initials",
        "qm211aii_reg_no",
        "qm211b_htc_syp_pos",
        "qm211c_anc_syp_pos",
        "qm211d_date_test_postv",
        "qm211e_chart_trace",
        "qm211f_syp_postv_chart",
        "qm211fi_expln_discrepancy",
        "qm211g_bzp_on_chart",
        "qm211gi_no_recal_event",
        "qm211h_bzp_dosage_onchart",
        "qm211i_comments",

        "qm212ai_initials",
        "qm212aii_reg_no",
        "qm212b_htc_syp_pos",
        "qm212c_anc_syp_pos",
        "qm212d_date_test_postv",
        "qm212e_chart_trace",
        "qm212f_syp_postv_chart",
        "qm212fi_expln_discrepancy",
        "qm212g_bzp_on_chart",
        "qm212gi_no_recal_event",
        "qm212h_bzp_dosage_onchart",
        "qm212i_comments",

        "qm213ai_initials",
        "qm213aii_reg_no",
        "qm213b_htc_syp_pos",
        "qm213c_anc_syp_pos",
        "qm213d_date_test_postv",
        "qm213e_chart_trace",
        "qm213f_syp_postv_chart",
        "qm213fi_expln_discrepancy",
        "qm213g_bzp_on_chart",
        "qm213gi_no_recal_event",
        "qm213h_bzp_dosage_onchart",
        "qm213i_comments",

        "qm214ai_initials",
        "qm214aii_reg_no",
        "qm214b_htc_syp_pos",
        "qm214c_anc_syp_pos",
        "qm214d_date_test_postv",
        "qm214e_chart_trace",
        "qm214f_syp_postv_chart",
        "qm214fi_expln_discrepancy",
        "qm214g_bzp_on_chart",
        "qm214gi_no_recal_event",
        "qm214h_bzp_dosage_onchart",
        "qm214i_comments",

        "qm215ai_initials",
        "qm215aii_reg_no",
        "qm215b_htc_syp_pos",
        "qm215c_anc_syp_pos",
        "qm215d_date_test_postv",
        "qm215e_chart_trace",
        "qm215f_syp_postv_chart",
        "qm215fi_expln_discrepancy",
        "qm215g_bzp_on_chart",
        "qm215gi_no_recal_event",
        "qm215h_bzp_dosage_onchart",
        "qm215i_comments",

        "qm216ai_initials",
        "qm216aii_reg_no",
        "qm216b_htc_syp_pos",
        "qm216c_anc_syp_pos",
        "qm216d_date_test_postv",
        "qm216e_chart_trace",
        "qm216f_syp_postv_chart",
        "qm216fi_expln_discrepancy",
        "qm216g_bzp_on_chart",
        "qm216gi_no_recal_event",
        "qm216h_bzp_dosage_onchart",
        "qm216i_comments",

        "qm217ai_initials",
        "qm217aii_reg_no",
        "qm217b_htc_syp_pos",
        "qm217c_anc_syp_pos",
        "qm217d_date_test_postv",
        "qm217e_chart_trace",
        "qm217f_syp_postv_chart",
        "qm217fi_expln_discrepancy",
        "qm217g_bzp_on_chart",
        "qm217gi_no_recal_event",
        "qm217h_bzp_dosage_onchart",
        "qm217i_comments",

        "qm218ai_initials",
        "qm218aii_reg_no",
        "qm218b_htc_syp_pos",
        "qm218c_anc_syp_pos",
        "qm218d_date_test_postv",
        "qm218e_chart_trace",
        "qm218f_syp_postv_chart",
        "qm218fi_expln_discrepancy",
        "qm218g_bzp_on_chart",
        "qm218gi_no_recal_event",
        "qm218h_bzp_dosage_onchart",
        "qm218i_comments",

        "qm219ai_initials",
        "qm219aii_reg_no",
        "qm219b_htc_syp_pos",
        "qm219c_anc_syp_pos",
        "qm219d_date_test_postv",
        "qm219e_chart_trace",
        "qm219f_syp_postv_chart",
        "qm219fi_expln_discrepancy",
        "qm219g_bzp_on_chart",
        "qm219gi_no_recal_event",
        "qm219h_bzp_dosage_onchart",
        "qm219i_comments",

        "qm220ai_initials",
        "qm220aii_reg_no",
        "qm220b_htc_syp_pos",
        "qm220c_anc_syp_pos",
        "qm220d_date_test_postv",
        "qm220e_chart_trace",
        "qm220f_syp_postv_chart",
        "qm220fi_expln_discrepancy",
        "qm220g_bzp_on_chart",
        "qm220gi_no_recal_event",
        "qm220h_bzp_dosage_onchart",
        "qm220i_comments",

        "qm221ai_initials",
        "qm221aii_reg_no",
        "qm221b_htc_syp_pos",
        "qm221c_anc_syp_pos",
        "qm221d_date_test_postv",
        "qm221e_chart_trace",
        "qm221f_syp_postv_chart",
        "qm221fi_expln_discrepancy",
        "qm221g_bzp_on_chart",
        "qm221gi_no_recal_event",
        "qm221h_bzp_dosage_onchart",
        "qm221i_comments",

        "qm222ai_initials",
        "qm222aii_reg_no",
        "qm222b_htc_syp_pos",
        "qm222c_anc_syp_pos",
        "qm222d_date_test_postv",
        "qm222e_chart_trace",
        "qm222f_syp_postv_chart",
        "qm222fi_expln_discrepancy",
        "qm222g_bzp_on_chart",
        "qm222gi_no_recal_event",
        "qm222h_bzp_dosage_onchart",
        "qm222i_comments",
        
        "qm223ai_initials",
        "qm223aii_reg_no",
        "qm223b_htc_syp_pos",
        "qm223c_anc_syp_pos",
        "qm223d_date_test_postv",
        "qm223e_chart_trace",
        "qm223f_syp_postv_chart",
        "qm223fi_expln_discrepancy",
        "qm223g_bzp_on_chart",
        "qm223gi_no_recal_event",
        "qm223h_bzp_dosage_onchart",
        "qm223i_comments",
        
        "qm224ai_initials",
        "qm224aii_reg_no",
        "qm224b_htc_syp_pos",
        "qm224c_anc_syp_pos",
        "qm224d_date_test_postv",
        "qm224e_chart_trace",
        "qm224f_syp_postv_chart",
        "qm224fi_expln_discrepancy",
        "qm224g_bzp_on_chart",
        "qm224gi_no_recal_event",
        "qm224h_bzp_dosage_onchart",
        "qm224i_comments",
        
        "qm225ai_initials",
        "qm225aii_reg_no",
        "qm225b_htc_syp_pos",
        "qm225c_anc_syp_pos",
        "qm225d_date_test_postv",
        "qm225e_chart_trace",
        "qm225f_syp_postv_chart",
        "qm225fi_expln_discrepancy",
        "qm225g_bzp_on_chart",
        "qm225gi_no_recal_event",
        "qm225h_bzp_dosage_onchart",
        "qm225i_comments",
        
        "qm226ai_initials",
        "qm226aii_reg_no",
        "qm226b_htc_syp_pos",
        "qm226c_anc_syp_pos",
        "qm226d_date_test_postv",
        "qm226e_chart_trace",
        "qm226f_syp_postv_chart",
        "qm226fi_expln_discrepancy",
        "qm226g_bzp_on_chart",
        "qm226gi_no_recal_event",
        "qm226h_bzp_dosage_onchart",
        "qm226i_comments",
        
        "qm227ai_initials",
        "qm227aii_reg_no",
        "qm227b_htc_syp_pos",
        "qm227c_anc_syp_pos",
        "qm227d_date_test_postv",
        "qm227e_chart_trace",
        "qm227f_syp_postv_chart",
        "qm227fi_expln_discrepancy",
        "qm227g_bzp_on_chart",
        "qm227gi_no_recal_event",
        "qm227h_bzp_dosage_onchart",
        "qm227i_comments",
        
        "qm228ai_initials",
        "qm228aii_reg_no",
        "qm228b_htc_syp_pos",
        "qm228c_anc_syp_pos",
        "qm228d_date_test_postv",
        "qm228e_chart_trace",
        "qm228f_syp_postv_chart",
        "qm228fi_expln_discrepancy",
        "qm228g_bzp_on_chart",
        "qm228gi_no_recal_event",
        "qm228h_bzp_dosage_onchart",
        "qm228i_comments",
        
        "qm229ai_initials",
        "qm229aii_reg_no",
        "qm229b_htc_syp_pos",
        "qm229c_anc_syp_pos",
        "qm229d_date_test_postv",
        "qm229e_chart_trace",
        "qm229f_syp_postv_chart",
        "qm229fi_expln_discrepancy",
        "qm229g_bzp_on_chart",
        "qm229gi_no_recal_event",
        "qm229h_bzp_dosage_onchart",
        "qm229i_comments",
        
        "qm230ai_initials",
        "qm230aii_reg_no",
        "qm230b_htc_syp_pos",
        "qm230c_anc_syp_pos",
        "qm230d_date_test_postv",
        "qm230e_chart_trace",
        "qm230f_syp_postv_chart",
        "qm230fi_expln_discrepancy",
        "qm230g_bzp_on_chart",
        "qm230gi_no_recal_event",
        "qm230h_bzp_dosage_onchart",
        "qm230i_comments",
                
        "qm231ai_initials",
        "qm231aii_reg_no",
        "qm231b_htc_syp_pos",
        "qm231c_anc_syp_pos",
        "qm231d_date_test_postv",
        "qm231e_chart_trace",
        "qm231f_syp_postv_chart",
        "qm231fi_expln_discrepancy",
        "qm231g_bzp_on_chart",
        "qm231gi_no_recal_event",
        "qm231h_bzp_dosage_onchart",
        "qm231i_comments",
                
        "qm232ai_initials",
        "qm232aii_reg_no",
        "qm232b_htc_syp_pos",
        "qm232c_anc_syp_pos",
        "qm232d_date_test_postv",
        "qm232e_chart_trace",
        "qm232f_syp_postv_chart",
        "qm232fi_expln_discrepancy",
        "qm232g_bzp_on_chart",
        "qm232gi_no_recal_event",
        "qm232h_bzp_dosage_onchart",
        "qm232i_comments",
                
        "qm233ai_initials",
        "qm233aii_reg_no",
        "qm233b_htc_syp_pos",
        "qm233c_anc_syp_pos",
        "qm233d_date_test_postv",
        "qm233e_chart_trace",
        "qm233f_syp_postv_chart",
        "qm233fi_expln_discrepancy",
        "qm233g_bzp_on_chart",
        "qm233gi_no_recal_event",
        "qm233h_bzp_dosage_onchart",
        "qm233i_comments",
                
        "qm234ai_initials",
        "qm234aii_reg_no",
        "qm234b_htc_syp_pos",
        "qm234c_anc_syp_pos",
        "qm234d_date_test_postv",
        "qm234e_chart_trace",
        "qm234f_syp_postv_chart",
        "qm234fi_expln_discrepancy",
        "qm234g_bzp_on_chart",
        "qm234gi_no_recal_event",
        "qm234h_bzp_dosage_onchart",
        "qm234i_comments",
              
        "qm235ai_initials",
        "qm235aii_reg_no",
        "qm235b_htc_syp_pos",
        "qm235c_anc_syp_pos",
        "qm235d_date_test_postv",
        "qm235e_chart_trace",
        "qm235f_syp_postv_chart",
        "qm235fi_expln_discrepancy",
        "qm235g_bzp_on_chart",
        "qm235gi_no_recal_event",
        "qm235h_bzp_dosage_onchart",
        "qm235i_comments",
                
        "qm236ai_initials",
        "qm236aii_reg_no",
        "qm236b_htc_syp_pos",
        "qm236c_anc_syp_pos",
        "qm236d_date_test_postv",
        "qm236e_chart_trace",
        "qm236f_syp_postv_chart",
        "qm236fi_expln_discrepancy",
        "qm236g_bzp_on_chart",
        "qm236gi_no_recal_event",
        "qm236h_bzp_dosage_onchart",
        "qm23i_comments",
                
        "qm237ai_initials",
        "qm237aii_reg_no",
        "qm237b_htc_syp_pos",
        "qm237c_anc_syp_pos",
        "qm237d_date_test_postv",
        "qm237e_chart_trace",
        "qm237f_syp_postv_chart",
        "qm237fi_expln_discrepancy",
        "qm237g_bzp_on_chart",
        "qm237gi_no_recal_event",
        "qm237h_bzp_dosage_onchart",
        "qm237i_comments",
                
        "qm238ai_initials",
        "qm238aii_reg_no",
        "qm238b_htc_syp_pos",
        "qm238c_anc_syp_pos",
        "qm238d_date_test_postv",
        "qm238e_chart_trace",
        "qm238f_syp_postv_chart",
        "qm238fi_expln_discrepancy",
        "qm238g_bzp_on_chart",
        "qm238gi_no_recal_event",
        "qm238h_bzp_dosage_onchart",
        "qm238i_comments",
                
        "qm239ai_initials",
        "qm239aii_reg_no",
        "qm239b_htc_syp_pos",
        "qm239c_anc_syp_pos",
        "qm239d_date_test_postv",
        "qm239e_chart_trace",
        "qm239f_syp_postv_chart",
        "qm239fi_expln_discrepancy",
        "qm239g_bzp_on_chart",
        "qm239gi_no_recal_event",
        "qm239h_bzp_dosage_onchart",
        "qm239i_comments",
                
        "qm240ai_initials",
        "qm240aii_reg_no",
        "qm240b_htc_syp_pos",
        "qm240c_anc_syp_pos",
        "qm240d_date_test_postv",
        "qm240e_chart_trace",
        "qm240f_syp_postv_chart",
        "qm240fi_expln_discrepancy",
        "qm240g_bzp_on_chart",
        "qm240gi_no_recal_event",
        "qm240h_bzp_dosage_onchart",
        "qm240i_comments",


    ];
    const customHeadersT2 = [
        "qm001_creator",
        "qm002_country",
        "qm003_district",
        "qm004_chiefdom",
        "qm005_faclty",
        "qm006_event_date",
        "qm007_mt_name",
        "qm008_survey_type",

        "qm310_stkroom_visit",
        "qm310_no_why",
        "qm310a_dual_test_avail",
        "qm310a_exp_date",
        "qm310b_rapid_test_avail",
        "qm310b_exp_date",
        "qm310c_hivdet_avail",
        "qm310c_exp_date",
        "qm310d_bioline_avail",
        "qm310d_exp_date",
        "qm310e_unigold_avail",
        "qm310e_exp_date",
        "qm310f_bzp_avail",
        "qm310f_exp_date",

        "qm320_lab_visit",
        "qm320_no_why",
        "qm320a_dual_test_avail",
        "qm320a_exp_date",
        "qm320b_rapid_test_avail",
        "qm320b_exp_date",
        "qm320c_hivdet_avail",
        "qm320c_exp_date",
        "qm320d_bioline_avail",
        "qm320d_exp_date",
        "qm320e_unigold_avail",
        "qm320e_exp_date",
        "qm320f_bzp_avail",
        "qm320f_exp_date",

        "qm330_pharmacy_visit",
        "qm330_no_why",
        "qm330a_dual_test_avail",
        "qm330a_exp_date",
        "qm330b_rapid_test_avail",
        "qm330b_exp_date",
        "qm330c_hivdet_avail",
        "qm330c_exp_date",
        "qm330d_bioline_avail",
        "qm330d_exp_date",
        "qm330e_unigold_avail",
        "qm330e_exp_date",
        "qm330f_bzp_avail",
        "qm330f_exp_date",

        "qm340_counsel_visit",
        "qm340_no_why",
        "qm340a_dual_test_avail",
        "qm340a_exp_date",
        "qm340b_rapid_test_avail",
        "qm340b_exp_date",
        "qm340c_hivdet_avail",
        "qm340c_exp_date",
        "qm340d_bioline_avail",
        "qm340d_exp_date",
        "qm340e_unigold_avail",
        "qm340e_exp_date",
        "qm340f_bzp_avail",
        "qm340f_exp_date",

        "qm350_inj_room_visit",
        "qm350_no_why",
        "qm350a_dual_test_avail",
        "qm350a_exp_date",
        "qm350b_rapid_test_avail",
        "qm350b_exp_date",
        "qm350c_hivdet_avail",
        "qm350c_exp_date",
        "qm350d_bioline_avail",
        "qm350d_exp_date",
        "qm350e_unigold_avail",
        "qm350e_exp_date",
        "qm350f_bzp_avail",
        "qm350f_exp_date",

        "qm360_anc1_visit",
        "qm360_no_why",
        "qm360a_dual_test_avail",
        "qm360a_exp_date",
        "qm360b_rapid_test_avail",
        "qm360b_exp_date",
        "qm360c_hivdet_avail",
        "qm360c_exp_date",
        "qm360d_bioline_avail",
        "qm360d_exp_date",
        "qm360e_unigold_avail",
        "qm360e_exp_date",
        "qm360f_bzp_avail",
        "qm360f_exp_date",

        "qm370_anc2_visit",
        "qm370_no_why",
        "qm370a_dual_test_avail",
        "qm370a_exp_date",
        "qm370b_rapid_test_avail",
        "qm370b_exp_date",
        "qm370c_hivdet_avail",
        "qm370c_exp_date",
        "qm370d_bioline_avail",
        "qm370d_exp_date",
        "qm370e_unigold_avail",
        "qm370e_exp_date",
        "qm370f_bzp_avail",
        "qm370f_exp_date",

        "qm380_anc2_visit",
        "qm380_no_why",
        "qm380a_dual_test_avail",
        "qm380a_exp_date",
        "qm380b_rapid_test_avail",
        "qm380b_exp_date",
        "qm380c_hivdet_avail",
        "qm380c_exp_date",
        "qm380d_bioline_avail",
        "qm380d_exp_date",
        "qm380e_unigold_avail",
        "qm380e_exp_date",
        "qm380f_bzp_avail",
        "qm380f_exp_date",

        "qm390_anc2_visit",
        "qm390_no_why",
        "qm390a_dual_test_avail",
        "qm390a_exp_date",
        "qm390b_rapid_test_avail",
        "qm390b_exp_date",
        "qm390c_hivdet_avail",
        "qm390c_exp_date",
        "qm390d_bioline_avail",
        "qm390d_exp_date",
        "qm390e_unigold_avail",
        "qm390e_exp_date",
        "qm390f_bzp_avail",
        "qm390f_exp_date",

        "qm3100_other_room_visit",
        "qm3100_specify_other",
        "qm3100a_dual_test_avail",
        "qm3100a_exp_date",
        "qm3100b_rapid_test_avail",
        "qm3100b_exp_date",
        "qm3100c_hivdet_avail",
        "qm3100c_exp_date",
        "qm3100d_bioline_avail",
        "qm3100d_exp_date",
        "qm3100e_unigold_avail",
        "qm3100e_exp_date",
        "qm3100f_bzp_avail",
        "qm3100f_exp_date",

        "qm401_dual_test_stkout",
        "qm402_rapid_test_stkout",
        "qm403_no_test_rapid_stkout",
        "qm403_testkit_stkout_time",
        "qm501_no_treat_bzp_stkout",
        "qm501_bzp_stkout_time",
        "qm502_bzp_record_revw",
        "qm502a_why_not",
        "qm502b_specify_record_revw",
        "qm502b_other",
        "qm503_bzp_stkout_record",
        "qm503a_stkout_startdate",
        "qm503b_stkout_enddate",
        "qm503c_stkout_ongoing",
        "qm503i_bzp_2nd_stkout",
        "qm503i_bzp_avail",
        "qm503ii_new_bzp_stk_clarify",
        "qm503d_stkout_startdate",
        "qm503e_stkout_enddate",
        "qm503f_stkout_ongoing",
        "qm600_bzp_record_revw",
        "qm701a_initials",
        "qm701b_report_event",
        "qm701a_initials",
        "qm701b_report_event",
        "qm701a_initials",
        "qm701b_report_event",
        "qm701a_initials",
        "qm701b_report_event",
        "qm701a_initials",
        "qm701b_report_event",

        "qm009_last_updated",

    ];

  // Hold a snapshot of *all* data before pagination manipulates the DOM
  let rawDataT1 = [];
  let rawDataT2 = [];

  window.addEventListener('DOMContentLoaded', () => {
    const table1El = document.getElementById(T1_ID);
    const table2El = document.getElementById(T2_ID);

    if (!table1El || !table2El) return;

    // Extract table rows into arrays
    rawDataT1 = Array.from(table1El.querySelectorAll('tbody tr')).map(row =>
        Array.from(row.querySelectorAll('td')).map(td => td.textContent.trim())
    );
    rawDataT2 = Array.from(table2El.querySelectorAll('tbody tr')).map(row =>
        Array.from(row.querySelectorAll('td')).map(td => td.textContent.trim())
    );

    // Optional: Initialize DataTables if needed
    if (window.simpleDatatables) {
      new simpleDatatables.DataTable(table1El, { searchable: true, fixedHeight: true, perPage: 10 });
      new simpleDatatables.DataTable(table2El, { searchable: true, fixedHeight: true, perPage: 10 });
    }
  });

  function openHeaderModal() {
    const sheet1Container = document.getElementById('headerInputsSheet1');
    const sheet2Container = document.getElementById('headerInputsSheet2');

    sheet1Container.innerHTML = '';
    customHeadersT1.forEach((header, i) => {
      sheet1Container.innerHTML += `
        <div class="col-md-4 mb-2">
          <label class="form-label">${header}</label>
          <input type="text" class="form-control" value="${header}" data-index="${i}">
        </div>`;
    });

    sheet2Container.innerHTML = '';
    customHeadersT2.forEach((header, i) => {
      sheet2Container.innerHTML += `
        <div class="col-md-4 mb-2">
          <label class="form-label">${header}</label>
          <input type="text" class="form-control" value="${header}" data-index="${i}">
        </div>`;
    });

    const modalEl = document.getElementById('headerModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
  }

  function saveAndDownload() {
    // Read updated headers
    const sheet1Headers = Array.from(document.querySelectorAll('#headerInputsSheet1 input')).map(input => input.value.trim() || '');
    const sheet2Headers = Array.from(document.querySelectorAll('#headerInputsSheet2 input')).map(input => input.value.trim() || '');

    // Build workbook
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet([sheet1Headers, ...rawDataT1]), "Sheet 1");
    XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet([sheet2Headers, ...rawDataT2]), "Sheet 2");

    XLSX.writeFile(wb, "Quarterly_Monitoring_Tool.xlsx");

    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('headerModal')).hide();
  }
</script>
