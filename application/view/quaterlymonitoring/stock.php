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
            <li class="breadcrumb-item active">SFS-Stock Data</li>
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
                                            <td><?= !empty($event["lastUpdated"]) ? date('Y-m-d', strtotime($event["lastUpdated"])) : "" ?></td>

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
            const labelText = th.textContent?.trim() || '';
            const fieldValue = typeof customHeaders[index] !== "undefined" ? customHeaders[index] : labelText;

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

    function saveAndDownload() {
        const inputs = document.querySelectorAll('#headerInputs input');
        const newHeaders = Array.from(inputs).map(input => input.value.trim());

        // Get rows from tbody
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const data = rows.map(row =>
            Array.from(row.querySelectorAll('td')).map(td => td.textContent.trim())
        );

        // Prepend headers
        data.unshift(newHeaders);

        // Convert to worksheet and save
        const ws = XLSX.utils.aoa_to_sheet(data);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Event Data");
        XLSX.writeFile(wb, "MMS_PW_Adherence.xlsx");

        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('headerModal'));
        modal.hide();
    }
</script>
