<!-- CSS Files -->
<link rel="stylesheet" href="<?php echo URL; ?>css/tables.css">
<link rel="stylesheet" href="<?php echo URL; ?>css/style.css">
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<!-- <pre><?php print_r($events); ?></pre> -->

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
  <div id="loading" style="display:none;">Loading...</div>
  <div class="card-body table-responsive">
    <?php if (!empty($events)): ?>
      <table id="datatablesSimple" class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>National</th>
            <th >State</th>
            <th>Lga</th>
            <th>Ward</th>
            <th>Facility</th>
            <th>MMS Registration Number</th>
            <th>Anemia Cohort</th>
            <th>7.Name of client</th>
            <th>8.Client/patient card number</th>
            <th >9.Phone Number</th>
            <th >10.Age (Years)</th>
            <th >11.Antenatal Clinic Attendance</th>
            <th >12.Antenatal Visit(s) To Date</th>
            <th >13a.Date of Visit</th>
            <th>13b.Age of Preganancy(weeks)</th>
        

            <!-- Visit 1 -->
            <th>14a.Haematology: hemoglobin Levels [Hb] (g/dL)</th>
            <th>14a.i. Hemoglobin level [Hb] value (g/dL)</th>
            <th>14a. Haematology: Packed cell volume [PCV] (%)</th>
            <th>14a.i. Packed cell volume [PCV] value (%)-</th>
            <th>14a.ii Anemia status</th>
            <th>14a.iii Referred out</th>
            <th>14b.i MMS: Consumption Verification Method (PC, SR, BW)</th>
            <th>14b.ii Iron or IFA: Consumption Verification Method (PC, SR, BW)</th>
            <th>14c.i.a. Formulation: MMS - Distributed (This Visit)</th>
            <th>14c.i.a. Formulation: MMS quantity - Distributed (This Visit)</th>
            <th>14c.i.c. Formulation: IFA (60 mg, 400 mcg) - Distributed (This Visit)</th>
            <th>14c.i.c. Formulation: IFA (60 mg, 400 mcg) quantity - Distributed (This Visit)</th>
            <th>14c.i.b. Formulation: Iron (60 mg) - Distributed (This Visit)</th>
            <th>14c.i.b. Formulation: Iron (60 mg) quantity - Distributed (This Visit)</th>
            <th>14c.i.d. Formulation: Folic Acid (400 mcg) - Distributed (This Visit)</th>
            <th>14c.i.d. Formulation: Folic Acid (400 mcg) quantity - Distributed (This Visit)</th>

            <!-- Visit 2 -->
            <th>15a. Date of Visit</th>
            <th>15b. Age of Pregnancy (weeks)</th>
            <th>16a. Haematology: hemoglobin Levels [Hb] (g/dL)</th>
            <th>16a.i. Hemoglobin level [Hb] value (g/dL)</th>
            <th>16a. Haematology: Packed cell volume [PCV] (%)-/th>
            <th>16a.i. Packed cell volume [PCV] value (%)</th>
            <th>16a.ii Anemia status</th>
            <th>16a.iii Referred out</th>
            <th>16b.i.a. Formulation: MMS - Consumed (From Last Visit)</th>
            <th>16b.ii.a. Formulation: MMS quantity - Consumed (From Last Visit)</th>
            <th>16b.i.c. Formulation: IFA (60 mg, 400 mcg) - Consumed (From Last Visit)</th>
            <th>16b.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>16b.i.b. Formulation: Iron (60 mg) - Consumed (From Last Visit)</th>
            <th>16b.ii.b. Formulation: Iron (60 mg) quantity - Consumed (From Last Visit)</th>
            <th>16b.i.d. Formulation: Folic Acid (400 mcg) - Consumed (From Last Visit)</th>
            <th>16b.ii.d. Formulation: Folic Acid (400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>16c.i MMS: Consumption Verification Method (PC, SR, BW)</th>
            <th>16c.ii Iron or IFA: Consumption Verification Method (PC, SR, BW)</th>
            <th>16d.i.a. Formulation: MMS - Distributed (This Visit)</th>
            <th>16d.ii.a. Formulation: MMS quantity - Distributed (This Visit)</th>
            <th>16d.i.c. Formulation: IFA (60 mg, 400 mcg) - Distributed (This Visit)</th>
            <th>16d.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Distributed (This Visit)</th>
            <th>16d.i.b. Formulation: Iron (60 mg) - Distributed (This Visit)</th>
            <th>16d.ii.b. Formulation: Iron (60 mg) quantity - Distributed (This Visit)</th>
            <th>16d.i.d. Formulation: Folic Acid (400 mcg) - Distributed (This Visit)</th>
            <th>16d.ii.d. Formulation: Folic Acid (400 mcg) quantity - Distributed (This Visit)</th>

            <!-- Visit 3 -->
            <th>17a. Date of Visit</th>
            <th>17b. Age of Pregnancy (weeks)</th>
            <th>16a. Haematology: hemoglobin Levels [Hb] (g/dL)</th>
            <th>18a.i. Hemoglobin level [Hb] value (g/dL)</th>
            <th>18a. Haematology: Packed cell volume [PCV] (%)-/th>
            <th>18a.i. Packed cell volume [PCV] value (%)</th>
            <th>18a.ii Anemia status</th>
            <th>18a.iii Referred out</th>
            <th>18b.i.a. Formulation: MMS - Consumed (From Last Visit)</th>
            <th>18b.ii.a. Formulation: MMS quantity - Consumed (From Last Visit)</th>
            <th>18b.i.c. Formulation: IFA (60 mg, 400 mcg) - Consumed (From Last Visit)</th>
            <th>18b.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>18b.i.b. Formulation: Iron (60 mg) - Consumed (From Last Visit)</th>
            <th>18b.ii.b. Formulation: Iron (60 mg) quantity - Consumed (From Last Visit)</th>
            <th>18b.i.d. Formulation: Folic Acid (400 mcg) - Consumed (From Last Visit)</th>
            <th>18b.ii.d. Formulation: Folic Acid (400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>18c.i MMS: Consumption Verification Method (PC, SR, BW)</th>
            <th>18c.ii Iron or IFA: Consumption Verification Method (PC, SR, BW)</th>
            <th>18d.i.a. Formulation: MMS - Distributed (This Visit)</th>
            <th>18d.ii.a. Formulation: MMS quantity - Distributed (This Visit)</th>
            <th>18d.i.c. Formulation: IFA (60 mg, 400 mcg) - Distributed (This Visit)</th>
            <th>18d.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Distributed (This Visit)</th>
            <th>18d.i.b. Formulation: Iron (60 mg) - Distributed (This Visit)</th>
            <th>18d.ii.b. Formulation: Iron (60 mg) quantity - Distributed (This Visit)</th>
            <th>18d.i.d. Formulation: Folic Acid (400 mcg) - Distributed (This Visit)</th>
            <th>18d.ii.d. Formulation: Folic Acid (400 mcg) quantity - Distributed (This Visit)</th>

            <!-- Visit 4 -->
            <th>20a. Date of Visit</th>
            <th>20b. Age of Pregnancy (weeks)</th>
            <th>21a. Haematology: hemoglobin Levels [Hb] (g/dL)</th>
            <th>21a.i. Hemoglobin level [Hb] value (g/dL)</th>
            <th>21a. Haematology: Packed cell volume [PCV] (%)-/th>
            <th>21a.i. Packed cell volume [PCV] value (%)</th>
            <th>21a.ii Anemia status</th>
            <th>21a.iii Referred out</th>
            <th>21b.i.a. Formulation: MMS - Consumed (From Last Visit)</th>
            <th>21b.ii.a. Formulation: MMS quantity - Consumed (From Last Visit)</th>
            <th>21b.i.c. Formulation: IFA (60 mg, 400 mcg) - Consumed (From Last Visit)</th>
            <th>21b.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>21b.i.b. Formulation: Iron (60 mg) - Consumed (From Last Visit)</th>
            <th>21b.ii.b. Formulation: Iron (60 mg) quantity - Consumed (From Last Visit)</th>
            <th>21b.i.d. Formulation: Folic Acid (400 mcg) - Consumed (From Last Visit)</th>
            <th>21b.ii.d. Formulation: Folic Acid (400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>21c.i MMS: Consumption Verification Method (PC, SR, BW)</th>
            <th>21c.ii Iron or IFA: Consumption Verification Method (PC, SR, BW)</th>
            <th>21d.i.a. Formulation: MMS - Distributed (This Visit)</th>
            <th>21d.ii.a. Formulation: MMS quantity - Distributed (This Visit)</th>
            <th>21d.i.c. Formulation: IFA (60 mg, 400 mcg) - Distributed (This Visit)</th>
            <th>216d.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Distributed (This Visit)</th>
            <th>21d.i.b. Formulation: Iron (60 mg) - Distributed (This Visit)</th>
            <th>21d.ii.b. Formulation: Iron (60 mg) quantity - Distributed (This Visit)</th>
            <th>21d.i.d. Formulation: Folic Acid (400 mcg) - Distributed (This Visit)</th>
            <th>21d.ii.d. Formulation: Folic Acid (400 mcg) quantity - Distributed (This Visit)</th>

                <!-- Visit 5 -->
            <th>22a. Date of Visit</th>
            <th>22b. Age of Pregnancy (weeks)</th>
            <th>23a. Haematology: hemoglobin Levels [Hb] (g/dL)</th>
            <th>23a.i. Hemoglobin level [Hb] value (g/dL)</th>
            <th>23a. Haematology: Packed cell volume [PCV] (%)-/th>
            <th>23a.i. Packed cell volume [PCV] value (%)</th>
            <th>23a.ii Anemia status</th>
            <th>23a.iii Referred out</th>
            <th>23b.i.a. Formulation: MMS - Consumed (From Last Visit)</th>
            <th>23b.ii.a. Formulation: MMS quantity - Consumed (From Last Visit)</th>
            <th>23b.i.c. Formulation: IFA (60 mg, 400 mcg) - Consumed (From Last Visit)</th>
            <th>23b.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>23b.i.b. Formulation: Iron (60 mg) - Consumed (From Last Visit)</th>
            <th>23b.ii.b. Formulation: Iron (60 mg) quantity - Consumed (From Last Visit)</th>
            <th>23b.i.d. Formulation: Folic Acid (400 mcg) - Consumed (From Last Visit)</th>
            <th>23b.ii.d. Formulation: Folic Acid (400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>23c.i MMS: Consumption Verification Method (PC, SR, BW)</th>
            <th>23c.ii Iron or IFA: Consumption Verification Method (PC, SR, BW)</th>
            <th>23d.i.a. Formulation: MMS - Distributed (This Visit)</th>
            <th>23d.ii.a. Formulation: MMS quantity - Distributed (This Visit)</th>
            <th>23d.i.c. Formulation: IFA (60 mg, 400 mcg) - Distributed (This Visit)</th>
            <th>23d.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Distributed (This Visit)</th>
            <th>23d.i.b. Formulation: Iron (60 mg) - Distributed (This Visit)</th>
            <th>23d.ii.b. Formulation: Iron (60 mg) quantity - Distributed (This Visit)</th>
            <th>23d.i.d. Formulation: Folic Acid (400 mcg) - Distributed (This Visit)</th>
            <th>23d.ii.d. Formulation: Folic Acid (400 mcg) quantity - Distributed (This Visit)</th>

                        <!-- Visit 6 -->
            <th>24a. Date of Visit</th>
            <th>24b. Age of Pregnancy (weeks)</th>
            <th>25a. Haematology: hemoglobin Levels [Hb] (g/dL)</th>
            <th>25a.i. Hemoglobin level [Hb] value (g/dL)</th>
            <th>25a. Haematology: Packed cell volume [PCV] (%)-/th>
            <th>25a.i. Packed cell volume [PCV] value (%)</th>
            <th>25a.ii Anemia status</th>
            <th>25a.iii Referred out</th>
            <th>25b.i.a. Formulation: MMS - Consumed (From Last Visit)</th>
            <th>25b.ii.a. Formulation: MMS quantity - Consumed (From Last Visit)</th>
            <th>25b.i.c. Formulation: IFA (60 mg, 400 mcg) - Consumed (From Last Visit)</th>
            <th>25b.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>25b.i.b. Formulation: Iron (60 mg) - Consumed (From Last Visit)</th>
            <th>25b.ii.b. Formulation: Iron (60 mg) quantity - Consumed (From Last Visit)</th>
            <th>25b.i.d. Formulation: Folic Acid (400 mcg) - Consumed (From Last Visit)</th>
            <th>25b.ii.d. Formulation: Folic Acid (400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>25c.i MMS: Consumption Verification Method (PC, SR, BW)</th>
            <th>25c.ii Iron or IFA: Consumption Verification Method (PC, SR, BW)</th>
            <th>25d.i.a. Formulation: MMS - Distributed (This Visit)</th>
            <th>25d.ii.a. Formulation: MMS quantity - Distributed (This Visit)</th>
            <th>25d.i.c. Formulation: IFA (60 mg, 400 mcg) - Distributed (This Visit)</th>
            <th>25d.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Distributed (This Visit)</th>
            <th>25d.i.b. Formulation: Iron (60 mg) - Distributed (This Visit)</th>
            <th>25d.ii.b. Formulation: Iron (60 mg) quantity - Distributed (This Visit)</th>
            <th>25d.i.d. Formulation: Folic Acid (400 mcg) - Distributed (This Visit)</th>
            <th>25d.ii.d. Formulation: Folic Acid (400 mcg) quantity - Distributed (This Visit)</th>

                        <!-- Visit 7 -->
            <th>26a. Date of Visit</th>
            <th>26b. Age of Pregnancy (weeks)</th>
            <th>27a. Haematology: hemoglobin Levels [Hb] (g/dL)</th>
            <th>27a.i. Hemoglobin level [Hb] value (g/dL)</th>
            <th>27a. Haematology: Packed cell volume [PCV] (%)-/th>
            <th>27a.i. Packed cell volume [PCV] value (%)</th>
            <th>27a.ii Anemia status</th>
            <th>27a.iii Referred out</th>
            <th>27b.i.a. Formulation: MMS - Consumed (From Last Visit)</th>
            <th>27b.ii.a. Formulation: MMS quantity - Consumed (From Last Visit)</th>
            <th>27b.i.c. Formulation: IFA (60 mg, 400 mcg) - Consumed (From Last Visit)</th>
            <th>27b.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>27b.i.b. Formulation: Iron (60 mg) - Consumed (From Last Visit)</th>
            <th>27b.ii.b. Formulation: Iron (60 mg) quantity - Consumed (From Last Visit)</th>
            <th>27b.i.d. Formulation: Folic Acid (400 mcg) - Consumed (From Last Visit)</th>
            <th>27b.ii.d. Formulation: Folic Acid (400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>27c.i MMS: Consumption Verification Method (PC, SR, BW)</th>
            <th>27c.ii Iron or IFA: Consumption Verification Method (PC, SR, BW)</th>
            <th>27d.i.a. Formulation: MMS - Distributed (This Visit)</th>
            <th>27d.ii.a. Formulation: MMS quantity - Distributed (This Visit)</th>
            <th>27d.i.c. Formulation: IFA (60 mg, 400 mcg) - Distributed (This Visit)</th>
            <th>27d.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Distributed (This Visit)</th>
            <th>27d.i.b. Formulation: Iron (60 mg) - Distributed (This Visit)</th>
            <th>27d.ii.b. Formulation: Iron (60 mg) quantity - Distributed (This Visit)</th>
            <th>27d.i.d. Formulation: Folic Acid (400 mcg) - Distributed (This Visit)</th>
            <th>27d.ii.d. Formulation: Folic Acid (400 mcg) quantity - Distributed (This Visit)</th>

                        <!-- Visit 8 -->
            <th>28a. Date of Visit</th>
            <th>28b. Age of Pregnancy (weeks)</th>
            <th>29a. Haematology: hemoglobin Levels [Hb] (g/dL)</th>
            <th>29a.i. Hemoglobin level [Hb] value (g/dL)</th>
            <th>29a. Haematology: Packed cell volume [PCV] (%)-/th>
            <th>29a.i. Packed cell volume [PCV] value (%)</th>
            <th>29a.ii Anemia status</th>
            <th>29a.iii Referred out</th>
            <th>29b.i.a. Formulation: MMS - Consumed (From Last Visit)</th>
            <th>29b.ii.a. Formulation: MMS quantity - Consumed (From Last Visit)</th>
            <th>29b.i.c. Formulation: IFA (60 mg, 400 mcg) - Consumed (From Last Visit)</th>
            <th>29b.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>29b.i.b. Formulation: Iron (60 mg) - Consumed (From Last Visit)</th>
            <th>29b.ii.b. Formulation: Iron (60 mg) quantity - Consumed (From Last Visit)</th>
            <th>29b.i.d. Formulation: Folic Acid (400 mcg) - Consumed (From Last Visit)</th>
            <th>29b.ii.d. Formulation: Folic Acid (400 mcg) quantity - Consumed (From Last Visit)</th>
            <th>29c.i MMS: Consumption Verification Method (PC, SR, BW)</th>
            <th>29c.ii Iron or IFA: Consumption Verification Method (PC, SR, BW)</th>
            <th>29d.i.a. Formulation: MMS - Distributed (This Visit)</th>
            <th>29d.ii.a. Formulation: MMS quantity - Distributed (This Visit)</th>
            <th>29d.i.c. Formulation: IFA (60 mg, 400 mcg) - Distributed (This Visit)</th>
            <th>29d.ii.c. Formulation: IFA (60 mg, 400 mcg) quantity - Distributed (This Visit)</th>
            <th>29d.i.b. Formulation: Iron (60 mg) - Distributed (This Visit)</th>
            <th>29d.ii.b. Formulation: Iron (60 mg) quantity - Distributed (This Visit)</th>
            <th>29d.i.d. Formulation: Folic Acid (400 mcg) - Distributed (This Visit)</th>
            <th>29d.ii.d. Formulation: Folic Acid (400 mcg) quantity - Distributed (This Visit)</th>
            <th>Last Updated on</th>

        </tr>      
        </thead>
        <tbody>
        <?php foreach ($events as $event): ?>
        <tr>
            <td><?= htmlspecialchars($event["national"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["state"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["lga"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["ward"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["facility"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["mms_registration_number"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["anemia_cohort"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["client_name"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["client_card_number"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["phone_number"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["age_years"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["antenatal_attendance"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["antenatal_visits_to_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_age_of_pregnancy_weeks"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_hb_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_hb_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_pcv_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_pcv_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_anemia_status"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_referred_out"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_mms_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_ifa_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_mms_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_mms_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_ifa_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_ifa_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_iron_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_iron_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_folic_acid_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit1_folic_acid_quantity"] ?? "") ?></td>

            <td><?= htmlspecialchars($event["visit2_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_age_of_pregnancy_weeks"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_hb_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_hb_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_pcv_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_pcv_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_anemia_status"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_referred_out"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_mms_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_mms_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_ifa_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_ifa_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_iron_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_iron_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_folic_acid_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_folic_acid_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_mms_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_ifa_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_mms_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_mms_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_ifa_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_ifa_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_iron_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_iron_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_folic_acid_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit2_folic_acid_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_age_of_pregnancy_weeks"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_hb_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_hb_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_pcv_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_pcv_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_anemia_status"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_referred_out"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_mms_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_mms_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_ifa_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_ifa_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_iron_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_iron_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_folic_acid_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_folic_acid_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_mms_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_ifa_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_mms_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_mms_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_ifa_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_ifa_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_iron_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_iron_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_folic_acid_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit3_folic_acid_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_age_of_pregnancy_weeks"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_hb_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_hb_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_pcv_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_pcv_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_anemia_status"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_referred_out"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_mms_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_mms_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_ifa_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_ifa_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_iron_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_iron_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_folic_acid_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_folic_acid_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_mms_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_ifa_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_mms_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_mms_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_ifa_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_ifa_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_iron_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_iron_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_folic_acid_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit4_folic_acid_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_age_of_pregnancy_weeks"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_hb_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_hb_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_pcv_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_pcv_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_anemia_status"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_referred_out"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_mms_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_mms_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_ifa_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_ifa_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_iron_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_iron_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_folic_acid_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_folic_acid_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_mms_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_ifa_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_mms_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_mms_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_ifa_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_ifa_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_iron_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_iron_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_folic_acid_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit5_folic_acid_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_age_of_pregnancy_weeks"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_hb_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_hb_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_pcv_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_pcv_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_anemia_status"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_referred_out"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_mms_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_mms_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_ifa_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_ifa_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_iron_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_iron_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_folic_acid_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_folic_acid_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_mms_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_ifa_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_mms_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_mms_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_ifa_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_ifa_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_iron_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_iron_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_folic_acid_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit6_folic_acid_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_age_of_pregnancy_weeks"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_hb_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_hb_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_pcv_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_pcv_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_anemia_status"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_referred_out"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_mms_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_mms_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_ifa_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_ifa_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_iron_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_iron_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_folic_acid_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_folic_acid_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_mms_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_ifa_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_mms_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_mms_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_ifa_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_ifa_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_iron_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_iron_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_folic_acid_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit7_folic_acid_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_date"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_age_of_pregnancy_weeks"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_hb_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_hb_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_pcv_tested"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_pcv_value"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_anemia_status"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_referred_out"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_mms_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_mms_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_ifa_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_ifa_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_iron_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_iron_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_folic_acid_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_folic_acid_quantity_consumed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_mms_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_ifa_verification_method"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_mms_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_mms_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_ifa_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_ifa_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_iron_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_iron_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_folic_acid_distributed"] ?? "") ?></td>
            <td><?= htmlspecialchars($event["visit8_folic_acid_quantity"] ?? "") ?></td>
            <td><?= htmlspecialchars($event['lastUpdated'] ?? '') ?></td>
        </tr>

        <?php endforeach; ?>
    <?php else: ?>
      <div class="alert alert-info">No MMS adherence records found.</div>
    <?php endif; ?>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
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
        XLSX.writeFile(wb, "MMS_PW_Adherence.xlsx");

        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('headerModal'));
        modal.hide();
    }
</script>
