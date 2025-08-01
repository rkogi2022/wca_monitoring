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
        $url = "/events.json?program=$programId&paging=false&fields=event,eventDate,orgUnit,completedBy,dataValues[dataElement,value]";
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
        $url = "/trackedEntityInstances.json?program=$programId&ouMode=ALL&paging=false&fields=trackedEntityInstance,orgUnit,lastUpdated,attributes[attribute,value]";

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
    // public function MmsTrackedEntities($page = 1, $pageSize = 50)
    // {
    //     $programId = 'jda00Y7FwvS';
    //     $params = http_build_query([
    //         'program' => $programId,
    //         'orgUnit' => 'DKxjtDdRtCj',       
    //         'ouMode' => 'DESCENDANTS',
    //         'pageSize' => $pageSize,
    //         'page' => $page,
    //         'paging' => 'true'
    //     ]);

    //     $endpoint = "/events.json?$params";
    //     $response = $this->request($endpoint);

    //     if (!isset($response['trackedEntityInstances'])) {
    //         error_log("No trackedEntityInstances found in response.");
    //         return [];
    //     }

    //     $visitMap = [
    //         'visit_1' => [
    //             'date' => 'aJKxyI63Fnp',
    //             'pregnancy_weeks' => 'AVqk6puK3YF',
    //             'hb_value' => 'nb1wKwaXvGD',
    //             'pcv_value' => 'fUcQQD0bbgC',
    //             'anemia_status' => 'ojI8QWMdbBY',
    //             'referred_out' => 'du5wSUGt2SO',
    //             'mms_verification' => 'A1AifbZ8hGn',
    //             'ifa_verification' => 'b9nswhw6cfk',
    //             'mms_distributed' => 'iSdB7uPZIXX',
    //             'mms_quantity' => 'bAl9CXiCPUi',
    //             'ifa_distributed' => 'GnyAfPh6YMR',
    //             'ifa_quantity' => 'IOPldbDM7Zc',
    //             'iron_distributed' => 'ZPbqeSM3zn6',
    //             'iron_quantity' => 'IX2KHMC2SPM',
    //             'folic_distributed' => 'DVG3CHIPICL',
    //             'folic_quantity' => 'Go5lIE8xh6A',
    //         ],
    //         'visit_2' => [
    //             'date' => 'saavX9Uq02Z',
    //             'pregnancy_weeks' => 'vJtMhz7jAvZ',
    //             'hb_value' => 'OB5RuQW56GV',
    //             'pcv_value' => 'xU3g5MUQfw7',
    //             'anemia_status' => 'ZhKslKMlc0a',
    //             'referred_out' => 'RSnkYXVbYjB',
    //             'mms_verification' => 'e5pN6bPUd8y',
    //             'ifa_verification' => 'fWqEytlNAVD',
    //             'mms_consumed' => 'mGWkrn3mtMP',
    //             'mms_quantity' => 'B36zeRwANTk',
    //             'ifa_consumed' => 'GtPqGLPhOH4',
    //             'ifa_quantity' => 'n9rWo7ZeCDE',
    //             'iron_consumed' => 'XHMDlMBLoMs',
    //             'iron_quantity' => 'TYFdehZNbMY',
    //             'folic_consumed' => 'o89PjuOwSsC',
    //             'folic_quantity' => 'oejw2KHcPZX',
    //             'mms_distributed' => 'kUerAbqUPyb',
    //             'mms_dist_quantity' => 'XgnbzghXe5p',
    //             'ifa_distributed' => 'UoWnujv84vl',
    //             'ifa_dist_quantity' => 'n5GgbhXDQlV',
    //             'iron_distributed' => 'nqnuc3K8wXQ',
    //             'iron_dist_quantity' => 'AVDyD1um05l',
    //             'folic_distributed' => 'vM6dYoAvUAG',
    //             'folic_dist_quantity' => 'py4cfz5laZm',
    //         ],
    //         'visit_3' => [
    //             'date' => 'lmtJ9lYoUEf',
    //             'pregnancy_weeks' => 'BpuIHGrsYHy',
    //             'hb_value' => 'GPHGtrCNlzn',
    //             'pcv_value' => 'QHubLgIFsd4',
    //             'anemia_status' => 'yALb68EgM3I',
    //             'referred_out' => 'X7mzeKB2Fel',
    //             'mms_verification' => 'z5WmR6BNWP5',
    //             'ifa_verification' => 'daZW6KlLAGb',
    //             'mms_consumed' => 'SDG6DDmkPe7',
    //             'mms_quantity' => 'C8MMPxf74jr',
    //             'ifa_consumed' => 'dIO7GfQNrey',
    //             'ifa_quantity' => 'ZvUKi5Xogb5',
    //             'iron_consumed' => 'j6RVHsKWx0w',
    //             'iron_quantity' => 'nXRAQmFSIlL',
    //             'folic_consumed' => 'imiAhU7ikvz',
    //             'folic_quantity' => 'ZzTBpDFX2kC',
    //             'mms_distributed' => 'fTy8J8tM4Lu',
    //             'mms_dist_quantity' => 'hWOTgeDZdou',
    //             'ifa_distributed' => 'SG796XTYBXU',
    //             'ifa_dist_quantity' => 'NwLktykRdv4',
    //             'iron_distributed' => 'LyLPRT059ul',
    //             'iron_dist_quantity' => 'VsKqqqPfyB0',
    //             'folic_distributed' => 'ehWkCE1QlRg',
    //             'folic_dist_quantity' => 'c1hmRTOweul',
    //         ],
    //                 'visit_4' => [
    //             'date' => 'B0KZtE8Ls21',
    //             'pregnancy_weeks' => 'akFrrdZHuTz',
    //             'hb_value' => 'lTgiJrKMlfX',
    //             'hb_value_val' => 'DbYj0NGNOZD',
    //             'pcv_value' => 'nyLk5T16DTW',
    //             'pcv_value_val' => 'bV2mE0JKCn7',
    //             'anemia_status' => 'z4mPLpv2PfV',
    //             'referred_out' => 'kAOPlOymuBp',
    //             'mms_consumed' => 'WfFFCHqL1TU',
    //             'mms_quantity' => 'Nu3ogKg1AEh',
    //             'ifa_consumed' => 'QzLnGAJQ7Kj',
    //             'ifa_quantity' => 'pcjMJGsr1cd',
    //             'iron_consumed' => 'j00LkKvoPdX',
    //             'iron_quantity' => 'uOommATfB1k',
    //             'folic_consumed' => 'Tw7PFAVIToq',
    //             'folic_quantity' => 'WbFGlZDiKCD',
    //             'mms_verification' => 's0A3P0zguJ3',
    //             'ifa_verification' => 'BdjPg1sjpCz',
    //             'mms_distributed' => 'rrldhudrzep',
    //             'mms_dist_quantity' => 'Af5CmtxaT7g',
    //             'ifa_distributed' => 'D1tUdodXzVs',
    //             'ifa_dist_quantity' => 'VcdXdjmZeGr',
    //             'iron_distributed' => 'vlKai2IDrwh',
    //             'iron_dist_quantity' => 'Le5bVhLiTqs',
    //             'folic_distributed' => 'U4WyWbJJsfP',
    //             'folic_dist_quantity' => 'QuA3n3z74pU',
    //         ],
    //         'visit_5' => [
    //             'date' => 'NOAnvV7eRYP',
    //             'pregnancy_weeks' => 'FoF57x1dvDL',
    //             'hb_value' => 'k4Zv5mbXaBz',
    //             'hb_value_val' => 'eSyVMYDYknE',
    //             'pcv_value' => 'rD7BWkuyiAd',
    //             'pcv_value_val' => 'Elt2gk0LPEZ',
    //             'anemia_status' => 'f5fHcfVsqnw',
    //             'referred_out' => 'TrNXyKyhMGN',
    //             'mms_consumed' => 'zhDH34ByFDE',
    //             'mms_quantity' => 'h3WJwhIQM6F',
    //             'ifa_consumed' => 'kehfgUfaPH4',
    //             'ifa_quantity' => 'PLAMa2suMGt',
    //             'iron_consumed' => 'zEANbKb0m8Z',
    //             'iron_quantity' => 'kyAEYOXR82r',
    //             'folic_consumed' => 'Mat8mukToes',
    //             'folic_quantity' => 'yADmBNwfqZr',
    //             'mms_verification' => 'SLekjjCIGz4',
    //             'ifa_verification' => 'xNVjh3Nzxyl',
    //             'mms_distributed' => 'rPTQaHNCXON',
    //             'mms_dist_quantity' => 'BU8ipOnhz7w',
    //             'ifa_distributed' => 'uhBndLLB23Z',
    //             'ifa_dist_quantity' => 'S2iB8lclzO5',
    //             'iron_distributed' => 'zpjMw8BDlTA',
    //             'iron_dist_quantity' => 'YYCFKFdfUiP',
    //             'folic_distributed' => 'rMd87POWoKo',
    //             'folic_dist_quantity' => 'DpJjV6GyVBO',
    //         ],
    //         'visit_6' => [
    //             'date' => 'RTp5CeWuMYY',
    //             'pregnancy_weeks' => 'dQwcBU9Dqwx',
    //             'hb_value' => 'PEvK2pacOhn',
    //             'hb_value_val' => 'ug00PQxNUec',
    //             'pcv_value' => 'wbwasPu205R',
    //             'pcv_value_val' => 'Dpo6n8Qh60b',
    //             'anemia_status' => 'dhRqTKhRWvr',
    //             'referred_out' => 'Xf8elyJMLeU',
    //             'mms_consumed' => 'p0ZNBjvDD1O',
    //             'mms_quantity' => 'bJsc0PVkTfi',
    //             'ifa_consumed' => 'aC5va9fWS2O',
    //             'ifa_quantity' => 'p1XWMZHC9dU',
    //             'iron_consumed' => 'rt4MgP3f0PM',
    //             'iron_quantity' => 'ncgX2xSNcuT',
    //             'folic_consumed' => 'FbRZwJa6bMi',
    //             'folic_quantity' => 'rjr0pikkq3W',
    //             'mms_verification' => 'WIK8FcRzlYT',
    //             'ifa_verification' => 'YZnNLYhUmf3',
    //             'mms_distributed' => 'v9xR8ui8FeF',
    //             'mms_dist_quantity' => 'ARv6ywIhflA',
    //             'ifa_distributed' => 'nd8M0kAAk50',
    //             'ifa_dist_quantity' => 'PBgM6yVXYb7',
    //             'iron_distributed' => 'mThLHatli0t',
    //             'iron_dist_quantity' => 'F8rG45GcmHc',
    //             'folic_distributed' => 'cobFBhVDmlX',
    //             'folic_dist_quantity' => 'QrEod7zEsAO',
    //         ],
    //                 'visit_7' => [
    //             'date' => 'nWvaik5L4rj',
    //             'pregnancy_weeks' => 'P9hnhlhMQp0',
    //             'hb_value' => 'V1e40jrKrVD',
    //             'hb_value_val' => 'imWWdPmHWNO',
    //             'pcv_value' => 'm7bH8i7rnFe',
    //             'pcv_value_val' => 'DI9tfQl2jat',
    //             'anemia_status' => 'O7JXoJijbTs',
    //             'referred_out' => 'XXB5rYRokz1',
    //             'mms_consumed' => 'UHpfIyD4bSl',
    //             'mms_quantity' => 'FQlDz2GJDsl',
    //             'ifa_consumed' => 'wEuPA05Gb4X',
    //             'ifa_quantity' => 'ckHBvZ7JEgo',
    //             'iron_consumed' => 'vTKqfaQKhZ9',
    //             'iron_quantity' => 'PRZyM733nQt',
    //             'folic_consumed' => 'hPv6uVZ1Oho',
    //             'folic_quantity' => 'ms5uHG8RvyK',
    //             'mms_verification' => 'AYNrU6OrNsA',
    //             'ifa_verification' => 'vGG1HidU8lv',
    //             'mms_distributed' => 'mVm0DujXVe8',
    //             'mms_dist_quantity' => 'LdDv684iXuS',
    //             'ifa_distributed' => 'wDIUTqg6dhU',
    //             'ifa_dist_quantity' => 'ZxKxKAGezrs',
    //             'iron_distributed' => 'MaTwyK8OuVJ',
    //             'iron_dist_quantity' => 'lS3B5O6h4DN',
    //             'folic_distributed' => 'FDxsUsqZ91F',
    //             'folic_dist_quantity' => 'XBnBSo9RaFO',
    //         ],
    //         'visit_8' => [
    //             'date' => 'aJKxyI63Fnp',
    //             'pregnancy_weeks' => 'bSJIz0coZSv',
    //             'hb_value' => 'UQisB654QHM',
    //             'hb_value_val' => 'wRHZdSN89AM',
    //             'pcv_value' => 'W1EXTD7xVz5',
    //             'pcv_value_val' => 'iGLT9Jqwt94',
    //             'anemia_status' => 'DEq9wACM0HG',
    //             'referred_out' => 'rs1U1LWyUhC',
    //             'mms_consumed' => 'Sp8kJwvdh3s',
    //             'mms_quantity' => 'usOub0MrUTK',
    //             'ifa_consumed' => 'bozG501wB4t',
    //             'ifa_quantity' => 'Noi3v9uVkdy',
    //             'iron_consumed' => 'YfMqY6RvlYL',
    //             'iron_quantity' => 'HQOfGxQb6Yq',
    //             'folic_consumed' => 'PwPP2iGZ55Z',
    //             'folic_quantity' => 'KglQjy9PfMw',
    //             'mms_verification' => 'NvoBZSZ0By9',
    //             'ifa_verification' => 'IP3iZNropA0',
    //             'mms_distributed' => 'J9xdagfFVlz',
    //             'mms_dist_quantity' => 'Bn3mpUFzenJ',
    //             'ifa_distributed' => 'yooYpR1C9YZ',
    //             'ifa_dist_quantity' => 'RCGDLkqykJG',
    //             'iron_distributed' => 'Vkk3BDSJRR2',
    //             'iron_dist_quantity' => 'dWqJOvNgUp8',
    //             'folic_distributed' => 'V0JbW2gjJEg',
    //             'folic_dist_quantity' => 'b8vLGOdDpwQ',
    //         ],


    //     ];

    //     $data = [];

    //     foreach ($response['trackedEntityInstances'] as $tei) {
    //         $orgPath = $this->resolveOrgUnitPath($tei['orgUnit']);

    //         // Map all attributes
    //         $attr = [];
    //         foreach ($tei['attributes'] as $a) {
    //             $attr[$a['attribute']] = $a['value'];
    //         }

    //         // General Info
    //         $record = [
    //             'national' => $orgPath['national'],
    //             'state' => $orgPath['district'],
    //             'lga' => $orgPath['chiefdom'],
    //             'ward' => $orgPath['facility'],
    //             'facility' => $orgPath['facility'],
    //             'mms_registration_number' => $attr['twosgVQS0K6'] ?? null,
    //             'anemia_cohort' => $attr['Vt8s4it9uEJ'] ?? null,
    //             'client_name' => $attr['DE2VYdK5ffQ'] ?? null,
    //             'card_number' => $attr['b0iyCEP0tUJ'] ?? null,
    //             'phone_number' => $attr['j8T5OTW3kFO'] ?? null,
    //             'age' => $attr['GjlJHLzLrcm'] ?? null,
    //             'anc_attendance' => $attr['V9SaodVp23X'] ?? null,
    //             'anc_visits_to_date' => $attr['q85UZEzhqAS'] ?? null,
    //             'enrollment_date' => $tei['enrollments'][0]['enrollmentDate'] ?? null,
    //             'created' => $tei['created'],
    //             'last_updated' => $tei['lastUpdated'],
    //         ];

    //         // Add visit data
    //         foreach ($visitMap as $visitKey => $fields) {
    //             $visitData = [];
    //             foreach ($fields as $label => $deId) {
    //                 $visitData[$label] = $attr[$deId] ?? null;
    //             }
    //             $record[$visitKey] = $visitData;
    //         }

    //         $data[] = $record;
    //     }

    //     return $data;
    // }

//     public function MmsTrackedEntities($page = 1, $pageSize = 50)
// {
//     $programId = 'jda00Y7FwvS';
//     $orgUnitId = 'DKxjtDdRtCj'; 

//     $params = http_build_query([
//         'program'   => $programId,
//         'orgUnit'   => $orgUnitId,
//         'ouMode'    => 'DESCENDANTS',
//         'pageSize'  => $pageSize,
//         'page'      => $page,
//         'paging'    => 'true',
//         'fields'    => 'event,eventDate,orgUnit,dataValues[dataElement,value],created,lastUpdated',
//     ]);

//     $endpoint = "/events.json?$params";
//     $response = $this->request($endpoint);

//     if (empty($response['events'])) {
//         error_log("No events returned for visits.");
//         return [];
//     }

//         $visitMap = [
//             'visit_1' => [
//                 'date' => 'aJKxyI63Fnp',
//                 'pregnancy_weeks' => 'AVqk6puK3YF',
//                 'hb_value' => 'nb1wKwaXvGD',
//                 'pcv_value' => 'fUcQQD0bbgC',
//                 'anemia_status' => 'ojI8QWMdbBY',
//                 'referred_out' => 'du5wSUGt2SO',
//                 'mms_verification' => 'A1AifbZ8hGn',
//                 'ifa_verification' => 'b9nswhw6cfk',
//                 'mms_distributed' => 'iSdB7uPZIXX',
//                 'mms_quantity' => 'bAl9CXiCPUi',
//                 'ifa_distributed' => 'GnyAfPh6YMR',
//                 'ifa_quantity' => 'IOPldbDM7Zc',
//                 'iron_distributed' => 'ZPbqeSM3zn6',
//                 'iron_quantity' => 'IX2KHMC2SPM',
//                 'folic_distributed' => 'DVG3CHIPICL',
//                 'folic_quantity' => 'Go5lIE8xh6A',
//             ],
//             'visit_2' => [
//                 'date' => 'saavX9Uq02Z',
//                 'pregnancy_weeks' => 'vJtMhz7jAvZ',
//                 'hb_value' => 'OB5RuQW56GV',
//                 'pcv_value' => 'xU3g5MUQfw7',
//                 'anemia_status' => 'ZhKslKMlc0a',
//                 'referred_out' => 'RSnkYXVbYjB',
//                 'mms_verification' => 'e5pN6bPUd8y',
//                 'ifa_verification' => 'fWqEytlNAVD',
//                 'mms_consumed' => 'mGWkrn3mtMP',
//                 'mms_quantity' => 'B36zeRwANTk',
//                 'ifa_consumed' => 'GtPqGLPhOH4',
//                 'ifa_quantity' => 'n9rWo7ZeCDE',
//                 'iron_consumed' => 'XHMDlMBLoMs',
//                 'iron_quantity' => 'TYFdehZNbMY',
//                 'folic_consumed' => 'o89PjuOwSsC',
//                 'folic_quantity' => 'oejw2KHcPZX',
//                 'mms_distributed' => 'kUerAbqUPyb',
//                 'mms_dist_quantity' => 'XgnbzghXe5p',
//                 'ifa_distributed' => 'UoWnujv84vl',
//                 'ifa_dist_quantity' => 'n5GgbhXDQlV',
//                 'iron_distributed' => 'nqnuc3K8wXQ',
//                 'iron_dist_quantity' => 'AVDyD1um05l',
//                 'folic_distributed' => 'vM6dYoAvUAG',
//                 'folic_dist_quantity' => 'py4cfz5laZm',
//             ],
//             'visit_3' => [
//                 'date' => 'lmtJ9lYoUEf',
//                 'pregnancy_weeks' => 'BpuIHGrsYHy',
//                 'hb_value' => 'GPHGtrCNlzn',
//                 'pcv_value' => 'QHubLgIFsd4',
//                 'anemia_status' => 'yALb68EgM3I',
//                 'referred_out' => 'X7mzeKB2Fel',
//                 'mms_verification' => 'z5WmR6BNWP5',
//                 'ifa_verification' => 'daZW6KlLAGb',
//                 'mms_consumed' => 'SDG6DDmkPe7',
//                 'mms_quantity' => 'C8MMPxf74jr',
//                 'ifa_consumed' => 'dIO7GfQNrey',
//                 'ifa_quantity' => 'ZvUKi5Xogb5',
//                 'iron_consumed' => 'j6RVHsKWx0w',
//                 'iron_quantity' => 'nXRAQmFSIlL',
//                 'folic_consumed' => 'imiAhU7ikvz',
//                 'folic_quantity' => 'ZzTBpDFX2kC',
//                 'mms_distributed' => 'fTy8J8tM4Lu',
//                 'mms_dist_quantity' => 'hWOTgeDZdou',
//                 'ifa_distributed' => 'SG796XTYBXU',
//                 'ifa_dist_quantity' => 'NwLktykRdv4',
//                 'iron_distributed' => 'LyLPRT059ul',
//                 'iron_dist_quantity' => 'VsKqqqPfyB0',
//                 'folic_distributed' => 'ehWkCE1QlRg',
//                 'folic_dist_quantity' => 'c1hmRTOweul',
//             ],
//                     'visit_4' => [
//                 'date' => 'B0KZtE8Ls21',
//                 'pregnancy_weeks' => 'akFrrdZHuTz',
//                 'hb_value' => 'lTgiJrKMlfX',
//                 'hb_value_val' => 'DbYj0NGNOZD',
//                 'pcv_value' => 'nyLk5T16DTW',
//                 'pcv_value_val' => 'bV2mE0JKCn7',
//                 'anemia_status' => 'z4mPLpv2PfV',
//                 'referred_out' => 'kAOPlOymuBp',
//                 'mms_consumed' => 'WfFFCHqL1TU',
//                 'mms_quantity' => 'Nu3ogKg1AEh',
//                 'ifa_consumed' => 'QzLnGAJQ7Kj',
//                 'ifa_quantity' => 'pcjMJGsr1cd',
//                 'iron_consumed' => 'j00LkKvoPdX',
//                 'iron_quantity' => 'uOommATfB1k',
//                 'folic_consumed' => 'Tw7PFAVIToq',
//                 'folic_quantity' => 'WbFGlZDiKCD',
//                 'mms_verification' => 's0A3P0zguJ3',
//                 'ifa_verification' => 'BdjPg1sjpCz',
//                 'mms_distributed' => 'rrldhudrzep',
//                 'mms_dist_quantity' => 'Af5CmtxaT7g',
//                 'ifa_distributed' => 'D1tUdodXzVs',
//                 'ifa_dist_quantity' => 'VcdXdjmZeGr',
//                 'iron_distributed' => 'vlKai2IDrwh',
//                 'iron_dist_quantity' => 'Le5bVhLiTqs',
//                 'folic_distributed' => 'U4WyWbJJsfP',
//                 'folic_dist_quantity' => 'QuA3n3z74pU',
//             ],
//             'visit_5' => [
//                 'date' => 'NOAnvV7eRYP',
//                 'pregnancy_weeks' => 'FoF57x1dvDL',
//                 'hb_value' => 'k4Zv5mbXaBz',
//                 'hb_value_val' => 'eSyVMYDYknE',
//                 'pcv_value' => 'rD7BWkuyiAd',
//                 'pcv_value_val' => 'Elt2gk0LPEZ',
//                 'anemia_status' => 'f5fHcfVsqnw',
//                 'referred_out' => 'TrNXyKyhMGN',
//                 'mms_consumed' => 'zhDH34ByFDE',
//                 'mms_quantity' => 'h3WJwhIQM6F',
//                 'ifa_consumed' => 'kehfgUfaPH4',
//                 'ifa_quantity' => 'PLAMa2suMGt',
//                 'iron_consumed' => 'zEANbKb0m8Z',
//                 'iron_quantity' => 'kyAEYOXR82r',
//                 'folic_consumed' => 'Mat8mukToes',
//                 'folic_quantity' => 'yADmBNwfqZr',
//                 'mms_verification' => 'SLekjjCIGz4',
//                 'ifa_verification' => 'xNVjh3Nzxyl',
//                 'mms_distributed' => 'rPTQaHNCXON',
//                 'mms_dist_quantity' => 'BU8ipOnhz7w',
//                 'ifa_distributed' => 'uhBndLLB23Z',
//                 'ifa_dist_quantity' => 'S2iB8lclzO5',
//                 'iron_distributed' => 'zpjMw8BDlTA',
//                 'iron_dist_quantity' => 'YYCFKFdfUiP',
//                 'folic_distributed' => 'rMd87POWoKo',
//                 'folic_dist_quantity' => 'DpJjV6GyVBO',
//             ],
//             'visit_6' => [
//                 'date' => 'RTp5CeWuMYY',
//                 'pregnancy_weeks' => 'dQwcBU9Dqwx',
//                 'hb_value' => 'PEvK2pacOhn',
//                 'hb_value_val' => 'ug00PQxNUec',
//                 'pcv_value' => 'wbwasPu205R',
//                 'pcv_value_val' => 'Dpo6n8Qh60b',
//                 'anemia_status' => 'dhRqTKhRWvr',
//                 'referred_out' => 'Xf8elyJMLeU',
//                 'mms_consumed' => 'p0ZNBjvDD1O',
//                 'mms_quantity' => 'bJsc0PVkTfi',
//                 'ifa_consumed' => 'aC5va9fWS2O',
//                 'ifa_quantity' => 'p1XWMZHC9dU',
//                 'iron_consumed' => 'rt4MgP3f0PM',
//                 'iron_quantity' => 'ncgX2xSNcuT',
//                 'folic_consumed' => 'FbRZwJa6bMi',
//                 'folic_quantity' => 'rjr0pikkq3W',
//                 'mms_verification' => 'WIK8FcRzlYT',
//                 'ifa_verification' => 'YZnNLYhUmf3',
//                 'mms_distributed' => 'v9xR8ui8FeF',
//                 'mms_dist_quantity' => 'ARv6ywIhflA',
//                 'ifa_distributed' => 'nd8M0kAAk50',
//                 'ifa_dist_quantity' => 'PBgM6yVXYb7',
//                 'iron_distributed' => 'mThLHatli0t',
//                 'iron_dist_quantity' => 'F8rG45GcmHc',
//                 'folic_distributed' => 'cobFBhVDmlX',
//                 'folic_dist_quantity' => 'QrEod7zEsAO',
//             ],
//                     'visit_7' => [
//                 'date' => 'nWvaik5L4rj',
//                 'pregnancy_weeks' => 'P9hnhlhMQp0',
//                 'hb_value' => 'V1e40jrKrVD',
//                 'hb_value_val' => 'imWWdPmHWNO',
//                 'pcv_value' => 'm7bH8i7rnFe',
//                 'pcv_value_val' => 'DI9tfQl2jat',
//                 'anemia_status' => 'O7JXoJijbTs',
//                 'referred_out' => 'XXB5rYRokz1',
//                 'mms_consumed' => 'UHpfIyD4bSl',
//                 'mms_quantity' => 'FQlDz2GJDsl',
//                 'ifa_consumed' => 'wEuPA05Gb4X',
//                 'ifa_quantity' => 'ckHBvZ7JEgo',
//                 'iron_consumed' => 'vTKqfaQKhZ9',
//                 'iron_quantity' => 'PRZyM733nQt',
//                 'folic_consumed' => 'hPv6uVZ1Oho',
//                 'folic_quantity' => 'ms5uHG8RvyK',
//                 'mms_verification' => 'AYNrU6OrNsA',
//                 'ifa_verification' => 'vGG1HidU8lv',
//                 'mms_distributed' => 'mVm0DujXVe8',
//                 'mms_dist_quantity' => 'LdDv684iXuS',
//                 'ifa_distributed' => 'wDIUTqg6dhU',
//                 'ifa_dist_quantity' => 'ZxKxKAGezrs',
//                 'iron_distributed' => 'MaTwyK8OuVJ',
//                 'iron_dist_quantity' => 'lS3B5O6h4DN',
//                 'folic_distributed' => 'FDxsUsqZ91F',
//                 'folic_dist_quantity' => 'XBnBSo9RaFO',
//             ],
//             'visit_8' => [
//                 'date' => 'aJKxyI63Fnp',
//                 'pregnancy_weeks' => 'bSJIz0coZSv',
//                 'hb_value' => 'UQisB654QHM',
//                 'hb_value_val' => 'wRHZdSN89AM',
//                 'pcv_value' => 'W1EXTD7xVz5',
//                 'pcv_value_val' => 'iGLT9Jqwt94',
//                 'anemia_status' => 'DEq9wACM0HG',
//                 'referred_out' => 'rs1U1LWyUhC',
//                 'mms_consumed' => 'Sp8kJwvdh3s',
//                 'mms_quantity' => 'usOub0MrUTK',
//                 'ifa_consumed' => 'bozG501wB4t',
//                 'ifa_quantity' => 'Noi3v9uVkdy',
//                 'iron_consumed' => 'YfMqY6RvlYL',
//                 'iron_quantity' => 'HQOfGxQb6Yq',
//                 'folic_consumed' => 'PwPP2iGZ55Z',
//                 'folic_quantity' => 'KglQjy9PfMw',
//                 'mms_verification' => 'NvoBZSZ0By9',
//                 'ifa_verification' => 'IP3iZNropA0',
//                 'mms_distributed' => 'J9xdagfFVlz',
//                 'mms_dist_quantity' => 'Bn3mpUFzenJ',
//                 'ifa_distributed' => 'yooYpR1C9YZ',
//                 'ifa_dist_quantity' => 'RCGDLkqykJG',
//                 'iron_distributed' => 'Vkk3BDSJRR2',
//                 'iron_dist_quantity' => 'dWqJOvNgUp8',
//                 'folic_distributed' => 'V0JbW2gjJEg',
//                 'folic_dist_quantity' => 'b8vLGOdDpwQ',
//             ],


//         ];

//     $data = [];

//     foreach ($response['events'] as $event) {
//         $orgPath = $this->resolveOrgUnitPath($event['orgUnit']);

//         // Flatten data values
//         $dv = [];
//         foreach ($event['dataValues'] as $v) {
//             $dv[$v['dataElement']] = $v['value'];
//         }

        
//         $record = [
//             'national'         => $orgPath['national'],
//             'state'            => $orgPath['district'],
//             'lga'              => $orgPath['chiefdom'],
//             'ward'             => $orgPath['facility'],
//             'facility'         => $orgPath['facility'],
//             'mms_registration_number' => $dv['twosgVQS0K6'] ?? null,
//             'anemia_cohort'    => $dv['Vt8s4it9uEJ'] ?? null,
//             'client_name'      => $dv['DE2VYdK5ffQ'] ?? null,
//             'card_number'      => $dv['b0iyCEP0tUJ'] ?? null,
//             'phone_number'     => $dv['j8T5OTW3kFO'] ?? null,
//             'age'              => $dv['GjlJHLzLrcm'] ?? null,
//             'anc_attendance'   => $dv['V9SaodVp23X'] ?? null,
//             'anc_visits_to_date' => $dv['q85UZEzhqAS'] ?? null,
//             'enrollment_date'  => $event['eventDate'],
//             'created'          => $event['created'],
//             'last_updated'     => $event['lastUpdated'],
//         ];

//         // Add visit data
//         foreach ($visitMap as $visitKey => $fields) {
//             $visitData = [];
//             foreach ($fields as $label => $deId) {
//                 $visitData[$label] = $dv[$deId] ?? null;
//             }
//             $record[$visitKey] = $visitData;
//         }

//         $data[] = $record;
//     }

//     return $data;
// }
public function MmsTrackedEntities($page = 1, $pageSize = 50)
{
    $programId = 'jda00Y7FwvS'; // Replace with your actual program ID
    $orgUnitId = 'UXz7xu2jGGr'; // Replace with your actual org unit ID

    $params = http_build_query([
        'program' => $programId,
        'orgUnit' => $orgUnitId,
        'ouMode' => 'DESCENDANTS',
        'fields' => 'event,eventDate,orgUnit,dataValues[dataElement,value],created,lastUpdated',
        'page' => $page,
        'pageSize' => $pageSize,
        'paging' => 'true'
    ]);

    $endpoint = "/events.json?$params";
    $response = $this->request($endpoint); // Make sure this method exists and returns decoded JSON

    if (!isset($response['events'])) {
        error_log("No events found in response.");
        return [];
    }

    return $response['events'];
}



        /** ---------------- FACILITY REGISTER REPORTS -------------------- **/
        //ANC REGISTERS DATA
        //APRIL
    public function getAncAprilEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "vUitj39cDV5" => 'staff_name',
            "PtNeFSretxa" => 'anc_register_available',
            "mNezyRKD9Ai" => 'anc_register_unavailable_explanation',
            "SdWO5CQo9Nb" => 'anc_alternative_tool',
            "ZOfzX1A3XIs" => 'anc_april_first_visit_count',
            "hML2bDSuSm4" => 'anc_april_missing_visit_number',
            "Cx40q3jBewJ" => 'anc_april_syphilis_cases',
            "aslZj1W3GPE" => 'anc_april_bzp_cases',
            "hjH6MNfDtSj" => 'anc_april_syphilis_with_bzp'
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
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
        //MAY
        public function getAncMayEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU');

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "vUitj39cDV5" => 'staff_name',
            "PtNeFSretxa" => 'anc_register_available',
            "mNezyRKD9Ai" => 'anc_register_unavailable_explanation',
            "SdWO5CQo9Nb" => 'anc_alternative_tool',
            "Lq9aTRvef6d" => 'anc_may_first_visit_count',
            "Z5zjjkVCKWr" => 'anc_may_missing_visit_number',
            "PXAMGQDSNeQ" => 'anc_may_syphilis_cases',
            "Zf0eF4cEwWU" => 'anc_may_bzp_cases',
            "IlTCi6w0jjk" => 'anc_may_syphilis_with_bzp',
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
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
        //JUNE
    public function getAncJuneEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU');

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "vUitj39cDV5" => 'staff_name',
            "PtNeFSretxa" => 'anc_register_available',
            "mNezyRKD9Ai" => 'anc_register_unavailable_explanation',
            "SdWO5CQo9Nb" => 'anc_alternative_tool',
            "FDyQsiE4Asu" => 'anc_june_first_visit_count',
            "LRcIX1FJC9c" => 'anc_june_missing_visit_number',
            "DH9PhiYlZDT" => 'anc_june_syphilis_cases',
            "qWXSXkODQy0" => 'anc_june_bzp_cases',
            "r8mY05hacjp" => 'anc_june_syphilis_with_bzp',
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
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

    //HTC REGISTERS DATA
    //APRIL
    public function getHtcAprilEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU');

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "vUitj39cDV5" => 'staff_name',
            "VcC6vC4MUfU" => 'htc_register_available',
            "djTj0bKewOI" => 'htc_register_unavailable_explanation',
            "FtsADaCplm6" => 'htc_alternative_tool',
            "rxq3ijc1JMN" => 'april_fp_count',
            "ntCbmCNbkeW" => 'april_syphilis_done_y',
            "sqxI9CBmKph" => 'april_syphilis_done_n',
            "ZZXCXARVt5l" => 'april_syphilis_done_missing',
            "VfnlkqsRDSY" => 'april_result_p',
            "yy0xPWObPHp" => 'april_result_n',
            "wnPthJmypq3" => 'april_result_missing'
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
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
    //MAY
    public function getHtcMayEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU');

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "vUitj39cDV5" => 'staff_name',
            "VcC6vC4MUfU" => 'htc_register_available',
            "djTj0bKewOI" => 'htc_register_unavailable_explanation',
            "FtsADaCplm6" => 'htc_alternative_tool',
            "N3eW7zfdOhE" => 'may_fp_count',
            "QutC9YEiDyN" => 'may_syphilis_done_y',
            "CUY28oKMbvm" => 'may_syphilis_done_n',
            "GOkCXLrtDcC" => 'may_syphilis_done_missing',
            "itChxU8EbwU" => 'may_result_p',
            "Tl0F4vEiOgy" => 'may_result_n',
            "tm5iUOb1JPt" => 'may_result_missing'
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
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
    //JUNE
    public function getHtcJuneEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU');

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "vUitj39cDV5" => 'staff_name',
            "VcC6vC4MUfU" => 'htc_register_available',
            "djTj0bKewOI" => 'htc_register_unavailable_explanation',
            "FtsADaCplm6" => 'htc_alternative_tool',
            "DAQv75lW6CL" => 'june_fp_count',
            "rGBbAGBJjPV" => 'june_syphilis_done_y',
            "Ccf7tKrto1a" => 'june_syphilis_done_n',
            "ogc7MleirqU" => 'june_syphilis_done_missing',
            "BDMu500SlQx" => 'june_result_p',
            "czBlkplAP2b" => 'june_result_n',
            "fy3BGO3GtjT" => 'june_result_missing'
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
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
        /** ---------------- TRACING TREATMENT STATUS FOR SYPHILIS-POSITIVE PREGNANT WOMEN -------------------- **/
    
    private $formDataElements = [
        'form1' => [
            'initials' => 'G1au93oY0Sf',
            'reg_no' => 'sCNlcIeDUwT',
            'htc_positive' => 'GeB8A8xxWra',
            'anc_positive' => 'fOMfjqJRBsR',
            'test_date' => 'AXL2WroWXPp',
            'chart_traced' => 'ontm4yzp5VO',
            'chart_syphilis' => 'lCHimPvtaHT',
            'bzp_written' => 'MCDvkoc2cIS',
            'bzp_dosage' => 'hjVPbjxcTZU',
            'notes' => 'wHnvV4AJaar',
            'photo' => 'iwhaf45Jqzw'
        ],
        'form2' => [
            'initials' => 'cJ9vp6cJsc8',
            'reg_no' => 'ZpD3Si78CnX',
            'htc_positive' => 'kuE7GAjtnbU',
            'anc_positive' => 'kjwIPjEnLa4',
            'test_date' => 'MSbZ33yoqYh',
            'chart_traced' => 'yPUiuSxIpC7',
            'chart_syphilis' => 'XVr5BNY33EH',
            'bzp_written' => 'y2xW8PBCfyo',
            'bzp_dosage' => 'arUepKHJTgv',
            'notes' => 'k1v28f4Mxfo',
            'photo' => 'vxdj1q3tesS'
        ],
        'form3' => [
            'initials' => 'FtSHZHaiv9a',
            'reg_no' => 'sKF3Z0GPjSP',
            'htc_positive' => 'WoDzMEbxHxR',
            'anc_positive' => 'AnEtFPyjuTa',
            'test_date' => 'KSVT3wXk9IJ',
            'chart_traced' => 'cl17ysxd1RA',
            'chart_syphilis' => 'rlctgviJSVx',
            'bzp_written' => 'iuEzRp1v9vd',
            'bzp_dosage' => 'NqeUoTjac4G',
            'notes' => 'bNrkmOXhOck',
            'photo' => 'H214X8mVtn0'
        ],
        'form4' => [
            'initials' => 'IeSNR1Mqe70',
            'reg_no' => 'vpkpS59tulV',
            'htc_positive' => 'zsgvrrMP5Y7',
            'anc_positive' => 'ieoVtdMdEZw',
            'test_date' => 'vmludvLMKb5',
            'chart_traced' => 'aJAya7dvQSz',
            'chart_syphilis' => 'nTPO6y5uuOL',
            'bzp_written' => 'AOzDBMnVD5K',
            'bzp_dosage' => 'QouZh6BUKdk',
            'notes' => 'pvBIg6sQuTs',
            'photo' => 'CMv1WGxKqSk'
        ],
        'form5' => [
            'initials' => 'qS1Y6Edj0xW',
            'reg_no' => 'WoyPo9CvjIx',
            'htc_positive' => 'PQ0qjton8KX',
            'anc_positive' => 'uyZMovJmXhC',
            'test_date' => 'JbrcTGbpuil',
            'chart_traced' => 'rMnXP81kDS0',
            'chart_syphilis' => 'XRNOWmfeAgA',
            'bzp_written' => 'n1DAql7Mkub',
            'bzp_dosage' => 'JeV1B5qLUlD',
            'notes' => 'HrVYHwXHrNJ',
            'photo' => 'BxntHMLYxeS'
        ],
        'form6' => [
            'initials' => 'SJaCsgUxqFm',
            'reg_no' => 'DFDKbtnZjVk',
            'htc_positive' => 'LlSvFVnh1nz',
            'anc_positive' => 'voKU6A7Xh6E',
            'test_date' => 'tClr4DAJXlB',
            'chart_traced' => 'qyZHrema77x',
            'chart_syphilis' => 'xJyf6qYiInt',
            'bzp_written' => 'kXD2kVLQqJZ',
            'bzp_dosage' => 'z6GmztGi8qh',
            'notes' => 'Am4xkr1StMH',
            'photo' => 'AK806f3lyaN'
        ],
        'form7' => [
            'initials' => 'ajEJXTw4Lb3',
            'reg_no' => 'IjKvHaUdHeP',
            'htc_positive' => 'WWAkXjGTG6p',
            'anc_positive' => 'HNM752DqHGD',
            'test_date' => 'l7MkhMAkiC9',
            'chart_traced' => 'f9H2aO3tBzi',
            'chart_syphilis' => 'BY10VD4YXAq',
            'bzp_written' => 'P8wbBhQIKCv',
            'bzp_dosage' => 'uvp5is5NbAf',
            'notes' => 'Iugv8ctU1sa',
            'photo' => 'OAUxxJeg5QJ'
        ],
        'form8' => [
            'initials' => 'NoeO9uQZmFt',
            'reg_no' => 'RI4sNhdrzr5',
            'htc_positive' => 'dkGKiYmArH0',
            'anc_positive' => 'hn4YnV6jwMO',
            'test_date' => 'fPfoGe8uUhK',
            'chart_traced' => 'HaZVDBJMAeZ',
            'chart_syphilis' => 'uEhnbXHsX6L',
            'bzp_written' => 'Hx9qlbOHIGO',
            'bzp_dosage' => 'Cg7K2yIe3UR',
            'notes' => 'hZxx9w5kWbM',
            'photo' => 'ePmJdQ2yyKV'
        ],
        'form9' => [
            'initials' => 'KvoTAL8B1xz',
            'reg_no' => 'ebtXfdga1Zn',
            'htc_positive' => 'oCcqif0Hqbb',
            'anc_positive' => 'sD4D6blDZKr',
            'test_date' => 'UdzTi4BWWKq',
            'chart_traced' => 'pBwM3XX5q26',
            'chart_syphilis' => 'VePC56zVCOP',
            'bzp_written' => 'AnzJkVRRZfJ',
            'bzp_dosage' => 'VivBIzwSE5H',
            'notes' => 'x9eyXfPvV0a',
            'photo' => 'SIUIXcmCG7F'
        ],
        'form10' => [
            'initials' => 'kFwTRl5Bxie',
            'reg_no' => 'MzhSigrw6x6',
            'htc_positive' => 'nzuUqWGSn9z',
            'anc_positive' => 'iAQf9zKL6JX',
            'test_date' => 'Q34v9ZN85BX',
            'chart_traced' => 'oupmeKdLG9j',
            'chart_syphilis' => 'fJyDQ41YPf3',
            'bzp_written' => 'VXwZAxqYG96',
            'bzp_dosage' => 'MHZ3wuPAPMa',
            'notes' => 'IffPM8nI9WE',
            'photo' => 'FoVwkpTlBVy'
        ]
    ];

    public function getSyphilisTracingEvents()
    {
        $programId = 'hjVPbjxcTZU';
        $rawData = $this->fetchData($programId);

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        // Mapping of commonly needed fields
        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "GjHuy28sQ18" => 'has_syphilis_positive',
        ];

        // Collect all chart_syphilis dataElement IDs from all forms
        $chartSyphilisElements = array_map(function ($form) {
            return $form['chart_syphilis'];
        }, $this->formDataElements);

        $events = [];

        foreach ($rawData['events'] as $event) {
            // Initialize flat row
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';
            $flat['has_syphilis_positive'] = 'No'; // Default

            // Loop through dataValues
            foreach ($event['dataValues'] as $dv) {
                $de = $dv['dataElement'];
                $value = trim($dv['value']);

                // Normalize boolean strings
                if (strtolower($value) === 'true') {
                    $value = 'Yes';
                } elseif (strtolower($value) === 'false') {
                    $value = 'No';
                }

                // Mark syphilis-positive if any form's chart_syphilis DE has Yes
                if (in_array($de, $chartSyphilisElements) && strtolower($value) === 'yes') {
                    $flat['has_syphilis_positive'] = 'Yes';
                }

                // Store mapped values
                if (isset($mapping[$de])) {
                    $key = $mapping[$de];
                    $flat[$key] = $value;
                }
            }

            // Resolve orgUnit path if available
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            // Store event ID
            $flat['eventId'] = $event['event'];

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    public function getClientsByEvent($eventId)
    {
        $programId = 'hjVPbjxcTZU';
        $raw = $this->fetchData($programId);
        if (!$raw || !isset($raw['events'])) return [];

        $clients = [];

        foreach ($raw['events'] as $event) {
            if ($event['event'] !== $eventId) continue;

            foreach ($this->formDataElements as $formName => $deList) {
                $row = ['form' => $formName];
                foreach ($event['dataValues'] as $dv) {
                    $key = array_search($dv['dataElement'], $deList);
                    if ($key !== false) {
                        $row[$key] = $dv['value'];
                    }
                }
                if (!empty($row['chart_syphilis']) && in_array(strtolower($row['chart_syphilis']), ['true', 'yes', 'y'])) {
                    $clients[] = $row;
                }

            }
        }

        return $clients;
    }
        /** ---------------- COMMODITIES REPORTS -------------------- **/
    //stockreoom report
    public function getStockRoomEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "hlRFxdVbmcD" => 'visited_stockroom',
            "VRNN75i9Jrg" => 'explain_why_not',
            "tQhXXfMiJzy" => 'hiv_syphilis_dual_test',
            "XSZpD0LtwMv" => 'dual_test_expiry',
            "ZYRssdmwHQ5" => 'syphilis_rapid_test',
            "jV0RGfOvenu" => 'syphilis_test_expiry',
            "Vbd75f2YA3y" => 'hiv_determine',
            "eksOEsF6zoT" => 'hiv_determine_expiry',
            "aEr9bdhScTe" => 'hiv_bioline',
            "gG4SDo1P2yc" => 'hiv_bioline_expiry',
            "eJ6TeS8VUeG" => 'hiv_unigold',
            "sx3gqeFN3GI" => 'hiv_unigold_expiry',
            "eGA4JJqbSFj" => 'bzp_penicillin',
            "zXrB9MxkzsH" => 'bzp_penicillin_expiry',
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //lab report
    public function getLabRoomEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',         
            "FwMbtY4t9YI" => 'is_back_check_survey',        
            "Drmdri2R2d8" => 'visited_lab',                  
            "F5UAsXJQTqo" => 'explain_why_not',              
            "qcy5fDjefX9" => 'hiv_syphilis_dual_test',     
            "NmaBixHrnjO" => 'dual_test_expiry',            
            "ao9ZdB1ror5" => 'syphilis_rapid_test',          
            "ekApwC5T9ju" => 'syphilis_test_expiry',         
            "v00OVNFqpx2" => 'hiv_determine',               
            "Z3ETC4eZGPb" => 'hiv_determine_expiry',        
            "if2H47j26hy" => 'hiv_bioline',                 
            "v3VU5pvJQko" => 'hiv_bioline_expiry',          
            "Wbuqkkvimrp" => 'hiv_unigold',                
            "QfuuFX3VWih" => 'hiv_unigold_expiry',            
            "kN23jwWluJW" => 'bzp_penicillin',                 
            "W6M2xKFAhwT" => 'bzp_penicillin_expiry',           
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //pharmacy report
    public function getPharmacyEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',       
            "FwMbtY4t9YI" => 'is_back_check_survey',      
            "zZgQO6CNQGN" => 'visited_pharmacy',          
            "MBqEsKu05Od" => 'explain_why_not',            
            "ClpXRd29EAC" => 'hiv_syphilis_dual_test',     
            "w9rrVPPuQwz" => 'dual_test_expiry',           
            "a7IccjVjbhd" => 'syphilis_rapid_test',        
            "G4yZ8Akkdpe" => 'syphilis_test_expiry',       
            "KFTsapWx57v" => 'hiv_determine',             
            "RtTq6zFBUbG" => 'hiv_determine_expiry',       
            "MmocfrZ79Ea" => 'hiv_bioline',                 
            "HxAnHQGCPeG" => 'hiv_bioline_expiry',          
            "Wbuqkkvimrp" => 'hiv_unigold',                 
            "xpMa4sivoT2" => 'hiv_unigold_expiry',           
            "kN23jwWluJW" => 'bzp_penicillin',               
            "LCjZW0T6g0J" => 'bzp_penicillin_expiry',        
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //cousellong room report
    public function getCounsellingEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',          
            "FwMbtY4t9YI" => 'is_back_check_survey',         
            "hFFVILcxLfr" => 'visited_counselling_testing',  
            "QcgNuSr00P5" => 'explain_why_not',                
            "S9vaIJnZanS" => 'hiv_syphilis_dual_test',        
            "eVkQBNVxMqA" => 'dual_test_expiry',              
            "L7S8lORxdyb" => 'syphilis_rapid_test',            
            "Kgzcvl1jPt3" => 'syphilis_test_expiry',          
            "m5kJ1XeQJQb" => 'hiv_determine',                 
            "WGOERnVgNuS" => 'hiv_determine_expiry',          
            "PJq8pXs5aW1" => 'hiv_bioline',                     
            "Vx2ASX66Ydj" => 'hiv_bioline_expiry',             
            "sazyoAwlKNn" => 'hiv_unigold',                    
            "W65qGuPkiwF" => 'hiv_unigold_expiry',              
            "NwzQup2etCD" => 'bzp_penicillin',                 
            "jfTP1n87VfY" => 'bzp_penicillin_expiry',          
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //injection room
    public function getInjectionEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',          
            "FwMbtY4t9YI" => 'is_back_check_survey',          
            "FCdEczmws8m" => 'visited_injection_room',        
            "Ph4SDQKkVXN" => 'explain_why_not',               
            "XzcOMpV5UuQ" => 'hiv_syphilis_dual_test',        
            "gNjGI3Q5vir" => 'dual_test_expiry',               
            "F0fDpCFd0hC" => 'syphilis_rapid_test',            
            "So9AFdCzUfk" => 'syphilis_test_expiry',           
            "dQ0LMNqaf1Y" => 'hiv_determine',                 
            "CdvQjVZOkdC" => 'hiv_determine_expiry',           
            "CwuN59FElft" => 'hiv_bioline',                     
            "YpqI34tmM8c" => 'hiv_bioline_expiry',              
            "M2BmIbyw4BT" => 'hiv_unigold',                    
            "CbJlc39wX2Q" => 'hiv_unigold_expiry',              
            "kN23jwWluJW" => 'bzp_penicillin',                  
            "JQUpeJuQJyQ" => 'bzp_penicillin_expiry',           
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //anc room 1
    public function getAncRoom1Events()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',           
            "FwMbtY4t9YI" => 'is_back_check_survey',         
            "TGyX7VgiJ6r" => 'visited_anc_room_1',           
            "srtrkBDFGZV" => 'explain_why_not',               
            "o17IKQ5cGWO" => 'hiv_syphilis_dual_test',       
            "LXawxsfsP5i" => 'dual_test_expiry',             
            "hgyoD6S33FR" => 'syphilis_rapid_test',           
            "nH1EMKGjDYj" => 'syphilis_test_expiry',          
            "Zdt8XuxE0fU" => 'hiv_determine',                 
            "Sm4M0f7uGjG" => 'hiv_determine_expiry',           
            "HQCTRtxz1UF" => 'hiv_bioline',                    
            "MnAZjH2DWxu" => 'hiv_bioline_expiry',              
            "CvqzCIP9P5N" => 'hiv_unigold',                   
            "JG37Ime5mwO" => 'hiv_unigold_expiry',             
            "zLYLjz9pe2l" => 'bzp_penicillin',                  
            "MrXLoVkC5Zr" => 'bzp_penicillin_expiry',          
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //anc room 2
    public function getAncRoom2Events()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',          
            "FwMbtY4t9YI" => 'is_back_check_survey',          
            "diMHtNrLnMs" => 'visited_anc_room_2',           
            "ewI9DzcPBFN" => 'explain_why_not',               
            "ZyxXbuX0Ixx" => 'hiv_syphilis_dual_test',       
            "B2d3SapR9U1" => 'dual_test_expiry',              
            "Oyn4XArhWMC" => 'syphilis_rapid_test',           
            "RAUQOAvztAJ" => 'syphilis_test_expiry',          
            "HeGoqudcWen" => 'hiv_determine',                 
            "s82lBNsU1HK" => 'hiv_determine_expiry',        
            "ugcN04BtCKH" => 'hiv_bioline',                   
            "Pb3rCmnThKU" => 'hiv_bioline_expiry',            
            "HVjVVe91fAd" => 'hiv_unigold',                   
            "eShoVH98Y0T" => 'hiv_unigold_expiry',            
            "moJzzggD5ec" => 'bzp_penicillin',                
            "Ev8Kzu7xnrT" => 'bzp_penicillin_expiry',        
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //anc room 3
    public function getAncRoom3Events()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',          
            "FwMbtY4t9YI" => 'is_back_check_survey',          
            "RuWQXQ1H8M9" => 'visited_anc_room_3',            
            "aUVbdLfUBMM" => 'explain_why_not',              
            "G1xdh2o1iSg" => 'hiv_syphilis_dual_test',        
            "AJ8uoF5jyWu" => 'dual_test_expiry',               
            "ZzFeFsjoL6A" => 'syphilis_rapid_test',            
            "ZBZel4JKHST" => 'syphilis_test_expiry',           
            "inlNhmkMCfK" => 'hiv_determine',                 
            "m72PbC8Zcie" => 'hiv_determine_expiry',           
            "zKN1Uuh5a9T" => 'hiv_bioline',                  
            "eOs5VPyyUxr" => 'hiv_bioline_expiry',            
            "QumjVwaaUtn" => 'hiv_unigold',                 
            "rQGrIj9VFFv" => 'hiv_unigold_expiry',          
            "JDyiY84IpL3" => 'bzp_penicillin',              
            "QjFh9s8csoR" => 'bzp_penicillin_expiry',       
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //anc room 4
    public function getAncRoom4Events()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',            
            "FwMbtY4t9YI" => 'is_back_check_survey',          
            "KrBzPbdGZ2X" => 'visited_anc_room_4',             
            "fuAuKFzRNA0" => 'explain_why_not',                
            "yVf7HYoBpyz" => 'hiv_syphilis_dual_test',        
            "k2kTv42AHKg" => 'dual_test_expiry',              
            "ZYRssdmwHQ5" => 'syphilis_rapid_test',            
            "G2kbTFMNVfd" => 'syphilis_test_expiry',           
            "Nyw0TN9y58j" => 'hiv_determine',                  
            "ne4mJSNXo1b" => 'hiv_determine_expiry',           
            "ZHCGu9pjFck" => 'hiv_bioline',                    
            "EHOVwZ8AJm0" => 'hiv_bioline_expiry',             
            "zIcMgz12Pk8" => 'hiv_unigold',                    
            "XFUdfLIuL3Q" => 'hiv_unigold_expiry',            
            "f8ySMaliQTc" => 'bzp_penicillin',                 
            "hBQGVZdkhxB" => 'bzp_penicillin_expiry',          
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //other rooms
    public function getOtherRoomEvents()
    {
       $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',          
            "FwMbtY4t9YI" => 'is_back_check_survey',        
            "aIPZHd3K92j" => 'visited_other_rooms',          
            "cJgbsJo8ddh" => 'please_specify_other_room',    
            "D2R3gFZbxpf" => 'hiv_syphilis_dual_test',       
            "AUQzx5xsjCK" => 'dual_test_expiry',             
            "JScK7rsW4LM" => 'syphilis_rapid_test',        
            "LOqDuMKZzvW" => 'syphilis_test_expiry',         
            "nWbs55GU6AT" => 'hiv_determine',               
            "ROtQIET4Ymy" => 'hiv_determine_expiry',        
            "eJ1EhT2iBAG" => 'hiv_bioline',                 
            "VNzZQ9FJ39P" => 'hiv_bioline_expiry',          
            "EhQji287MmG" => 'hiv_unigold',               
            "Z698Whgnr5p" => 'hiv_unigold_expiry',           
            "iQbOK2kctub" => 'bzp_penicillin',               
            "wYGD2VsRnYW" => 'bzp_penicillin_expiry',        
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
            $flat['createdBy'] = $event['completedBy'] ?? 'N/A';
            $flat['national'] = '';
            $flat['district'] = '';
            $flat['chiefdom'] = '';
            $flat['facility'] = '';

            // Map values and convert booleans to Yes/No
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = strtolower(trim($dv['value']));
                    if ($value === 'true') $value = 'Yes';
                    elseif ($value === 'false') $value = 'No';
                    $flat[$key] = $value;
                }
            }

            // Resolve org unit names for the event's orgUnit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $flat = array_merge($flat, $orgNames);
            }

            $events[] = $flat;
        }

        return ['events' => $events];
    }
    //Inventory's manager report

    public function getInventoryReportEvents()
    {
        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => []];
        }

        $mapping = [
            "jJYmphNds7j" => 'master_trainer_name',
            "FwMbtY4t9YI" => 'is_back_check_survey',
            "mrmLcjY3S18"    => 'staff_name',
            "zewutA7cZ9d"    => 'consent_signed',
            "Kea9QmFpYri"    => 'stockout_dual_test',
            "UiI8pNTTXzV"    => 'stockout_syphilis_only',
            "SCcDL9sRxns"    => 'unable_to_test_syphilis',
            "hWYUgSRL6mT"    => 'unable_to_treat_bzp',
            "jf2T7qkeyAw"    => 'stockout_duration_bzp',
            "f6DWw28C8Oy"    => 'bzp_record_reviewed',
            "Zom5sBJ8bbv"    => 'why_not_reviewed',
            "LGTApxmff70"    => 'record_type',
            "rrCoREy2JjV"    => 'record_type_other',
            "QiaQticmPnI"    => 'bzp_record_confirms_stockout',
            "Lc9Jofl3T0"     => 'stockout_start_1',
            "tehWprheDUZ"    => 'stockout_end_1',
            "ks9TjtNPGar"    => 'stockout_1_not_ended',
            "AniF0046p0e"    => 'second_stockout_occurred',
            "ZaCRLQ7PTZp"    => 'stockout_start_2',
            "sCCZPJBxRK1"    => 'stockout_end_2',
            "hZ24fvpLKUH"    => 'stockout_2_not_ended',
            "qQPStZ08bKz"    => 'bzp_found_today',
            "EIgwQPsxELz"    => 'bzp_restock_date',
            "R638mztTMbY"    => 'photo_stock_status',
            "ljiWhpx4Kvy"    => 'photo_consent_page',
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            $flat = array_fill_keys(array_values($mapping), '');
            $flat['eventDate'] = substr($event['eventDate'] ?? '', 0, 10);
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