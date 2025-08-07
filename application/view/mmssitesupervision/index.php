<!-- CSS Files -->
<link rel="stylesheet" href="<?php echo URL; ?>css/tables.css">
<link rel="stylesheet" href="<?php echo URL; ?>css/style.css">
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<!-- <pre><?php print_r($events); ?></pre> -->

<main>
    <div class="container-fluid px-4">
        <h4>MMS PILOT SITE SUPERVISION</h4>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?php echo URL; ?>home">Home</a></li>
            <li class="breadcrumb-item active">MMS Data</li>
        </ol>

        <div class="d-flex justify-content-end mb-3 gap-2">
            <button class="add-btn" style="background-color: #05545a; border-color: #05545a;" onclick="openHeaderModal()">Customize Headers & Download</button>
        </div>


<div class="card mb-4">
  <div class="card-header">
    <i class="fas fa-table me-1"></i> MMS Pilot Site Supervision Data
  </div>
  <div class="card-body table-responsive">
    <?php if (!empty($events)): ?>
      <table id="datatablesSimple" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Date of data entry</th>
                <th>Organisation unit name</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>0.1 Are there 2 ANC nurse/midwives/CHEWS available for section 1</th>
                <th>Reporting period</th>
                <th>1.1 How many ANC staff  have received MMS training in the last year</th>
                <th>1.2 What are the benefits of MMS? (Respondent 1)</th>
                <th>What are the benefits of MMS (Elaborate) Respondent 1</th>
                <th>1.3 What are the potential side effects of MMS? (Respondent 1)</th>
                <th>What are the potential side effects of MMS (Comment) Respondent 1</th>
                <th>1.4 How often should MMS be taken and how many doses should be given at the first visit? (Respondent 1)</th>
                <th>How often should MMS be taken and how many doses should be given at the first visit (comment) Respondent 1</th>
                <th>1.5 At what visits should pregnant women be tested for anemia (Respondent 1)</th>
                <th>1.5 At what visits should pregnant women be tested for anemia (Elaborate) R1</th>
                <th>1.6 What is the treatment protocol for mild and moderate anemia at this facility (Respondent 1)</th>
                <th>1.7 What is the treatment protocol for severe anemia at this facility (Respondent 1)</th>
                <th>1.2 What are the benefits of MMS? (Respondent 2)</th>
                <th>What are the benefits of MMS (Elaborate) Respondent 2</th>
                <th>1.3 What are the potential side effects of MMS? (Respondent 2)</th>
                <th>What are the potential side effects of MMS (Comment) Respondent 2</th>
                <th>1.4 How often should MMS be taken and how many doses should be given at the first visit? (Respondent 2)</th>
                <th>How often should MMS be taken and how many doses should be given at the first visit (comment) Respondent 2</th>
                <th>1.5 At what visits should pregnant women be tested for anemia (Respondent 2)</th>
                <th>1.5 At what visits should pregnant women be tested for anemia (Elaborate) R2</th>
                <th>1.6 What is the treatment protocol for mild and moderate anemia at this facility (Respondent 2)</th>
                <th>1.7 What is the treatment protocol for severe anemia at this facility (Respondent 2)</th>

                <th>2.1.a % of new ANC visitors captured in the IFA/MMS register</th>
                <th>2.1.b Number of new ANC attendees in the last calendar month: IFAS/MMS register, col 11a</th>
                <th>2.1.c Number of new ANC attendees in the last calendar month: ANC register, col 12a and col 13 < 27 weeks</th>
                <th>2.2.a % of new ANC visitors  tested for anemia</th>
                <th>2.2.b Number of new ANC visitors who were tested for anemia: IFAS/MMS  register, col 14a has recorded Hb concentration in g/dL or Packed Cell Volume (PCV)  in % and anemia status</th>
                <th>2.2.c Number of new ANC attendees in the last calendar month: IFAS/MMS  register, col 11a</th>
                <th>2.3.a % new ANC attendees who have received any (≤180 tablets) MMS</th>
                <th>2.3.b Number of new ANC attendees who have received any MMS in last calendar month: IFAS/MMS register, col 14c has “MMS” recorded under Formulation and Qty > 0</th>
                <th>2.4.a % new ANC attendees who have received full course (=180 tablets) of MMS</th>
                <th>2.4.b Number of  new visit ANC attendees who have received 180 tablets of MMS in last calendar month: IFAS/MMS register, col 14c has “MMS” recorded under Formulation, Qty = 180</th>
                <th>2.5.c Number of new ANC attendees in the last calendar month with mild or moderate anemia: IFA/MMS registers col 14a = mild or moderate</th>
                <th>2.6.a % new ANC attendees found with mild or moderate anemia who have received MMS AND iron or IFA tablets </th>
                <th>2.6.b Number of new ANC attendees found with mild or moderate anemia  who have received MMS AND iron OR IFA tablets  in last calendar month</th>
                <th>2.7.a % “repeat” ANC attendees who had MMS consumption verified by bottle weight</th>
                <th>2.7.b Number of repeat ANC visits (15a, 17a, 20a, 22a, 24a, 26a, 28a)  where consumption verification method (16c, 18c, 21c, 23c, 25c, 27c, 29c) is recorded as “BW” in last four completely filled IFA/MMS  register page</th>
                <th>2.7.c Number of repeat ANC visits (15a, 17a, 20a, 22a, 24a, 26a, 28a) in the  last four completely filled IFA/MMS  register page</th>
                
                <th>PW 1 Number of MMS consumed since last visit</th>
                <th>PW 1 Date of most recent visit</th>
                <th>PW 1 Date of second most recent visit</th>
                <th>PW 1 Number of days since last visit</th>

                <th>PW 2 Number of MMS consumed since last visit</th>
                <th>PW 2 Date of most recent visit</th>
                <th>PW 2 Date of second most recent visit</th>
                <th>PW 2 Number of days since last visit</th>

                <th>PW 3 Number of MMS consumed since last visit</th>
                <th>PW 3 Date of most recent visit</th>
                <th>PW 3 Date of second most recent visit</th>
                <th>PW 3 Number of days since last visit</th>

                <th>PW 4 Number of MMS consumed since last visit</th>
                <th>PW 4 Date of most recent visit</th>
                <th>PW 4 Date of second most recent visit</th>
                <th>PW 4 Number of days since last visit</th>

                <th>PW 5 Number of MMS consumed since last visit</th>
                <th>PW 5 Date of most recent visit</th>
                <th>PW 5 Date of second most recent visit</th>
                <th>PW 5 Number of days since last visit</th>

                <th>PW 6 Number of MMS consumed since last visit</th>
                <th>PW 6 Date of most recent visit</th>
                <th>PW 6 Date of second most recent visit</th>
                <th>PW 6 Number of days since last visit</th>

                <th>PW 7 Number of MMS consumed since last visit</th>
                <th>PW 7 Date of most recent visit</th>
                <th>PW 7 Date of second most recent visit</th>
                <th>PW 7 Number of days since last visit</th>

                <th>PW 8 Number of MMS consumed since last visit</th>
                <th>PW 8 Date of most recent visit</th>
                <th>PW 8 Date of second most recent visit</th>
                <th>PW 8 Number of days since last visit</th>

                <th>PW 9 Number of MMS consumed since last visit</th>
                <th>PW 9 Date of most recent visit</th>
                <th>PW 9 Date of second most recent visit</th>
                <th>PW 9 Number of days since last visit</th>

                <th>PW 10 Number of MMS consumed since last visit</th>
                <th>PW 10 Date of most recent visit</th>
                <th>PW 10 Date of second most recent visit</th>
                <th>PW 10 Number of days since last visit</th>
                <th>Total MMS consumed since last visit </th>

                <th>3.1 Is the facility using the new IFAS/MMS register to track MMS distribution and consumption?</th>
                <th>3.2 Are facility staff capturing MMS distribution and consumption data?</th>
                <th>3.3 Did you observe any data recording errors?</th>
                <th>3.3 Did you observe any data recording errors (Elaborate)</th>
                <th>3.4.a Pregnant women forgot to bring back their pill bottles</th>
                <th>3.4.b Bottle weighing is too time consuming</th>
                <th>3.4 c. Other Specify</th>
                <th>3.4.c.i. Other Specify</th>
                <th>3.4.d Does not know</th>

                <th>4.1.a Low or no MMS supply availability</th>
                <th>4.1.b Facility staff did not know this recommendation</th>
                <th>4.1.c Refusals by pregnant women</th>
                <th>4.1.d IFA distribution is not a priority for staff</th>
                <th>4.1.e Others Specify</th>
                <th>4.1.e.i Others Specify</th>
                <th>4.2.a Low or no MMS supply availability</th>
                <th>4.2.b Facility staff did not know this recommendation</th>
                <th>4.2.c Refusals by pregnant women</th>
                <th>4.2.d MMS distribution is not a priority for staff</th>
                <th>4.2.e Other, specify</th>
                <th>4.2.e.i Other, specify</th>

                <th>5.1.a Facility using correct Hb g/DL thresholds</th>
                <th>5.1.b Facility using correct PCV/hematocrit thresholds</th>
                <th>5.1.c Incorrect thresholds</th>
                <th>5.2.a Facility staff have not been testing for anemia at first contact visit</th>
                <th>5.2.b Facility does not have equipment capabilities to test for anemia on-site</th>
                <th>5.2.c Facility staff are conducting symptom screening for anemia and only recommending testing for symptomatic pregnant women</th>
                <th>5.2.d Testing is occurring but staff are not recording test results in ANC register</th>
                <th>5.2.e Other, specify</th>
                <th>5.2.e.i Other, specify</th>
                <th>5.4.a Low or no MMS supply availability</th>
                <th>5.4.b Low or no iron or IFA supply availability</th>
                <th>5.4.c Facility staff did not know this recommendation</th>
                <th>5.4.f Other, specify</th>
                <th>5.4.f.i Other, specify</th>

                <th>6.1 Does the facility have the MMS flip chart in use for MMS counseling?</th>
                <th>6.2 Is the facility providing 1:1 counseling on MMS to pregnant women at their first visit? </th>
                <th>6.3 Is the facility including dedicated information on MMS during routine group counseling for pregnant women?</th>
                <th>6.4.a MMS benefits</th>
                <th>6.4.b MMS potential side effects</th>
                <th>6.4.c MMS dosing schedule </th>
                <th>6.4.d Importance of MMS adherence</th>
                <th>6.4.e None of the topics are covered</th>

                <th>7.1 Does the facility have a BIN card for MMS stock?</th>
                <th>7.2 Does the facility have MMS in stock?  </th>
                <th>7.3.b Expiration date</th>
                <th>7.3.a How many bottles of MMS are in stock? </th>
                <th>7.4.a Does the facility have at least one month’s supply of MMS in stock?</th>
                <th>7.4.b If no, describe why: </th>
                <th>7.5.c No</th>
                <th>7.5.a Yes for iron tablets</th>
                <th>7.6 Does the facility have iron or IFA in stock</th>
                <th>7.7 Does the facility have at least one month’s supply of iron or IFA tablets in stock</th>
                <th>7.7.a If no, describe why</th>
                <th>7.8.a How many times did a MMS stockout occur at the facility in the last thee calendar month? </th>
                <th>7.8.b If stockouts have occurred, describe the cause</th>
                <th>7.9.a How many times did iron or IFA tablet stockouts occur at the facility in the last three calendar months?</th>
                <th>7.9.b If stockouts have occurred, describe the cause</th>

                <th>Section 1 respondent 1 Overall Score:</th>
                <th>Section 1 respondent 2 Overall Score:</th>
                <th>Section 1 Overall Score:</th>
                <th>Section 2 Overall Score:</th>
                <th>Section 3 Overall Score:</th>
                <th>Section 4 Overall Score:</th>
                <th>Section 5 Overall Score:</th>
                <th>Section 6 Overall Score:</th>
                <th>Section 7 Overall Score:</th>
                <th>8.1 Are there other concerns, challenges or successes related to your facility’s experience with MMS that we have not already discussed? </th>
                <th>Clear image of Action Plan</th>

                <th>9.1 Health care worker knowledge</th>
                <th>9.1.a Score</th>
                <th>9.1.b Description of Problem/Challenge(s)</th>
                <th>9.1.c Proposed Solution/Intervention</th>
                <th>9.1.d Responsible</th>
                <th>9.1.e Issue Resolved? (fill on subsequent visit)</th>
                <th>9.2 Data Checks</th>
                <th>9.2.a Score</th>
                <th>9.2.b Description of Problem/Challenge(s)</th>
                <th>9.2.c Proposed Solution/Intervention</th>
                <th>9.2.d Responsible</th>
                <th>9.2.e Issue Resolved? (fill on subsequent visit)</th>
                <th>9.3 Recording and reporting</th>
                <th>9.3.a Score</th>
                <th>9.3.b Description of Problem/Challenge(s)</th>
                <th>9.3.c Proposed Solution/Intervention</th>
                <th>9.3.d Responsible</th>
                <th>9.3.e Issue Resolved? (fill on subsequent visit)</th>
                <th>9.4 Distribution practices</th>
                <th>9.4.a Score</th>
                <th>9.4.b Description of Problem/Challenge(s)</th>
                <th>9.4.c Proposed Solution/Intervention</th>
                <th>9.4.d Responsible</th>
                <th>9.4.e Issue Resolved? (fill on subsequent visit)</th>
                <th>9.5 Anemia testing and management</th>
                <th>9.5.a Score</th>
                <th>9.5.b Description of Problem/Challenge(s)</th>
                <th>9.5.c Proposed Solution/Intervention</th>
                <th>9.5.d Responsible</th>
                <th>9.5.e Issue Resolved? (fill on subsequent visit)</th>
                <th>9.6 Counseling</th>
                <th>9.6.a Score</th>
                <th>9.6.b Description of Problem/Challenge(s)</th>
                <th>9.6.c Proposed Solution/Intervention</th>
                <th>9.6.d Responsible</th>
                <th>9.6.e Issue Resolved? (fill on subsequent visit)</th>
                <th>9.7 Stock management</th>
                <th>9.7.a Score</th>
                <th>9.7.b Description of Problem/Challenge(s)</th>
                <th>9.7.c Proposed Solution/Intervention</th>
                <th>9.7.d Responsible</th>
                <th>9.7.e Issue Resolved? (fill on subsequent visit)</th>
                <th>9.8 Other</th>
                <th>9.8.a Score</th>
                <th>9.8.b Description of Problem/Challenge(s)</th>
                <th>9.8.c Proposed Solution/Intervention</th>
                <th>9.8.d Responsible</th>
                <th>9.8.e Issue Resolved? (fill on subsequent visit)</th>
                <th>9.9 Adherence by pregnant women</th>
                <th>9.9.a Score</th>
                <th>9.9.b Description of Problem/Challenge(s)</th>
                <th>9.9.c Proposed Solution/Intervention</th>
                <th>9.9.d Responsible</th>
                <th>9.9.e Issue Resolved? (fill on subsequent visit)</th>
                <th>Last updated on</th>
        
            </tr>
        </thead>
        <tbody>
        <?php foreach ($events as $event): ?>
            <tr>
                            <td><?= htmlspecialchars($event['eventDate'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['facility'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['start_time'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['end_time'] ?? '') ?></td>
            <td><?= htmlspecialchars($event["anc_staff_available"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["reporting_period"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["mms_training_last_year"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["benefits_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["benefits_elab_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["side_effects_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["side_effects_comment_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["mms_dosage_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["mms_dosage_comment_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["anemia_visits_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["anemia_visits_elab_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["treatment_mild_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["treatment_severe_r1"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["benefits_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["benefits_elab_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["side_effects_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["side_effects_comment_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["mms_dosage_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["mms_dosage_comment_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["anemia_visits_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["anemia_visits_elab_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["treatment_mild_r2"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["treatment_severe_r2"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["new_anc_pct_register"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["new_anc_count_ifa"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["new_anc_count_anc"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_pct_tested_anemia"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_count_tested_anemia"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_count_ifa_register"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_pct_received_mms_any"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_count_received_mms_any"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_pct_received_mms_full"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_count_received_mms_full"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_count_mild_moderate_anemia"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_pct_anemia_mms_iron"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anc_count_anemia_mms_iron"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["repeat_pct_bw_verified"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["repeat_count_bw_verified"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["repeat_count_visits"] ?? "") ?></td>


            <td><?= htmlspecialchars($event["pw1_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw1_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw1_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw1_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw2_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw2_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw2_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw2_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw3_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw3_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw3_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw3_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw4_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw4_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw4_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw4_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw5_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw5_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw5_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw5_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw6_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw6_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw6_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw6_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw7_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw7_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw7_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw7_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw8_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw8_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw8_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw8_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw9_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw9_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw9_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw9_days"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["pw10_mms"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw10_recent"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw10_second"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["pw10_days"] ?? '') ?></td>
            <td><?= htmlspecialchars($event["total_mms"] ?? '') ?></td>

            <td><?= htmlspecialchars($event["is_facility_using_ifas_mms_register"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["are_staff_capturing_mms_data"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["observed_data_recording_errors"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["observed_data_recording_errors_elaborate"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["pregnant_women_forgot_bottles"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["bottle_weighing_too_time_consuming"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_specify_3_4c"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_specify_3_4ci"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["does_not_know_3_4d"] ?? "") ?></td>

            <td><?= htmlspecialchars($event["low_or_no_mms_supply_4_1a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["staff_did_not_know_recommendation_4_1b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["refusals_by_pregnant_women_4_1c"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["ifa_not_priority_for_staff_4_1d"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["others_specify_4_1e"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["others_specify_4_1ei"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["low_or_no_mms_supply_4_2a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["staff_did_not_know_recommendation_4_2b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["refusals_by_pregnant_women_4_2c"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_not_priority_for_staff_4_2d"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_specify_4_2e"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_specify_4_2ei"] ?? "") ?></td>

            <td><?= htmlspecialchars($event["facility_using_correct_hb_thresholds_5_1a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["facility_using_correct_pcv_thresholds_5_1b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["incorrect_thresholds_5_1c"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["staff_not_testing_anemia_first_contact_5_2a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["no_equipment_to_test_anemia_5_2b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["symptom_screening_only_5_2c"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["testing_but_not_recording_5_2d"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_specify_5_2e"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_specify_5_2ei"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["low_or_no_mms_supply_5_4a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["low_or_no_iron_supply_5_4b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["staff_did_not_know_recommendation_5_4c"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_specify_5_4f"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_specify_5_4fi"] ?? "") ?></td>

            <td><?= htmlspecialchars($event["mms_flip_chart_in_use_6_1"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["one_on_one_counseling_first_visit_6_2"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["group_counseling_includes_mms_6_3"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_benefits_6_4a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_side_effects_6_4b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_dosing_schedule_6_4c"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["importance_of_mms_adherence_6_4d"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["none_of_the_topics_covered_6_4e"] ?? "") ?></td>

            <td><?= htmlspecialchars($event["bin_card_for_mms_stock_7_1"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_in_stock_7_2"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_expiration_date_7_3b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_bottles_in_stock_7_3a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_one_month_supply_7_4a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_one_month_supply_no_reason_7_4b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["no_iron_tablets_7_5c"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["yes_iron_tablets_7_5a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["iron_or_ifa_in_stock_7_6"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["iron_or_ifa_one_month_supply_7_7"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["iron_or_ifa_one_month_supply_no_reason_7_7a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_stockout_count_last_3_months_7_8a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_stockout_cause_7_8b"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["iron_stockout_count_last_3_months_7_9a"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["iron_stockout_cause_7_9b"] ?? "") ?></td>

            <td><?= htmlspecialchars($event["section1_respondent1_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["section1_respondent2_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["section1_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["section2_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["section3_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["section4_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["section5_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["section6_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["section7_overall_score"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["other_concerns_challenges_successes_8_1"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["clear_image_of_action_plan"] ?? "") ?></td>

            <td><?= htmlspecialchars($event['9.1 Health care worker knowledge'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.1.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.1.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.1.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.1.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.1.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.2 Data Checks'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.2.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.2.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.2.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.2.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.2.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.3 Recording and reporting'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.3.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.3.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.3.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.3.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.3.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.4 Distribution practices'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.4.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.4.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.4.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.4.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.4.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.5 Anemia testing and management'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.5.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.5.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.5.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.5.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.5.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.6 Counseling'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.6.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.6.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.6.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.6.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.6.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.7 Stock management'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.7.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.7.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.7.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.7.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.7.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.8 Other'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.8.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.8.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.8.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.8.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.8.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.9 Adherence by pregnant women'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.9.a Score'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.9.b Description of Problem/Challenge(s)'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.9.c Proposed Solution/Intervention'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.9.d Responsible'] ?? '') ?></td>
            <td><?= htmlspecialchars($event['9.9.e Issue Resolved? (fill on subsequent visit)'] ?? '') ?></td>
            <td><?= !empty($event["lastUpdated"]) ? date('Y-m-d', strtotime($event["lastUpdated"])) : (!empty($event["eventDate"]) ? date('Y-m-d', strtotime($event["eventDate"])) : "") ?></td>

            </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert alert-info">No MMS pilot site supervisions records found.</div>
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

<!-- <script>
    const table = document.getElementById('datatablesSimple');

    //  Dummy predefined variable names
    const customHeaders = [
            "National", 
            "State", 
            "LGA",
            "Ward", 
            "Health_Facility", 
            "MMS_N0", 
            "Ane_Cohort", 
            "Client_Name", 
            "Client_Card_No", 
            "Phone_No", 
            "Age_PW", 
            "ANC_Attendance",
            "No_ANC_Visits",
            "Date_of_1st_Vis",
            "Age_Preg_Wks_1st_Vis",
            "Visit 1",
            "Visit 2",
            "Visit 3", 
            "Visit 4", 
            "Visit 5", 
            "Visit 6", 
            "Visit 7",
            "Visit 8",
            "Last updated on",
            "HB_Test_1st_Vis", 
            "HB_Value_1st_Vis",
            "PCV_Test_1st_Vis",
            "PCV_Value_1st_Vis",
            "Ane_Stat_1st_Vis",
            "Reff_1st_Vis",
            "MMS_CVM_1st_Vis",
            "IFA_CVM_1st_Vis",
            "MMS_Dist_1st_Vis",
            "MMS_Qty_Dis_1st_Vis",
            "IFA_Dist_1st_Vis",
            "IFA_Qty_Dist_1st_Vis",
            "Iron_Dist_1st_Vis",
            "Iron_Qty_Dist_1st_Vis",
            "Folic_Dist_1st_Vis",
            "Folic_Qty_Dist_1st_Vis",
            "Date_of_2nd_Vis",
            "Age_Preg_Wks_2nd_Vis",
            "HB_Test_2nd_Vis",
            "HB_Value_2nd_Vis",
            "PCV_Test_2nd_Vis",
            "PCV_Value_2nd_Vis",
            "Ane_Stat_2nd_Vis",
            "Reff_2nd_Vis",
            "MMS_CSM_2nd_Vis",
            "MMS_CSM_Qty_2nd_Vis",
            "IFA_CSM_2nd_Vis",
            "IFA_CSM_Qty_2nd_Vis",
            "Iron_CSM_2nd_Vis",
            "Iron_CSM_Qty_2nd_Vis",
            "Folic_CSM_2nd_Vis",
            "Folic_CSM_Qty_2nd_Vis",
            "MMS_CVM_2nd_Vis",
            "IFA_CVM_2nd_Vis",
            "MMS_Dist_2nd_Vis",
            "MMS_Qty_Dis_2nd_Vis",
            "IFA_Dist_2nd_Vis",
            "IFA_Qty_Dist_2nd_Vis",
            "Iron_Dist_2nd_Vis",
            "Iron_Qty_Dist_2nd_Vis",
            "Folic_Dist_2nd_Vis",
            "Folic_Qty_Dist_2nd_Vis",
            "Date_of_3rd_Vis",
            "Age_Preg_Wks_3rd_Vis",
            "HB_Test_3rd_Vis",
            "HB_Value_3rd_Vis",
            "PCV_Test_3rd_Vis",
            "PCV_Value_3rd_Vis",
            "Ane_Stat_3rd_Vis",
            "Reff_3rd_Vis",
            "MMS_CSM_3rd_Vis",
            "MMS_CSM_Qty_3rd_Vis",
            "IFA_CSM_3rd_Vis",
            "IFA_CSM_Qty_3rd_Vis",
            "Iron_CSM_3rd_Vis",
            "Iron_CSM_Qty_3rd_Vis",
            "Folic_CSM_3rd_Vis",
            "Folic_CSM_Qty_3rd_Vis",
            "MMS_CVM_3rd_Vis",
            "IFA_CVM_3rd_Vis",
            "MMS_Dist_3rd_Vis",
            "MMS_Qty_Dis_3rd_Vis",
            "IFA_Dist_3rd_Vis",
            "IFA_Qty_Dist_3rd_Vis",
            "Iron_Dist_3rd_Vis",
            "Iron_Qty_Dist_3rd_Vis",
            "Folic_Dist_3rd_Vis",
            "Folic_Qty_Dist_3rd_Vis",
            "Date_of_4th_Vis",
            "Age_Preg_Wks_4th_Vis",
            "HB_Test_4th_Vis",
            "HB_Value_4th_Vis",
            "PCV_Test_4th_Vis",
            "PCV_Value_4th_Vis",
            "Ane_Stat_4th_Vis",
            "Reff_4th_Vis",
            "MMS_CSM_4th_Vis",
            "MMS_CSM_Qty_4th_Vis",
            "IFA_CSM_4th_Vis",
            "IFA_CSM_Qty_4th_Vis",
            "Iron_CSM_4th_Vis",
            "Iron_CSM_Qty_4th_Vis",
            "Folic_CSM_4th_Vis",
            "Folic_CSM_Qty_4th_Vis",
            "MMS_CVM_4th_Vis",
            "IFA_CVM_4th_Vis",
            "MMS_Dist_4th_Vis",
            "MMS_Qty_Dis_4th_Vis",
            "IFA_Dist_4th_Vis",
            "IFA_Qty_Dist_4th_Vis",
            "Iron_Dist_4th_Vis",
            "Iron_Qty_Dist_4th_Vis",
            "Folic_Dist_4th_Vis",
            "Folic_Qty_Dist_4th_Vis",
            "Date_of_5th_Vis",
            "Age_Preg_Wks_5th_Vis",
            "HB_Test_5th_Vis",
            "HB_Value_5th_Vis",
            "PCV_Test_5th_Vis",
            "PCV_Value_5th_Vis",
            "Ane_Stat_5th_Vis",
            "Reff_5th_Vis",
            "MMS_CSM_5th_Vis",
            "MMS_CSM_Qty_5th_Vis",
            "IFA_CSM_5th_Vis",
            "IFA_CSM_Qty_5th_Vis",
            "Iron_CSM_5th_Vis",
            "Iron_CSM_Qty_5th_Vis",
            "Folic_CSM_5th_Vis",
            "Folic_CSM_Qty_5th_Vis",
            "MMS_CVM_5th_Vis",
            "IFA_CVM_5th_Vis",
            "MMS_Dist_5th_Vis",
            "MMS_Qty_Dis_5th_Vis",
            "IFA_Dist_5th_Vis",
            "IFA_Qty_Dist_5th_Vis",
            "Iron_Dist_5th_Vis",
            "Iron_Qty_Dist_5th_Vis",
            "Folic_Dist_5th_Vis",
            "Folic_Qty_Dist_5th_Vis",
            "Date_of_6th_Vis",
            "Age_Preg_Wks_6th_Vis",
            "HB_Test_6th_Vis",
            "HB_Value_6th_Vis",
            "PCV_Test_6th_Vis",
            "PCV_Value_6th_Vis",
            "Ane_Stat_6th_Vis",
            "Reff_6th_Vis",
            "MMS_CSM_6th_Vis",
            "MMS_CSM_Qty_6th_Vis",
            "IFA_CSM_6th_Vis",
            "IFA_CSM_Qty_6th_Vis",
            "Iron_CSM_6th_Vis",
            "Iron_CSM_Qty_6th_Vis",
            "Folic_CSM_6th_Vis",
            "Folic_CSM_Qty_6th_Vis",
            "MMS_CVM_6th_Vis",
            "IFA_CVM_6th_Vis",
            "MMS_Dist_6th_Vis",
            "MMS_Qty_Dis_6th_Vis",
            "IFA_Dist_6th_Vis",
            "IFA_Qty_Dist_6th_Vis",
            "Iron_Dist_6th_Vis",
            "Iron_Qty_Dist_6th_Vis",
            "Folic_Dist_6th_Vis",
            "Folic_Qty_Dist_6th_Vis",
            "Date_of_7th_Vis",
            "Age_Preg_Wks_7th_Vis",
            "HB_Test_7th_Vis",
            "HB_Value_7th_Vis",
            "PCV_Test_7th_Vis",
            "PCV_Value_7th_Vis",
            "Ane_Stat_7th_Vis",
            "Reff_7th_Vis",
            "MMS_CSM_7th_Vis",
            "MMS_CSM_Qty_7th_Vis",
            "IFA_CSM_7th_Vis",
            "IFA_CSM_Qty_7th_Vis",
            "Iron_CSM_7th_Vis",
            "Iron_CSM_Qty_7th_Vis",
            "Folic_CSM_7th_Vis",
            "Folic_CSM_Qty_7th_Vis",
            "MMS_CVM_7th_Vis",
            "IFA_CVM_7th_Vis",
            "MMS_Dist_7th_Vis",
            "MMS_Qty_Dis_7th_Vis",
            "IFA_Dist_7th_Vis",
            "IFA_Qty_Dist_7th_Vis",
            "Iron_Dist_7th_Vis",
            "Iron_Qty_Dist_7th_Vis",
            "Folic_Dist_7th_Vis",
            "Folic_Qty_Dist_7th_Vis",
            "Date_of_8th_Vis",
            "Age_Preg_Wks_8th_Vis",
            "HB_Test_8th_Vis",
            "HB_Value_8th_Vis",
            "PCV_Test_8th_Vis",
            "PCV_Value_8th_Vis",
            "Ane_Stat_8th_Vis",
            "Reff_8th_Vis",
            "MMS_CSM_8th_Vis",
            "MMS_CSM_Qty_8th_Vis",
            "IFA_CSM_8th_Vis",
            "IFA_CSM_Qty_8th_Vis",
            "Iron_CSM_8th_Vis",
            "Iron_CSM_Qty_8th_Vis",
            "Folic_CSM_8th_Vis",
            "Folic_CSM_Qty_8th_Vis",
            "MMS_CVM_8th_Vis",
            "IFA_CVM_8th_Vis",
            "MMS_Dist_8th_Vis",
            "MMS_Qty_Dis_8th_Vis",
            "IFA_Dist_8th_Vis",
            "IFA_Qty_Dist_8th_Vis",
            "Iron_Dist_8th_Vis",
            "Iron_Qty_Dist_8th_Vis",
            "Folic_Dist_8th_Vis",
            "Folic_Qty_Dist_8th_Vis",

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
        XLSX.writeFile(wb, "MMS_Pilot_Site_Supervision.xlsx");

        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('headerModal'));
        modal.hide();
    }
</script> -->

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
        XLSX.writeFile(wb, "MMS_Pilot_Site_Supervision.xlsx");

        const modal = bootstrap.Modal.getInstance(document.getElementById('headerModal'));
        modal.hide();
    }
</script>
