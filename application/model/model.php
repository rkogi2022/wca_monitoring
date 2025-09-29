<?php

class Model
{
    private $db;
    private $apiUrl = "https://wca.evidenceaction.org/api/29";
    private $username = "Rita";
    private $password = "Rit@kogi123";

    private $allOrgUnitsCache = null;  // cache for all org units data
    private function request($endpoint)
    {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->apiUrl . $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => "$this->username:$this->password",
            CURLOPT_TIMEOUT => 5,  // timeout in seconds
        ]);
        $response = curl_exec($curl);

        if ($response === false) {
            error_log('cURL error: ' . curl_error($curl));
        }
        curl_close($curl);

        $decoded = json_decode($response, true);

        if ($decoded === null) {
            error_log("Failed to decode JSON from endpoint: {$endpoint}. Response: {$response}");
        }

        return $decoded;
    }

    public function __construct($db)
    {
        if ($db instanceof PDO) {
            $this->db = $db;
        } else {
            die('Invalid database connection.');
        }
        
    }
  /** ---------------- Login and User management Functions-------------------- **/

    // login function
     
    public function getStaff($email) 
    {
        $sql = "SELECT email, password FROM staff_login WHERE email = :email LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();

        return $query->fetch(PDO::FETCH_OBJ);  
    }

    public function reset_password($email, $hashed_password,){
        $sql = "UPDATE staff_login SET password = :password WHERE email = :email";
        $query = $this->db->prepare($sql);
        $query->bindValue(':password', $hashed_password, PDO::PARAM_STR);
        $query->bindValue(':email', $email, PDO::PARAM_STR);
        return $query->execute();
    }

    public function get_user_by_email($email)
    {
        $sql = "SELECT * FROM staff_login WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /** ---------------- Program metadata -------------------- **/
   //fetch the org paths 
    private function resolveOrgUnitPath($orgUnitId)
    {
        $output = ['national' => '', 'district' => '', 'chiefdom' => '', 'facility' => ''];

        $unit = $this->getOrgUnitDetails($orgUnitId);
        if (!$unit || empty($unit['path'])) {
            return $output;
        }

        $pathIds = explode('/', trim($unit['path'], '/'));

        foreach ($pathIds as $i => $id) {
            $cached = $this->getOrgUnitDetails($id);
            $name = $cached['name'] ?? '';
            if ($i === 1) $output['national'] = $name;
            elseif ($i === 2) $output['district'] = $name;
            elseif ($i === 3) $output['chiefdom'] = $name;
            elseif ($i === 4) $output['facility'] = $name;
        }

        return $output;
    }

    private function resolveOrgUnitPathNigeria($orgUnitId)
    {
        $output = ['national' => '', 'state' => '', 'lga' => '', 'ward' => '', 'facility' => ''];

        $unit = $this->getOrgUnitDetails($orgUnitId);
        if (!$unit || empty($unit['path'])) {
            return $output;
        }

        $pathIds = explode('/', trim($unit['path'], '/'));

        foreach ($pathIds as $i => $id) {
            $cached = $this->getOrgUnitDetails($id);
            $name = $cached['name'] ?? '';
            if ($i === 1) $output['national'] = $name;
            elseif ($i === 2) $output['state'] = $name;
            elseif ($i === 3) $output['lga'] = $name;
            elseif ($i === 4) $output['ward'] = $name;
            elseif ($i === 5) $output['facility'] = $name;
        }

        return $output;
    }


    private function loadAllOrgUnits()
    {
        if ($this->allOrgUnitsCache !== null) {
            // Already loaded, no need to fetch again
            return;
        }

        // Fetch all org units from DHIS2, fields: id, name, path, level; paging=false to get all at once
        $response = $this->request('/organisationUnits.json?fields=id,name,path,level&paging=false');

        if (isset($response['organisationUnits']) && is_array($response['organisationUnits'])) {
            $this->allOrgUnitsCache = [];
            foreach ($response['organisationUnits'] as $unit) {
                $this->allOrgUnitsCache[$unit['id']] = [
                    'id'    => $unit['id'],
                    'name'  => $unit['name'],
                    'path'  => $unit['path'],
                    'level' => $unit['level'],
                ];
            }
        } else {
            // If API fails, set to empty array to avoid repeated calls
            $this->allOrgUnitsCache = [];
        }
    }

    public function getOrgUnitDetails($id)
    {
        // Load all org units once into memory cache
        $this->loadAllOrgUnits();

        // Return the org unit data from cache, or null if not found
        return $this->allOrgUnitsCache[$id] ?? null;
    }

    private function fetchData($programId)
    {
        $url = "/events.json?program=$programId&skipPaging=true&fields=event,eventDate,orgUnit,completedBy,lastUpdated,dataValues[dataElement,value]";
        $fullUrl = $this->apiUrl . $url;

        error_log("Fetching from URL: $fullUrl"); // Debug the URL

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $fullUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $this->username . ":" . $this->password,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            error_log("cURL Error: " . curl_error($curl));
            curl_close($curl);
            return null;
        }

        $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        error_log("HTTP Status: $httpStatus");

        if ($httpStatus !== 200) {
            error_log("Bad response: $response");
            return null;
        }

        $json = json_decode($response, true);
        if (!isset($json['events'])) {
            error_log("No 'events' in response: " . $response);
        }

        return $json;
    }

        /** ---------------- VSW Household survey REPORTS -------------------- **/
    public function VswTrackedEntities()
    {
        $programId = 'DC4M6XYmWji';
        $url = "/trackedEntityInstances.json?program=$programId&ouMode=ALL&skipPaging=true&fields=trackedEntityInstance,orgUnit,lastUpdated,attributes[attribute,value]";

        $response = $this->request($url);

        if (!$response || !isset($response['trackedEntityInstances'])) {
            return ['entities' => []];
        }

        $mapping = [
            "kb9LatmEa7D" => 'visit_date',
            "c4083tq9zIH" => 'mrn',
            "y1KVKmPJKTG" => 'patient_type',
            "QeUeDZ36sY5" => 'first_name',
            "UjRtCbqUXdN" => 'last_name',
            "TBo0jpWxQ6O" => 'gps_location',
            "EoUmalqn23a" => 'sibling_under5',
            "NW7FcZyoY6O" => 'mother_attending_anc',
            "tcrQ03bxZmg" => 'enter_mrn_of_anc_clients',
            "yB52NBkRfJO" => 'enter_name_of_anc_clients',
            "P3wne8ocega" => 'enter_mrn_of_u5_clients',
            "YEOJbobygJD" => 'enter_name_of_u5_clients',
            "otXYm5zcmQO" => 'comment',
        ];


        $entities = [];

        foreach ($response['trackedEntityInstances'] as $tei) {
            $entityData = [
                'tei_id'        => $tei['trackedEntityInstance'],
                'org_unit_name' => $this->getOrgUnitDetails($tei['orgUnit'])['name'] ?? '',
                'last_updated'  => $tei['lastUpdated'] ?? '',
            ];

            // Initialize mapped values
            foreach ($mapping as $attr => $label) {
                $entityData[$label] = '';
            }

            // Fill in attributes
            if (isset($tei['attributes'])) {
                foreach ($tei['attributes'] as $attribute) {
                    $key = $attribute['attribute'];
                    if (isset($mapping[$key])) {
                        $entityData[$mapping[$key]] = $attribute['value'] ?? '';
                    }
                }
            }

            $entities[] = $entityData;
        }

        return ['entities' => $entities];
    }
    /** ---------------- MMS ADHERANCE FORM REPORTS -------------------- **/
    public function MmsDataEvents()
    {
        $programId = 'jda00Y7FwvS';
        $response = $this->fetchData($programId);

        if (!$response || !isset($response['events'])) {
            return ['events' => []];
        }

        $mapping = [

            // ------------------ GENERAL ------------------
            "twosgVQS0K6" => 'mms_registration_number',
            "Vt8s4it9uEJ" => 'anemia_cohort',
            "DE2VYdK5ffQ" => 'client_name',
            "b0iyCEP0tUJ" => 'client_card_number',
            "j8T5OTW3kFO" => 'phone_number',
            "GjlJHLzLrcm" => 'age_years',
            "HTYMViRk50e" => 'antenatal_attendance',
            "q85UZEzhqAS" => 'antenatal_visits_to_date',
            "TX4STrAkOB6" => 'visit1_date',
            "AVqk6puK3YF" => 'visit1_age_of_pregnancy_weeks',

            // ------------------ VISIT 1 ------------------
            "R88WuJVMGYu" => 'visit1_hb_tested',
            "nb1wKwaXvGD" => 'visit1_hb_value',
            "DBBJUpSq7wm" => 'visit1_pcv_tested',
            "fUcQQD0bbgC" => 'visit1_pcv_value',
            "ojI8QWMdbBY" => 'visit1_anemia_status',
            "du5wSUGt2SO" => 'visit1_referred_out',
            "A1AifbZ8hGn" => 'visit1_mms_verification_method',
            "b9nswhw6cfk" => 'visit1_ifa_verification_method',
            "iSdB7uPZIXX" => 'visit1_mms_distributed',
            "bAl9CXiCPUi" => 'visit1_mms_quantity',
            "GnyAfPh6YMR" => 'visit1_ifa_distributed',
            "IOPldbDM7Zc" => 'visit1_ifa_quantity',
            "ZPbqeSM3zn6" => 'visit1_iron_distributed',
            "IX2KHMC2SPM" => 'visit1_iron_quantity',
            "DVG3CHIPICL" => 'visit1_folic_acid_distributed',
            "Go5lIE8xh6A" => 'visit1_folic_acid_quantity',

            // ------------------ VISIT 2 ------------------
            "saavX9Uq02Z" => 'visit2_date',
            "vJtMhz7jAvZ" => 'visit2_age_of_pregnancy_weeks',
            "ioYUPyLo6ZW" => 'visit2_hb_tested',
            "OB5RuQW56GV" => 'visit2_hb_value',
            "OaXcgufXUfi" => 'visit2_pcv_tested',
            "xU3g5MUQfw7" => 'visit2_pcv_value',
            "ZhKslKMlc0a" => 'visit2_anemia_status',
            "RSnkYXVbYjB" => 'visit2_referred_out',
            "mGWkrn3mtMP" => 'visit2_mms_consumed',
            "B36zeRwANTk" => 'visit2_mms_quantity_consumed',
            "GtPqGLPhOH4" => 'visit2_ifa_consumed',
            "n9rWo7ZeCDE" => 'visit2_ifa_quantity_consumed',
            "XHMDlMBLoMs" => 'visit2_iron_consumed',
            "TYFdehZNbMY" => 'visit2_iron_quantity_consumed',
            "o89PjuOwSsC" => 'visit2_folic_acid_consumed',
            "oejw2KHcPZX" => 'visit2_folic_acid_quantity_consumed',
            "e5pN6bPUd8y" => 'visit2_mms_verification_method',
            "fWqEytlNAVD" => 'visit2_ifa_verification_method',
            "kUerAbqUPyb" => 'visit2_mms_distributed',
            "XgnbzghXe5p" => 'visit2_mms_quantity',
            "UoWnujv84vl" => 'visit2_ifa_distributed',
            "n5GgbhXDQlV" => 'visit2_ifa_quantity',
            "nqnuc3K8wXQ" => 'visit2_iron_distributed',
            "AVDyD1um05l" => 'visit2_iron_quantity',
            "vM6dYoAvUAG" => 'visit2_folic_acid_distributed',
            "py4cfz5laZm" => 'visit2_folic_acid_quantity',

            // ------------------ VISIT 3 ------------------
            "lmtJ9lYoUEf" => 'visit3_date',
            "BpuIHGrsYHy" => 'visit3_age_of_pregnancy_weeks',
            "ckrRaE3uiL3" => 'visit3_hb_tested',
            "GPHGtrCNlzn" => 'visit3_hb_value',
            "c5M0FuOGN7s" => 'visit3_pcv_tested',
            "QHubLgIFsd4" => 'visit3_pcv_value',
            "yALb68EgM3I" => 'visit3_anemia_status',
            "X7mzeKB2Fel" => 'visit3_referred_out',
            "SDG6DDmkPe7" => 'visit3_mms_consumed',
            "C8MMPxf74jr" => 'visit3_mms_quantity_consumed',
            "dIO7GfQNrey" => 'visit3_ifa_consumed',
            "ZvUKi5Xogb5" => 'visit3_ifa_quantity_consumed',
            "j6RVHsKWx0w" => 'visit3_iron_consumed',
            "nXRAQmFSIlL" => 'visit3_iron_quantity_consumed',
            "imiAhU7ikvz" => 'visit3_folic_acid_consumed',
            "ZzTBpDFX2kC" => 'visit3_folic_acid_quantity_consumed',
            "z5WmR6BNWP5" => 'visit3_mms_verification_method',
            "daZW6KlLAGb" => 'visit3_ifa_verification_method',
            "fTy8J8tM4Lu" => 'visit3_mms_distributed',
            "hWOTgeDZdou" => 'visit3_mms_quantity',
            "SG796XTYBXU" => 'visit3_ifa_distributed',
            "NwLktykRdv4" => 'visit3_ifa_quantity',
            "LyLPRT059ul" => 'visit3_iron_distributed',
            "VsKqqqPfyB0" => 'visit3_iron_quantity',
            "ehWkCE1QlRg" => 'visit3_folic_acid_distributed',
            "c1hmRTOweul" => 'visit3_folic_acid_quantity',

            // ------------------ VISIT 4 ------------------
            "B0KZtE8Ls21" => 'visit4_date',
            "akFrrdZHuTz" => 'visit4_age_of_pregnancy_weeks',
            "lTgiJrKMlfX" => 'visit4_hb_tested',
            "DbYj0NGNOZD" => 'visit4_hb_value',
            "nyLk5T16DTW" => 'visit4_pcv_tested',
            "bV2mE0JKCn7" => 'visit4_pcv_value',
            "z4mPLpv2PfV" => 'visit4_anemia_status',
            "kAOPlOymuBp" => 'visit4_referred_out',
            "WfFFCHqL1TU" => 'visit4_mms_consumed',
            "Nu3ogKg1AEh" => 'visit4_mms_quantity_consumed',
            "QzLnGAJQ7Kj" => 'visit4_ifa_consumed',
            "pcjMJGsr1cd" => 'visit4_ifa_quantity_consumed',
            "j00LkKvoPdX" => 'visit4_iron_consumed',
            "uOommATfB1k" => 'visit4_iron_quantity_consumed',
            "Tw7PFAVIToq" => 'visit4_folic_acid_consumed',
            "WbFGlZDiKCD" => 'visit4_folic_acid_quantity_consumed',
            "s0A3P0zguJ3" => 'visit4_mms_verification_method',
            "BdjPg1sjpCz" => 'visit4_ifa_verification_method',
            "rrldhudrzep" => 'visit4_mms_distributed',
            "Af5CmtxaT7g" => 'visit4_mms_quantity',
            "D1tUdodXzVs" => 'visit4_ifa_distributed',
            "VcdXdjmZeGr" => 'visit4_ifa_quantity',
            "vlKai2IDrwh" => 'visit4_iron_distributed',
            "Le5bVhLiTqs" => 'visit4_iron_quantity',
            "U4WyWbJJsfP" => 'visit4_folic_acid_distributed',
            "QuA3n3z74pU" => 'visit4_folic_acid_quantity',

            // ------------------ VISIT 5 ------------------
            "NOAnvV7eRYP" => 'visit5_date',
            "FoF57x1dvDL" => 'visit5_age_of_pregnancy_weeks',
            "k4Zv5mbXaBz" => 'visit5_hb_tested',
            "eSyVMYDYknE" => 'visit5_hb_value',
            "rD7BWkuyiAd" => 'visit5_pcv_tested',
            "Elt2gk0LPEZ" => 'visit5_pcv_value',
            "f5fHcfVsqnw" => 'visit5_anemia_status',
            "TrNXyKyhMGN" => 'visit5_referred_out',
            "zhDH34ByFDE" => 'visit5_mms_consumed',
            "h3WJwhIQM6F" => 'visit5_mms_quantity_consumed',
            "kehfgUfaPH4" => 'visit5_ifa_consumed',
            "PLAMa2suMGt" => 'visit5_ifa_quantity_consumed',
            "zEANbKb0m8Z" => 'visit5_iron_consumed',
            "kyAEYOXR82r" => 'visit5_iron_quantity_consumed',
            "Mat8mukToes" => 'visit5_folic_acid_consumed',
            "yADmBNwfqZr" => 'visit5_folic_acid_quantity_consumed',
            "SLekjjCIGz4" => 'visit5_mms_verification_method',
            "xNVjh3Nzxyl" => 'visit5_ifa_verification_method',
            "rPTQaHNCXON" => 'visit5_mms_distributed',
            "BU8ipOnhz7w" => 'visit5_mms_quantity',
            "uhBndLLB23Z" => 'visit5_ifa_distributed',
            "S2iB8lclzO5" => 'visit5_ifa_quantity',
            "zpjMw8BDlTA" => 'visit5_iron_distributed',
            "YYCFKFdfUiP" => 'visit5_iron_quantity',
            "rMd87POWoKo" => 'visit5_folic_acid_distributed',
            "DpJjV6GyVBO" => 'visit5_folic_acid_quantity',

                    // ------------------ VISIT 6 ------------------
            "RTp5CeWuMYY" => 'visit6_date',
            "dQwcBU9Dqwx" => 'visit6_age_of_pregnancy_weeks',
            "PEvK2pacOhn" => 'visit6_hb_tested',
            "ug00PQxNUec" => 'visit6_hb_value',
            "wbwasPu205R" => 'visit6_pcv_tested',
            "Dpo6n8Qh60b" => 'visit6_pcv_value',
            "dhRqTKhRWvr" => 'visit6_anemia_status',
            "Xf8elyJMLeU" => 'visit6_referred_out',
            "p0ZNBjvDD1O" => 'visit6_mms_consumed',
            "bJsc0PVkTfi" => 'visit6_mms_quantity_consumed',
            "aC5va9fWS2O" => 'visit6_ifa_consumed',
            "p1XWMZHC9dU" => 'visit6_ifa_quantity_consumed',
            "rt4MgP3f0PM" => 'visit6_iron_consumed',
            "ncgX2xSNcuT" => 'visit6_iron_quantity_consumed',
            "FbRZwJa6bMi" => 'visit6_folic_acid_consumed',
            "rjr0pikkq3W" => 'visit6_folic_acid_quantity_consumed',
            "WIK8FcRzlYT" => 'visit6_mms_verification_method',
            "YZnNLYhUmf3" => 'visit6_ifa_verification_method',
            "v9xR8ui8FeF" => 'visit6_mms_distributed',
            "ARv6ywIhflA" => 'visit6_mms_quantity',
            "nd8M0kAAk50" => 'visit6_ifa_distributed',
            "PBgM6yVXYb7" => 'visit6_ifa_quantity',
            "mThLHatli0t" => 'visit6_iron_distributed',
            "F8rG45GcmHc" => 'visit6_iron_quantity',
            "cobFBhVDmlX" => 'visit6_folic_acid_distributed',
            "QrEod7zEsAO" => 'visit6_folic_acid_quantity',

                    // ------------------ VISIT 7 ------------------
            "nWvaik5L4rj" => "visit7_date",
            "P9hnhlhMQp0" => "visit7_age_of_pregnancy_weeks",
            "V1e40jrKrVD" => "visit7_hb_tested",
            "imWWdPmHWNO" => "visit7_hb_value",
            "m7bH8i7rnFe" => "visit7_pcv_tested",
            "DI9tfQl2jat" => "visit7_pcv_value",
            "O7JXoJijbTs" => "visit7_anemia_status",
            "XXB5rYRokz1" => "visit7_referred_out",
            "UHpfIyD4bSl" => "visit7_mms_consumed",
            "FQlDz2GJDsl" => "visit7_mms_quantity_consumed",
            "wEuPA05Gb4X" => "visit7_ifa_consumed",
            "ckHBvZ7JEgo" => "visit7_ifa_quantity_consumed",
            "vTKqfaQKhZ9" => "visit7_iron_consumed",
            "PRZyM733nQt" => "visit7_iron_quantity_consumed",
            "hPv6uVZ1Oho" => "visit7_folic_acid_consumed",
            "ms5uHG8RvyK" => "visit7_folic_acid_quantity_consumed",
            "AYNrU6OrNsA" => "visit7_mms_verification_method",
            "vGG1HidU8lv" => "visit7_ifa_verification_method",
            "mVm0DujXVe8" => "visit7_mms_distributed",
            "LdDv684iXuS" => "visit7_mms_quantity",
            "wDIUTqg6dhU" => "visit7_ifa_distributed",
            "ZxKxKAGezrs" => "visit7_ifa_quantity",
            "MaTwyK8OuVJ" => "visit7_iron_distributed",
            "lS3B5O6h4DN" => "visit7_iron_quantity",
            "FDxsUsqZ91F" => "visit7_folic_acid_distributed",
            "XBnBSo9RaFO" => "visit7_folic_acid_quantity",

            // ------------------ VISIT 8 ------------------
            "aJKxyI63Fnp" => "visit8_date",
            "bSJIz0coZSv" => "visit8_age_of_pregnancy_weeks",
            "UQisB654QHM" => "visit8_hb_tested",
            "wRHZdSN89AM" => "visit8_hb_value",
            "W1EXTD7xVz5" => "visit8_pcv_tested",
            "iGLT9Jqwt94" => "visit8_pcv_value",
            "DEq9wACM0HG" => "visit8_anemia_status",
            "rs1U1LWyUhC" => "visit8_referred_out",
            "Sp8kJwvdh3s" => "visit8_mms_consumed",
            "usOub0MrUTK" => "visit8_mms_quantity_consumed",
            "bozG501wB4t" => "visit8_ifa_consumed",
            "Noi3v9uVkdy" => "visit8_ifa_quantity_consumed",
            "YfMqY6RvlYL" => "visit8_iron_consumed",
            "HQOfGxQb6Yq" => "visit8_iron_quantity_consumed",
            "PwPP2iGZ55Z" => "visit8_folic_acid_consumed",
            "KglQjy9PfMw" => "visit8_folic_acid_quantity_consumed",
            "NvoBZSZ0By9" => "visit8_mms_verification_method",
            "IP3iZNropA0" => "visit8_ifa_verification_method",
            "J9xdagfFVlz" => "visit8_mms_distributed",
            "Bn3mpUFzenJ" => "visit8_mms_quantity",
            "yooYpR1C9YZ" => "visit8_ifa_distributed",
            "RCGDLkqykJG" => "visit8_ifa_quantity",
            "Vkk3BDSJRR2" => "visit8_iron_distributed",
            "dWqJOvNgUp8" => "visit8_iron_quantity",
            "V0JbW2gjJEg" => "visit8_folic_acid_distributed",
            "b8vLGOdDpwQ" => "visit8_folic_acid_quantity",

        ];

        $events = [];

        foreach ($response['events'] as $event) { 
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['event_id']   = $event['event'] ?? '';
            $flat['eventDate']  = substr($event['eventDate'] ?? '', 0, 10);
            $flat['lastUpdated'] = substr($event['lastUpdated'] ?? '', 0, 10);
            $flat['lastUpdated'] = $event['lastUpdated'] ?? 'N/A';

            // Initialize Nigeria orgUnit labels
            $flat['national'] = '';
            $flat['state'] = '';
            $flat['lga'] = '';
            $flat['ward'] = '';
            $flat['facility'] = '';

            // Resolve orgUnit details if available
            if (!empty($event['orgUnit'])) {
                $orgDetails = $this->resolveOrgUnitPathNigeria($event['orgUnit']);
                $flat = array_merge($flat, $orgDetails);
            }

            // Process dataValues
            if (isset($event['dataValues'])) {
                foreach ($event['dataValues'] as $dv) {
                    $de = $dv['dataElement'];
                    if (isset($mapping[$de])) {
                        $value = trim($dv['value']);
                        if (strtolower($value) === 'true') $value = 'Yes';
                        elseif (strtolower($value) === 'false') $value = 'No';
                        $flat[$mapping[$de]] = $value;
                    }
                }
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    /** ---------------- Quaterry Monitoring REPORTS -------------------- **/
    public function QMT_HTC_Events()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [


            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "PtNeFSretxa" => 'anc_register_available',
            "aBo48m57Ira" => 'total_syphilis_pw_anc',
            "mNezyRKD9Ai" => 'anc_register_unavailable_explanation',
            "SdWO5CQo9Nb" => 'anc_alternative_tool',
            "VcC6vC4MUfU" => 'htc_register_available',
            "LIyNMyXmaJU" => 'total_syphilis_pw_htc',
            "djTj0bKewOI" => 'htc_register_unavailable_explanation',
            "FtsADaCplm6" => 'htc_alternative_tool',
            "GJ1iri9KDqS" => 'syphilis_positive-pregnant_wom',

            "rxq3ijc1JMN" => 'fp_apr_total',
            "aBo48m57Ira" => 'fp_apr_test_y',
            "sqxI9CBmKph" => 'fp_apr_test_n',
            "ZZXCXARVt5l" => 'fp_apr_test_mis',
            "VfnlkqsRDSY" => 'fp_apr_res_p',
            "yy0xPWObPHp" => 'fp_apr_res_n',
            "wnPthJmypq3" => 'fp_apr_res_mis',
            "N3eW7zfdOhE" => 'fp_may_total',
            "QutC9YEiDyN" => 'fp_may_test_y',
            "CUY28oKMbvm" => 'fp_may_test_n',
            "GOkCXLrtDcC" => 'fp_may_test_mis',
            "itChxU8EbwU" => 'fp_may_res_p',
            "Tl0F4vEiOgy" => 'fp_may_res_n',
            "tm5iUOb1JPt" => 'fp_may_res_mis',
            "DAQv75lW6CL" => 'fp_jun_total',
            "rGBbAGBJjPV" => 'fp_jun_test_y',
            "Ccf7tKrto1a" => 'fp_jun_test_n',
            "ogc7MleirqU" => 'fp_jun_test_mis',
            "BDMu500SlQx" => 'fp_jun_res_p',
            "czBlkplAP2b" => 'fp_jun_res_n',
            "fy3BGO3GtjT" => 'fp_jun_res_mis',

            "ZOfzX1A3XIs" => 'anc_apr_1st',
            "hML2bDSuSm4" => 'anc_apr_mis',
            "Cx40q3jBewJ" => 'anc_apr_syph',
            "aslZj1W3GPE" => 'anc_apr_bzp',
            "hjH6MNfDtSj" => 'anc_apr_syph_bzp',
            "Lq9aTRvef6d" => 'anc_may_1st',
            "Z5zjjkVCKWr" => 'anc_may_mis',
            "PXAMGQDSNeQ" => 'anc_may_syph',
            "Zf0eF4cEwWU" => 'anc_may_bzp',
            "IlTCi6w0jjk" => 'anc_may_syph_bzp',
            "FDyQsiE4Asu" => 'anc_jun_1st',
            "LRcIX1FJC9c" => 'anc_jun_mis',
            "DH9PhiYlZDT" => 'anc_jun_syph',
            "qWXSXkODQy0" => 'anc_jun_bzp',
            "r8mY05hacjp" => 'anc_jun_syph_bzp',

            "G1au93oY0Sf" => 'f1_initials',
            "sCNlcIeDUwT" => 'f1_reg_no',
            "GeB8A8xxWra" => 'f1_htc_positive',
            "fOMfjqJRBsR" => 'f1_anc_positive',
            "AXL2WroWXPp" => 'f1_test_date',
            "ontm4yzp5VO" => 'f1_chart_traced',
            "lCHimPvtaHT" => 'f1_chart_syphilis',
            "iASHuS91Zdx" => 'f1_discrepancy',
            "MCDvkoc2cIS" => 'f1_bzp_written',
            "goZktTtAqjX" => 'f1_why_no_bzp',
            "hjVPbjxcTZU" => 'f1_bzp_dosage',
            "wHnvV4AJaar" => 'f1_notes',

            "cJ9vp6cJsc8" => 'f2_initials',
            "ZpD3Si78CnX" => 'f2_reg_no',
            "kuE7GAjtnbU" => 'f2_htc_positive',
            "kjwIPjEnLa4" => 'f2_anc_positive',
            "MSbZ33yoqYh" => 'f2_test_date',
            "yPUiuSxIpC7" => 'f2_chart_traced',
            "XVr5BNY33EH" => 'f2_chart_syphilis',
            "pO8hCF3MtPK" => 'f2_discrepancy',
            "y2xW8PBCfyo" => 'f2_bzp_written',
            "L3YeeeTRXnd" => 'f2_f1_why_no_bzp',
            "arUepKHJTgv" => 'f2_bzp_dosage',
            "k1v28f4Mxfo" => 'f2_notes',

            "FtSHZHaiv9a" => 'f3_initials',
            "sKF3Z0GPjSP" => 'f3_reg_no',
            "WoDzMEbxHxR" => 'f3_htc_positive',
            "AnEtFPyjuTa" => 'f3_anc_positive',
            "KSVT3wXk9IJ" => 'f3_test_date',
            "cl17ysxd1RA" => 'f3_chart_traced',
            "rlctgviJSVx" => 'f3_chart_syphilis',
            "WgBQk3haqnm" => 'f3_discrepancy',
            "iuEzRp1v9vd" => 'f3_bzp_written',
            "iE0niJ3ooOq" => 'f3_why_no_bzp',
            "NqeUoTjac4G" => 'f3_bzp_dosage',
            "bNrkmOXhOck" => 'f3_notes',

            "IeSNR1Mqe70" => 'f4_initials',
            "vpkpS59tulV" => 'f4_reg_no',
            "zsgvrrMP5Y7" => 'f4_htc_positive',
            "ieoVtdMdEZw" => 'f4_anc_positive',
            "vmludvLMKb5" => 'f4_test_date',
            "aJAya7dvQSz" => 'f4_chart_traced',
            "nTPO6y5uuOL" => 'f4_chart_syphilis',
            "Rd85q3IdGN2" => 'f4_discrepancy',
            "AOzDBMnVD5K" => 'f4_bzp_written',
            "lAnzi9o7QJq" => 'f4_why_no_bzp',
            "QouZh6BUKdk" => 'f4_bzp_dosage',
            "pvBIg6sQuTs" => 'f4_notes',

            "qS1Y6Edj0xW" => 'f5_initials',
            "WoyPo9CvjIx" => 'f5_reg_no',
            "PQ0qjton8KX" => 'f5_htc_positive',
            "uyZMovJmXhC" => 'f5_anc_positive',
            "JbrcTGbpuil" => 'f5_test_date',
            "rMnXP81kDS0" => 'f5_chart_traced',
            "XRNOWmfeAgA" => 'f5_chart_syphilis',
            "WkagMVTve3f" => 'f5_discrepancy',
            "n1DAql7Mkub" => 'f5_bzp_written',
            "sio4ueNYJUE" => 'f5_why_no_bzp',
            "JeV1B5qLUlD" => 'f5_bzp_dosage',
            "HrVYHwXHrNJ" => 'f5_notes',

            "SJaCsgUxqFm" => 'f6_initials',
            "DFDKbtnZjVk" => 'f6_reg_no',
            "LlSvFVnh1nz" => 'f6_htc_positive',
            "voKU6A7Xh6E" => 'f6_anc_positive',
            "tClr4DAJXlB" => 'f6_test_date',
            "qyZHrema77x" => 'f6_chart_traced',
            "xJyf6qYiInt" => 'f6_chart_syphilis',
            "pLQ8QWm3wjf" => 'f6_discrepancy',
            "kXD2kVLQqJZ" => 'f6_bzp_written',
            "dg7iUTU3WI5" => 'f6_why_no_bzp',
            "z6GmztGi8qh" => 'f6_bzp_dosage',
            "Am4xkr1StMH" => 'f6_notes',

            "ajEJXTw4Lb3" => 'f7_initials',
            "IjKvHaUdHeP" => 'f7_reg_no',
            "WWAkXjGTG6p" => 'f7_htc_positive',
            "HNM752DqHGD" => 'f7_anc_positive',
            "l7MkhMAkiC9" => 'f7_test_date',
            "f9H2aO3tBzi" => 'f7_chart_traced',
            "BY10VD4YXAq" => 'f7_chart_syphilis',
            "SBTDoKSI1Md" => 'f7_discrepancy',
            "P8wbBhQIKCv" => 'f7_bzp_written',
            "lZK9JA9i4td" => 'f7_why_no_bzp',
            "uvp5is5NbAf" => 'f7_bzp_dosage',
            "Iugv8ctU1sa" => 'f7_notes',

            "NoeO9uQZmFt" => 'f8_initials',
            "RI4sNhdrzr5" => 'f8_reg_no',
            "dkGKiYmArH0" => 'f8_htc_positive',
            "hn4YnV6jwMO" => 'f8_anc_positive',
            "fPfoGe8uUhK" => 'f8_test_date',
            "HaZVDBJMAeZ" => 'f8_chart_traced',
            "uEhnbXHsX6L" => 'f8_chart_syphilis',
            "pK3Iex3vO0i" => 'f8_discrepancy',
            "Hx9qlbOHIGO" => 'f8_bzp_written',
            "Wpaz0QyPIaX" => 'f8_why_no_bzp',
            "Cg7K2yIe3UR" => 'f8_bzp_dosage',
            "hZxx9w5kWbM" => 'f8_notes',

            "KvoTAL8B1xz" => 'f9_initials',
            "ebtXfdga1Zn" => 'f9_reg_no',
            "oCcqif0Hqbb" => 'f9_htc_positive',
            "sD4D6blDZKr" => 'f9_anc_positive',
            "UdzTi4BWWKq" => 'f9_test_date',
            "pBwM3XX5q26" => 'f9_chart_traced',
            "VePC56zVCOP" => 'f9_chart_syphilis',
            "ETKyT9d5JOD" => 'f9_discrepancy',
            "AnzJkVRRZfJ" => 'f9_bzp_written',
            "gPmaei6cLYE" => 'f9_why_no_bzp',
            "VivBIzwSE5H" => 'f9_bzp_dosage',
            "x9eyXfPvV0a" => 'f9_notes',

            "kFwTRl5Bxie" => 'f10_initials',
            "MzhSigrw6x6" => 'f10_reg_no',
            "nzuUqWGSn9z" => 'f10_htc_positive',
            "iAQf9zKL6JX" => 'f10_anc_positive',
            "Q34v9ZN85BX" => 'f10_test_date',
            "oupmeKdLG9j" => 'f10_chart_traced',
            "fJyDQ41YPf3" => 'f10_chart_syphilis',
            "g4I2trl8Kss" => 'f10_discrepancy',
            "VXwZAxqYG96" => 'f10_bzp_written',
            "bclSDnEmE7Y" => 'f10_why_no_bzp',
            "MHZ3wuPAPMa" => 'f10_bzp_dosage',
            "IffPM8nI9WE" => 'f10_notes',

            "DHmdC3nYn1x" => 'f11_initials',
            "ETYiYciJgMO" => 'f11_reg_no',
            "DUmibyJZG6j" => 'f11_htc_positive',
            "DFFNQ9kma9l" => 'f11_anc_positive',
            "EsXce8GU82J" => 'f11_test_date',
            "BsT80S6nRI5" => 'f11_hart_traced',
            "jNL5tiGFJwK" => 'f11_chart_syphilis',
            "WmSoYrF3SED" => 'f11_discrepancy',
            "KTQXqutW0VW" => 'f11_bzp_written',
            "eP9mW7q2l82" => 'f11_why_no_bzp',
            "vehjQs8dZVx" => 'f11_bzp_dosage',
            "qtNMATsNUf9" => 'f11_notes',

            "U3ayqVrVlGT" => 'f12_initials',
            "d2KtHlIAPdI" => 'f12_reg_no',
            "F6hrJWyi8wh" => 'f12_htc_positive',
            "rZf3VbbVqUe" => 'f12_anc_positive',
            "MyU2BlYoyTe" => 'f12_test_date',
            "StSV6p1nhlC" => 'f12_chart_traced',
            "ahoX7bp6l2W" => 'f12_chart_syphilis',
            "hVRGTm8HD6V" => 'f12_discrepancy',
            "swr8mQ8PJWL" => 'f12_bzp_written',
            "wbcKjGu6Oud" => 'f12_why_no_bzp',
            "OwTVVz8Ljjx" => 'f12_bzp_dosage',
            "HlFDfiL0BWJ" => 'f12_notes',

            "LOe3GdXwPCi" => 'f13_initials',
            "EbYLADXaNDb" => 'f13_reg_no',
            "Z1w9wCpNGnT" => 'f13_htc_positive',
            "TWHqkENkMi8" => 'f13_anc_positive',
            "vKkNftctenB" => 'f13_test_date',
            "j2ik9QNJ9hm" => 'f13_chart_traced',
            "aEGYnLnIrvl" => 'f13_chart_syphilis',
            "P14zmvQBHGw" => 'f13_discrepancy',
            "zLcoojlvvOB" => 'f13_bzp_written',
            "R5tT9jb91eu" => 'f13_why_no_bzp',
            "bkQAWZUvEO3" => 'f13_bzp_dosage',
            "WPoEJn8BOF1" => 'f13_notes',

            "YPRVL2C7K0I" => 'f14_initials',
            "lESlUtT4pjX" => 'f14_reg_no',
            "CdoTInGGklO" => 'f14_htc_positive',
            "nRzseYnbVG1" => 'f14_anc_positive',
            "lS4YORFDyiq" => 'f14_test_date',
            "PHvdgqHBvsw" => 'f14_chart_traced',
            "ih2FOZjP6uH" => 'f14_chart_syphilis',
            "ATGtzePa4op" => 'f14_discrepancy',
            "I1BBy5bp7aK" => 'f14_bzp_written',
            "dbdLZc7I2h8" => 'f14_why_no_bzp',
            "epAN2p8tDor" => 'f14_bzp_dosage',
            "X603w894WWM" => 'f14_notes',

            "qL132Gx2k2X" => 'f15_initials',
            "jPaXTrKCtJz" => 'f15_reg_no',
            "hkeToZeZFBk" => 'f15_htc_positive',
            "TnWfnmwCDWI" => 'f15_anc_positive',
            "aYvdTDkiFYJ" => 'f15_test_date',
            "lS1ukGEjGju" => 'f15_chart_traced',
            "oUCbTiSQA7U" => 'f15_chart_syphilis',
            "trLs9aMS5de" => 'f15_discrepancy',
            "zd8rXdwMV4y" => 'f15_bzp_written',
            "fKTVIhbQ8vp" => 'f15_why_no_bzp',
            "C5EJooejaOl" => 'f15_bzp_dosage',
            "nUy7qKsK1XN" => 'f15_notes',

            "HBj5SfdoaRa" => 'f16_initials',
            "bXMPDYy4GXc" => 'f16_reg_no',
            "Ph997kawFJR" => 'f16_htc_positive',
            "VthqETxcxKb" => 'f16_anc_positive',
            "GLCzYZ7Ad63" => 'f16_test_date',
            "DaNIFPbKhnH" => 'f16_chart_traced',
            "bdL5loxP7B6" => 'f16_chart_syphilis',
            "kdV079sl0ko" => 'f16_discrepancy',
            "w4cBdn2sRfd" => 'f16_bzp_written',
            "AgU4VqlERwX" => 'f16_why_no_bzp',
            "domyRHV2A9B" => 'f16_bzp_dosage',
            "yO7pS1yS9dO" => 'f16_notes',

            "s0jYgECTovn" => 'f17_initials',
            "DbqVHYTdSiY" => 'f17_reg_no',
            "ul5JYgqqRdr" => 'f17_htc_positive',
            "lMzllbEp5Wy" => 'f17_anc_positive',
            "dXYXsMlG1Do" => 'f17_test_date',
            "ZcIQTshVzgq" => 'f17_chart_traced',
            "ciAZrD7xcd6" => 'f17_chart_syphilis',
            "NojQdyWH0h9" => 'f17_discrepancy',
            "DdwOWe1PRR9" => 'f17_bzp_written',
            "b0tSthFLpkT" => 'f17_why_no_bzp',
            "RrDAH00hibA" => 'f17_bzp_dosage',
            "jqnDAguA5j5" => 'f17_notes',

            "A2BSiMaMx7e" => 'f18_initials',
            "HhO6DZeG6WV" => 'f18_reg_no',
            "dc1HM6niUBP" => 'f18_htc_positive',
            "fCCzitDJ6SY" => 'f18_anc_positive',
            "VDJu2GhYc2Y" => 'f18_test_date',
            "NTQ40DjE7Yd" => 'f18_chart_traced',
            "MCKSgKVTdA6" => 'f18_chart_syphilis',
            "sf3XBb9yJr6" => 'f18_discrepancy',
            "eyUKscs0ELs" => 'f18_bzp_written',
            "Qv3sBShQg6I" => 'f18_why_no_bzp',
            "MntpPalJvdm" => 'f18_bzp_dosage',
            "YWtz8ecvWG4" => 'f18_notes',

            "JtmODqLRXY0" => 'f19_initials',
            "UmOYeP3SJuo" => 'f19_reg_no',
            "CUDUsIBX2lr" => 'f19_htc_positive',
            "ZqcJWL2h1GV" => 'f19_anc_positive',
            "Qe1mwu2jTy7" => 'f19_test_date',
            "uWlYG88nBmi" => 'f19_chart_traced',
            "hhDHyQcIddn" => 'f19_chart_syphilis',
            "mOKiNPbEF8k" => 'f19_discrepancy',
            "anhEju1Kz8m" => 'f19_bzp_written',
            "Dd5X8yq5pC6" => 'f19_why_no_bzp',
            "q5nBLlcKncD" => 'f19_bzp_dosage',
            "J759Eohne08" => 'f19_notes',

            "fNsiBjJ8n7s" => 'f20_initials',
            "KT8fIEHT5Sd" => 'f20_reg_no',
            "YlLTbZId6sh" => 'f20_htc_positive',
            "bsehVrzloCL" => 'f20_anc_positive',
            "f8Gog5TZLJR" => 'f20_test_date',
            "FFl412BaazM" => 'f20_chart_traced',
            "DCViqERk2mX" => 'f20_chart_syphilis',
            "QCNyEYpcOzT" => 'f20_discrepancy',
            "iqdGVqupHbl" => 'f20_bzp_written',
            "F5dI6CBZwhV" => 'f20_why_no_bzp',
            "zaYeQwXPQWS" => 'f20_bzp_dosage',
            "YVye3dmZORv" => 'f20_notes',

            "vTUCPGCQks2" => 'f21_initials',
            "h0OVOksHGm8" => 'f21_reg_no',
            "IwX45sSfb1B" => 'f21_htc_positive',
            "nPBKyLAq3lp" => 'f21_anc_positive',
            "plZycj9Av9G" => 'f21_test_date',
            "DsrDUKlG6GK" => 'f21_chart_traced',
            "USV2oSsm5uJ" => 'f21_chart_syphilis',
            "Cqquclf2oG7" => 'f21_discrepancy',
            "JrHZrXnjLTJ" => 'f21_bzp_written',
            "Ruq1hgw3VfW" => 'f21_why_no_bzp',
            "zRJp8BC15Xo" => 'f21_bzp_dosage',
            "jtlbzLBpxTG" => 'f21_notes',

            "CMUmht5R67T" => 'f22_initials',
            "fnVIXugMutn" => 'f22_reg_no',
            "abGbikq1Z56" => 'f22_htc_positive',
            "T6jmTXqIKkC" => 'f22_anc_positive',
            "hY9SGjYxV0m" => 'f22_test_date',
            "fy4b1C0Bai1" => 'f22_chart_traced',
            "TwoJPPwKlBm" => 'f22_chart_syphilis',
            "eXMAefvKaNl" => 'f22_discrepancy',
            "Rk9DKGyRGYr" => 'f22_bzp_written',
            "q9iVqNNG57d" => 'f22_why_no_bzp',
            "aTQy4NZFD9n" => 'f22_bzp_dosage',
            "lsCdrGlQiFy" => 'f22_notes',

            "DuTkc08Pt0p" => 'f23_initials',
            "jXNgCQOkY7d" => 'f23_reg_no',
            "a8bWZLv4b4N" => 'f23_htc_positive',
            "MYvH45I1DEq" => 'f23_anc_positive',
            "srGj8biCKtT" => 'f23_test_date',
            "o15w1o3jjrk" => 'f23_chart_traced',
            "ERrEyjdyFcO" => 'f23_chart_syphilis',
            "NnVrraDkbts" => 'f23_discrepancy',
            "aECDMB6zeX2" => 'f23_bzp_written',
            "OHz2bhoJPDX" => 'f23_why_no_bzp',
            "mYB4kYfNaRh" => 'f23_bzp_dosage',
            "AIKqVhfJnmm" => 'f23_notes',

            "BFlK8FqB44z" => 'f24_initials',
            "YhpvHnYmOWP" => 'f24_reg_no',
            "gAi74IAub1o" => 'f24_htc_positive',
            "t8s1BgPL5W0" => 'f24_anc_positive',
            "fBqaXcJ8pxF" => 'f24_test_date',
            "Pjfs66x2UPQ" => 'f24_chart_traced',
            "ihlBXW3hWXl" => 'f24_chart_syphilis',
            "vqHfCHqFweF" => 'f24_discrepancy',
            "XiiduF3azJM" => 'f24_bzp_written',
            "RSS5sdPBEGB" => 'f24_why_no_bzp',
            "Xl0Ic7ByGJd" => 'f24_bzp_dosage',
            "Boe6RoQmQQ2" => 'f24_notes',

            "i8VIUQdX8vS" => 'f25_initials',
            "lpsGTwvimVr" => 'f25_reg_no',
            "Lh03xC5LmP8" => 'f25_htc_positive',
            "FaxShgkz1ho" => 'f25_anc_positive',
            "whip0jqZ2Po" => 'f25_test_date',
            "TeebN3rCC4A" => 'f25_chart_traced',
            "oecPtbJZbkz" => 'f25_chart_syphilis',
            "Pt7nFJNqfqr" => 'f25_discrepancy',
            "hTbH53LvBW4" => 'f25_bzp_written',
            "E25YpaShpf2" => 'f25_why_no_bzp',
            "xYvrUby2Ldy" => 'f25_bzp_dosage',
            "J8zKzU97gxD" => 'f25_notes',

            "ePfrR0tZtGU" => 'f26_initials',
            "R49Wb26GsBU" => 'f26_reg_no',
            "Mjli7K9BTeW" => 'f26_htc_positive',
            "m7LGVRxQ35k" => 'f26_anc_positive',
            "A9ZE9saI9Ku" => 'f26_test_date',
            "s2kYuhFGiQQ" => 'f26_chart_traced',
            "SQ8BXozzgso" => 'f26_chart_syphilis',
            "M3KqE0DWhf6" => 'f26_discrepancy',
            "Wx9HUPBhspT" => 'f26_bzp_written',
            "UtXdFP4UK3v" => 'f26_why_no_bzp',
            "ziNt9FxrzU0" => 'f26_bzp_dosage',
            "Sm5dKxm75Kd" => 'f26_notes',

            "SH2SXJAP3U6" => 'f27_initials',
            "XCO4KVLzZMM" => 'f27_reg_no',
            "X0Re6OFZMAe" => 'f27_htc_positive',
            "rez0mKNSe9s" => 'f27_anc_positive',
            "FdvzrrTsqFu" => 'f27_test_date',
            "sba5gkRmH8m" => 'f27_chart_traced',
            "gWtt85zGH1i" => 'f27_chart_syphilis',
            "JuQGXHjtadR" => 'f27_discrepancy',
            "nPUP9yrStik" => 'f27_bzp_written',
            "adX8SEWnAA9" => 'f27_why_no_bzp',
            "iWeiJOMPyVF" => 'f27_bzp_dosage',
            "Tm9qDA90R8y" => 'f27_notes',

            "jz7S5eLucgk" => 'f28_initials',
            "SGti08aO9uW" => 'f28_reg_no',
            "KywtLPZ89iv" => 'f28_htc_positive',
            "binhD283xBD" => 'f28_anc_positive',
            "SIvvAiCJFlb" => 'f28_test_date',
            "DZrOpapojeT" => 'f28_chart_traced',
            "J5fY8UUuhqV" => 'f28_chart_syphilis',
            "hFBaZ5rhdcX" => 'f28_discrepancy',
            "aK4E8ai8vDp" => 'f28_bzp_written',
            "nNCu6hMNKje" => 'f28_why_no_bzp',
            "AE4IClFpoPS" => 'f28_bzp_dosage',
            "F4kSc97gvD9" => 'f28_notes',

            "e9AxR7VQTbJ" => 'f29_initials',
            "sjbf6iQF58S" => 'f29_reg_no',
            "SLbIMT569OZ" => 'f29_htc_positive',
            "ozVlydAeLDq" => 'f29_anc_positive',
            "sHVf1TlYKl6" => 'f29_test_date',
            "m4DrFb9p1Pu" => 'f29_chart_traced',
            "XpWvpGCsMP6" => 'f29_chart_syphilis',
            "PPtv306OQCG" => 'f29_discrepancy',
            "H4AL1z3FNyS" => 'f29_bzp_written',
            "fuq69pKQICo" => 'f29_why_no_bzp',
            "A9V3lGdzoqm" => 'f29_bzp_dosage',
            "Nn8ZGo1B2mX" => 'f29_notes',

            "ps7cdsTy8RO" => 'f30_initials',
            "BQTUm4JtyWv" => 'f30_reg_no',
            "FqCWZmLPERa" => 'f30_htc_positive',
            "euDL0sWJAaY" => 'f30_anc_positive',
            "ZW5wP79qmF4" => 'f30_test_date',
            "nLKctZ0U09f" => 'f30_chart_traced',
            "Gk7smvNN8Xm" => 'f30_chart_syphilis',
            "NaDLga5PPHj" => 'f30_discrepancy',
            "zVZTTZjmVwP" => 'f30_bzp_written',
            "TgTYzwojsrQ" => 'f30_why_no_bzp',
            "X6BYETzoGWG" => 'f30_bzp_dosage',
            "AiWAkBqYEDb" => 'f30_notes',

            "ZKLFORgjyRj" => 'f31_initials',
            "HCznFn3O2uD" => 'f31_reg_no',
            "YIHC4NfEorj" => 'f31_htc_positive',
            "xmOlrl7auBr" => 'f31_anc_positive',
            "F6jwTMa1uWg" => 'f31_test_date',
            "P3oU9r1gojm" => 'f31_chart_traced',
            "t8RvUH6faYR" => 'f31_chart_syphilis',
            "ul3UP2qzWum" => 'f31_discrepancy',
            "s2R2ega1ogH" => 'f31_bzp_written',
            "krdJnLmelso" => 'f31_why_no_bzp',
            "tHNbFntb7Ue" => 'f31_bzp_dosage',
            "QmAiKsRGFru" => 'f31_notes',

            "IYgSSoiE4vU" => 'f32_initials',
            "mPldsLvYIpI" => 'f32_reg_no',
            "fuAymvBnWYK" => 'f32_htc_positive',
            "RzC0mSiqZ1v" => 'f32_anc_positive',
            "MJ6waPF2Dvj" => 'f32_test_date',
            "MXIFQeEYwGu" => 'f32_chart_traced',
            "EplsBOG5lJC" => 'f32_chart_syphilis',
            "zlN6a3GZs9r" => 'f32_discrepancy',
            "Z52NpzFfeSp" => 'f32_bzp_written',
            "tFZWPrYUA1K" => 'f32_why_no_bzp',
            "TYRAVJKeQFd" => 'f32_bzp_dosage',
            "CXMbrHSd3Ys" => 'f32_notes',

            "YFWg4BTUGhh" => 'f33_initials',
            "O7oclr4lLyV" => 'f33_reg_no',
            "lCFvuMmuGlk" => 'f33_htc_positive',
            "pm88ij9SIST" => 'f33_anc_positive',
            "GXVt6LwOqet" => 'f33_test_date',
            "NJJ878UEa0S" => 'f33_chart_traced',
            "qTkjPUsjSxp" => 'f33_chart_syphilis',
            "mQ1bVSEOMot" => 'f33_discrepancy',
            "ZoVb19bC1M0" => 'f33_bzp_written',
            "w8eGpBfrit1" => 'f33_why_no_bzp',
            "J2tAaNVutOi" => 'f33_bzp_dosage',
            "wqWsE4txCtb" => 'f33_notes',

            "F1osYb7fe8r" => 'f34_initials',
            "q7KoeKwX4xW" => 'f34_reg_no',
            "Lil2Dkyu4F7" => 'f34_htc_positive',
            "aKgQZz0I3Hm" => 'f34_anc_positive',
            "KyLgcFSH6nJ" => 'f34_test_date',
            "uIYErFwiy6W" => 'f34_chart_traced',
            "Pddc4oKnwQC" => 'f34_chart_syphilis',
            "hPmcaI0vzyC" => 'f34_discrepancy',
            "wLDszvoROoO" => 'f34_bzp_written',
            "UqUnFJPu8i1" => 'f34_why_no_bzp',
            "ZXVIjWt2IJ2" => 'f34_bzp_dosage',
            "JrNQd8QQav6" => 'f34_notes',

            "lMArgxN3Bfl" => 'f35_initials',
            "LeLa43v1WVr" => 'f35_reg_no',
            "vgX2zNBL8Jd" => 'f35_htc_positive',
            "cDAqUTbRZVS" => 'f35_anc_positive',
            "j4JHzdgIV75" => 'f35_test_date',
            "jKR3mCEiPPE" => 'f35_chart_traced',
            "VqDk0KB6GRC" => 'f35_chart_syphilis',
            "QWfbwK2KFRI" => 'f35_discrepancy',
            "VlDZgainLHt" => 'f35_bzp_written',
            "Eon6Wl7r4K8" => 'f35_why_no_bzp',
            "SvMpFcTo2PW" => 'f35_bzp_dosage',
            "UzaaIDVicuJ" => 'f35_notes',

            "gmoDktSckCh" => 'f36_initials',
            "WTcWd5dj0eX" => 'f36_reg_no',
            "CgaH4GVTFa1" => 'f36_htc_positive',
            "pPN9icd0xGM" => 'f36_anc_positive',
            "NPj5p61iV27" => 'f36_test_date',
            "ntq8JdawJJM" => 'f36_chart_traced',
            "GpPk7No2qAL" => 'f36_chart_syphilis',
            "Fo2wiSctesK" => 'f36_discrepancy',
            "qmeHNM3xemb" => 'f36_bzp_written',
            "mxarrVCNrhS" => 'f36_why_no_bzp',
            "D2lL0Tugy3w" => 'f36_bzp_dosage',
            "uoDsJpaRbYv" => 'f36_notes',

            "K3m1kKD75VZ" => 'f37_initials',
            "nkDEgBJvsrc" => 'f37_reg_no',
            "F6B9wE060wH" => 'f37_htc_positive',
            "g0GjFD9bUGW" => 'f37_anc_positive',
            "HaHpNSMZCDX" => 'f37_test_date',
            "PKQdgLIofvW" => 'f37_chart_traced',
            "JNV7J2PWbt7" => 'f37_chart_syphilis',
            "mObCFgBRo55" => 'f37_discrepancy',
            "SEDoe4qIBZF" => 'f37_bzp_written',
            "yNe982fQU6v" => 'f37_why_no_bzp',
            "V0UdG7H3QPu" => 'f37_bzp_dosage',
            "witcJ9AYbbI" => 'f37_notes',

            "LLz2wgmgvuM" => 'f38_initials',
            "oPKBwLNK6Rs" => 'f38_reg_no',
            "Dynwm8FvypZ" => 'f38_htc_positive',
            "Ba9quDDo1Bm" => 'f38_anc_positive',
            "dOUhYaRDsYq" => 'f38_test_date',
            "iQ6G9VoDrdM" => 'f38_chart_traced',
            "Glbwf86vchX" => 'f38_chart_syphilis',
            "E3xUSkalZvq" => 'f38_discrepancy',
            "uUml9eqiRqY" => 'f38_bzp_written',
            "l13jSbM2ZhH" => 'f38_why_no_bzp',
            "WObmXHeFzCT" => 'f38_bzp_dosage',
            "HfWiIXue72U" => 'f38_notes',

            "EV9M6Ku9Q3s" => 'f39_initials',
            "NdxlS9YtOcd" => 'f39_reg_no',
            "YIPqyK8Vscu" => 'f39_htc_positive',
            "AWE9kEfzSwA" => 'f39_anc_positive',
            "EhxD7qilI4B" => 'f39_test_date',
            "ilSs2MjUFPo" => 'f39_chart_traced',
            "tvs1yoEp7qT" => 'f39_chart_syphilis',
            "pO16Q50bHFC" => 'f39_discrepancy',
            "exDO0Ol2YPz" => 'f39_bzp_written',
            "zdPtJfdF6sy" => 'f39_why_no_bzp',
            "p9eq3aEVYrR" => 'f39_bzp_dosage',
            "r7qQBRYagWh" => 'f39_notes',

            "MXWoqLprPzy" => 'f40_initials',
            "L5xjiiQhYeP" => 'f40_reg_no',
            "Uzfs4k2NWJG" => 'f40_htc_positive',
            "yxdIwro7vqd" => 'f40_anc_positive',
            "l0CW1mKZrRT" => 'f40_test_date',
            "aFylzrrpndM" => 'f40_chart_traced',
            "FOo8Mu6pw8S" => 'f40_chart_syphilis',
            "fBv5MiFQxhV" => 'f40_discrepancy',
            "pQH7UpOYY0y" => 'f40_bzp_written',
            "eDUtL3jgurV" => 'f40_why_no_bzp',
            "p3dFzGI8XyW" => 'f40_bzp_dosage',
            "CGPEwyRctuL" => 'f40_notes',


        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['lastUpdated'] = substr($event['lastUpdated'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = trim($dv['value']);
                    if (strtolower($value) === 'true') $value = 'Yes';
                    elseif (strtolower($value) === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }

    public function QMT_STOCK_Events()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [


            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',

            "hlRFxdVbmcD" => 'visited_stockroom',
            "VRNN75i9Jrg" => 'stock_explain_why_not',
            "tQhXXfMiJzy" => 'stock_hiv_syphilis_dual_test',
            "XSZpD0LtwMv" => 'stock_dual_test_expiry',
            "ZYRssdmwHQ5" => 'stock_syphilis_rapid_test',
            "jV0RGfOvenu" => 'stock_syphilis_test_expiry',
            "Vbd75f2YA3y" => 'stock_hiv_determine',
            "eksOEsF6zoT" => 'stock_hiv_determine_expiry',
            "aEr9bdhScTe" => 'stock_hiv_bioline',
            "gG4SDo1P2yc" => 'stock_hiv_bioline_expiry',
            "eJ6TeS8VUeG" => 'stock_hiv_unigold',
            "sx3gqeFN3GI" => 'stock_hiv_unigold_expiry',
            "eGA4JJqbSFj" => 'stock_bzp_penicillin',
            "zXrB9MxkzsH" => 'stock_bzp_penicillin_expiry',
            
            "Drmdri2R2d8" => 'lab_visited_lab',                  
            "F5UAsXJQTqo" => 'lab_explain_why_not',              
            "qcy5fDjefX9" => 'lab_hiv_syphilis_dual_test',     
            "NmaBixHrnjO" => 'lab_dual_test_expiry',            
            "ao9ZdB1ror5" => 'lab_syphilis_rapid_test',          
            "ekApwC5T9ju" => 'lab_syphilis_test_expiry',         
            "v00OVNFqpx2" => 'lab_hiv_determine',               
            "Z3ETC4eZGPb" => 'lab_hiv_determine_expiry',        
            "if2H47j26hy" => 'lab_hiv_bioline',                 
            "v3VU5pvJQko" => 'lab_hiv_bioline_expiry',          
            "Wbuqkkvimrp" => 'lab_hiv_unigold',                
            "QfuuFX3VWih" => 'lab_hiv_unigold_expiry',            
            "AUFHb6bhZMw" => 'lab_bzp_penicillin',                 
            "W6M2xKFAhwT" => 'lab_bzp_penicillin_expiry', 

            "zZgQO6CNQGN" => 'visited_pharmacy',
            "MBqEsKu05Od" => 'dis_explain_why_not',            
            "ClpXRd29EAC" => 'dis_hiv_syphilis_dual_test',     
            "w9rrVPPuQwz" => 'dis_dual_test_expiry',           
            "a7IccjVjbhd" => 'dis_syphilis_rapid_test',        
            "G4yZ8Akkdpe" => 'dis_syphilis_test_expiry',       
            "KFTsapWx57v" => 'dis_hiv_determine',             
            "RtTq6zFBUbG" => 'dis_hiv_determine_expiry',       
            "MmocfrZ79Ea" => 'dis_hiv_bioline',                 
            "HxAnHQGCPeG" => 'dis_hiv_bioline_expiry',          
            "Wbuqkkvimrp" => 'dis_hiv_unigold',                 
            "xpMa4sivoT2" => 'dis_hiv_unigold_expiry',           
            "LCjZW0T6g0J" => 'dis_bzp_penicillin',               
            "WZDojyZOxma" => 'dis_bzp_penicillin_expiry', 

            "hFFVILcxLfr" => 'visited_counselling_testing',  
            "QcgNuSr00P5" => 'couns_explain_why_not',                
            "S9vaIJnZanS" => 'couns_hiv_syphilis_dual_test',        
            "eVkQBNVxMqA" => 'couns_dual_test_expiry',              
            "L7S8lORxdyb" => 'couns_syphilis_rapid_test',            
            "Kgzcvl1jPt3" => 'couns_syphilis_test_expiry',          
            "m5kJ1XeQJQb" => 'couns_hiv_determine',                 
            "WGOERnVgNuS" => 'couns_hiv_determine_expiry',          
            "PJq8pXs5aW1" => 'couns_hiv_bioline',                     
            "Vx2ASX66Ydj" => 'couns_hiv_bioline_expiry',             
            "sazyoAwlKNn" => 'couns_hiv_unigold',                    
            "W65qGuPkiwF" => 'couns_hiv_unigold_expiry',              
            "NwzQup2etCD" => 'couns_bzp_penicillin',                 
            "jfTP1n87VfY" => 'couns_bzp_penicillin_expiry', 

            "FCdEczmws8m" => 'visited_injection_room',        
            "Ph4SDQKkVXN" => 'inj_explain_why_not',               
            "XzcOMpV5UuQ" => 'inj_hiv_syphilis_dual_test',        
            "gNjGI3Q5vir" => 'inj_dual_test_expiry',               
            "F0fDpCFd0hC" => 'inj_syphilis_rapid_test',            
            "So9AFdCzUfk" => 'inj_syphilis_test_expiry',           
            "dQ0LMNqaf1Y" => 'inj_hiv_determine',                 
            "CdvQjVZOkdC" => 'inj_hiv_determine_expiry',           
            "CwuN59FElft" => 'inj_hiv_bioline',                     
            "YpqI34tmM8c" => 'inj_hiv_bioline_expiry',              
            "M2BmIbyw4BT" => 'inj_hiv_unigold',                    
            "CbJlc39wX2Q" => 'inj_hiv_unigold_expiry',              
            "kN23jwWluJW" => 'inj_bzp_penicillin',                  
            "JQUpeJuQJyQ" => 'inj_bzp_penicillin_expiry', 

            "TGyX7VgiJ6r" => 'visited_anc_room_1',           
            "srtrkBDFGZV" => 'anc1_explain_why_not',               
            "o17IKQ5cGWO" => 'anc1_hiv_syphilis_dual_test',       
            "LXawxsfsP5i" => 'anc1_dual_test_expiry',             
            "hgyoD6S33FR" => 'anc1_syphilis_rapid_test',           
            "nH1EMKGjDYj" => 'anc1_syphilis_test_expiry',          
            "Zdt8XuxE0fU" => 'anc1_hiv_determine',                 
            "Sm4M0f7uGjG" => 'anc1_hiv_determine_expiry',           
            "HQCTRtxz1UF" => 'anc1_hiv_bioline',                    
            "MnAZjH2DWxu" => 'anc1_hiv_bioline_expiry',              
            "CvqzCIP9P5N" => 'anc1_hiv_unigold',                   
            "JG37Ime5mwO" => 'anc1_hiv_unigold_expiry',             
            "zLYLjz9pe2l" => 'anc1_bzp_penicillin',                  
            "MrXLoVkC5Zr" => 'anc1_bzp_penicillin_expiry',  

            "diMHtNrLnMs" => 'visited_anc_room_2',           
            "ewI9DzcPBFN" => 'anc2_explain_why_not',               
            "ZyxXbuX0Ixx" => 'anc2_hiv_syphilis_dual_test',       
            "B2d3SapR9U1" => 'anc2_dual_test_expiry',              
            "Oyn4XArhWMC" => 'anc2_syphilis_rapid_test',           
            "RAUQOAvztAJ" => 'anc2_syphilis_test_expiry',          
            "HeGoqudcWen" => 'anc2_hiv_determine',                 
            "s82lBNsU1HK" => 'anc2_hiv_determine_expiry',        
            "ugcN04BtCKH" => 'anc2_hiv_bioline',                   
            "Pb3rCmnThKU" => 'anc2_hiv_bioline_expiry',            
            "HVjVVe91fAd" => 'anc2_hiv_unigold',                   
            "eShoVH98Y0T" => 'anc2_hiv_unigold_expiry',            
            "moJzzggD5ec" => 'anc2_bzp_penicillin',                
            "Ev8Kzu7xnrT" => 'anc2_bzp_penicillin_expiry', 

            "RuWQXQ1H8M9" => 'visited_anc_room_3',            
            "aUVbdLfUBMM" => 'anc3_explain_why_not',              
            "G1xdh2o1iSg" => 'anc3_hiv_syphilis_dual_test',        
            "AJ8uoF5jyWu" => 'anc3_dual_test_expiry',               
            "ZzFeFsjoL6A" => 'anc3_syphilis_rapid_test',            
            "ZBZel4JKHST" => 'anc3_syphilis_test_expiry',           
            "inlNhmkMCfK" => 'anc3_hiv_determine',                 
            "m72PbC8Zcie" => 'anc3_hiv_determine_expiry',           
            "zKN1Uuh5a9T" => 'anc3_hiv_bioline',                  
            "eOs5VPyyUxr" => 'anc3_hiv_bioline_expiry',            
            "QumjVwaaUtn" => 'anc3_hiv_unigold',                 
            "rQGrIj9VFFv" => 'anc3_hiv_unigold_expiry',          
            "JDyiY84IpL3" => 'anc3_bzp_penicillin',              
            "QjFh9s8csoR" => 'anc3_bzp_penicillin_expiry', 

            "KrBzPbdGZ2X" => 'visited_anc_room_4',             
            "fuAuKFzRNA0" => 'anc4_explain_why_not',                
            "yVf7HYoBpyz" => 'anc4_hiv_syphilis_dual_test',        
            "k2kTv42AHKg" => 'anc4_dual_test_expiry',              
            "ZYRssdmwHQ5" => 'anc4_syphilis_rapid_test',            
            "G2kbTFMNVfd" => 'anc4_syphilis_test_expiry',           
            "Nyw0TN9y58j" => 'anc4_hiv_determine',                  
            "ne4mJSNXo1b" => 'anc4_hiv_determine_expiry',           
            "ZHCGu9pjFck" => 'anc4_hiv_bioline',                    
            "EHOVwZ8AJm0" => 'anc4_hiv_bioline_expiry',             
            "zIcMgz12Pk8" => 'anc4_hiv_unigold',                    
            "XFUdfLIuL3Q" => 'anc4_hiv_unigold_expiry',            
            "f8ySMaliQTc" => 'anc4_bzp_penicillin',                 
            "hBQGVZdkhxB" => 'anc4_bzp_penicillin_expiry',

            "aIPZHd3K92j" => 'visited_other_rooms',          
            "cJgbsJo8ddh" => 'other_please_specify_other_room',    
            "D2R3gFZbxpf" => 'other_hiv_syphilis_dual_test',       
            "AUQzx5xsjCK" => 'other_dual_test_expiry',             
            "JScK7rsW4LM" => 'other_syphilis_rapid_test',        
            "LOqDuMKZzvW" => 'other_syphilis_test_expiry',         
            "nWbs55GU6AT" => 'other_hiv_determine',               
            "ROtQIET4Ymy" => 'other_hiv_determine_expiry',        
            "eJ1EhT2iBAG" => 'other_hiv_bioline',                 
            "VNzZQ9FJ39P" => 'other_hiv_bioline_expiry',          
            "EhQji287MmG" => 'other_hiv_unigold',               
            "Z698Whgnr5p" => 'other_hiv_unigold_expiry',           
            "iQbOK2kctub" => 'other_bzp_penicillin',               
            "wYGD2VsRnYW" => 'other_bzp_penicillin_expiry',  

            "Kea9QmFpYri" => "out_of_stock_dual_test",
            "UiI8pNTTXzV" => "out_of_stock_syphilis_only",
            "SCcDL9sRxns" => "unable_to_test_syphilis",
            "NZjdQ8qVhaY" => "syphilis_stockout_duration",
            "hWYUgSRL6mT" => "unable_to_treat_syphilis",
            "jf2T7qkeyAw" => "penicillin_stockout_duration",
            "f6DWw28C8Oy" => "review_record_yes_no",
            "Zom5sBJ8bbv" => "explain_why_not",
            "LGTApxmff70" => "which_record_reviewed",
            "rrCoREy2JjV" => "other_record_specify",
            "QiaQticmPnI" => "record_indicates_stockout",
            "bLc9Jofl3T0" => "stockout_start_date",
            "tehWprheDUZ" => "stockout_end_date",
            "ks9TjtNPGar" => "stockout_not_ended",
            "AniF0046p0e" => "second_stockout",
            "qQPStZ08bKz" => "unexpired_penicillin_found",
            "EIgwQPsxELz" => "new_stock_received_date",
            "ZaCRLQ7PTZp" => "second_stockout_start_date",
            "sCCZPJBxRK1" => "second_stockout_end_date",
            "hZ24fvpLKUH" => "second_stockout_not_ended",
            "RRApAZVMW8W" => "review_written_record",
            "ieYw6uKUpRS" => "client1_initials_regno",
            "pWknIoHkhzV" => "client1_facility_report",
            "rYvUmpYfgq1" => "client2_initials_regno",
            "dzt8PwwsGbG" => "client2_facility_report",
            "SKfWNh4xTD9" => "client3_initials_regno",
            "g9n5MVEFuE9" => "client3_facility_report",
            "LXH6mUyVBxb" => "client4_initials_regno",
            "stmfJazvuO6" => "client4_facility_report",
            "i3mfvPzwAtc" => "client5_initials_regno",
            "TRcFmDcnkFv" => "client5_facility_report",
        

        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['lastUpdated'] = substr($event['lastUpdated'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = trim($dv['value']);
                    if (strtolower($value) === 'true') $value = 'Yes';
                    elseif (strtolower($value) === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }

        /** ---------------- MMS Pilot Facility Site Supervision REPORTS -------------------- **/
    public function Mms_Site_Sup_Events()
    {
        $rawData = $this->fetchData('gpkxBugayWk'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
                "pWHa1OJa1eu" => "start_time",
                "Ixxf1PuGgNI" => "end_time",
                "ivFSQqA5CPB" => "anc_staff_available",
                "Hj2nnpHDw00" => "reporting_period",
                "vz2lTDobAgt" => "mms_training_last_year",
                "hF1PGFBVtIj" => "benefits_r1",
                "vb6uhKUlLLs" => "benefits_elab_r1",
                "uUR3Cno8qcF" => "side_effects_r1",
                "eN5qjOPO7On" => "side_effects_comment_r1",
                "x1jHsPTyEbp" => "mms_dosage_r1",
                "eKg6SGd758d" => "mms_dosage_comment_r1",
                "EXZPRx4unEH" => "anemia_visits_r1",
                "p7OojZGEUpY" => "anemia_visits_elab_r1",
                "U9Dg5d4aiCJ" => "treatment_mild_r1",
                "jPpGHJghGdj" => "treatment_severe_r1",
                "WOXArGT7IIN" => "benefits_r2",
                "YpuZIsAumsy" => "benefits_elab_r2",
                "Dv3uzku2G3M" => "side_effects_r2",
                "IQLEYWMbYIc" => "side_effects_comment_r2",
                "vw8ZKi5Rn0R" => "mms_dosage_r2",
                "F6uKoUZLoGT" => "mms_dosage_comment_r2",
                "N4zvToxE1kn" => "anemia_visits_r2",
                "PA5cCjCLlOv" => "anemia_visits_elab_r2",
                "heVuDx1dusI" => "treatment_mild_r2",
                "AwzOfdjANOC" => "treatment_severe_r2",

                "PQMUTObqfHN" => "new_anc_pct_register",
                "Sky8mRs5B4y" => "new_anc_count_ifa",
                "DZ7LVsiu7HF" => "new_anc_count_anc",
                "qFdytAeCnQm" => "anc_pct_tested_anemia",
                "vafcVgTw98g" => "anc_count_tested_anemia",
                "DprWtaY2LPX" => "anc_count_ifa_register",
                "rAGYuFTrcRm" => "anc_pct_received_mms_any",
                "KSLrtL7lJfg" => "anc_count_received_mms_any",
                "ul9HfV3ioPs" => "anc_pct_received_mms_full",
                "VBlMMXdlpog" => "anc_count_received_mms_full",
                "Qd5WRix5Qvy" => "anc_count_mild_moderate_anemia",
                "oGGit6AKB7Z" => "anc_pct_anemia_mms_iron",
                "o8XhoChh5ic" => "anc_count_anemia_mms_iron",
                "bUCW0PaHtTB" => "repeat_pct_bw_verified",
                "aEqt3UyLvdv" => "repeat_count_bw_verified",
                "fDHfkXHqqEt" => "repeat_count_visits",
                
                "udtp4Pvh2Qs" => "pw1_mms",
                "HJF8V4xfeSB" => "pw1_recent",
                "uXayANxDVY8" => "pw1_second",
                "nlkR6PXmhae" => "pw1_days",

                "nXT4vbu3PKk" => "pw2_mms",
                "R9SWazh2ekj" => "pw2_recent",
                "UqPlGhFi7gI" => "pw2_second",
                "gndImEOPcO4" => "pw2_days",

                "S0UAL7pgXoN" => "pw3_mms",
                "Cm7N8wTht6z" => "pw3_recent",
                "l0A8Lh9CfUV" => "pw3_second",
                "msfLWHFC4f0" => "pw3_days",

                "SQaCFhQUyGl" => "pw4_mms",
                "OjxPRgXGaJb" => "pw4_recent",
                "lC2IZckeYli" => "pw4_second",
                "W2T6V4kdBXP" => "pw4_days",

                "vmtSmszzcr5" => "pw5_mms",
                "JcunBtRbHCI" => "pw5_recent",
                "eVvwcAJmo8D" => "pw5_second",
                "MHGCL6BmImj" => "pw5_days",

                "FV8tgw5DFy1" => "pw6_mms",
                "fUUBM0WdWZR" => "pw6_recent",
                "Mem8MAljONV" => "pw6_second",
                "cAUj3UXXERb" => "pw6_days",

                "7mudkQlLM1" => "pw7_mms",
                "sLveQMYtLXt" => "pw7_recent",
                "okDkd9AdDzq" => "pw7_second",
                "hJ11cInLPDa" => "pw7_days",

                "aa07El9kvM2" => "pw8_mms",
                "p5xf9xTwz4q" => "pw8_recent",
                "kselAI0nevl" => "pw8_second",
                "cElCzJ2Jksq" => "pw8_days",

                "BnBbpGI2fLs" => "pw9_mms",
                "DZrvfJ8poke" => "pw9_recent",
                "OKinbXytB9A" => "pw9_second",
                "tGftRzGS8zV" => "pw9_days",

                "AjBfi3yALEc" => "pw10_mms",
                "d6sgCtZ8zr9" => "pw10_recent",
                "aZCBLA6axsb" => "pw10_second",
                "OrGPNpLs5i0" => "pw10_days",

                "ULduyVvpJWM" => "total_mms",

                "pGaSUgTjUtV" => "is_facility_using_ifas_mms_register",
                "JNxtTeVcoZF" => "are_staff_capturing_mms_data",
                "uVuNnf9nbxc" => "observed_data_recording_errors",
                "fCaQq9lOK6B" => "observed_data_recording_errors_elaborate",
                "O2StQenVZ99" => "pregnant_women_forgot_bottles",
                "csZFQ8AD4mQ" => "bottle_weighing_too_time_consuming",
                "yM0PR4AmRVP" => "other_specify_3_4c",
                "FduTEeqn2r1" => "other_specify_3_4ci",
                "oSmno4Tx7cC" => "does_not_know_3_4d",

                "QgLZspbYwos" => "low_or_no_mms_supply_4_1a",
                "CcS4ixCDmZE" => "staff_did_not_know_recommendation_4_1b",
                "a1iUr6y8Xlf" => "refusals_by_pregnant_women_4_1c",
                "QCpwbhbY8wZ" => "ifa_not_priority_for_staff_4_1d",
                "KRp7hmCeGrl" => "others_specify_4_1e",
                "lUNiJ2duWrJ" => "others_specify_4_1ei",
                "mrtFzVJ1Ynm" => "low_or_no_mms_supply_4_2a",
                "qo6Y1dkX3NF" => "staff_did_not_know_recommendation_4_2b",
                "E7nqEZZRtNl" => "refusals_by_pregnant_women_4_2c",
                "fRnuRuxChDU" => "mms_not_priority_for_staff_4_2d",
                "VZ4Z45c2MWJ" => "other_specify_4_2e",
                "dkvvwZVBEJJ" => "other_specify_4_2ei",

                "NnwPGLw9eaJ" => "facility_using_correct_hb_thresholds_5_1a",
                "OHpg2n9cjJm" => "facility_using_correct_pcv_thresholds_5_1b",
                "e0xgxP6OQZB" => "incorrect_thresholds_5_1c",
                "jEUzTozaMyZ" => "staff_not_testing_anemia_first_contact_5_2a",
                "kBkuJz2x6Lc" => "no_equipment_to_test_anemia_5_2b",
                "MElIG89D9RQ" => "symptom_screening_only_5_2c",
                "sxUIQjUgByX" => "testing_but_not_recording_5_2d",
                "h90KZIPli1X" => "other_specify_5_2e",
                "CRT11l1lRxC" => "other_specify_5_2ei",
                "xGOt7rdwpaV" => "low_or_no_mms_supply_5_4a",
                "dqNQhijhOkC" => "low_or_no_iron_supply_5_4b",
                "Ok1EpWL0nOJ" => "staff_did_not_know_recommendation_5_4c",
                "h6RHlpxwYsA" => "other_specify_5_4f",
                "uFRE6byy3Nw" => "other_specify_5_4fi",

                "nU8F1TAfLNA" => "mms_flip_chart_in_use_6_1",
                "l1XTlSk4oXF" => "one_on_one_counseling_first_visit_6_2",
                "JlUBAApegYW" => "group_counseling_includes_mms_6_3",
                "rbDBl9DJfmg" => "mms_benefits_6_4a",
                "BBrpeRmZu7j" => "mms_side_effects_6_4b",
                "He4mAsgxMxh" => "mms_dosing_schedule_6_4c",
                "acyI94hFSym" => "importance_of_mms_adherence_6_4d",
                "FdUUOsF2ItN" => "none_of_the_topics_covered_6_4e",

                "fxZkQad4ThR" => "bin_card_for_mms_stock_7_1",
                "tZja9jekKOS" => "mms_in_stock_7_2",
                "wpomjErlkKv" => "mms_expiration_date_7_3b",
                "MKnaKYmhUiv" => "mms_bottles_in_stock_7_3a",
                "WaEyzBsbQ4F" => "mms_one_month_supply_7_4a",
                "mxt7ayuoxyZ" => "mms_one_month_supply_no_reason_7_4b",
                "rprWbrs4nVb" => "no_iron_tablets_7_5c",
                "EqHpNeHFqDH" => "yes_iron_tablets_7_5a",
                "fJxETdzjHx6" => "iron_or_ifa_in_stock_7_6",
                "ZJNRbB7pRIv" => "iron_or_ifa_one_month_supply_7_7",
                "ycEagb1ICtv" => "iron_or_ifa_one_month_supply_no_reason_7_7a",
                "XecGGTZLRn5" => "mms_stockout_count_last_3_months_7_8a",
                "MRjxLN1RlnN" => "mms_stockout_cause_7_8b",
                "C417plvr1YX" => "iron_stockout_count_last_3_months_7_9a",
                "vJx5shk76ae" => "iron_stockout_cause_7_9b",

                "Ebud2p9EzHV" => "section1_respondent1_overall_score",
                "OSLflAergYE" => "section1_respondent2_overall_score",
                "D5USRqojnia" => "section1_overall_score",
                "X2kg8gj40If" => "section2_overall_score",
                "t4hX74TjnLe" => "section3_overall_score",
                "z67ltMGBkXS" => "section4_overall_score",
                "CZqbpMf9rXv" => "section5_overall_score",
                "wWGHEmDUAxT" => "section6_overall_score",
                "RnKQt8A6uD0" => "section7_overall_score",
                "q3KyYw64EH2" => "other_concerns_challenges_successes_8_1",
                "UXEgT3a9izs" => "clear_image_of_action_plan",

                'pxSuyJYWACz' => '9.1 Health care worker knowledge',
                'u1Hbo5sfN5d' => '9.1.a Score',
                'neCLMuIq2MB' => '9.1.b Description of Problem/Challenge(s)',
                'wBcXT4WsDFq' => '9.1.c Proposed Solution/Intervention',
                'o8ZZJ0v4gGv' => '9.1.d Responsible',
                'vciMXBfzVrZ' => '9.1.e Issue Resolved? (fill on subsequent visit)',

                'pYSkvKVhd8m' => '9.2 Data Checks',
                'QFvhrzTCnBH' => '9.2.a Score',
                'qjS7AFrunPV' => '9.2.b Description of Problem/Challenge(s)',
                'hHxv37rGdTi' => '9.2.c Proposed Solution/Intervention',
                'mqEim25cw4d' => '9.2.d Responsible',
                'FjqRmfiGJFm' => '9.2.e Issue Resolved? (fill on subsequent visit)',

                'YTYsOL65gAL' => '9.3 Recording and reporting',
                'x8xMHMznqYM' => '9.3.a Score',
                'lof1KfQ4ooy' => '9.3.b Description of Problem/Challenge(s)',
                'hmP5U50sQUV' => '9.3.c Proposed Solution/Intervention',
                'zsdnQbeA1Ck' => '9.3.d Responsible',
                'XsV21maLy1W' => '9.3.e Issue Resolved? (fill on subsequent visit)',

                'dg0CpziB9ot' => '9.4 Distribution practices',
                'UpEXEA7QeAd' => '9.4.a Score',
                'Soq1yqgo8Aw' => '9.4.b Description of Problem/Challenge(s)',
                'iR7vLDZw04T' => '9.4.c Proposed Solution/Intervention',
                'sjasXQqoEhp' => '9.4.d Responsible',
                'ipONGkmIN7K' => '9.4.e Issue Resolved? (fill on subsequent visit)',

                'npJR67VR7qW' => '9.5 Anemia testing and management',
                'K5Vmmn4rbQM' => '9.5.a Score',
                'g6D2kGHZbVe' => '9.5.b Description of Problem/Challenge(s)',
                'jTupShK50zK' => '9.5.c Proposed Solution/Intervention',
                'kOT8xh8Mdyf' => '9.5.d Responsible',
                'sahjVd0CYCb' => '9.5.e Issue Resolved? (fill on subsequent visit)',

                'bOicIoeOZ8o' => '9.6 Counseling',
                'Od7Rv0d6cyW' => '9.6.a Score',
                'qLcvTXAz7pu' => '9.6.b Description of Problem/Challenge(s)',
                'XkqkLaGWcDQ' => '9.6.c Proposed Solution/Intervention',
                'jieDbgAOotS' => '9.6.d Responsible',
                'R2ypFAE5vx7' => '9.6.e Issue Resolved? (fill on subsequent visit)',

                'HBaDz6uc0yB' => '9.7 Stock management',
                'XsxnFrwduP7' => '9.7.a Score',
                'S0s06lro1YD' => '9.7.b Description of Problem/Challenge(s)',
                'WLq8jZYybD2' => '9.7.c Proposed Solution/Intervention',
                'ZcZLH5QnNBu' => '9.7.d Responsible',
                'B1rqWvfugsB' => '9.7.e Issue Resolved? (fill on subsequent visit)',

                'dJyPG0U6AXm' => '9.8 Other',
                'z9V8cPB8B76' => '9.8.a Score',
                'sTAvvGSDiz3' => '9.8.b Description of Problem/Challenge(s)',
                'bTsCnMLCYfq' => '9.8.c Proposed Solution/Intervention',
                'NJBBSh7Dr6m' => '9.8.d Responsible',
                'YVB57znT3kK' => '9.8.e Issue Resolved? (fill on subsequent visit)',

                'ikhkTxvRLnT' => '9.9 Adherence by pregnant women',
                'hcOo5Gy4b8P' => '9.9.a Score',
                'ExwJsQ4FmWo' => '9.9.b Description of Problem/Challenge(s)',
                'cUOzBiYSsFR' => '9.9.c Proposed Solution/Intervention',
                'atRT0VCZB1T' => '9.9.d Responsible',
                'uFlj6uhpGyk' => '9.9.e Issue Resolved? (fill on subsequent visit)',
                
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['lastUpdated'] = substr($event['lastUpdated'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = trim($dv['value']);
                    if (strtolower($value) === 'true') $value = 'Yes';
                    elseif (strtolower($value) === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    
}
}