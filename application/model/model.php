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
    public function QMT_ANC_Events()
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

            'f1_initials' => 'G1au93oY0Sf',
            'f1_reg_no' => 'sCNlcIeDUwT',
            'f1_htc_positive' => 'GeB8A8xxWra',
            'f1_anc_positive' => 'fOMfjqJRBsR',
            'f1_test_date' => 'AXL2WroWXPp',
            'f1_chart_traced' => 'ontm4yzp5VO',
            'f1_chart_syphilis' => 'lCHimPvtaHT',
            'f1_discrepancy' => 'iASHuS91Zdx',
            'f1_bzp_written' => 'MCDvkoc2cIS',
            'f1_why_no_bzp' => 'goZktTtAqjX',
            'f1_bzp_dosage' => 'hjVPbjxcTZU',
            'f1_notes' => 'wHnvV4AJaar',

            'f2_initials' => 'cJ9vp6cJsc8',
            'f2_reg_no' => 'ZpD3Si78CnX',
            'f2_htc_positive' => 'kuE7GAjtnbU',
            'f2_anc_positive' => 'kjwIPjEnLa4',
            'f2_test_date' => 'MSbZ33yoqYh',
            'f2_chart_traced' => 'yPUiuSxIpC7',
            'f2_chart_syphilis' => 'XVr5BNY33EH',
            'f2_discrepancy' => 'pO8hCF3MtPK',
            'f2_bzp_written' => 'y2xW8PBCfyo',
            'f2_f1_why_no_bzp' => 'L3YeeeTRXnd',
            'f2_bzp_dosage' => 'arUepKHJTgv',
            'f2_notes' => 'k1v28f4Mxfo',

            'f3_initials' => 'FtSHZHaiv9a',
            'f3_reg_no' => 'sKF3Z0GPjSP',
            'f3_htc_positive' => 'WoDzMEbxHxR',
            'f3_anc_positive' => 'AnEtFPyjuTa',
            'f3_test_date' => 'KSVT3wXk9IJ',
            'f3_chart_traced' => 'cl17ysxd1RA',
            'f3_chart_syphilis' => 'rlctgviJSVx',
            'f3_discrepancy' => 'WgBQk3haqnm',
            'f3_bzp_written' => 'iuEzRp1v9vd',
            'f3_why_no_bzp' => 'iE0niJ3ooOq',
            'f3_bzp_dosage' => 'NqeUoTjac4G',
            'f3_notes' => 'bNrkmOXhOck',

            'f4_initials' => 'IeSNR1Mqe70',
            'f4_reg_no' => 'vpkpS59tulV',
            'f4_htc_positive' => 'zsgvrrMP5Y7',
            'f4_anc_positive' => 'ieoVtdMdEZw',
            'f4_test_date' => 'vmludvLMKb5',
            'f4_chart_traced' => 'aJAya7dvQSz',
            'f4_chart_syphilis' => 'nTPO6y5uuOL',
            'f4_discrepancy' => 'Rd85q3IdGN2',
            'f4_bzp_written' => 'AOzDBMnVD5K',
            'f4_why_no_bzp' => 'lAnzi9o7QJq',
            'f4_bzp_dosage' => 'QouZh6BUKdk',
            'f4_notes' => 'pvBIg6sQuTs',

            'f5_initials' => 'qS1Y6Edj0xW',
            'f5_reg_no' => 'WoyPo9CvjIx',
            'f5_htc_positive' => 'PQ0qjton8KX',
            'f5_anc_positive' => 'uyZMovJmXhC',
            'f5_test_date' => 'JbrcTGbpuil',
            'f5_chart_traced' => 'rMnXP81kDS0',
            'f5_chart_syphilis' => 'XRNOWmfeAgA',
            'f5_discrepancy' => 'WkagMVTve3f',
            'f5_bzp_written' => 'n1DAql7Mkub',
            'f5_why_no_bzp' => 'sio4ueNYJUE',
            'f5_bzp_dosage' => 'JeV1B5qLUlD',
            'f5_notes' => 'HrVYHwXHrNJ',

            'f6_initials' => 'SJaCsgUxqFm',
            'f6_reg_no' => 'DFDKbtnZjVk',
            'f6_htc_positive' => 'LlSvFVnh1nz',
            'f6_anc_positive' => 'voKU6A7Xh6E',
            'f6_test_date' => 'tClr4DAJXlB',
            'f6_chart_traced' => 'qyZHrema77x',
            'f6_chart_syphilis' => 'xJyf6qYiInt',
            'f6_discrepancy' => 'pLQ8QWm3wjf',
            'f6_bzp_written' => 'kXD2kVLQqJZ',
            'f6_why_no_bzp' => 'dg7iUTU3WI5',
            'f6_bzp_dosage' => 'z6GmztGi8qh',
            'f6_notes' => 'Am4xkr1StMH',

            'f7_initials' => 'ajEJXTw4Lb3',
            'f7_reg_no' => 'IjKvHaUdHeP',
            'f7_htc_positive' => 'WWAkXjGTG6p',
            'f7_anc_positive' => 'HNM752DqHGD',
            'f7_test_date' => 'l7MkhMAkiC9',
            'f7_chart_traced' => 'f9H2aO3tBzi',
            'f7_chart_syphilis' => 'BY10VD4YXAq',
            'f7_discrepancy' => 'SBTDoKSI1Md',
            'f7_bzp_written' => 'P8wbBhQIKCv',
            'f7_why_no_bzp' => 'lZK9JA9i4td',
            'f7_bzp_dosage' => 'uvp5is5NbAf',
            'f7_notes' => 'Iugv8ctU1sa',

            'f8_initials' => 'NoeO9uQZmFt',
            'f8_reg_no' => 'RI4sNhdrzr5',
            'f8_htc_positive' => 'dkGKiYmArH0',
            'f8_anc_positive' => 'hn4YnV6jwMO',
            'f8_test_date' => 'fPfoGe8uUhK',
            'f8_chart_traced' => 'HaZVDBJMAeZ',
            'f8_chart_syphilis' => 'uEhnbXHsX6L',
            'f8_discrepancy' => 'pK3Iex3vO0i',
            'f8_bzp_written' => 'Hx9qlbOHIGO',
            'f8_why_no_bzp' => 'Wpaz0QyPIaX',
            'f8_bzp_dosage' => 'Cg7K2yIe3UR',
            'f8_notes' => 'hZxx9w5kWbM',

            'f9_initials' => 'KvoTAL8B1xz',
            'f9_reg_no' => 'ebtXfdga1Zn',
            'f9_htc_positive' => 'oCcqif0Hqbb',
            'f9_anc_positive' => 'sD4D6blDZKr',
            'f9_test_date' => 'UdzTi4BWWKq',
            'f9_chart_traced' => 'pBwM3XX5q26',
            'f9_chart_syphilis' => 'VePC56zVCOP',
            'f9_discrepancy' => 'ETKyT9d5JOD',
            'f9_bzp_written' => 'AnzJkVRRZfJ',
            'f9_why_no_bzp' => 'gPmaei6cLYE',
            'f9_bzp_dosage' => 'VivBIzwSE5H',
            'f9_notes' => 'x9eyXfPvV0a',

            'f10_initials' => 'kFwTRl5Bxie',
            'f10_reg_no' => 'MzhSigrw6x6',
            'f10_htc_positive' => 'nzuUqWGSn9z',
            'f10_anc_positive' => 'iAQf9zKL6JX',
            'f10_test_date' => 'Q34v9ZN85BX',
            'f10_chart_traced' => 'oupmeKdLG9j',
            'f10_chart_syphilis' => 'fJyDQ41YPf3',
            'f10_discrepancy' => 'g4I2trl8Kss',
            'f10_bzp_written' => 'VXwZAxqYG96',
            'f10_why_no_bzp' => 'bclSDnEmE7Y',
            'f10_bzp_dosage' => 'MHZ3wuPAPMa',
            'f10_notes' => 'IffPM8nI9WE',

            'f11_initials' => ' DHmdC3nYn1x',
            'f11_reg_no' => ' ETYiYciJgMO ',
            'f11_htc_positive' => 'DUmibyJZG6j',
            'f11_anc_positive' => 'DFFNQ9kma9l',
            'f11_test_date' => 'EsXce8GU82J',
            'f11_hart_traced' => 'BsT80S6nRI5',
            'f11_chart_syphilis' => 'jNL5tiGFJwK',
            'f11_discrepancy' => 'WmSoYrF3SED',
            'f11_bzp_written' => 'KTQXqutW0VW',
            'f11_why_no_bzp' => 'eP9mW7q2l82',
            'f11_bzp_dosage' => 'vehjQs8dZVx',
            'f11_notes' => 'qtNMATsNUf9',

            'f12_initials' => ' U3ayqVrVlGT',
            'f12_reg_no' => ' d2KtHlIAPdI ',
            'f12_htc_positive' => 'F6hrJWyi8wh',
            'f12_anc_positive' => 'rZf3VbbVqUe',
            'f12_test_date' => 'MyU2BlYoyTe',
            'f12_chart_traced' => 'StSV6p1nhlC',
            'f12_chart_syphilis' => 'ahoX7bp6l2W',
            'f12_discrepancy' => 'hVRGTm8HD6V',
            'f12_bzp_written' => 'swr8mQ8PJWL',
            'f12_why_no_bzp' => 'wbcKjGu6Oud',
            'f12_bzp_dosage' => 'OwTVVz8Ljjx',
            'f12_notes' => 'HlFDfiL0BWJ',

            'f13_initials' => 'LOe3GdXwPCi',
            'f13_reg_no' => 'EbYLADXaNDb',
            'f13_htc_positive' => 'Z1w9wCpNGnT',
            'f13_anc_positive' => 'TWHqkENkMi8',
            'f13_test_date' => 'vKkNftctenB',
            'f13_chart_traced' => 'j2ik9QNJ9hm',
            'f13_chart_syphilis' => 'aEGYnLnIrvl ',
            'f13_discrepancy' => 'P14zmvQBHGw',
            'f13_bzp_written' => 'zLcoojlvvOB',
            'f13_why_no_bzp' => 'R5tT9jb91eu',
            'f13_bzp_dosage' => 'bkQAWZUvEO3',
            'f13_notes' => 'WPoEJn8BOF1',

            'f14_initials' => ' YPRVL2C7K0I',
            'f14_reg_no' => ' lESlUtT4pjX ',
            'f14_htc_positive' => ' CdoTInGGklO ',
            'f14_anc_positive' => 'nRzseYnbVG1',
            'f14_test_date' => 'lS4YORFDyiq',
            'f14_chart_traced' => 'PHvdgqHBvsw',
            'f14_chart_syphilis' => 'ih2FOZjP6uH',
            'f14_discrepancy' => 'ATGtzePa4op',
            'f14_bzp_written' => 'I1BBy5bp7aK',
            'f14_why_no_bzp' => 'dbdLZc7I2h8',
            'f14_bzp_dosage' => 'epAN2p8tDor',
            'f14_notes' => 'X603w894WWM',

            'f15_initials' => ' qL132Gx2k2X',
            'f15_reg_no' => ' jPaXTrKCtJz ',
            'f15_htc_positive' => ' hkeToZeZFBk ',
            'f15_anc_positive' => 'TnWfnmwCDWI',
            'f15_test_date' => 'aYvdTDkiFYJ',
            'f15_chart_traced' => 'lS1ukGEjGju',
            'f15_chart_syphilis' => 'oUCbTiSQA7U',
            'f15_discrepancy' => 'trLs9aMS5de',
            'f15_bzp_written' => 'zd8rXdwMV4y',
            'f15_why_no_bzp' => 'fKTVIhbQ8vp',
            'f15_bzp_dosage' => 'C5EJooejaOl',
            'f15_notes' => 'nUy7qKsK1XN',

            'f16_initials' => ' HBj5SfdoaRa',
            'f16_reg_no' => ' bXMPDYy4GXc',
            'f16_htc_positive' => 'Ph997kawFJR',
            'f16_anc_positive' => 'VthqETxcxKb',
            'f16_test_date' => 'GLCzYZ7Ad63',
            'f16_chart_traced' => 'DaNIFPbKhnH',
            'f16_chart_syphilis' => 'bdL5loxP7B6',
            'f16_discrepancy' => 'kdV079sl0ko',
            'f16_bzp_written' => 'w4cBdn2sRfd',
            'f16_why_no_bzp' => 'AgU4VqlERwX',
            'f16_bzp_dosage' => 'domyRHV2A9B',
            'f16_notes' => 'yO7pS1yS9dO',

            'f17_initials' => ' s0jYgECTovn',
            'f17_reg_no' => ' DbqVHYTdSiY ',
            'f17_htc_positive' => ' ul5JYgqqRdr',
            'f17_anc_positive' => 'lMzllbEp5Wy',
            'f17_test_date' => 'dXYXsMlG1Do',
            'f17_chart_traced' => 'ZcIQTshVzgq',
            'f17_chart_syphilis' => 'ciAZrD7xcd6',
            'f17_discrepancy' => 'NojQdyWH0h9',
            'f17_bzp_written' => 'DdwOWe1PRR9',
            'f17_why_no_bzp' => 'b0tSthFLpkT',
            'f17_bzp_dosage' => 'RrDAH00hibA',
            'f17_notes' => 'jqnDAguA5j5',
        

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