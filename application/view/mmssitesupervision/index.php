<!-- CSS Files -->
<link rel="stylesheet" href="<?php echo URL; ?>css/tables.css">
<link rel="stylesheet" href="<?php echo URL; ?>css/style.css">
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<main>
    <div class="container-fluid px-4">
        <h4>MMS PILOT SITE SUPERVISION</h4>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?php echo URL; ?>home">Home</a></li>
            <li class="breadcrumb-item active">MMS Data</li>
        </ol>
        <div class="d-flex justify-content-end mb-3 gap-2">
            <form method="GET" class="d-flex align-items-center mb-3 gap-2">
                <label for="fromDate" class="form-label mb-0">From:</label>
                <input type="date" name="from" id="fromDate" class="form-control" style="width:160px"
                    value="<?= htmlspecialchars($_GET['from'] ?? '') ?>">

                <label for="toDate" class="form-label mb-0">To:</label>
                <input type="date" name="to" id="toDate" class="form-control" style="width:160px"
                    value="<?= htmlspecialchars($_GET['to'] ?? '') ?>">

                <button type="submit" class="btn btn-primary">Search</button>

                <?php if (!empty($_GET['from']) || !empty($_GET['to'])): ?>
                    <a href="<?= URL ?>mmssitesupervision/index" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="d-flex justify-content-end mb-3 gap-2">
            <button class="add-btn" style="background-color: #05545a; border-color: #05545a;" onclick="openHeaderModal()">Customize Headers & Download</button>
        </div>


<div class="card mb-4">
  <div class="card-header">
    <i class="fas fa-table me-1"></i> MMS Pilot Site Supervision Data
  </div>
  <div class="card-body table-responsive">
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
        </tbody>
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

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
        // ---------------- Define Columns ----------------
    const columns = [
        { data: 'eventDate' },
        { data: 'facility' },
        { data: 'start_time' },
        { data: 'end_time' },
        { data: 'anc_staff_available' },
        { data: 'reporting_period' },
        { data: 'mms_training_last_year' },
        { data: 'benefits_r1' },
        { data: 'benefits_elab_r1' },
        { data: 'side_effects_r1' },
        { data: 'side_effects_comment_r1' },
        { data: 'mms_dosage_r1' },
        { data: 'mms_dosage_comment_r1' },
        { data: 'anemia_visits_r1' },
        { data: 'anemia_visits_elab_r1' },
        { data: 'treatment_mild_r1' },
        { data: 'treatment_severe_r1' },
        { data: 'benefits_r2' },
        { data: 'benefits_elab_r2' },
        { data: 'side_effects_r2' },
        { data: 'side_effects_comment_r2' },
        { data: 'mms_dosage_r2' },
        { data: 'mms_dosage_comment_r2' },
        { data: 'anemia_visits_r2' },
        { data: 'anemia_visits_elab_r2' },
        { data: 'treatment_mild_r2' },
        { data: 'treatment_severe_r2' },
        { data: 'new_anc_pct_register' },
        { data: 'new_anc_count_ifa' },
        { data: 'new_anc_count_anc' },
        { data: 'anc_pct_tested_anemia' },
        { data: 'anc_count_tested_anemia' },
        { data: 'anc_count_ifa_register' },
        { data: 'anc_pct_received_mms_any' },
        { data: 'anc_count_received_mms_any' },
        { data: 'anc_pct_received_mms_full' },
        { data: 'anc_count_received_mms_full' },
        { data: 'anc_count_mild_moderate_anemia' },
        { data: 'anc_pct_anemia_mms_iron' },
        { data: 'anc_count_anemia_mms_iron' },
        { data: 'repeat_pct_bw_verified' },
        { data: 'repeat_count_bw_verified' },
        { data: 'repeat_count_visits' },
        { data: 'pw1_mms' },
        { data: 'pw1_recent' },
        { data: 'pw1_second' },
        { data: 'pw1_days' },
        { data: 'pw2_mms' },
        { data: 'pw2_recent' },
        { data: 'pw2_second' },
        { data: 'pw2_days' },
        { data: 'pw3_mms' },
        { data: 'pw3_recent' },
        { data: 'pw3_second' },
        { data: 'pw3_days' },
        { data: 'pw4_mms' },
        { data: 'pw4_recent' },
        { data: 'pw4_second' },
        { data: 'pw4_days' },
        { data: 'pw5_mms' },
        { data: 'pw5_recent' },
        { data: 'pw5_second' },
        { data: 'pw5_days' },
        { data: 'pw6_mms' },
        { data: 'pw6_recent' },
        { data: 'pw6_second' },
        { data: 'pw6_days' },
        { data: 'pw7_mms' },
        { data: 'pw7_recent' },
        { data: 'pw7_second' },
        { data: 'pw7_days' },
        { data: 'pw8_mms' },
        { data: 'pw8_recent' },
        { data: 'pw8_second' },
        { data: 'pw8_days' },
        { data: 'pw9_mms' },
        { data: 'pw9_recent' },
        { data: 'pw9_second' },
        { data: 'pw9_days' },
        { data: 'pw10_mms' },
        { data: 'pw10_recent' },
        { data: 'pw10_second' },
        { data: 'pw10_days' },
        { data: 'total_mms' },
        { data: 'is_facility_using_ifas_mms_register' },
        { data: 'are_staff_capturing_mms_data' },
        { data: 'observed_data_recording_errors' },
        { data: 'observed_data_recording_errors_elaborate' },
        { data: 'pregnant_women_forgot_bottles' },
        { data: 'bottle_weighing_too_time_consuming' },
        { data: 'other_specify_3_4c' },
        { data: 'other_specify_3_4ci' },
        { data: 'does_not_know_3_4d' },
        { data: 'low_or_no_mms_supply_4_1a' },
        { data: 'staff_did_not_know_recommendation_4_1b' },
        { data: 'refusals_by_pregnant_women_4_1c' },
        { data: 'ifa_not_priority_for_staff_4_1d' },
        { data: 'others_specify_4_1e' },
        { data: 'others_specify_4_1ei' },
        { data: 'low_or_no_mms_supply_4_2a' },
        { data: 'staff_did_not_know_recommendation_4_2b' },
        { data: 'refusals_by_pregnant_women_4_2c' },
        { data: 'mms_not_priority_for_staff_4_2d' },
        { data: 'other_specify_4_2e' },
        { data: 'other_specify_4_2ei' },
        { data: 'facility_using_correct_hb_thresholds_5_1a' },
        { data: 'facility_using_correct_pcv_thresholds_5_1b' },
        { data: 'incorrect_thresholds_5_1c' },
        { data: 'staff_not_testing_anemia_first_contact_5_2a' },
        { data: 'no_equipment_to_test_anemia_5_2b' },
        { data: 'symptom_screening_only_5_2c' },
        { data: 'testing_but_not_recording_5_2d' },
        { data: 'other_specify_5_2e' },
        { data: 'other_specify_5_2ei' },
        { data: 'low_or_no_mms_supply_5_4a' },
        { data: 'low_or_no_iron_supply_5_4b' },
        { data: 'staff_did_not_know_recommendation_5_4c' },
        { data: 'other_specify_5_4f' },
        { data: 'other_specify_5_4fi' },
        { data: 'mms_flip_chart_in_use_6_1' },
        { data: 'one_on_one_counseling_first_visit_6_2' },
        { data: 'group_counseling_includes_mms_6_3' },
        { data: 'mms_benefits_6_4a' },
        { data: 'mms_side_effects_6_4b' },
        { data: 'mms_dosing_schedule_6_4c' },
        { data: 'importance_of_mms_adherence_6_4d' },
        { data: 'none_of_the_topics_covered_6_4e' },
        { data: 'bin_card_for_mms_stock_7_1' },
        { data: 'mms_in_stock_7_2' },
        { data: 'mms_expiration_date_7_3b' },
        { data: 'mms_bottles_in_stock_7_3a' },
        { data: 'mms_one_month_supply_7_4a' },
        { data: 'mms_one_month_supply_no_reason_7_4b' },
        { data: 'no_iron_tablets_7_5c' },
        { data: 'yes_iron_tablets_7_5a' },
        { data: 'iron_or_ifa_in_stock_7_6' },
        { data: 'iron_or_ifa_one_month_supply_7_7' },
        { data: 'iron_or_ifa_one_month_supply_no_reason_7_7a' },
        { data: 'mms_stockout_count_last_3_months_7_8a' },
        { data: 'mms_stockout_cause_7_8b' },
        { data: 'iron_stockout_count_last_3_months_7_9a' },
        { data: 'iron_stockout_cause_7_9b' },
        { data: 'section1_respondent1_overall_score' },
        { data: 'section1_respondent2_overall_score' },
        { data: 'section1_overall_score' },
        { data: 'section2_overall_score' },
        { data: 'section3_overall_score' },
        { data: 'section4_overall_score' },
        { data: 'section5_overall_score' },
        { data: 'section6_overall_score' },
        { data: 'section7_overall_score' },
        { data: 'other_concerns_challenges_successes_8_1' },
        { data: 'clear_image_of_action_plan' },
        { data: 'section9_1_health_care_worker_knowledge' },
        { data: 'section9_1a_score' },
        { data: 'section9_1b_description' },
        { data: 'section9_1c_solution' },
        { data: 'section9_1d_responsible' },
        { data: 'section9_1e_resolved' },
        { data: 'section9_2_data_checks' },
        { data: 'section9_2a_score' },
        { data: 'section9_2b_description' },
        { data: 'section9_2c_solution' },
        { data: 'section9_2d_responsible' },
        { data: 'section9_2e_resolved' },
        { data: 'section9_3_recording_reporting' },
        { data: 'section9_3a_score' },
        { data: 'section9_3b_description' },
        { data: 'section9_3c_solution' },
        { data: 'section9_3d_responsible' },
        { data: 'section9_3e_resolved' },
        { data: 'section9_4_distribution_practices' },
        { data: 'section9_4a_score' },
        { data: 'section9_4b_description' },
        { data: 'section9_4c_solution' },
        { data: 'section9_4d_responsible' },
        { data: 'section9_4e_resolved' },
        { data: 'section9_5_anemia_testing_management' },
        { data: 'section9_5a_score' },
        { data: 'section9_5b_description' },
        { data: 'section9_5c_solution' },
        { data: 'section9_5d_responsible' },
        { data: 'section9_5e_resolved' },
        { data: 'section9_6_counseling' },
        { data: 'section9_6a_score' },
        { data: 'section9_6b_description' },
        { data: 'section9_6c_solution' },
        { data: 'section9_6d_responsible' },
        { data: 'section9_6e_resolved' },
        { data: 'section9_7_stock_management' },
        { data: 'section9_7a_score' },
        { data: 'section9_7b_description' },
        { data: 'section9_7c_solution' },
        { data: 'section9_7d_responsible' },
        { data: 'section9_7e_resolved' },
        { data: 'section9_8_other' },
        { data: 'section9_8a_score' },
        { data: 'section9_8b_description' },
        { data: 'section9_8c_solution' },
        { data: 'section9_8d_responsible' },
        { data: 'section9_8e_resolved' },
        { data: 'section9_9_adherence_pregnant_women' },
        { data: 'section9_9a_score' },
        { data: 'section9_9b_description' },
        { data: 'section9_9c_solution' },
        { data: 'section9_9d_responsible' },
        { data: 'section9_9e_resolved' },
        { data: 'lastUpdated' }
    ];

    const dataTable = $('#datatablesSimple').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        pageLength: 25,
        lengthMenu: [25, 50, 100, 500],
        ajax: {
            url: '<?= URL ?>mmssitesupervision/ajaxMmsEvents',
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

    // ---------------- Custom Headers Modal ----------------

    const customHeaders = [
        'eventDate', 'facility', 'start_time', 'end_time', 'anc_staff_available',
        'reporting_period', 'mms_training_last_year', 'benefits_r1', 'benefits_elab_r1',
        'side_effects_r1', 'side_effects_comment_r1', 'mms_dosage_r1', 'mms_dosage_comment_r1',
        'anemia_visits_r1', 'anemia_visits_elab_r1', 'treatment_mild_r1', 'treatment_severe_r1',
        'benefits_r2', 'benefits_elab_r2', 'side_effects_r2', 'side_effects_comment_r2',
        'mms_dosage_r2', 'mms_dosage_comment_r2', 'anemia_visits_r2', 'anemia_visits_elab_r2',
        'treatment_mild_r2', 'treatment_severe_r2', 'new_anc_pct_register', 'new_anc_count_ifa',
        'new_anc_count_anc', 'anc_pct_tested_anemia', 'anc_count_tested_anemia', 'anc_count_ifa_register',
        'anc_pct_received_mms_any', 'anc_count_received_mms_any', 'anc_pct_received_mms_full',
        'anc_count_received_mms_full', 'anc_count_mild_moderate_anemia', 'anc_pct_anemia_mms_iron',
        'anc_count_anemia_mms_iron', 'repeat_pct_bw_verified', 'repeat_count_bw_verified', 'repeat_count_visits',
        'pw1_mms','pw1_recent','pw1_second','pw1_days',
        'pw2_mms','pw2_recent','pw2_second','pw2_days',
        'pw3_mms','pw3_recent','pw3_second','pw3_days',
        'pw4_mms','pw4_recent','pw4_second','pw4_days',
        'pw5_mms','pw5_recent','pw5_second','pw5_days',
        'pw6_mms','pw6_recent','pw6_second','pw6_days',
        'pw7_mms','pw7_recent','pw7_second','pw7_days',
        'pw8_mms','pw8_recent','pw8_second','pw8_days',
        'pw9_mms','pw9_recent','pw9_second','pw9_days',
        'pw10_mms','pw10_recent','pw10_second','pw10_days',
        'total_mms', 'is_facility_using_ifas_mms_register', 'are_staff_capturing_mms_data',
        'observed_data_recording_errors', 'observed_data_recording_errors_elaborate',
        'pregnant_women_forgot_bottles', 'bottle_weighing_too_time_consuming',
        'other_specify_3_4c','other_specify_3_4ci','does_not_know_3_4d',
        'low_or_no_mms_supply_4_1a','staff_did_not_know_recommendation_4_1b','refusals_by_pregnant_women_4_1c',
        'ifa_not_priority_for_staff_4_1d','others_specify_4_1e','others_specify_4_1ei',
        'low_or_no_mms_supply_4_2a','staff_did_not_know_recommendation_4_2b','refusals_by_pregnant_women_4_2c',
        'mms_not_priority_for_staff_4_2d','other_specify_4_2e','other_specify_4_2ei',
        'facility_using_correct_hb_thresholds_5_1a','facility_using_correct_pcv_thresholds_5_1b','incorrect_thresholds_5_1c',
        'staff_not_testing_anemia_first_contact_5_2a','no_equipment_to_test_anemia_5_2b','symptom_screening_only_5_2c',
        'testing_but_not_recording_5_2d','other_specify_5_2e','other_specify_5_2ei',
        'low_or_no_mms_supply_5_4a','low_or_no_iron_supply_5_4b','staff_did_not_know_recommendation_5_4c',
        'other_specify_5_4f','other_specify_5_4fi',
        'mms_flip_chart_in_use_6_1','one_on_one_counseling_first_visit_6_2','group_counseling_includes_mms_6_3',
        'mms_benefits_6_4a','mms_side_effects_6_4b','mms_dosing_schedule_6_4c','importance_of_mms_adherence_6_4d','none_of_the_topics_covered_6_4e',
        'bin_card_for_mms_stock_7_1','mms_in_stock_7_2','mms_expiration_date_7_3b','mms_bottles_in_stock_7_3a',
        'mms_one_month_supply_7_4a','mms_one_month_supply_no_reason_7_4b','no_iron_tablets_7_5c','yes_iron_tablets_7_5a',
        'iron_or_ifa_in_stock_7_6','iron_or_ifa_one_month_supply_7_7','iron_or_ifa_one_month_supply_no_reason_7_7a',
        'mms_stockout_count_last_3_months_7_8a','mms_stockout_cause_7_8b','iron_stockout_count_last_3_months_7_9a','iron_stockout_cause_7_9b',
        'section1_respondent1_overall_score','section1_respondent2_overall_score','section1_overall_score','section2_overall_score',
        'section3_overall_score','section4_overall_score','section5_overall_score','section6_overall_score','section7_overall_score',
        'other_concerns_challenges_successes_8_1','clear_image_of_action_plan',
        'section9_1_health_care_worker_knowledge','section9_1a_score','section9_1b_description','section9_1c_solution','section9_1d_responsible','section9_1e_resolved',
        'section9_2_data_checks','section9_2a_score','section9_2b_description','section9_2c_solution','section9_2d_responsible','section9_2e_resolved',
        'section9_3_recording_reporting','section9_3a_score','section9_3b_description','section9_3c_solution','section9_3d_responsible','section9_3e_resolved',
        'section9_4_distribution_practices','section9_4a_score','section9_4b_description','section9_4c_solution','section9_4d_responsible','section9_4e_resolved',
        'section9_5_anemia_testing_management','section9_5a_score','section9_5b_description','section9_5c_solution','section9_5d_responsible','section9_5e_resolved',
        'section9_6_counseling','section9_6a_score','section9_6b_description','section9_6c_solution','section9_6d_responsible','section9_6e_resolved',
        'section9_7_stock_management','section9_7a_score','section9_7b_description','section9_7c_solution','section9_7d_responsible','section9_7e_resolved',
        'section9_8_other','section9_8a_score','section9_8b_description','section9_8c_solution','section9_8d_responsible','section9_8e_resolved',
        'section9_9_adherence_pregnant_women','section9_9a_score','section9_9b_description','section9_9c_solution','section9_9d_responsible','section9_9e_resolved',
        'lastUpdated'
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

    function saveAndDownload(event) {
        event.preventDefault();

        const newHeaders = Array.from(document.querySelectorAll('#headerInputs input'))
                                .map(input => input.value.trim());

        $.ajax({
            url: '<?= URL ?>mmssitesupervision/downloadMmsEvents', // dedicated endpoint
            type: 'GET',
            data: {
                from: $('#fromDate').val(), // e.g., "2025-10-01"
                to: $('#toDate').val() 
            },
            success: function(response) {
                const data = response.data || [];

                const arrayData = data.map(row => columns.map(col => row[col.data] ?? ''));

                // Prepend headers
                arrayData.unshift(newHeaders);

                const ws = XLSX.utils.aoa_to_sheet(arrayData);
                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, "Event Data");
                XLSX.writeFile(wb, "MMS_Site_Supervison.xlsx");

                // Close modal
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

