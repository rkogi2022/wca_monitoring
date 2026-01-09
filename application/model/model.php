<?php

class Model
{
    private $db;
    private $apiUrl = "https://wca.evidenceaction.org/api/29";
    private $username = "Rita";
    private $password = "Rit@kogi123";

    private $allOrgUnitsCache = null;  // cache for all org units data
    private $orgUnitCache = [];
    public function getDb()
    {
        return $this->db;
    }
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
            return;
        }

        // Try loading from database first
        $stmt = $this->db->query("SELECT id, name, path, level FROM org_units");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($rows)) {
            $this->allOrgUnitsCache = [];
            foreach ($rows as $row) {
                $this->allOrgUnitsCache[$row['id']] = $row;
            }
            return;
        }

        // If DB empty, fetch from DHIS2 API
        $response = $this->request('/organisationUnits.json?fields=id,name,path,level&paging=false');

        if (isset($response['organisationUnits']) && is_array($response['organisationUnits'])) {
            $this->allOrgUnitsCache = [];
            $insertStmt = $this->db->prepare(
                "INSERT INTO org_units (id, name, path, level) VALUES (:id, :name, :path, :level)"
            );

            foreach ($response['organisationUnits'] as $unit) {
                $this->allOrgUnitsCache[$unit['id']] = [
                    'id' => $unit['id'],
                    'name' => $unit['name'],
                    'path' => $unit['path'],
                    'level' => $unit['level'],
                ];

                // save to DB
                $insertStmt->execute([
                    ':id' => $unit['id'],
                    ':name' => $unit['name'],
                    ':path' => $unit['path'],
                    ':level' => $unit['level'],
                ]);
            }
        } else {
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

    public function fetchData($programId, $fromDate = null, $toDate = null)
    {
        $url = "/events.json?program=$programId&fields=event,eventDate,orgUnit,completedBy,lastUpdated,dataValues[dataElement,value]";

        // Add date filter
        if ($fromDate) $url .= "&startDate=" . date('Y-m-d', strtotime($fromDate));
        if ($toDate) $url .= "&endDate=" . date('Y-m-d', strtotime($toDate));

        // Optional: use paging if still many events
        $url .= "&pageSize=500"; // small batches
        $fullUrl = $this->apiUrl . $url;

        error_log("Fetching from URL: $fullUrl"); 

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

    private function fetchTrackedEntitiesPaged($programId)
    {
        $page = 1;
        $entities = [];

        do {
            $url = "/trackedEntityInstances.json?program=$programId&ouMode=ALL&skipPaging=false&page=$page&pageSize=500&fields=trackedEntityInstance,orgUnit,lastUpdated,attributes[attribute,value]";
            
            $response = $this->request($url);

            if (!$response || empty($response['trackedEntityInstances'])) {
                break;
            }

            foreach ($response['trackedEntityInstances'] as $tei) {
                $entities[] = $tei;
            }

            // Continue if we received exactly 500 items
            $more = (count($response['trackedEntityInstances']) === 500);

            $page++;

        } while ($more);

        return $entities;
    }

        /** ---------------- VSW Household survey REPORTS -------------------- **/
    public function VswTrackedEntities()
    {
        $programId = 'DC4M6XYmWji';

        //Use the paginated fetcher
        $trackedEntities = $this->fetchTrackedEntitiesPaged($programId);

        if (empty($trackedEntities)) {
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

        //Prepare insert statement 
        $insert = $this->db->prepare("
            INSERT INTO vsw_tracked_entities
            (tei_id, org_unit_name, last_updated, visit_date, mrn, patient_type, first_name, last_name, gps_location, sibling_under5,
            mother_attending_anc, enter_mrn_of_anc_clients, enter_name_of_anc_clients, enter_mrn_of_u5_clients, enter_name_of_u5_clients, comment)
            VALUES (:tei_id, :org_unit_name, :last_updated, :visit_date, :mrn, :patient_type, :first_name, :last_name, :gps_location, :sibling_under5,
                    :mother_attending_anc, :enter_mrn_of_anc_clients, :enter_name_of_anc_clients, :enter_mrn_of_u5_clients, :enter_name_of_u5_clients, :comment)
            ON DUPLICATE KEY UPDATE 
                last_updated = VALUES(last_updated),
                visit_date = VALUES(visit_date),
                mrn = VALUES(mrn),
                patient_type = VALUES(patient_type),
                first_name = VALUES(first_name),
                last_name = VALUES(last_name),
                gps_location = VALUES(gps_location),
                sibling_under5 = VALUES(sibling_under5),
                mother_attending_anc = VALUES(mother_attending_anc),
                enter_mrn_of_anc_clients = VALUES(enter_mrn_of_anc_clients),
                enter_name_of_anc_clients = VALUES(enter_name_of_anc_clients),
                enter_mrn_of_u5_clients = VALUES(enter_mrn_of_u5_clients),
                enter_name_of_u5_clients = VALUES(enter_name_of_u5_clients),
                comment = VALUES(comment)
        ");

        $count = 0;
        $entities = [];

        foreach ($trackedEntities as $tei) {
            $entityData = [
                'tei_id'        => $tei['trackedEntityInstance'],
                'org_unit_name' => $this->getOrgUnitDetails($tei['orgUnit'])['name'] ?? '',
                'last_updated'  => $tei['lastUpdated'] ?? '',
                'visit_date' => '',
                'mrn' => '',
                'patient_type' => '',
                'first_name' => '',
                'last_name' => '',
                'gps_location' => '',
                'sibling_under5' => '',
                'mother_attending_anc' => '',
                'enter_mrn_of_anc_clients' => '',
                'enter_name_of_anc_clients' => '',
                'enter_mrn_of_u5_clients' => '',
                'enter_name_of_u5_clients' => '',
                'comment' => '',
            ];

            // Fill in attributes
            if (isset($tei['attributes'])) {
                foreach ($tei['attributes'] as $attribute) {
                    $key = $attribute['attribute'];
                    if (isset($mapping[$key])) {
                        $entityData[$mapping[$key]] = $attribute['value'] ?? '';
                    }
                }
            }

            // Save directly to DB
            $insert->execute($entityData);
            $count++;

            // Optionally collect a few for immediate display
            if ($count <= 50) {
                $entities[] = $entityData;
            }
        }

        //Return just a preview of inserted data
        return [
            'inserted' => $count,
            'entities' => $entities
        ];
    }

    public function getVswTrackedEntitiesFromDB()
    {
        $sql = "SELECT * 
                FROM vsw_tracked_entities 
                ORDER BY last_updated DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVswTrackedEntitiesPaged($start, $length, $search = '', $startDate = null, $endDate = null)
     {
        // Base query
        $baseQuery = "FROM vsw_tracked_entities WHERE 1 ";

        // Searching
        if (!empty($search)) {
            $baseQuery .= "AND (
                first_name LIKE :search OR
                last_name LIKE :search OR
                mrn LIKE :search OR
                patient_type LIKE :search OR
                org_unit_name LIKE :search
            ) ";
        }

        // Date filtering
        if (!empty($startDate)) {
            $baseQuery .= " AND last_updated >= :startDate ";
        }
        if (!empty($endDate)) {
            $baseQuery .= " AND last_updated <= :endDate ";
        }

        // Total records without filtering
        $totalStmt = $this->db->prepare("SELECT COUNT(*) $baseQuery");

        if (!empty($search)) {
            $totalStmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        }
        if (!empty($startDate)) {
            $totalStmt->bindValue(':startDate', $startDate . ' 00:00:00', PDO::PARAM_STR);
        }
        if (!empty($endDate)) {
            $totalStmt->bindValue(':endDate', $endDate . ' 23:59:59', PDO::PARAM_STR);
        }

        $totalStmt->execute();
        $recordsTotal = $totalStmt->fetchColumn();

        // Fetch paginated data
        $dataQuery = "SELECT * $baseQuery ORDER BY last_updated DESC LIMIT :start, :length";
        $stmt = $this->db->prepare($dataQuery);

        if (!empty($search)) {
            $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        }
        if (!empty($startDate)) {
            $stmt->bindValue(':startDate', $startDate . ' 00:00:00', PDO::PARAM_STR);
        }
        if (!empty($endDate)) {
            $stmt->bindValue(':endDate', $endDate . ' 23:59:59', PDO::PARAM_STR);
        }

        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);

        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsTotal,
            "data"            => $data
        ];
     }

    public function getVswTrackedEntitiesForDownload($from = null, $to = null)
    {
        $params = [];
        $whereClauses = [];

        // Filter by last_updated instead of visit_date
        if (!empty($from)) {
            $whereClauses[] = "last_updated >= :fromDate";
            $params[':fromDate'] = $from . ' 00:00:00';
        }

        if (!empty($to)) {
            $whereClauses[] = "last_updated <= :toDate";
            $params[':toDate'] = $to . ' 23:59:59';
        }

        $whereSql = count($whereClauses) ? " WHERE " . implode(' AND ', $whereClauses) : "";

        $stmt = $this->db->prepare("
            SELECT 
                org_unit_name,
                last_updated,
                visit_date,
                mrn,
                patient_type,
                first_name,
                last_name,
                gps_location,
                sibling_under5,
                mother_attending_anc,
                enter_mrn_of_anc_clients,
                enter_name_of_anc_clients,
                enter_mrn_of_u5_clients,
                enter_name_of_u5_clients,
                comment
            FROM vsw_tracked_entities
            $whereSql
            ORDER BY last_updated DESC
        ");

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    /** ---------------- MMS ADHERANCE FORM REPORTS -------------------- **/   
    public function MmsDataEvents($events)
    {
        $flatEvents = [];

        if (empty($events) || !is_array($events)) {
            // Safely return empty array if input is invalid
            return [];
        }

            // Map of DHIS2 DEs to your database columns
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

            // List all numeric/decimal columns
            $numericColumns = [
                // HB & PCV values
                'visit1_hb_value','visit1_pcv_value',
                'visit2_hb_value','visit2_pcv_value',
                'visit3_hb_value','visit3_pcv_value',
                'visit4_hb_value','visit4_pcv_value',
                'visit5_hb_value','visit5_pcv_value',
                'visit6_hb_value','visit6_pcv_value',
                'visit7_hb_value','visit7_pcv_value',
                'visit8_hb_value','visit8_pcv_value',

                // Distributed quantities
                'visit1_mms_quantity','visit1_ifa_quantity','visit1_iron_quantity','visit1_folic_acid_quantity',
                'visit2_mms_quantity','visit2_ifa_quantity','visit2_iron_quantity','visit2_folic_acid_quantity',
                'visit3_mms_quantity','visit3_ifa_quantity','visit3_iron_quantity','visit3_folic_acid_quantity',
                'visit4_mms_quantity','visit4_ifa_quantity','visit4_iron_quantity','visit4_folic_acid_quantity',
                'visit5_mms_quantity','visit5_ifa_quantity','visit5_iron_quantity','visit5_folic_acid_quantity',
                'visit6_mms_quantity','visit6_ifa_quantity','visit6_iron_quantity','visit6_folic_acid_quantity',
                'visit7_mms_quantity','visit7_ifa_quantity','visit7_iron_quantity','visit7_folic_acid_quantity',
                'visit8_mms_quantity','visit8_ifa_quantity','visit8_iron_quantity','visit8_folic_acid_quantity',

                // Consumed quantities
                'visit2_mms_quantity_consumed','visit2_ifa_quantity_consumed','visit2_iron_quantity_consumed','visit2_folic_acid_quantity_consumed',
                'visit3_mms_quantity_consumed','visit3_ifa_quantity_consumed','visit3_iron_quantity_consumed','visit3_folic_acid_quantity_consumed',
                'visit4_mms_quantity_consumed','visit4_ifa_quantity_consumed','visit4_iron_quantity_consumed','visit4_folic_acid_quantity_consumed',
                'visit5_mms_quantity_consumed','visit5_ifa_quantity_consumed','visit5_iron_quantity_consumed','visit5_folic_acid_quantity_consumed',
                'visit6_mms_quantity_consumed','visit6_ifa_quantity_consumed','visit6_iron_quantity_consumed','visit6_folic_acid_quantity_consumed',
                'visit7_mms_quantity_consumed','visit7_ifa_quantity_consumed','visit7_iron_quantity_consumed','visit7_folic_acid_quantity_consumed',
                'visit8_mms_quantity_consumed','visit8_ifa_quantity_consumed','visit8_iron_quantity_consumed','visit8_folic_acid_quantity_consumed',
            ];


        foreach ($events as $event) {
            // Initialize all mapped columns with NULL for safety
            $flat = [
                'event_id' => $event['event'] ?? null,
                'eventDate'  => $event['eventDate'] ?? null, 
            ];

            $hierarchy = $this->resolveOrgUnitPathNigeria($event['orgUnit'] ?? null);
            $flat = array_merge($flat, $hierarchy);

            // Initialize all mapped columns to NULL
            foreach ($mapping as $de => $col) {
                $flat[$col] = null;
            }

            // Map dataValues safely
            if (!empty($event['dataValues']) && is_array($event['dataValues'])) {
                foreach ($event['dataValues'] as $dv) {
                    $de = $dv['dataElement'] ?? null;
                    if ($de && isset($mapping[$de])) {
                        $value = trim($dv['value'] ?? '');

                        // Convert booleans to Yes/No
                        if (strtolower($value) === 'true') $value = 'Yes';
                        elseif (strtolower($value) === 'false') $value = 'No';

                        // Convert empty strings to NULL for numeric/decimal fields
                        if (in_array($mapping[$de], $numericColumns) && $value === '') {
                            $value = null;
                        }

                        $flat[$mapping[$de]] = $value;
                    }
                }
            }

            // Ensure all numeric columns exist
            foreach ($numericColumns as $col) {
                if (!isset($flat[$col])) {
                    $flat[$col] = null;
                }
            }

            $flatEvents[] = $flat;
        }

        return $flatEvents;
    }

    public function saveMmsEventsInBatches($rawEvents, $batchSize = 200)
    {
        $flatEvents = $this->MmsDataEvents($rawEvents);

        if (empty($flatEvents)) {
            return; // nothing to insert
        }

        // Get columns from the first event
        $columns = array_keys($flatEvents[0]);

        // Prepare placeholders for each row (?, ?, ?, ...)
        $placeholders = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';

        // Build ON DUPLICATE KEY UPDATE part dynamically for all columns
        $updateColumns = array_map(fn($col) => "$col = VALUES($col)", $columns);
        $updateSql = implode(',', $updateColumns);

        $sql = "INSERT INTO mms_events (" . implode(',', $columns) . ") 
                VALUES $placeholders 
                ON DUPLICATE KEY UPDATE $updateSql";

        $stmt = $this->db->prepare($sql);

        // Process in batches
        foreach (array_chunk($flatEvents, $batchSize) as $batch) {
            $this->db->beginTransaction();
            try {
                foreach ($batch as $row) {
                    $stmt->execute(array_values($row));
                }
                $this->db->commit();
            } catch (PDOException $e) {
                $this->db->rollBack();
                error_log("Batch insert failed: " . $e->getMessage());
            }
        }
    }

    public function getPaginatedMmsEvents($length, $start, $search = '', $orderColumn = 'event_id', $orderDir = 'ASC', $columnsToFetch = [], $from = null, $to = null)
    {
        $db = $this->db;
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);

        // ---------------- ALL POSSIBLE COLUMNS ----------------
            $allColumns = [
                // ---------------- ORGUNIT ----------------
                'national',
                'state',
                'lga',
                'ward',
                'facility',

                // ---------------- GENERAL ----------------
                'mms_registration_number',
                'anemia_cohort',
                'client_name',
                'client_card_number',
                'phone_number',
                'age_years',
                'antenatal_attendance',
                'antenatal_visits_to_date',

                // ---------------- VISIT 1 ----------------
                'visit1_date',
                'visit1_age_of_pregnancy_weeks',
                'visit1_hb_tested',
                'visit1_hb_value',
                'visit1_pcv_tested',
                'visit1_pcv_value',
                'visit1_anemia_status',
                'visit1_referred_out',
                'visit1_mms_verification_method',
                'visit1_ifa_verification_method',
                'visit1_mms_distributed',
                'visit1_mms_quantity',
                'visit1_ifa_distributed',
                'visit1_ifa_quantity',
                'visit1_iron_distributed',
                'visit1_iron_quantity',
                'visit1_folic_acid_distributed',
                'visit1_folic_acid_quantity',

                // ---------------- VISIT 2 ----------------
                'visit2_date',
                'visit2_age_of_pregnancy_weeks',
                'visit2_hb_tested',
                'visit2_hb_value',
                'visit2_pcv_tested',
                'visit2_pcv_value',
                'visit2_anemia_status',
                'visit2_referred_out',
                'visit2_mms_consumed',
                'visit2_mms_quantity_consumed',
                'visit2_ifa_consumed',
                'visit2_ifa_quantity_consumed',
                'visit2_iron_consumed',
                'visit2_iron_quantity_consumed',
                'visit2_folic_acid_consumed',
                'visit2_folic_acid_quantity_consumed',
                'visit2_mms_verification_method',
                'visit2_ifa_verification_method',
                'visit2_mms_distributed',
                'visit2_mms_quantity',
                'visit2_ifa_distributed',
                'visit2_ifa_quantity',
                'visit2_iron_distributed',
                'visit2_iron_quantity',
                'visit2_folic_acid_distributed',
                'visit2_folic_acid_quantity',

                // ---------------- VISIT 3 ----------------
                'visit3_date',
                'visit3_age_of_pregnancy_weeks',
                'visit3_hb_tested',
                'visit3_hb_value',
                'visit3_pcv_tested',
                'visit3_pcv_value',
                'visit3_anemia_status',
                'visit3_referred_out',
                'visit3_mms_consumed',
                'visit3_mms_quantity_consumed',
                'visit3_ifa_consumed',
                'visit3_ifa_quantity_consumed',
                'visit3_iron_consumed',
                'visit3_iron_quantity_consumed',
                'visit3_folic_acid_consumed',
                'visit3_folic_acid_quantity_consumed',
                'visit3_mms_verification_method',
                'visit3_ifa_verification_method',
                'visit3_mms_distributed',
                'visit3_mms_quantity',
                'visit3_ifa_distributed',
                'visit3_ifa_quantity',
                'visit3_iron_distributed',
                'visit3_iron_quantity',
                'visit3_folic_acid_distributed',
                'visit3_folic_acid_quantity',

                // ---------------- VISIT 4 ----------------
                'visit4_date',
                'visit4_age_of_pregnancy_weeks',
                'visit4_hb_tested',
                'visit4_hb_value',
                'visit4_pcv_tested',
                'visit4_pcv_value',
                'visit4_anemia_status',
                'visit4_referred_out',
                'visit4_mms_consumed',
                'visit4_mms_quantity_consumed',
                'visit4_ifa_consumed',
                'visit4_ifa_quantity_consumed',
                'visit4_iron_consumed',
                'visit4_iron_quantity_consumed',
                'visit4_folic_acid_consumed',
                'visit4_folic_acid_quantity_consumed',
                'visit4_mms_verification_method',
                'visit4_ifa_verification_method',
                'visit4_mms_distributed',
                'visit4_mms_quantity',
                'visit4_ifa_distributed',
                'visit4_ifa_quantity',
                'visit4_iron_distributed',
                'visit4_iron_quantity',
                'visit4_folic_acid_distributed',
                'visit4_folic_acid_quantity',

                // ---------------- VISIT 5 ----------------
                'visit5_date',
                'visit5_age_of_pregnancy_weeks',
                'visit5_hb_tested',
                'visit5_hb_value',
                'visit5_pcv_tested',
                'visit5_pcv_value',
                'visit5_anemia_status',
                'visit5_referred_out',
                'visit5_mms_consumed',
                'visit5_mms_quantity_consumed',
                'visit5_ifa_consumed',
                'visit5_ifa_quantity_consumed',
                'visit5_iron_consumed',
                'visit5_iron_quantity_consumed',
                'visit5_folic_acid_consumed',
                'visit5_folic_acid_quantity_consumed',
                'visit5_mms_verification_method',
                'visit5_ifa_verification_method',
                'visit5_mms_distributed',
                'visit5_mms_quantity',
                'visit5_ifa_distributed',
                'visit5_ifa_quantity',
                'visit5_iron_distributed',
                'visit5_iron_quantity',
                'visit5_folic_acid_distributed',
                'visit5_folic_acid_quantity',

                // ---------------- VISIT 6 ----------------
                'visit6_date',
                'visit6_age_of_pregnancy_weeks',
                'visit6_hb_tested',
                'visit6_hb_value',
                'visit6_pcv_tested',
                'visit6_pcv_value',
                'visit6_anemia_status',
                'visit6_referred_out',
                'visit6_mms_consumed',
                'visit6_mms_quantity_consumed',
                'visit6_ifa_consumed',
                'visit6_ifa_quantity_consumed',
                'visit6_iron_consumed',
                'visit6_iron_quantity_consumed',
                'visit6_folic_acid_consumed',
                'visit6_folic_acid_quantity_consumed',
                'visit6_mms_verification_method',
                'visit6_ifa_verification_method',
                'visit6_mms_distributed',
                'visit6_mms_quantity',
                'visit6_ifa_distributed',
                'visit6_ifa_quantity',
                'visit6_iron_distributed',
                'visit6_iron_quantity',
                'visit6_folic_acid_distributed',
                'visit6_folic_acid_quantity',

                // ---------------- VISIT 7 ----------------
                'visit7_date',
                'visit7_age_of_pregnancy_weeks',
                'visit7_hb_tested',
                'visit7_hb_value',
                'visit7_pcv_tested',
                'visit7_pcv_value',
                'visit7_anemia_status',
                'visit7_referred_out',
                'visit7_mms_consumed',
                'visit7_mms_quantity_consumed',
                'visit7_ifa_consumed',
                'visit7_ifa_quantity_consumed',
                'visit7_iron_consumed',
                'visit7_iron_quantity_consumed',
                'visit7_folic_acid_consumed',
                'visit7_folic_acid_quantity_consumed',
                'visit7_mms_verification_method',
                'visit7_ifa_verification_method',
                'visit7_mms_distributed',
                'visit7_mms_quantity',
                'visit7_ifa_distributed',
                'visit7_ifa_quantity',
                'visit7_iron_distributed',
                'visit7_iron_quantity',
                'visit7_folic_acid_distributed',
                'visit7_folic_acid_quantity',

                // ---------------- VISIT 8 ----------------
                'visit8_date',
                'visit8_age_of_pregnancy_weeks',
                'visit8_hb_tested',
                'visit8_hb_value',
                'visit8_pcv_tested',
                'visit8_pcv_value',
                'visit8_anemia_status',
                'visit8_referred_out',
                'visit8_mms_consumed',
                'visit8_mms_quantity_consumed',
                'visit8_ifa_consumed',
                'visit8_ifa_quantity_consumed',
                'visit8_iron_consumed',
                'visit8_iron_quantity_consumed',
                'visit8_folic_acid_consumed',
                'visit8_folic_acid_quantity_consumed',
                'visit8_mms_verification_method',
                'visit8_ifa_verification_method',
                'visit8_mms_distributed',
                'visit8_mms_quantity',
                'visit8_ifa_distributed',
                'visit8_ifa_quantity',
                'visit8_iron_distributed',
                'visit8_iron_quantity',
                'visit8_folic_acid_distributed',
                'visit8_folic_acid_quantity',

                // ---------------- AUDIT ----------------
                'lastUpdated'
            ];

        // ---------------- SELECT COLUMNS ----------------
        if (empty($columnsToFetch)) $columnsToFetch = $allColumns;
        if (!is_array($columnsToFetch)) $columnsToFetch = [$columnsToFetch];
        $selectColumns = implode(',', array_intersect($allColumns, $columnsToFetch));
        if (empty($selectColumns)) $selectColumns = '*';

        // ---------------- BUILD WHERE CLAUSES ----------------
        $whereClauses = [];
        $params = [];
        $searchableColumns = ['client_name','facility','event_id','mms_registration_number','national','state','lga','ward','phone_number'];

        // Search
        if (!empty($search)) {
            $search = "%$search%";
            $searchConditions = [];
            foreach ($searchableColumns as $i => $col) {
                $param = ":s{$i}";
                $searchConditions[] = "$col LIKE $param";
                $params[$param] = $search;
            }
            $whereClauses[] = '(' . implode(' OR ', $searchConditions) . ')';
        }

        // Date range
        if (!empty($from)) {
            $whereClauses[] = "DATE_FORMAT(lastUpdated,'%Y-%m') >= :fromMonth";
            $params[':fromMonth'] = $from;
        }
        if (!empty($to)) {
            $whereClauses[] = "DATE_FORMAT(lastUpdated,'%Y-%m') <= :toMonth";
            $params[':toMonth'] = $to;
        }

        $whereSql = '';
        if (!empty($whereClauses)) $whereSql = ' WHERE ' . implode(' AND ', $whereClauses);

        // ---------------- TOTAL AND FILTERED ----------------
        $total = (int)$db->query("SELECT COUNT(*) FROM mms_events")->fetchColumn();

        if (!empty($whereSql)) {
            $countStmt = $db->prepare("SELECT COUNT(*) FROM mms_events $whereSql");
            foreach ($params as $k => $v) $countStmt->bindValue($k, $v);
            $countStmt->execute();
            $filtered = (int)$countStmt->fetchColumn();
        } else {
            $filtered = $total;
        }

        // ---------------- FETCH DATA ----------------
        $sql = "SELECT $selectColumns FROM mms_events $whereSql ORDER BY $orderColumn $orderDir LIMIT $start, $length";
        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'total' => $total,
            'filtered' => $filtered,
            'data' => $data
        ];
    }

    public function countAll()
    {
        $sql = "SELECT COUNT(*) AS total FROM mms_events";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return intval($stmt->fetch(PDO::FETCH_ASSOC)['total']);
    }

    public function getPaginated($start, $length)
    {
        $start = (int)$start;
        $length = (int)$length;

        $sql = "SELECT * FROM mms_events 
                ORDER BY id ASC 
                LIMIT $start, $length";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getNextBatch($lastId, $batchSize = 500)
    {
        $lastId = (int)$lastId;
        $batchSize = (int)$batchSize;

        $sql = "SELECT * FROM mms_events 
                WHERE id > $lastId 
                ORDER BY id ASC 
                LIMIT $batchSize";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMmsEvents($from = null, $to = null) {
        $params = [];
        $whereClauses = [];

        if (!empty($from)) {
            $whereClauses[] = "lastUpdated >= :fromDate";
            $params[':fromDate'] = $from . ' 00:00:00';
        }

        if (!empty($to)) {
            $whereClauses[] = "lastUpdated <= :toDate";
            $params[':toDate'] = $to . ' 23:59:59';
        }

        $whereSql = count($whereClauses) ? " WHERE " . implode(' AND ', $whereClauses) : "";

        $stmt = $this->db->prepare("SELECT * FROM mms_events $whereSql");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    /** ---------------- Quaterry Monitoring REPORTS -------------------- **/
    public function fetchAllEvents($programId, $fromDate = null, $toDate = null)
    {
        $page = 1;
        $pageSize = 500;
        $allEvents = [];

        do {
            // Build URL with pagination
            $url = "/events.json?program=$programId";
            $url .= "&fields=event,eventDate,orgUnit,completedBy,lastUpdated,dataValues[dataElement,value]";
            $url .= "&pageSize=$pageSize&page=$page";

            if ($fromDate) {
                $url .= "&startDate=" . date('Y-m-d', strtotime($fromDate));
            }
            if ($toDate) {
                $url .= "&endDate=" . date('Y-m-d', strtotime($toDate));
            }

            $fullUrl = $this->apiUrl . $url;
            error_log("Fetching page $page from URL: $fullUrl");

            // Curl Request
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
                break;
            }

            $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($httpStatus !== 200) {
                error_log("Bad response: $response");
                break;
            }

            $json = json_decode($response, true);

            if (!isset($json['events'])) {
                error_log("No events key on page $page");
                break;
            }

            $events = $json['events'];
            $count = count($events);

            error_log("Page $page fetched: $count events");

            // Add to master list
            $allEvents = array_merge($allEvents, $events);

            // If we fetched fewer than pageSize, we are done
            if ($count < $pageSize) {
                break;
            }

            $page++;

        } while (true);

        error_log("TOTAL EVENTS FETCHED: " . count($allEvents));

        return [
            "events" => $allEvents,
            "total" => count($allEvents)
        ];
    }

    // public function QMT_HTC_Events()
    // {
    //     $rawData = $this->fetchData('hjVPbjxcTZU'); 

    //     if (!$rawData || !isset($rawData['events'])) {
    //         return ['events' => [], 'inserted' => 0, 'skipped' => 0];
    //     }

    //         $mapping = [


    //             "jJYmphNds7j" => 'master_trainer_name',
    //             "FwMbtY4t9YI" => 'is_back_check_survey',
    //             "PtNeFSretxa" => 'anc_register_available',
    //             "aBo48m57Ira" => 'total_syphilis_pw_anc',
    //             "mNezyRKD9Ai" => 'anc_register_unavailable_explanation',
    //             "SdWO5CQo9Nb" => 'anc_alternative_tool',
    //             "VcC6vC4MUfU" => 'htc_register_available',
    //             "LIyNMyXmaJU" => 'total_syphilis_pw_htc',
    //             "djTj0bKewOI" => 'htc_register_unavailable_explanation',
    //             "FtsADaCplm6" => 'htc_alternative_tool',
    //             "GJ1iri9KDqS" => 'syphilis_positive_pregnant_wom',

    //             "rxq3ijc1JMN" => 'fp_apr_total',
    //             "aBo48m57Ira" => 'fp_apr_test_y',
    //             "sqxI9CBmKph" => 'fp_apr_test_n',
    //             "ZZXCXARVt5l" => 'fp_apr_test_mis',
    //             "VfnlkqsRDSY" => 'fp_apr_res_p',
    //             "yy0xPWObPHp" => 'fp_apr_res_n',
    //             "wnPthJmypq3" => 'fp_apr_res_mis',
    //             "N3eW7zfdOhE" => 'fp_may_total',
    //             "QutC9YEiDyN" => 'fp_may_test_y',
    //             "CUY28oKMbvm" => 'fp_may_test_n',
    //             "GOkCXLrtDcC" => 'fp_may_test_mis',
    //             "itChxU8EbwU" => 'fp_may_res_p',
    //             "Tl0F4vEiOgy" => 'fp_may_res_n',
    //             "tm5iUOb1JPt" => 'fp_may_res_mis',
    //             "DAQv75lW6CL" => 'fp_jun_total',
    //             "rGBbAGBJjPV" => 'fp_jun_test_y',
    //             "Ccf7tKrto1a" => 'fp_jun_test_n',
    //             "ogc7MleirqU" => 'fp_jun_test_mis',
    //             "BDMu500SlQx" => 'fp_jun_res_p',
    //             "czBlkplAP2b" => 'fp_jun_res_n',
    //             "fy3BGO3GtjT" => 'fp_jun_res_mis',

    //             "ZOfzX1A3XIs" => 'anc_apr_1st',
    //             "hML2bDSuSm4" => 'anc_apr_mis',
    //             "Cx40q3jBewJ" => 'anc_apr_syph',
    //             "aslZj1W3GPE" => 'anc_apr_bzp',
    //             "hjH6MNfDtSj" => 'anc_apr_syph_bzp',
    //             "Lq9aTRvef6d" => 'anc_may_1st',
    //             "Z5zjjkVCKWr" => 'anc_may_mis',
    //             "PXAMGQDSNeQ" => 'anc_may_syph',
    //             "Zf0eF4cEwWU" => 'anc_may_bzp',
    //             "IlTCi6w0jjk" => 'anc_may_syph_bzp',
    //             "FDyQsiE4Asu" => 'anc_jun_1st',
    //             "LRcIX1FJC9c" => 'anc_jun_mis',
    //             "DH9PhiYlZDT" => 'anc_jun_syph',
    //             "qWXSXkODQy0" => 'anc_jun_bzp',
    //             "r8mY05hacjp" => 'anc_jun_syph_bzp',

    //             "G1au93oY0Sf" => 'f1_initials',
    //             "sCNlcIeDUwT" => 'f1_reg_no',
    //             "GeB8A8xxWra" => 'f1_htc_positive',
    //             "fOMfjqJRBsR" => 'f1_anc_positive',
    //             "AXL2WroWXPp" => 'f1_test_date',
    //             "ontm4yzp5VO" => 'f1_chart_traced',
    //             "lCHimPvtaHT" => 'f1_chart_syphilis',
    //             "iASHuS91Zdx" => 'f1_discrepancy',
    //             "MCDvkoc2cIS" => 'f1_bzp_written',
    //             "goZktTtAqjX" => 'f1_why_no_bzp',
    //             "hjVPbjxcTZU" => 'f1_bzp_dosage',
    //             "wHnvV4AJaar" => 'f1_notes',

    //             "cJ9vp6cJsc8" => 'f2_initials',
    //             "ZpD3Si78CnX" => 'f2_reg_no',
    //             "kuE7GAjtnbU" => 'f2_htc_positive',
    //             "kjwIPjEnLa4" => 'f2_anc_positive',
    //             "MSbZ33yoqYh" => 'f2_test_date',
    //             "yPUiuSxIpC7" => 'f2_chart_traced',
    //             "XVr5BNY33EH" => 'f2_chart_syphilis',
    //             "pO8hCF3MtPK" => 'f2_discrepancy',
    //             "y2xW8PBCfyo" => 'f2_bzp_written',
    //             "L3YeeeTRXnd" => 'f2_why_no_bzp',
    //             "arUepKHJTgv" => 'f2_bzp_dosage',
    //             "k1v28f4Mxfo" => 'f2_notes',

    //             "FtSHZHaiv9a" => 'f3_initials',
    //             "sKF3Z0GPjSP" => 'f3_reg_no',
    //             "WoDzMEbxHxR" => 'f3_htc_positive',
    //             "AnEtFPyjuTa" => 'f3_anc_positive',
    //             "KSVT3wXk9IJ" => 'f3_test_date',
    //             "cl17ysxd1RA" => 'f3_chart_traced',
    //             "rlctgviJSVx" => 'f3_chart_syphilis',
    //             "WgBQk3haqnm" => 'f3_discrepancy',
    //             "iuEzRp1v9vd" => 'f3_bzp_written',
    //             "iE0niJ3ooOq" => 'f3_why_no_bzp',
    //             "NqeUoTjac4G" => 'f3_bzp_dosage',
    //             "bNrkmOXhOck" => 'f3_notes',

    //             "IeSNR1Mqe70" => 'f4_initials',
    //             "vpkpS59tulV" => 'f4_reg_no',
    //             "zsgvrrMP5Y7" => 'f4_htc_positive',
    //             "ieoVtdMdEZw" => 'f4_anc_positive',
    //             "vmludvLMKb5" => 'f4_test_date',
    //             "aJAya7dvQSz" => 'f4_chart_traced',
    //             "nTPO6y5uuOL" => 'f4_chart_syphilis',
    //             "Rd85q3IdGN2" => 'f4_discrepancy',
    //             "AOzDBMnVD5K" => 'f4_bzp_written',
    //             "lAnzi9o7QJq" => 'f4_why_no_bzp',
    //             "QouZh6BUKdk" => 'f4_bzp_dosage',
    //             "pvBIg6sQuTs" => 'f4_notes',

    //             "qS1Y6Edj0xW" => 'f5_initials',
    //             "WoyPo9CvjIx" => 'f5_reg_no',
    //             "PQ0qjton8KX" => 'f5_htc_positive',
    //             "uyZMovJmXhC" => 'f5_anc_positive',
    //             "JbrcTGbpuil" => 'f5_test_date',
    //             "rMnXP81kDS0" => 'f5_chart_traced',
    //             "XRNOWmfeAgA" => 'f5_chart_syphilis',
    //             "WkagMVTve3f" => 'f5_discrepancy',
    //             "n1DAql7Mkub" => 'f5_bzp_written',
    //             "sio4ueNYJUE" => 'f5_why_no_bzp',
    //             "JeV1B5qLUlD" => 'f5_bzp_dosage',
    //             "HrVYHwXHrNJ" => 'f5_notes',

    //             "SJaCsgUxqFm" => 'f6_initials',
    //             "DFDKbtnZjVk" => 'f6_reg_no',
    //             "LlSvFVnh1nz" => 'f6_htc_positive',
    //             "voKU6A7Xh6E" => 'f6_anc_positive',
    //             "tClr4DAJXlB" => 'f6_test_date',
    //             "qyZHrema77x" => 'f6_chart_traced',
    //             "xJyf6qYiInt" => 'f6_chart_syphilis',
    //             "pLQ8QWm3wjf" => 'f6_discrepancy',
    //             "kXD2kVLQqJZ" => 'f6_bzp_written',
    //             "dg7iUTU3WI5" => 'f6_why_no_bzp',
    //             "z6GmztGi8qh" => 'f6_bzp_dosage',
    //             "Am4xkr1StMH" => 'f6_notes',

    //             "ajEJXTw4Lb3" => 'f7_initials',
    //             "IjKvHaUdHeP" => 'f7_reg_no',
    //             "WWAkXjGTG6p" => 'f7_htc_positive',
    //             "HNM752DqHGD" => 'f7_anc_positive',
    //             "l7MkhMAkiC9" => 'f7_test_date',
    //             "f9H2aO3tBzi" => 'f7_chart_traced',
    //             "BY10VD4YXAq" => 'f7_chart_syphilis',
    //             "SBTDoKSI1Md" => 'f7_discrepancy',
    //             "P8wbBhQIKCv" => 'f7_bzp_written',
    //             "lZK9JA9i4td" => 'f7_why_no_bzp',
    //             "uvp5is5NbAf" => 'f7_bzp_dosage',
    //             "Iugv8ctU1sa" => 'f7_notes',

    //             "NoeO9uQZmFt" => 'f8_initials',
    //             "RI4sNhdrzr5" => 'f8_reg_no',
    //             "dkGKiYmArH0" => 'f8_htc_positive',
    //             "hn4YnV6jwMO" => 'f8_anc_positive',
    //             "fPfoGe8uUhK" => 'f8_test_date',
    //             "HaZVDBJMAeZ" => 'f8_chart_traced',
    //             "uEhnbXHsX6L" => 'f8_chart_syphilis',
    //             "pK3Iex3vO0i" => 'f8_discrepancy',
    //             "Hx9qlbOHIGO" => 'f8_bzp_written',
    //             "Wpaz0QyPIaX" => 'f8_why_no_bzp',
    //             "Cg7K2yIe3UR" => 'f8_bzp_dosage',
    //             "hZxx9w5kWbM" => 'f8_notes',

    //             "KvoTAL8B1xz" => 'f9_initials',
    //             "ebtXfdga1Zn" => 'f9_reg_no',
    //             "oCcqif0Hqbb" => 'f9_htc_positive',
    //             "sD4D6blDZKr" => 'f9_anc_positive',
    //             "UdzTi4BWWKq" => 'f9_test_date',
    //             "pBwM3XX5q26" => 'f9_chart_traced',
    //             "VePC56zVCOP" => 'f9_chart_syphilis',
    //             "ETKyT9d5JOD" => 'f9_discrepancy',
    //             "AnzJkVRRZfJ" => 'f9_bzp_written',
    //             "gPmaei6cLYE" => 'f9_why_no_bzp',
    //             "VivBIzwSE5H" => 'f9_bzp_dosage',
    //             "x9eyXfPvV0a" => 'f9_notes',

    //             "kFwTRl5Bxie" => 'f10_initials',
    //             "MzhSigrw6x6" => 'f10_reg_no',
    //             "nzuUqWGSn9z" => 'f10_htc_positive',
    //             "iAQf9zKL6JX" => 'f10_anc_positive',
    //             "Q34v9ZN85BX" => 'f10_test_date',
    //             "oupmeKdLG9j" => 'f10_chart_traced',
    //             "fJyDQ41YPf3" => 'f10_chart_syphilis',
    //             "g4I2trl8Kss" => 'f10_discrepancy',
    //             "VXwZAxqYG96" => 'f10_bzp_written',
    //             "bclSDnEmE7Y" => 'f10_why_no_bzp',
    //             "MHZ3wuPAPMa" => 'f10_bzp_dosage',
    //             "IffPM8nI9WE" => 'f10_notes',

    //             "DHmdC3nYn1x" => 'f11_initials',
    //             "ETYiYciJgMO" => 'f11_reg_no',
    //             "DUmibyJZG6j" => 'f11_htc_positive',
    //             "DFFNQ9kma9l" => 'f11_anc_positive',
    //             "EsXce8GU82J" => 'f11_test_date',
    //             "BsT80S6nRI5" => 'f11_chart_traced',
    //             "jNL5tiGFJwK" => 'f11_chart_syphilis',
    //             "WmSoYrF3SED" => 'f11_discrepancy',
    //             "KTQXqutW0VW" => 'f11_bzp_written',
    //             "eP9mW7q2l82" => 'f11_why_no_bzp',
    //             "vehjQs8dZVx" => 'f11_bzp_dosage',
    //             "qtNMATsNUf9" => 'f11_notes',

    //             "U3ayqVrVlGT" => 'f12_initials',
    //             "d2KtHlIAPdI" => 'f12_reg_no',
    //             "F6hrJWyi8wh" => 'f12_htc_positive',
    //             "rZf3VbbVqUe" => 'f12_anc_positive',
    //             "MyU2BlYoyTe" => 'f12_test_date',
    //             "StSV6p1nhlC" => 'f12_chart_traced',
    //             "ahoX7bp6l2W" => 'f12_chart_syphilis',
    //             "hVRGTm8HD6V" => 'f12_discrepancy',
    //             "swr8mQ8PJWL" => 'f12_bzp_written',
    //             "wbcKjGu6Oud" => 'f12_why_no_bzp',
    //             "OwTVVz8Ljjx" => 'f12_bzp_dosage',
    //             "HlFDfiL0BWJ" => 'f12_notes',

    //             "LOe3GdXwPCi" => 'f13_initials',
    //             "EbYLADXaNDb" => 'f13_reg_no',
    //             "Z1w9wCpNGnT" => 'f13_htc_positive',
    //             "TWHqkENkMi8" => 'f13_anc_positive',
    //             "vKkNftctenB" => 'f13_test_date',
    //             "j2ik9QNJ9hm" => 'f13_chart_traced',
    //             "aEGYnLnIrvl" => 'f13_chart_syphilis',
    //             "P14zmvQBHGw" => 'f13_discrepancy',
    //             "zLcoojlvvOB" => 'f13_bzp_written',
    //             "R5tT9jb91eu" => 'f13_why_no_bzp',
    //             "bkQAWZUvEO3" => 'f13_bzp_dosage',
    //             "WPoEJn8BOF1" => 'f13_notes',

    //             "YPRVL2C7K0I" => 'f14_initials',
    //             "lESlUtT4pjX" => 'f14_reg_no',
    //             "CdoTInGGklO" => 'f14_htc_positive',
    //             "nRzseYnbVG1" => 'f14_anc_positive',
    //             "lS4YORFDyiq" => 'f14_test_date',
    //             "PHvdgqHBvsw" => 'f14_chart_traced',
    //             "ih2FOZjP6uH" => 'f14_chart_syphilis',
    //             "ATGtzePa4op" => 'f14_discrepancy',
    //             "I1BBy5bp7aK" => 'f14_bzp_written',
    //             "dbdLZc7I2h8" => 'f14_why_no_bzp',
    //             "epAN2p8tDor" => 'f14_bzp_dosage',
    //             "X603w894WWM" => 'f14_notes',

    //             "qL132Gx2k2X" => 'f15_initials',
    //             "jPaXTrKCtJz" => 'f15_reg_no',
    //             "hkeToZeZFBk" => 'f15_htc_positive',
    //             "TnWfnmwCDWI" => 'f15_anc_positive',
    //             "aYvdTDkiFYJ" => 'f15_test_date',
    //             "lS1ukGEjGju" => 'f15_chart_traced',
    //             "oUCbTiSQA7U" => 'f15_chart_syphilis',
    //             "trLs9aMS5de" => 'f15_discrepancy',
    //             "zd8rXdwMV4y" => 'f15_bzp_written',
    //             "fKTVIhbQ8vp" => 'f15_why_no_bzp',
    //             "C5EJooejaOl" => 'f15_bzp_dosage',
    //             "nUy7qKsK1XN" => 'f15_notes',

    //             "HBj5SfdoaRa" => 'f16_initials',
    //             "bXMPDYy4GXc" => 'f16_reg_no',
    //             "Ph997kawFJR" => 'f16_htc_positive',
    //             "VthqETxcxKb" => 'f16_anc_positive',
    //             "GLCzYZ7Ad63" => 'f16_test_date',
    //             "DaNIFPbKhnH" => 'f16_chart_traced',
    //             "bdL5loxP7B6" => 'f16_chart_syphilis',
    //             "kdV079sl0ko" => 'f16_discrepancy',
    //             "w4cBdn2sRfd" => 'f16_bzp_written',
    //             "AgU4VqlERwX" => 'f16_why_no_bzp',
    //             "domyRHV2A9B" => 'f16_bzp_dosage',
    //             "yO7pS1yS9dO" => 'f16_notes',

    //             "s0jYgECTovn" => 'f17_initials',
    //             "DbqVHYTdSiY" => 'f17_reg_no',
    //             "ul5JYgqqRdr" => 'f17_htc_positive',
    //             "lMzllbEp5Wy" => 'f17_anc_positive',
    //             "dXYXsMlG1Do" => 'f17_test_date',
    //             "ZcIQTshVzgq" => 'f17_chart_traced',
    //             "ciAZrD7xcd6" => 'f17_chart_syphilis',
    //             "NojQdyWH0h9" => 'f17_discrepancy',
    //             "DdwOWe1PRR9" => 'f17_bzp_written',
    //             "b0tSthFLpkT" => 'f17_why_no_bzp',
    //             "RrDAH00hibA" => 'f17_bzp_dosage',
    //             "jqnDAguA5j5" => 'f17_notes',

    //             "A2BSiMaMx7e" => 'f18_initials',
    //             "HhO6DZeG6WV" => 'f18_reg_no',
    //             "dc1HM6niUBP" => 'f18_htc_positive',
    //             "fCCzitDJ6SY" => 'f18_anc_positive',
    //             "VDJu2GhYc2Y" => 'f18_test_date',
    //             "NTQ40DjE7Yd" => 'f18_chart_traced',
    //             "MCKSgKVTdA6" => 'f18_chart_syphilis',
    //             "sf3XBb9yJr6" => 'f18_discrepancy',
    //             "eyUKscs0ELs" => 'f18_bzp_written',
    //             "Qv3sBShQg6I" => 'f18_why_no_bzp',
    //             "MntpPalJvdm" => 'f18_bzp_dosage',
    //             "YWtz8ecvWG4" => 'f18_notes',

    //             "JtmODqLRXY0" => 'f19_initials',
    //             "UmOYeP3SJuo" => 'f19_reg_no',
    //             "CUDUsIBX2lr" => 'f19_htc_positive',
    //             "ZqcJWL2h1GV" => 'f19_anc_positive',
    //             "Qe1mwu2jTy7" => 'f19_test_date',
    //             "uWlYG88nBmi" => 'f19_chart_traced',
    //             "hhDHyQcIddn" => 'f19_chart_syphilis',
    //             "mOKiNPbEF8k" => 'f19_discrepancy',
    //             "anhEju1Kz8m" => 'f19_bzp_written',
    //             "Dd5X8yq5pC6" => 'f19_why_no_bzp',
    //             "q5nBLlcKncD" => 'f19_bzp_dosage',
    //             "J759Eohne08" => 'f19_notes',

    //             "fNsiBjJ8n7s" => 'f20_initials',
    //             "KT8fIEHT5Sd" => 'f20_reg_no',
    //             "YlLTbZId6sh" => 'f20_htc_positive',
    //             "bsehVrzloCL" => 'f20_anc_positive',
    //             "f8Gog5TZLJR" => 'f20_test_date',
    //             "FFl412BaazM" => 'f20_chart_traced',
    //             "DCViqERk2mX" => 'f20_chart_syphilis',
    //             "QCNyEYpcOzT" => 'f20_discrepancy',
    //             "iqdGVqupHbl" => 'f20_bzp_written',
    //             "F5dI6CBZwhV" => 'f20_why_no_bzp',
    //             "zaYeQwXPQWS" => 'f20_bzp_dosage',
    //             "YVye3dmZORv" => 'f20_notes',

    //             "vTUCPGCQks2" => 'f21_initials',
    //             "h0OVOksHGm8" => 'f21_reg_no',
    //             "IwX45sSfb1B" => 'f21_htc_positive',
    //             "nPBKyLAq3lp" => 'f21_anc_positive',
    //             "plZycj9Av9G" => 'f21_test_date',
    //             "DsrDUKlG6GK" => 'f21_chart_traced',
    //             "USV2oSsm5uJ" => 'f21_chart_syphilis',
    //             "Cqquclf2oG7" => 'f21_discrepancy',
    //             "JrHZrXnjLTJ" => 'f21_bzp_written',
    //             "Ruq1hgw3VfW" => 'f21_why_no_bzp',
    //             "zRJp8BC15Xo" => 'f21_bzp_dosage',
    //             "jtlbzLBpxTG" => 'f21_notes',

    //             "CMUmht5R67T" => 'f22_initials',
    //             "fnVIXugMutn" => 'f22_reg_no',
    //             "abGbikq1Z56" => 'f22_htc_positive',
    //             "T6jmTXqIKkC" => 'f22_anc_positive',
    //             "hY9SGjYxV0m" => 'f22_test_date',
    //             "fy4b1C0Bai1" => 'f22_chart_traced',
    //             "TwoJPPwKlBm" => 'f22_chart_syphilis',
    //             "eXMAefvKaNl" => 'f22_discrepancy',
    //             "Rk9DKGyRGYr" => 'f22_bzp_written',
    //             "q9iVqNNG57d" => 'f22_why_no_bzp',
    //             "aTQy4NZFD9n" => 'f22_bzp_dosage',
    //             "lsCdrGlQiFy" => 'f22_notes',

    //             "DuTkc08Pt0p" => 'f23_initials',
    //             "jXNgCQOkY7d" => 'f23_reg_no',
    //             "a8bWZLv4b4N" => 'f23_htc_positive',
    //             "MYvH45I1DEq" => 'f23_anc_positive',
    //             "srGj8biCKtT" => 'f23_test_date',
    //             "o15w1o3jjrk" => 'f23_chart_traced',
    //             "ERrEyjdyFcO" => 'f23_chart_syphilis',
    //             "NnVrraDkbts" => 'f23_discrepancy',
    //             "aECDMB6zeX2" => 'f23_bzp_written',
    //             "OHz2bhoJPDX" => 'f23_why_no_bzp',
    //             "mYB4kYfNaRh" => 'f23_bzp_dosage',
    //             "AIKqVhfJnmm" => 'f23_notes',

    //             "BFlK8FqB44z" => 'f24_initials',
    //             "YhpvHnYmOWP" => 'f24_reg_no',
    //             "gAi74IAub1o" => 'f24_htc_positive',
    //             "t8s1BgPL5W0" => 'f24_anc_positive',
    //             "fBqaXcJ8pxF" => 'f24_test_date',
    //             "Pjfs66x2UPQ" => 'f24_chart_traced',
    //             "ihlBXW3hWXl" => 'f24_chart_syphilis',
    //             "vqHfCHqFweF" => 'f24_discrepancy',
    //             "XiiduF3azJM" => 'f24_bzp_written',
    //             "RSS5sdPBEGB" => 'f24_why_no_bzp',
    //             "Xl0Ic7ByGJd" => 'f24_bzp_dosage',
    //             "Boe6RoQmQQ2" => 'f24_notes',

    //             "i8VIUQdX8vS" => 'f25_initials',
    //             "lpsGTwvimVr" => 'f25_reg_no',
    //             "Lh03xC5LmP8" => 'f25_htc_positive',
    //             "FaxShgkz1ho" => 'f25_anc_positive',
    //             "whip0jqZ2Po" => 'f25_test_date',
    //             "TeebN3rCC4A" => 'f25_chart_traced',
    //             "oecPtbJZbkz" => 'f25_chart_syphilis',
    //             "Pt7nFJNqfqr" => 'f25_discrepancy',
    //             "hTbH53LvBW4" => 'f25_bzp_written',
    //             "E25YpaShpf2" => 'f25_why_no_bzp',
    //             "xYvrUby2Ldy" => 'f25_bzp_dosage',
    //             "J8zKzU97gxD" => 'f25_notes',

    //             "ePfrR0tZtGU" => 'f26_initials',
    //             "R49Wb26GsBU" => 'f26_reg_no',
    //             "Mjli7K9BTeW" => 'f26_htc_positive',
    //             "m7LGVRxQ35k" => 'f26_anc_positive',
    //             "A9ZE9saI9Ku" => 'f26_test_date',
    //             "s2kYuhFGiQQ" => 'f26_chart_traced',
    //             "SQ8BXozzgso" => 'f26_chart_syphilis',
    //             "M3KqE0DWhf6" => 'f26_discrepancy',
    //             "Wx9HUPBhspT" => 'f26_bzp_written',
    //             "UtXdFP4UK3v" => 'f26_why_no_bzp',
    //             "ziNt9FxrzU0" => 'f26_bzp_dosage',
    //             "Sm5dKxm75Kd" => 'f26_notes',

    //             "SH2SXJAP3U6" => 'f27_initials',
    //             "XCO4KVLzZMM" => 'f27_reg_no',
    //             "X0Re6OFZMAe" => 'f27_htc_positive',
    //             "rez0mKNSe9s" => 'f27_anc_positive',
    //             "FdvzrrTsqFu" => 'f27_test_date',
    //             "sba5gkRmH8m" => 'f27_chart_traced',
    //             "gWtt85zGH1i" => 'f27_chart_syphilis',
    //             "JuQGXHjtadR" => 'f27_discrepancy',
    //             "nPUP9yrStik" => 'f27_bzp_written',
    //             "adX8SEWnAA9" => 'f27_why_no_bzp',
    //             "iWeiJOMPyVF" => 'f27_bzp_dosage',
    //             "Tm9qDA90R8y" => 'f27_notes',

    //             "jz7S5eLucgk" => 'f28_initials',
    //             "SGti08aO9uW" => 'f28_reg_no',
    //             "KywtLPZ89iv" => 'f28_htc_positive',
    //             "binhD283xBD" => 'f28_anc_positive',
    //             "SIvvAiCJFlb" => 'f28_test_date',
    //             "DZrOpapojeT" => 'f28_chart_traced',
    //             "J5fY8UUuhqV" => 'f28_chart_syphilis',
    //             "hFBaZ5rhdcX" => 'f28_discrepancy',
    //             "aK4E8ai8vDp" => 'f28_bzp_written',
    //             "nNCu6hMNKje" => 'f28_why_no_bzp',
    //             "AE4IClFpoPS" => 'f28_bzp_dosage',
    //             "F4kSc97gvD9" => 'f28_notes',

    //             "e9AxR7VQTbJ" => 'f29_initials',
    //             "sjbf6iQF58S" => 'f29_reg_no',
    //             "SLbIMT569OZ" => 'f29_htc_positive',
    //             "ozVlydAeLDq" => 'f29_anc_positive',
    //             "sHVf1TlYKl6" => 'f29_test_date',
    //             "m4DrFb9p1Pu" => 'f29_chart_traced',
    //             "XpWvpGCsMP6" => 'f29_chart_syphilis',
    //             "PPtv306OQCG" => 'f29_discrepancy',
    //             "H4AL1z3FNyS" => 'f29_bzp_written',
    //             "fuq69pKQICo" => 'f29_why_no_bzp',
    //             "A9V3lGdzoqm" => 'f29_bzp_dosage',
    //             "Nn8ZGo1B2mX" => 'f29_notes',

    //             "ps7cdsTy8RO" => 'f30_initials',
    //             "BQTUm4JtyWv" => 'f30_reg_no',
    //             "FqCWZmLPERa" => 'f30_htc_positive',
    //             "euDL0sWJAaY" => 'f30_anc_positive',
    //             "ZW5wP79qmF4" => 'f30_test_date',
    //             "nLKctZ0U09f" => 'f30_chart_traced',
    //             "Gk7smvNN8Xm" => 'f30_chart_syphilis',
    //             "NaDLga5PPHj" => 'f30_discrepancy',
    //             "zVZTTZjmVwP" => 'f30_bzp_written',
    //             "TgTYzwojsrQ" => 'f30_why_no_bzp',
    //             "X6BYETzoGWG" => 'f30_bzp_dosage',
    //             "AiWAkBqYEDb" => 'f30_notes',

    //             "ZKLFORgjyRj" => 'f31_initials',
    //             "HCznFn3O2uD" => 'f31_reg_no',
    //             "YIHC4NfEorj" => 'f31_htc_positive',
    //             "xmOlrl7auBr" => 'f31_anc_positive',
    //             "F6jwTMa1uWg" => 'f31_test_date',
    //             "P3oU9r1gojm" => 'f31_chart_traced',
    //             "t8RvUH6faYR" => 'f31_chart_syphilis',
    //             "ul3UP2qzWum" => 'f31_discrepancy',
    //             "s2R2ega1ogH" => 'f31_bzp_written',
    //             "krdJnLmelso" => 'f31_why_no_bzp',
    //             "tHNbFntb7Ue" => 'f31_bzp_dosage',
    //             "QmAiKsRGFru" => 'f31_notes',

    //             "IYgSSoiE4vU" => 'f32_initials',
    //             "mPldsLvYIpI" => 'f32_reg_no',
    //             "fuAymvBnWYK" => 'f32_htc_positive',
    //             "RzC0mSiqZ1v" => 'f32_anc_positive',
    //             "MJ6waPF2Dvj" => 'f32_test_date',
    //             "MXIFQeEYwGu" => 'f32_chart_traced',
    //             "EplsBOG5lJC" => 'f32_chart_syphilis',
    //             "zlN6a3GZs9r" => 'f32_discrepancy',
    //             "Z52NpzFfeSp" => 'f32_bzp_written',
    //             "tFZWPrYUA1K" => 'f32_why_no_bzp',
    //             "TYRAVJKeQFd" => 'f32_bzp_dosage',
    //             "CXMbrHSd3Ys" => 'f32_notes',

    //             "YFWg4BTUGhh" => 'f33_initials',
    //             "O7oclr4lLyV" => 'f33_reg_no',
    //             "lCFvuMmuGlk" => 'f33_htc_positive',
    //             "pm88ij9SIST" => 'f33_anc_positive',
    //             "GXVt6LwOqet" => 'f33_test_date',
    //             "NJJ878UEa0S" => 'f33_chart_traced',
    //             "qTkjPUsjSxp" => 'f33_chart_syphilis',
    //             "mQ1bVSEOMot" => 'f33_discrepancy',
    //             "ZoVb19bC1M0" => 'f33_bzp_written',
    //             "w8eGpBfrit1" => 'f33_why_no_bzp',
    //             "J2tAaNVutOi" => 'f33_bzp_dosage',
    //             "wqWsE4txCtb" => 'f33_notes',

    //             "F1osYb7fe8r" => 'f34_initials',
    //             "q7KoeKwX4xW" => 'f34_reg_no',
    //             "Lil2Dkyu4F7" => 'f34_htc_positive',
    //             "aKgQZz0I3Hm" => 'f34_anc_positive',
    //             "KyLgcFSH6nJ" => 'f34_test_date',
    //             "uIYErFwiy6W" => 'f34_chart_traced',
    //             "Pddc4oKnwQC" => 'f34_chart_syphilis',
    //             "hPmcaI0vzyC" => 'f34_discrepancy',
    //             "wLDszvoROoO" => 'f34_bzp_written',
    //             "UqUnFJPu8i1" => 'f34_why_no_bzp',
    //             "ZXVIjWt2IJ2" => 'f34_bzp_dosage',
    //             "JrNQd8QQav6" => 'f34_notes',

    //             "lMArgxN3Bfl" => 'f35_initials',
    //             "LeLa43v1WVr" => 'f35_reg_no',
    //             "vgX2zNBL8Jd" => 'f35_htc_positive',
    //             "cDAqUTbRZVS" => 'f35_anc_positive',
    //             "j4JHzdgIV75" => 'f35_test_date',
    //             "jKR3mCEiPPE" => 'f35_chart_traced',
    //             "VqDk0KB6GRC" => 'f35_chart_syphilis',
    //             "QWfbwK2KFRI" => 'f35_discrepancy',
    //             "VlDZgainLHt" => 'f35_bzp_written',
    //             "Eon6Wl7r4K8" => 'f35_why_no_bzp',
    //             "SvMpFcTo2PW" => 'f35_bzp_dosage',
    //             "UzaaIDVicuJ" => 'f35_notes',

    //             "gmoDktSckCh" => 'f36_initials',
    //             "WTcWd5dj0eX" => 'f36_reg_no',
    //             "CgaH4GVTFa1" => 'f36_htc_positive',
    //             "pPN9icd0xGM" => 'f36_anc_positive',
    //             "NPj5p61iV27" => 'f36_test_date',
    //             "ntq8JdawJJM" => 'f36_chart_traced',
    //             "GpPk7No2qAL" => 'f36_chart_syphilis',
    //             "Fo2wiSctesK" => 'f36_discrepancy',
    //             "qmeHNM3xemb" => 'f36_bzp_written',
    //             "mxarrVCNrhS" => 'f36_why_no_bzp',
    //             "D2lL0Tugy3w" => 'f36_bzp_dosage',
    //             "uoDsJpaRbYv" => 'f36_notes',

    //             "K3m1kKD75VZ" => 'f37_initials',
    //             "nkDEgBJvsrc" => 'f37_reg_no',
    //             "F6B9wE060wH" => 'f37_htc_positive',
    //             "g0GjFD9bUGW" => 'f37_anc_positive',
    //             "HaHpNSMZCDX" => 'f37_test_date',
    //             "PKQdgLIofvW" => 'f37_chart_traced',
    //             "JNV7J2PWbt7" => 'f37_chart_syphilis',
    //             "mObCFgBRo55" => 'f37_discrepancy',
    //             "SEDoe4qIBZF" => 'f37_bzp_written',
    //             "yNe982fQU6v" => 'f37_why_no_bzp',
    //             "V0UdG7H3QPu" => 'f37_bzp_dosage',
    //             "witcJ9AYbbI" => 'f37_notes',

    //             "LLz2wgmgvuM" => 'f38_initials',
    //             "oPKBwLNK6Rs" => 'f38_reg_no',
    //             "Dynwm8FvypZ" => 'f38_htc_positive',
    //             "Ba9quDDo1Bm" => 'f38_anc_positive',
    //             "dOUhYaRDsYq" => 'f38_test_date',
    //             "iQ6G9VoDrdM" => 'f38_chart_traced',
    //             "Glbwf86vchX" => 'f38_chart_syphilis',
    //             "E3xUSkalZvq" => 'f38_discrepancy',
    //             "uUml9eqiRqY" => 'f38_bzp_written',
    //             "l13jSbM2ZhH" => 'f38_why_no_bzp',
    //             "WObmXHeFzCT" => 'f38_bzp_dosage',
    //             "HfWiIXue72U" => 'f38_notes',

    //             "EV9M6Ku9Q3s" => 'f39_initials',
    //             "NdxlS9YtOcd" => 'f39_reg_no',
    //             "YIPqyK8Vscu" => 'f39_htc_positive',
    //             "AWE9kEfzSwA" => 'f39_anc_positive',
    //             "EhxD7qilI4B" => 'f39_test_date',
    //             "ilSs2MjUFPo" => 'f39_chart_traced',
    //             "tvs1yoEp7qT" => 'f39_chart_syphilis',
    //             "pO16Q50bHFC" => 'f39_discrepancy',
    //             "exDO0Ol2YPz" => 'f39_bzp_written',
    //             "zdPtJfdF6sy" => 'f39_why_no_bzp',
    //             "p9eq3aEVYrR" => 'f39_bzp_dosage',
    //             "r7qQBRYagWh" => 'f39_notes',

    //             "MXWoqLprPzy" => 'f40_initials',
    //             "L5xjiiQhYeP" => 'f40_reg_no',
    //             "Uzfs4k2NWJG" => 'f40_htc_positive',
    //             "yxdIwro7vqd" => 'f40_anc_positive',
    //             "l0CW1mKZrRT" => 'f40_test_date',
    //             "aFylzrrpndM" => 'f40_chart_traced',
    //             "FOo8Mu6pw8S" => 'f40_chart_syphilis',
    //             "fBv5MiFQxhV" => 'f40_discrepancy',
    //             "pQH7UpOYY0y" => 'f40_bzp_written',
    //             "eDUtL3jgurV" => 'f40_why_no_bzp',
    //             "p3dFzGI8XyW" => 'f40_bzp_dosage',
    //             "CGPEwyRctuL" => 'f40_notes',


    //         ];

    //     $events = [];

    //     foreach ($rawData['events'] as $event) {
    //         $flat = array_fill_keys(array_values($mapping), '');
    //         $flat['event_id']    = $event['event'] ?? '';
    //         $flat['eventDate']   = substr($event['eventDate'] ?? '', 0, 10);
    //         $flat['lastUpdated'] = substr($event['lastUpdated'] ?? '', 0, 10);
    //         $flat['createdBy']   = $event['completedBy'] ?? 'N/A';
    //         $flat['national']    = '';
    //         $flat['district']    = '';
    //         $flat['chiefdom']    = '';
    //         $flat['facility']    = '';

    //         foreach ($event['dataValues'] as $dv) {
    //             $key = $mapping[$dv['dataElement']] ?? null;
    //             if ($key) {
    //                 $value = trim($dv['value']);
    //                 if (strtolower($value) === 'true') $value = 'Yes';
    //                 elseif (strtolower($value) === 'false') $value = 'No';
    //                 $flat[$key] = $value;
    //             }
    //         }

    //         if (!empty($event['orgUnit'])) {
    //             $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
    //             $flat = array_merge($flat, $orgNames);
    //         }

    //         $events[] = $flat;
    //     }

    //     // -------------------------
    //     // Insert into DB
    //     // -------------------------
    //     $inserted = $this->insertHTCEvents($events);
    //     $skipped  = count($events) - $inserted;

    //     return [
    //         'events'   => $events,
    //         'inserted' => $inserted,
    //         'skipped'  => $skipped
    //     ];
    // }

    // public function insertHTCEvents(array $events)
    // {
    //     if (empty($events)) return 0;

    //     $columns = array_keys($events[0]);
    //     $totalInserted = 0;
    //     $batchSize = 50;

    //     $batches = array_chunk($events, $batchSize);

    //     foreach ($batches as $batch) {
    //         $placeholders = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';
    //         $allPlaceholders = implode(',', array_fill(0, count($batch), $placeholders));
    //         $sql = "INSERT IGNORE INTO qmt_anc_htc (" . implode(',', $columns) . ") VALUES $allPlaceholders";

    //         $stmt = $this->db->prepare($sql);

    //         $values = [];
    //         foreach ($batch as $row) {
    //             foreach ($columns as $col) {
    //                 $values[] = $row[$col] ?? '';
    //             }
    //         }

    //         $stmt->execute($values);
    //         $totalInserted += $stmt->rowCount();
    //     }

    //     return $totalInserted;
    // }
    public function QMT_HTC_Events()
    {

        $rawData = $this->fetchData('hjVPbjxcTZU'); 

        if (!$rawData || !isset($rawData['events'])) {
            return ['events' => [], 'inserted' => 0, 'skipped' => 0];
        }

        $mapping = [
            // Main fields (for database columns)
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
            "GJ1iri9KDqS" => 'syphilis_positive_pregnant_wom',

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
        ];

        // Patient field patterns for JSON
        $patientFieldPatterns = [
            'initials' => '/^f\d+_initials$/',
            'reg_no' => '/^f\d+_reg_no$/',
            'htc_positive' => '/^f\d+_htc_positive$/',
            'anc_positive' => '/^f\d+_anc_positive$/',
            'test_date' => '/^f\d+_test_date$/',
            'chart_traced' => '/^f\d+_chart_traced$/',
            'chart_syphilis' => '/^f\d+_chart_syphilis$/',
            'discrepancy' => '/^f\d+_discrepancy$/',
            'bzp_written' => '/^f\d+_bzp_written$/',
            'why_no_bzp' => '/^f\d+_why_no_bzp$/',
            'bzp_dosage' => '/^f\d+_bzp_dosage$/',
            'notes' => '/^f\d+_notes$/',
        ];

        $events = [];

        foreach ($rawData['events'] as $event) {
            // Initialize main data
            $mainData = [
                'event_id' => $event['event'] ?? '',
                'eventDate' => substr($event['eventDate'] ?? '', 0, 10),
                'lastUpdated' => substr($event['lastUpdated'] ?? '', 0, 10),
                'createdBy' => $event['completedBy'] ?? 'N/A',
                'national' => '',
                'district' => '',
                'chiefdom' => '',
                'facility' => '',
            ];

            // Initialize patient data array for JSON
            $patientsData = [];

            // Process all data values
            $allValues = [];
            foreach ($event['dataValues'] as $dv) {
                $key = $mapping[$dv['dataElement']] ?? null;
                if ($key) {
                    $value = trim($dv['value']);
                    if (strtolower($value) === 'true') $value = 'Yes';
                    elseif (strtolower($value) === 'false') $value = 'No';
                    $allValues[$key] = $value;
                }
            }

            // Separate main fields and patient fields
            foreach ($allValues as $key => $value) {
                $isPatientField = false;
                
                // Check if this is a patient field
                foreach ($patientFieldPatterns as $fieldName => $pattern) {
                    if (preg_match($pattern, $key)) {
                        $isPatientField = true;
                        // Extract patient number from field name (e.g., f1_initials -> 1)
                        preg_match('/^f(\d+)_/', $key, $matches);
                        $patientNum = $matches[1];
                        
                        // Add to patients data JSON structure
                        if (!isset($patientsData["f{$patientNum}"])) {
                            $patientsData["f{$patientNum}"] = [];
                        }
                        $patientsData["f{$patientNum}"][$fieldName] = $value;
                        break;
                    }
                }
                
                // If not a patient field, add to main data
                if (!$isPatientField) {
                    $mainData[$key] = $value;
                }
            }

            // Handle organization unit
            if (!empty($event['orgUnit'])) {
                $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                $mainData = array_merge($mainData, $orgNames);
            }

            // Convert patients data to JSON
            $mainData['patients_data'] = !empty($patientsData) 
                ? json_encode($patientsData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) 
                : null;

            $events[] = $mainData;
        }

        // -------------------------
        // Insert into DB in batches of 500
        // -------------------------
        $inserted = $this->insertHTCEventsWithJSON($events);
        $skipped = count($events) - $inserted;

        return [
            'events' => $events,
            'inserted' => $inserted,
            'skipped' => $skipped
        ];
    }

    public function insertHTCEventsWithJSON(array $events)
    {
        if (empty($events)) return 0;

        $totalInserted = 0;
        $batchSize = 500; // Process in batches of 500

        $batches = array_chunk($events, $batchSize);

        // Prepare the insert statement once
        $insert = $this->db->prepare("
            INSERT INTO qmt_anc_htc (
                event_id, eventDate, lastUpdated, createdBy,
                national, district, chiefdom, facility,
                master_trainer_name, is_back_check_survey, anc_register_available,
                total_syphilis_pw_anc, anc_register_unavailable_explanation,
                anc_alternative_tool, htc_register_available, total_syphilis_pw_htc,
                htc_register_unavailable_explanation, htc_alternative_tool,
                syphilis_positive_pregnant_wom, fp_apr_total, fp_apr_test_y,
                fp_apr_test_n, fp_apr_test_mis, fp_apr_res_p, fp_apr_res_n,
                fp_apr_res_mis, fp_may_total, fp_may_test_y, fp_may_test_n,
                fp_may_test_mis, fp_may_res_p, fp_may_res_n, fp_may_res_mis,
                fp_jun_total, fp_jun_test_y, fp_jun_test_n, fp_jun_test_mis,
                fp_jun_res_p, fp_jun_res_n, fp_jun_res_mis, anc_apr_1st,
                anc_apr_mis, anc_apr_syph, anc_apr_bzp, anc_apr_syph_bzp,
                anc_may_1st, anc_may_mis, anc_may_syph, anc_may_bzp,
                anc_may_syph_bzp, anc_jun_1st, anc_jun_mis, anc_jun_syph,
                anc_jun_bzp, anc_jun_syph_bzp, patients_data
            ) VALUES (
                :event_id, :eventDate, :lastUpdated, :createdBy,
                :national, :district, :chiefdom, :facility,
                :master_trainer_name, :is_back_check_survey, :anc_register_available,
                :total_syphilis_pw_anc, :anc_register_unavailable_explanation,
                :anc_alternative_tool, :htc_register_available, :total_syphilis_pw_htc,
                :htc_register_unavailable_explanation, :htc_alternative_tool,
                :syphilis_positive_pregnant_wom, :fp_apr_total, :fp_apr_test_y,
                :fp_apr_test_n, :fp_apr_test_mis, :fp_apr_res_p, :fp_apr_res_n,
                :fp_apr_res_mis, :fp_may_total, :fp_may_test_y, :fp_may_test_n,
                :fp_may_test_mis, :fp_may_res_p, :fp_may_res_n, :fp_may_res_mis,
                :fp_jun_total, :fp_jun_test_y, :fp_jun_test_n, :fp_jun_test_mis,
                :fp_jun_res_p, :fp_jun_res_n, :fp_jun_res_mis, :anc_apr_1st,
                :anc_apr_mis, :anc_apr_syph, :anc_apr_bzp, :anc_apr_syph_bzp,
                :anc_may_1st, :anc_may_mis, :anc_may_syph, :anc_may_bzp,
                :anc_may_syph_bzp, :anc_jun_1st, :anc_jun_mis, :anc_jun_syph,
                :anc_jun_bzp, :anc_jun_syph_bzp, :patients_data
            ) ON DUPLICATE KEY UPDATE 
                lastUpdated = VALUES(lastUpdated),
                createdBy = VALUES(createdBy),
                master_trainer_name = VALUES(master_trainer_name),
                is_back_check_survey = VALUES(is_back_check_survey),
                anc_register_available = VALUES(anc_register_available),
                total_syphilis_pw_anc = VALUES(total_syphilis_pw_anc),
                anc_register_unavailable_explanation = VALUES(anc_register_unavailable_explanation),
                anc_alternative_tool = VALUES(anc_alternative_tool),
                htc_register_available = VALUES(htc_register_available),
                total_syphilis_pw_htc = VALUES(total_syphilis_pw_htc),
                htc_register_unavailable_explanation = VALUES(htc_register_unavailable_explanation),
                htc_alternative_tool = VALUES(htc_alternative_tool),
                syphilis_positive_pregnant_wom = VALUES(syphilis_positive_pregnant_wom),
                fp_apr_total = VALUES(fp_apr_total),
                fp_apr_test_y = VALUES(fp_apr_test_y),
                fp_apr_test_n = VALUES(fp_apr_test_n),
                fp_apr_test_mis = VALUES(fp_apr_test_mis),
                fp_apr_res_p = VALUES(fp_apr_res_p),
                fp_apr_res_n = VALUES(fp_apr_res_n),
                fp_apr_res_mis = VALUES(fp_apr_res_mis),
                fp_may_total = VALUES(fp_may_total),
                fp_may_test_y = VALUES(fp_may_test_y),
                fp_may_test_n = VALUES(fp_may_test_n),
                fp_may_test_mis = VALUES(fp_may_test_mis),
                fp_may_res_p = VALUES(fp_may_res_p),
                fp_may_res_n = VALUES(fp_may_res_n),
                fp_may_res_mis = VALUES(fp_may_res_mis),
                fp_jun_total = VALUES(fp_jun_total),
                fp_jun_test_y = VALUES(fp_jun_test_y),
                fp_jun_test_n = VALUES(fp_jun_test_n),
                fp_jun_test_mis = VALUES(fp_jun_test_mis),
                fp_jun_res_p = VALUES(fp_jun_res_p),
                fp_jun_res_n = VALUES(fp_jun_res_n),
                fp_jun_res_mis = VALUES(fp_jun_res_mis),
                anc_apr_1st = VALUES(anc_apr_1st),
                anc_apr_mis = VALUES(anc_apr_mis),
                anc_apr_syph = VALUES(anc_apr_syph),
                anc_apr_bzp = VALUES(anc_apr_bzp),
                anc_apr_syph_bzp = VALUES(anc_apr_syph_bzp),
                anc_may_1st = VALUES(anc_may_1st),
                anc_may_mis = VALUES(anc_may_mis),
                anc_may_syph = VALUES(anc_may_syph),
                anc_may_bzp = VALUES(anc_may_bzp),
                anc_may_syph_bzp = VALUES(anc_may_syph_bzp),
                anc_jun_1st = VALUES(anc_jun_1st),
                anc_jun_mis = VALUES(anc_jun_mis),
                anc_jun_syph = VALUES(anc_jun_syph),
                anc_jun_bzp = VALUES(anc_jun_bzp),
                anc_jun_syph_bzp = VALUES(anc_jun_syph_bzp),
                patients_data = VALUES(patients_data),
                updated_at = CURRENT_TIMESTAMP
        ");

        foreach ($batches as $batchIndex => $batch) {
            error_log("Processing batch " . ($batchIndex + 1) . " of " . count($batches) . " with " . count($batch) . " events");
            
            $batchInserted = 0;
            
            foreach ($batch as $event) {
                try {
                    // Bind all parameters
                    $insert->bindValue(':event_id', $event['event_id'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':eventDate', $event['eventDate'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':lastUpdated', $event['lastUpdated'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':createdBy', $event['createdBy'] ?? 'N/A', PDO::PARAM_STR);
                    
                    $insert->bindValue(':national', $event['national'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':district', $event['district'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':chiefdom', $event['chiefdom'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':facility', $event['facility'] ?? '', PDO::PARAM_STR);
                    
                    // Main data fields
                    $insert->bindValue(':master_trainer_name', $event['master_trainer_name'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':is_back_check_survey', $event['is_back_check_survey'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':anc_register_available', $event['anc_register_available'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':total_syphilis_pw_anc', $this->parseInt($event['total_syphilis_pw_anc'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_register_unavailable_explanation', $event['anc_register_unavailable_explanation'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':anc_alternative_tool', $event['anc_alternative_tool'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':htc_register_available', $event['htc_register_available'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':total_syphilis_pw_htc', $this->parseInt($event['total_syphilis_pw_htc'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':htc_register_unavailable_explanation', $event['htc_register_unavailable_explanation'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':htc_alternative_tool', $event['htc_alternative_tool'] ?? '', PDO::PARAM_STR);
                    $insert->bindValue(':syphilis_positive_pregnant_wom', $event['syphilis_positive_pregnant_wom'] ?? '', PDO::PARAM_STR);
                    
                    // FP fields
                    $insert->bindValue(':fp_apr_total', $this->parseInt($event['fp_apr_total'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_apr_test_y', $this->parseInt($event['fp_apr_test_y'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_apr_test_n', $this->parseInt($event['fp_apr_test_n'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_apr_test_mis', $this->parseInt($event['fp_apr_test_mis'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_apr_res_p', $this->parseInt($event['fp_apr_res_p'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_apr_res_n', $this->parseInt($event['fp_apr_res_n'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_apr_res_mis', $this->parseInt($event['fp_apr_res_mis'] ?? null), PDO::PARAM_INT);
                    
                    $insert->bindValue(':fp_may_total', $this->parseInt($event['fp_may_total'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_may_test_y', $this->parseInt($event['fp_may_test_y'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_may_test_n', $this->parseInt($event['fp_may_test_n'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_may_test_mis', $this->parseInt($event['fp_may_test_mis'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_may_res_p', $this->parseInt($event['fp_may_res_p'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_may_res_n', $this->parseInt($event['fp_may_res_n'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_may_res_mis', $this->parseInt($event['fp_may_res_mis'] ?? null), PDO::PARAM_INT);
                    
                    $insert->bindValue(':fp_jun_total', $this->parseInt($event['fp_jun_total'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_jun_test_y', $this->parseInt($event['fp_jun_test_y'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_jun_test_n', $this->parseInt($event['fp_jun_test_n'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_jun_test_mis', $this->parseInt($event['fp_jun_test_mis'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_jun_res_p', $this->parseInt($event['fp_jun_res_p'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_jun_res_n', $this->parseInt($event['fp_jun_res_n'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':fp_jun_res_mis', $this->parseInt($event['fp_jun_res_mis'] ?? null), PDO::PARAM_INT);
                    
                    // ANC fields
                    $insert->bindValue(':anc_apr_1st', $this->parseInt($event['anc_apr_1st'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_apr_mis', $this->parseInt($event['anc_apr_mis'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_apr_syph', $this->parseInt($event['anc_apr_syph'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_apr_bzp', $this->parseInt($event['anc_apr_bzp'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_apr_syph_bzp', $this->parseInt($event['anc_apr_syph_bzp'] ?? null), PDO::PARAM_INT);
                    
                    $insert->bindValue(':anc_may_1st', $this->parseInt($event['anc_may_1st'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_may_mis', $this->parseInt($event['anc_may_mis'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_may_syph', $this->parseInt($event['anc_may_syph'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_may_bzp', $this->parseInt($event['anc_may_bzp'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_may_syph_bzp', $this->parseInt($event['anc_may_syph_bzp'] ?? null), PDO::PARAM_INT);
                    
                    $insert->bindValue(':anc_jun_1st', $this->parseInt($event['anc_jun_1st'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_jun_mis', $this->parseInt($event['anc_jun_mis'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_jun_syph', $this->parseInt($event['anc_jun_syph'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_jun_bzp', $this->parseInt($event['anc_jun_bzp'] ?? null), PDO::PARAM_INT);
                    $insert->bindValue(':anc_jun_syph_bzp', $this->parseInt($event['anc_jun_syph_bzp'] ?? null), PDO::PARAM_INT);
                    
                    // JSON data
                    $insert->bindValue(':patients_data', $event['patients_data'] ?? null, 
                        $event['patients_data'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
                    
                    $insert->execute();
                    $batchInserted++;
                    
                } catch (Exception $e) {
                    error_log("Error inserting event {$event['event_id']}: " . $e->getMessage());
                    // Continue with next event
                }
            }
            
            $totalInserted += $batchInserted;
            error_log("Batch " . ($batchIndex + 1) . " completed: Inserted $batchInserted records");
        }

        return $totalInserted;
    }

    // Helper function to parse integer values
    private function parseInt($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            return (int)$value;
        }
        return null;
    }

    // Pagination function for reading data
    public function getQMTHTCEventsPaged($start = 0, $length = 10, $search = '', $startDate = null, $endDate = null)
    {
        // Base query
        $baseQuery = "FROM qmt_anc_htc WHERE 1 ";
        $params = [];

        // Searching
        if (!empty($search)) {
            $baseQuery .= "AND (
                event_id LIKE :search OR
                master_trainer_name LIKE :search OR
                facility LIKE :search OR
                district LIKE :search
            ) ";
            $params[':search'] = "%$search%";
        }

        // Date filtering
        if (!empty($startDate)) {
            $baseQuery .= " AND eventDate >= :startDate ";
            $params[':startDate'] = $startDate;
        }
        if (!empty($endDate)) {
            $baseQuery .= " AND eventDate <= :endDate ";
            $params[':endDate'] = $endDate;
        }

        // Total records without filtering
        $totalStmt = $this->db->prepare("SELECT COUNT(*) $baseQuery");
        
        foreach ($params as $key => $value) {
            $totalStmt->bindValue($key, $value);
        }
        
        $totalStmt->execute();
        $recordsTotal = $totalStmt->fetchColumn();

        // Fetch paginated data
        $dataQuery = "SELECT 
                        id, event_id, eventDate, lastUpdated, createdBy,
                        national, district, chiefdom, facility,
                        master_trainer_name, is_back_check_survey, anc_register_available,
                        total_syphilis_pw_anc, anc_register_unavailable_explanation,
                        anc_alternative_tool, htc_register_available, total_syphilis_pw_htc,
                        htc_register_unavailable_explanation, htc_alternative_tool,
                        syphilis_positive_pregnant_wom,
                        -- FP fields
                        fp_apr_total, fp_apr_test_y, fp_apr_test_n, fp_apr_test_mis,
                        fp_apr_res_p, fp_apr_res_n, fp_apr_res_mis,
                        fp_may_total, fp_may_test_y, fp_may_test_n, fp_may_test_mis,
                        fp_may_res_p, fp_may_res_n, fp_may_res_mis,
                        fp_jun_total, fp_jun_test_y, fp_jun_test_n, fp_jun_test_mis,
                        fp_jun_res_p, fp_jun_res_n, fp_jun_res_mis,
                        -- ANC fields
                        anc_apr_1st, anc_apr_mis, anc_apr_syph, anc_apr_bzp, anc_apr_syph_bzp,
                        anc_may_1st, anc_may_mis, anc_may_syph, anc_may_bzp, anc_may_syph_bzp,
                        anc_jun_1st, anc_jun_mis, anc_jun_syph, anc_jun_bzp, anc_jun_syph_bzp,
                        patients_data,
                        created_at, updated_at
                    $baseQuery 
                    ORDER BY eventDate DESC, lastUpdated DESC 
                    LIMIT :start, :length";
        
        $stmt = $this->db->prepare($dataQuery);
        
        // Bind search parameters
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        // Bind pagination parameters
        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
        
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Decode JSON data for each record
        foreach ($data as &$row) {
            if (!empty($row['patients_data'])) {
                $row['patients_data_decoded'] = json_decode($row['patients_data'], true);
            } else {
                $row['patients_data_decoded'] = [];
            }
        }

        return [
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsTotal,
            "data"            => $data
        ];
    }

    // Function to get single event with JSON decoded
    public function getQMTHTCEvent($eventId)
    {
        $stmt = $this->db->prepare("
            SELECT *, 
                JSON_EXTRACT(patients_data, '$') as patients_json
            FROM qmt_anc_htc 
            WHERE event_id = :event_id
        ");
        $stmt->bindValue(':event_id', $eventId, PDO::PARAM_STR);
        $stmt->execute();
        
        $event = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($event && !empty($event['patients_json'])) {
            $event['patients_data'] = json_decode($event['patients_json'], true);
            unset($event['patients_json']);
        }
        
        return $event;
    }

    // Function to get events for download (CSV/Excel)
    public function getQMTHTCEventsForDownload($from = null, $to = null)
    {
        $params = [];
        $whereClauses = [];

        // Filter by date
        if (!empty($from)) {
            $whereClauses[] = "eventDate >= :fromDate";
            $params[':fromDate'] = $from;
        }

        if (!empty($to)) {
            $whereClauses[] = "eventDate <= :toDate";
            $params[':toDate'] = $to;
        }

        $whereSql = count($whereClauses) ? " WHERE " . implode(' AND ', $whereClauses) : "";

        $stmt = $this->db->prepare("
            SELECT 
                event_id, eventDate, lastUpdated, createdBy,
                national, district, chiefdom, facility,
                master_trainer_name, is_back_check_survey, anc_register_available,
                total_syphilis_pw_anc, anc_register_unavailable_explanation,
                anc_alternative_tool, htc_register_available, total_syphilis_pw_htc,
                htc_register_unavailable_explanation, htc_alternative_tool,
                syphilis_positive_pregnant_wom,
                fp_apr_total, fp_apr_test_y, fp_apr_test_n, fp_apr_test_mis,
                fp_apr_res_p, fp_apr_res_n, fp_apr_res_mis,
                fp_may_total, fp_may_test_y, fp_may_test_n, fp_may_test_mis,
                fp_may_res_p, fp_may_res_n, fp_may_res_mis,
                fp_jun_total, fp_jun_test_y, fp_jun_test_n, fp_jun_test_mis,
                fp_jun_res_p, fp_jun_res_n, fp_jun_res_mis,
                anc_apr_1st, anc_apr_mis, anc_apr_syph, anc_apr_bzp, anc_apr_syph_bzp,
                anc_may_1st, anc_may_mis, anc_may_syph, anc_may_bzp, anc_may_syph_bzp,
                anc_jun_1st, anc_jun_mis, anc_jun_syph, anc_jun_bzp, anc_jun_syph_bzp
            FROM qmt_anc_htc
            $whereSql
            ORDER BY eventDate DESC, lastUpdated DESC
        ");

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Function to get patient data for a specific event
    public function getEventPatientData($eventId)
    {
        $stmt = $this->db->prepare("
            SELECT patients_data 
            FROM qmt_anc_htc 
            WHERE event_id = :event_id
        ");
        $stmt->bindValue(':event_id', $eventId, PDO::PARAM_STR);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && !empty($result['patients_data'])) {
            return json_decode($result['patients_data'], true);
        }
        
        return [];
    }


    // //Fetch and prepare Stock events
    // public function QMT_STOCK_Events()
    // {
    //     $rawData = $this->fetchAllEvents('hjVPbjxcTZU'); 

    //     if (!$rawData || !isset($rawData['events'])) {
    //         return ['events' => [], 'inserted' => 0, 'skipped' => 0];
    //     }

    //         $mapping = [


    //             "jJYmphNds7j" => 'master_trainer_name',
    //             "FwMbtY4t9YI" => 'is_back_check_survey',

    //             "hlRFxdVbmcD" => 'visited_stockroom',
    //             "VRNN75i9Jrg" => 'stock_explain_why_not',
    //             "tQhXXfMiJzy" => 'stock_hiv_syphilis_dual_test',
    //             "XSZpD0LtwMv" => 'stock_dual_test_expiry',
    //             "ZYRssdmwHQ5" => 'stock_syphilis_rapid_test',
    //             "jV0RGfOvenu" => 'stock_syphilis_test_expiry',
    //             "Vbd75f2YA3y" => 'stock_hiv_determine',
    //             "eksOEsF6zoT" => 'stock_hiv_determine_expiry',
    //             "aEr9bdhScTe" => 'stock_hiv_bioline',
    //             "gG4SDo1P2yc" => 'stock_hiv_bioline_expiry',
    //             "eJ6TeS8VUeG" => 'stock_hiv_unigold',
    //             "sx3gqeFN3GI" => 'stock_hiv_unigold_expiry',
    //             "eGA4JJqbSFj" => 'stock_bzp_penicillin',
    //             "zXrB9MxkzsH" => 'stock_bzp_penicillin_expiry',
                
    //             "Drmdri2R2d8" => 'lab_visited_lab',                  
    //             "F5UAsXJQTqo" => 'lab_explain_why_not',              
    //             "qcy5fDjefX9" => 'lab_hiv_syphilis_dual_test',     
    //             "NmaBixHrnjO" => 'lab_dual_test_expiry',            
    //             "ao9ZdB1ror5" => 'lab_syphilis_rapid_test',          
    //             "ekApwC5T9ju" => 'lab_syphilis_test_expiry',         
    //             "v00OVNFqpx2" => 'lab_hiv_determine',               
    //             "Z3ETC4eZGPb" => 'lab_hiv_determine_expiry',        
    //             "if2H47j26hy" => 'lab_hiv_bioline',                 
    //             "v3VU5pvJQko" => 'lab_hiv_bioline_expiry',          
    //             "Wbuqkkvimrp" => 'lab_hiv_unigold',                
    //             "QfuuFX3VWih" => 'lab_hiv_unigold_expiry',            
    //             "AUFHb6bhZMw" => 'lab_bzp_penicillin',                 
    //             "W6M2xKFAhwT" => 'lab_bzp_penicillin_expiry', 

    //             "zZgQO6CNQGN" => 'visited_pharmacy',
    //             "MBqEsKu05Od" => 'dis_explain_why_not',            
    //             "ClpXRd29EAC" => 'dis_hiv_syphilis_dual_test',     
    //             "w9rrVPPuQwz" => 'dis_dual_test_expiry',           
    //             "a7IccjVjbhd" => 'dis_syphilis_rapid_test',        
    //             "G4yZ8Akkdpe" => 'dis_syphilis_test_expiry',       
    //             "KFTsapWx57v" => 'dis_hiv_determine',             
    //             "RtTq6zFBUbG" => 'dis_hiv_determine_expiry',       
    //             "MmocfrZ79Ea" => 'dis_hiv_bioline',                 
    //             "HxAnHQGCPeG" => 'dis_hiv_bioline_expiry',          
    //             "Wbuqkkvimrp" => 'dis_hiv_unigold',                 
    //             "xpMa4sivoT2" => 'dis_hiv_unigold_expiry',           
    //             "LCjZW0T6g0J" => 'dis_bzp_penicillin',               
    //             "WZDojyZOxma" => 'dis_bzp_penicillin_expiry', 

    //             "hFFVILcxLfr" => 'visited_counselling_testing',  
    //             "QcgNuSr00P5" => 'couns_explain_why_not',                
    //             "S9vaIJnZanS" => 'couns_hiv_syphilis_dual_test',        
    //             "eVkQBNVxMqA" => 'couns_dual_test_expiry',              
    //             "L7S8lORxdyb" => 'couns_syphilis_rapid_test',            
    //             "Kgzcvl1jPt3" => 'couns_syphilis_test_expiry',          
    //             "m5kJ1XeQJQb" => 'couns_hiv_determine',                 
    //             "WGOERnVgNuS" => 'couns_hiv_determine_expiry',          
    //             "PJq8pXs5aW1" => 'couns_hiv_bioline',                     
    //             "Vx2ASX66Ydj" => 'couns_hiv_bioline_expiry',             
    //             "sazyoAwlKNn" => 'couns_hiv_unigold',                    
    //             "W65qGuPkiwF" => 'couns_hiv_unigold_expiry',              
    //             "NwzQup2etCD" => 'couns_bzp_penicillin',                 
    //             "jfTP1n87VfY" => 'couns_bzp_penicillin_expiry', 

    //             "FCdEczmws8m" => 'visited_injection_room',        
    //             "Ph4SDQKkVXN" => 'inj_explain_why_not',               
    //             "XzcOMpV5UuQ" => 'inj_hiv_syphilis_dual_test',        
    //             "gNjGI3Q5vir" => 'inj_dual_test_expiry',               
    //             "F0fDpCFd0hC" => 'inj_syphilis_rapid_test',            
    //             "So9AFdCzUfk" => 'inj_syphilis_test_expiry',           
    //             "dQ0LMNqaf1Y" => 'inj_hiv_determine',                 
    //             "CdvQjVZOkdC" => 'inj_hiv_determine_expiry',           
    //             "CwuN59FElft" => 'inj_hiv_bioline',                     
    //             "YpqI34tmM8c" => 'inj_hiv_bioline_expiry',              
    //             "M2BmIbyw4BT" => 'inj_hiv_unigold',                    
    //             "CbJlc39wX2Q" => 'inj_hiv_unigold_expiry',              
    //             "kN23jwWluJW" => 'inj_bzp_penicillin',                  
    //             "JQUpeJuQJyQ" => 'inj_bzp_penicillin_expiry', 

    //             "TGyX7VgiJ6r" => 'visited_anc_room_1',           
    //             "srtrkBDFGZV" => 'anc1_explain_why_not',               
    //             "o17IKQ5cGWO" => 'anc1_hiv_syphilis_dual_test',       
    //             "LXawxsfsP5i" => 'anc1_dual_test_expiry',             
    //             "hgyoD6S33FR" => 'anc1_syphilis_rapid_test',           
    //             "nH1EMKGjDYj" => 'anc1_syphilis_test_expiry',          
    //             "Zdt8XuxE0fU" => 'anc1_hiv_determine',                 
    //             "Sm4M0f7uGjG" => 'anc1_hiv_determine_expiry',           
    //             "HQCTRtxz1UF" => 'anc1_hiv_bioline',                    
    //             "MnAZjH2DWxu" => 'anc1_hiv_bioline_expiry',              
    //             "CvqzCIP9P5N" => 'anc1_hiv_unigold',                   
    //             "JG37Ime5mwO" => 'anc1_hiv_unigold_expiry',             
    //             "zLYLjz9pe2l" => 'anc1_bzp_penicillin',                  
    //             "MrXLoVkC5Zr" => 'anc1_bzp_penicillin_expiry',  

    //             "diMHtNrLnMs" => 'visited_anc_room_2',           
    //             "ewI9DzcPBFN" => 'anc2_explain_why_not',               
    //             "ZyxXbuX0Ixx" => 'anc2_hiv_syphilis_dual_test',       
    //             "B2d3SapR9U1" => 'anc2_dual_test_expiry',              
    //             "Oyn4XArhWMC" => 'anc2_syphilis_rapid_test',           
    //             "RAUQOAvztAJ" => 'anc2_syphilis_test_expiry',          
    //             "HeGoqudcWen" => 'anc2_hiv_determine',                 
    //             "s82lBNsU1HK" => 'anc2_hiv_determine_expiry',        
    //             "ugcN04BtCKH" => 'anc2_hiv_bioline',                   
    //             "Pb3rCmnThKU" => 'anc2_hiv_bioline_expiry',            
    //             "HVjVVe91fAd" => 'anc2_hiv_unigold',                   
    //             "eShoVH98Y0T" => 'anc2_hiv_unigold_expiry',            
    //             "moJzzggD5ec" => 'anc2_bzp_penicillin',                
    //             "Ev8Kzu7xnrT" => 'anc2_bzp_penicillin_expiry', 

    //             "RuWQXQ1H8M9" => 'visited_anc_room_3',            
    //             "aUVbdLfUBMM" => 'anc3_explain_why_not',              
    //             "G1xdh2o1iSg" => 'anc3_hiv_syphilis_dual_test',        
    //             "AJ8uoF5jyWu" => 'anc3_dual_test_expiry',               
    //             "ZzFeFsjoL6A" => 'anc3_syphilis_rapid_test',            
    //             "ZBZel4JKHST" => 'anc3_syphilis_test_expiry',           
    //             "inlNhmkMCfK" => 'anc3_hiv_determine',                 
    //             "m72PbC8Zcie" => 'anc3_hiv_determine_expiry',           
    //             "zKN1Uuh5a9T" => 'anc3_hiv_bioline',                  
    //             "eOs5VPyyUxr" => 'anc3_hiv_bioline_expiry',            
    //             "QumjVwaaUtn" => 'anc3_hiv_unigold',                 
    //             "rQGrIj9VFFv" => 'anc3_hiv_unigold_expiry',          
    //             "JDyiY84IpL3" => 'anc3_bzp_penicillin',              
    //             "QjFh9s8csoR" => 'anc3_bzp_penicillin_expiry', 

    //             "KrBzPbdGZ2X" => 'visited_anc_room_4',             
    //             "fuAuKFzRNA0" => 'anc4_explain_why_not',                
    //             "yVf7HYoBpyz" => 'anc4_hiv_syphilis_dual_test',        
    //             "k2kTv42AHKg" => 'anc4_dual_test_expiry',              
    //             "ZYRssdmwHQ5" => 'anc4_syphilis_rapid_test',            
    //             "G2kbTFMNVfd" => 'anc4_syphilis_test_expiry',           
    //             "Nyw0TN9y58j" => 'anc4_hiv_determine',                  
    //             "ne4mJSNXo1b" => 'anc4_hiv_determine_expiry',           
    //             "ZHCGu9pjFck" => 'anc4_hiv_bioline',                    
    //             "EHOVwZ8AJm0" => 'anc4_hiv_bioline_expiry',             
    //             "zIcMgz12Pk8" => 'anc4_hiv_unigold',                    
    //             "XFUdfLIuL3Q" => 'anc4_hiv_unigold_expiry',            
    //             "f8ySMaliQTc" => 'anc4_bzp_penicillin',                 
    //             "hBQGVZdkhxB" => 'anc4_bzp_penicillin_expiry',

    //             "aIPZHd3K92j" => 'visited_other_rooms',          
    //             "cJgbsJo8ddh" => 'other_please_specify_other_room',    
    //             "D2R3gFZbxpf" => 'other_hiv_syphilis_dual_test',       
    //             "AUQzx5xsjCK" => 'other_dual_test_expiry',             
    //             "JScK7rsW4LM" => 'other_syphilis_rapid_test',        
    //             "LOqDuMKZzvW" => 'other_syphilis_test_expiry',         
    //             "nWbs55GU6AT" => 'other_hiv_determine',               
    //             "ROtQIET4Ymy" => 'other_hiv_determine_expiry',        
    //             "eJ1EhT2iBAG" => 'other_hiv_bioline',                 
    //             "VNzZQ9FJ39P" => 'other_hiv_bioline_expiry',          
    //             "EhQji287MmG" => 'other_hiv_unigold',               
    //             "Z698Whgnr5p" => 'other_hiv_unigold_expiry',           
    //             "iQbOK2kctub" => 'other_bzp_penicillin',               
    //             "wYGD2VsRnYW" => 'other_bzp_penicillin_expiry',  

    //             "Kea9QmFpYri" => "out_of_stock_dual_test",
    //             "UiI8pNTTXzV" => "out_of_stock_syphilis_only",
    //             "SCcDL9sRxns" => "unable_to_test_syphilis",
    //             "NZjdQ8qVhaY" => "syphilis_stockout_duration",
    //             "hWYUgSRL6mT" => "unable_to_treat_syphilis",
    //             "jf2T7qkeyAw" => "penicillin_stockout_duration",
    //             "f6DWw28C8Oy" => "review_record_yes_no",
    //             "Zom5sBJ8bbv" => "explain_why_not",
    //             "LGTApxmff70" => "which_record_reviewed",
    //             "rrCoREy2JjV" => "other_record_specify",
    //             "QiaQticmPnI" => "record_indicates_stockout",
    //             "bLc9Jofl3T0" => "stockout_start_date",
    //             "tehWprheDUZ" => "stockout_end_date",
    //             "ks9TjtNPGar" => "stockout_not_ended",
    //             "AniF0046p0e" => "second_stockout",
    //             "qQPStZ08bKz" => "unexpired_penicillin_found",
    //             "EIgwQPsxELz" => "new_stock_received_date",
    //             "ZaCRLQ7PTZp" => "second_stockout_start_date",
    //             "sCCZPJBxRK1" => "second_stockout_end_date",
    //             "hZ24fvpLKUH" => "second_stockout_not_ended",
    //             "RRApAZVMW8W" => "review_written_record",
    //             "ieYw6uKUpRS" => "client1_initials_regno",
    //             "pWknIoHkhzV" => "client1_facility_report",
    //             "rYvUmpYfgq1" => "client2_initials_regno",
    //             "dzt8PwwsGbG" => "client2_facility_report",
    //             "SKfWNh4xTD9" => "client3_initials_regno",
    //             "g9n5MVEFuE9" => "client3_facility_report",
    //             "LXH6mUyVBxb" => "client4_initials_regno",
    //             "stmfJazvuO6" => "client4_facility_report",
    //             "i3mfvPzwAtc" => "client5_initials_regno",
    //             "TRcFmDcnkFv" => "client5_facility_report",
            

    //         ];

    //     $events = [];

    //     foreach ($rawData['events'] as $event) {
    //         $flat = array_fill_keys(array_values($mapping), '');
    //         $flat['event_id']    = $event['event'] ?? '';
    //         $flat['eventDate']   = substr($event['eventDate'] ?? '', 0, 10);
    //         $flat['lastUpdated'] = substr($event['lastUpdated'] ?? '', 0, 10);
    //         $flat['createdBy']   = $event['completedBy'] ?? 'N/A';
    //         $flat['national']    = '';
    //         $flat['district']    = '';
    //         $flat['chiefdom']    = '';
    //         $flat['facility']    = '';

    //         foreach ($event['dataValues'] as $dv) {
    //             $key = $mapping[$dv['dataElement']] ?? null;
    //             if ($key) {
    //                 $value = trim($dv['value']);
    //                 if (strtolower($value) === 'true')  $value = 'Yes';
    //                 elseif (strtolower($value) === 'false') $value = 'No';
    //                 $flat[$key] = $value;
    //             }
    //         }

    //         if (!empty($event['orgUnit'])) {
    //             $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
    //             $flat = array_merge($flat, $orgNames);
    //         }

    //         // -------------------------
    //         // SANITIZE ALL FIELDS
    //         // -------------------------
    //         foreach ($flat as $k => $v) {
    //             if (is_array($v) || is_object($v) || $v === null) {
    //                 $flat[$k] = '';
    //             }
    //         }

    //         $events[] = $flat;
    //     }

    //     // -------------------------
    //     // INSERT INTO DATABASE
    //     // -------------------------
    //     $inserted = $this->insertStockEvents($events);
    //     $skipped  = count($events) - $inserted;

    //     return [
    //         'events'   => $events,
    //         'inserted' => $inserted,
    //         'skipped'  => $skipped
    //     ];
    // }

    // // Insert Stock events into DB
    // public function insertStockEvents(array $events)
    // {
    //     if (empty($events)) return 0;

    //     $columns = array_keys($events[0]);
    //     $totalInserted = 0;
    //     $batchSize = 50; // adjust if needed

    //     // Split events into batches
    //     $batches = array_chunk($events, $batchSize);

    //     foreach ($batches as $batch) {
    //         $placeholders = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';
    //         $allPlaceholders = implode(',', array_fill(0, count($batch), $placeholders));
    //         $sql = "INSERT IGNORE INTO qmt_stock_events (" . implode(',', $columns) . ") VALUES $allPlaceholders";
    //         $stmt = $this->db->prepare($sql);

    //         $values = [];
    //         foreach ($batch as $row) {
    //             foreach ($columns as $col) {
    //                 $values[] = $row[$col] ?? '';
    //             }
    //         }

    //         $stmt->execute($values);
    //         $totalInserted += $stmt->rowCount();
    //     }

    //     return $totalInserted;
    // }



    // // ---------------- Paginated fetch ----------------
    // public function getStockEventsPaginated($start, $length, $search = '', $from = null, $to = null)
    // {
    //     $where = " WHERE 1 ";

    //     if (!empty($search)) {
    //         $where .= " AND (
    //             facility LIKE :search OR
    //             district LIKE :search OR
    //             chiefdom LIKE :search OR
    //             eventDate LIKE :search
    //         )";
    //     }
    //     if (!empty($from)) $where .= " AND eventDate >= :fromDate ";
    //     if (!empty($to)) $where .= " AND eventDate <= :toDate ";

    //     // Count total filtered
    //     $sqlCount = "SELECT COUNT(*) FROM qmt_stock_events $where";
    //     $stmtCount = $this->db->prepare($sqlCount);
    //     if (!empty($search)) $stmtCount->bindValue(':search', "%$search%");
    //     if (!empty($from))   $stmtCount->bindValue(':fromDate', $from);
    //     if (!empty($to))     $stmtCount->bindValue(':toDate', $to);
    //     $stmtCount->execute();
    //     $totalFiltered = $stmtCount->fetchColumn();

    //     // Fetch page
    //     $sql = "SELECT * FROM qmt_stock_events $where ORDER BY eventDate DESC LIMIT :start, :length";
    //     $stmt = $this->db->prepare($sql);
    //     if (!empty($search)) $stmt->bindValue(':search', "%$search%");
    //     if (!empty($from))   $stmt->bindValue(':fromDate', $from);
    //     if (!empty($to))     $stmt->bindValue(':toDate', $to);
    //     $stmt->bindValue(':start', intval($start), PDO::PARAM_INT);
    //     $stmt->bindValue(':length', intval($length), PDO::PARAM_INT);
    //     $stmt->execute();

    //     return [
    //         'recordsTotal' => $totalFiltered,
    //         'recordsFiltered' => $totalFiltered,
    //         'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
    //     ];
    // }

    // // ---------------- Fetch all for download ----------------
    // public function getStockEvents($from = null, $to = null)
    // {
    //     $params = [];
    //     $whereClauses = [];

    //     if (!empty($from)) {
    //         $whereClauses[] = "eventDate >= :fromDate";
    //         $params[':fromDate'] = $from;
    //     }
    //     if (!empty($to)) {
    //         $whereClauses[] = "eventDate <= :toDate";
    //         $params[':toDate'] = $to;
    //     }

    //     $whereSql = count($whereClauses) ? " WHERE " . implode(' AND ', $whereClauses) : "";

    //     $stmt = $this->db->prepare("SELECT * FROM qmt_stock_events $whereSql");
    //     foreach ($params as $k => $v) {
    //         $stmt->bindValue($k, $v);
    //     }
    //     $stmt->execute();
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }

            //Fetch and prepare Stock events
        public function QMT_STOCK_Events()
        {
            $rawData = $this->fetchAllEvents('hjVPbjxcTZU'); 

            if (!$rawData || !isset($rawData['events'])) {
                return ['events' => [], 'inserted' => 0, 'skipped' => 0];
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
                $flat['event_id']    = $event['event'] ?? '';
                $flat['eventDate']   = substr($event['eventDate'] ?? '', 0, 10);
                $flat['lastUpdated'] = substr($event['lastUpdated'] ?? '', 0, 10);
                $flat['createdBy']   = $event['completedBy'] ?? 'N/A';
                $flat['national']    = '';
                $flat['district']    = '';
                $flat['chiefdom']    = '';
                $flat['facility']    = '';

                foreach ($event['dataValues'] as $dv) {
                    $key = $mapping[$dv['dataElement']] ?? null;
                    if ($key) {
                        $value = trim($dv['value']);
                        if (strtolower($value) === 'true')  $value = 'Yes';
                        elseif (strtolower($value) === 'false') $value = 'No';
                        $flat[$key] = $value;
                    }
                }

                if (!empty($event['orgUnit'])) {
                    $orgNames = $this->resolveOrgUnitPath($event['orgUnit']);
                    $flat = array_merge($flat, $orgNames);
                }

                // SANITIZE ALL FIELDS
                foreach ($flat as $k => $v) {
                    if (is_array($v) || is_object($v) || $v === null) {
                        $flat[$k] = '';
                    }
                }

                $events[] = $flat;
            }

            // INSERT INTO DATABASE IN BATCHES OF 500
            $inserted = $this->insertStockEventsBatch($events);
            $skipped  = count($events) - $inserted;

            return [
                'events'   => $events,
                'inserted' => $inserted,
                'skipped'  => $skipped
            ];
        }

        // Insert Stock events into DB in batches of 500
        public function insertStockEventsBatch(array $events)
        {
            if (empty($events)) return 0;

            $columns = array_keys($events[0]);
            $totalInserted = 0;
            $batchSize = 500; // Process 500 records per batch

            // Split events into batches
            $batches = array_chunk($events, $batchSize);

            foreach ($batches as $batch) {
                $placeholders = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';
                $allPlaceholders = implode(',', array_fill(0, count($batch), $placeholders));
                $sql = "INSERT IGNORE INTO qmt_stock_events (" . implode(',', $columns) . ") VALUES $allPlaceholders";
                $stmt = $this->db->prepare($sql);

                $values = [];
                foreach ($batch as $row) {
                    foreach ($columns as $col) {
                        $values[] = $row[$col] ?? '';
                    }
                }

                $stmt->execute($values);
                $totalInserted += $stmt->rowCount();
            }

            return $totalInserted;
        }

        // ---------------- Paginated fetch ----------------
        public function getStockEventsPaginated($start, $length, $search = '', $from = null, $to = null)
        {
            $where = " WHERE 1 ";
            $params = [];

            if (!empty($search)) {
                $where .= " AND (
                    facility LIKE :search OR
                    district LIKE :search OR
                    chiefdom LIKE :search OR
                    master_trainer_name LIKE :search OR
                    eventDate LIKE :search OR
                    event_id LIKE :search
                )";
                $params[':search'] = "%$search%";
            }
            if (!empty($from)) {
                $where .= " AND eventDate >= :fromDate ";
                $params[':fromDate'] = $from;
            }
            if (!empty($to)) {
                $where .= " AND eventDate <= :toDate ";
                $params[':toDate'] = $to;
            }

            // Count total records
            $stmtTotal = $this->db->prepare("SELECT COUNT(*) FROM qmt_stock_events");
            $stmtTotal->execute();
            $recordsTotal = $stmtTotal->fetchColumn();

            // Count filtered records
            $sqlCount = "SELECT COUNT(*) FROM qmt_stock_events $where";
            $stmtCount = $this->db->prepare($sqlCount);
            foreach ($params as $key => $value) {
                $stmtCount->bindValue($key, $value);
            }
            $stmtCount->execute();
            $recordsFiltered = $stmtCount->fetchColumn();

            // Fetch page
            $sql = "SELECT * FROM qmt_stock_events $where ORDER BY eventDate DESC, lastUpdated DESC LIMIT :start, :length";
            $stmt = $this->db->prepare($sql);
            
            // Bind search parameters
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            // Bind pagination parameters
            $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
            $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
            
            $stmt->execute();

            return [
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
            ];
        }

        // ---------------- Fetch all for download ----------------
        public function getStockEvents($from = null, $to = null)
        {
            $params = [];
            $whereClauses = [];

            if (!empty($from)) {
                $whereClauses[] = "eventDate >= :fromDate";
                $params[':fromDate'] = $from;
            }
            if (!empty($to)) {
                $whereClauses[] = "eventDate <= :toDate";
                $params[':toDate'] = $to;
            }

            $whereSql = count($whereClauses) ? " WHERE " . implode(' AND ', $whereClauses) : "";

            $stmt = $this->db->prepare("SELECT * FROM qmt_stock_events $whereSql ORDER BY eventDate DESC");
            foreach ($params as $k => $v) {
                $stmt->bindValue($k, $v);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

    

        /** ---------------- MMS Pilot Facility Site Supervision REPORTS -------------------- **/

        private function getFacilityNameOnly($orgUnitId)
        {
            // Return cached value if available
            if (isset($this->orgUnitCache[$orgUnitId])) {
                return $this->orgUnitCache[$orgUnitId];
            }

            $unit = $this->getOrgUnitDetails($orgUnitId);
            if (!$unit || empty($unit['path'])) {
                return '';
            }

            // Extract the last orgUnit ID from the path
            $pathIds = explode('/', trim($unit['path'], '/'));
            $lastId = end($pathIds);

            $facility = $this->getOrgUnitDetails($lastId);
            $name = $facility['name'] ?? '';

            // Cache result
            $this->orgUnitCache[$orgUnitId] = $name;

            return $name;
        }

        private function getEventsFromDb()
        {
            $stmt = $this->db->prepare("SELECT * FROM mms_site_sup_events ORDER BY lastUpdated DESC");
            $stmt->execute();
            return ['events' => $stmt->fetchAll(PDO::FETCH_ASSOC)];
        }

        // Fetch events from DHIS2, map, and save to DB
        public function Mms_Site_Sup_Events($programId = 'gpkxBugayWk')
        {
            $rawData = $this->fetchData($programId);
            if (!$rawData || empty($rawData['events'])) {
                return $this->getEventsFromDb();
            }

            $mapping = $this->getFlatMapping(); // flattened mapping
            $events = [];

            foreach ($rawData['events'] as $event) {
                $flat = [
                    'event_id' => $event['event'] ?? null,
                    'eventDate' => isset($event['eventDate']) ? substr($event['eventDate'], 0, 10) : null,
                    'lastUpdated' => isset($event['lastUpdated']) ? substr($event['lastUpdated'], 0, 10) : null,
                    'createdBy' => $event['completedBy'] ?? 'N/A',
                    'facility' => !empty($event['orgUnit']) ? $this->getFacilityNameOnly($event['orgUnit']) : null,
                    'start_time' => null,
                    'end_time' => null,
                    'reporting_period' => null,
                    'anc_staff_available' => null,
                    'mms_training_last_year' => null,
                ];

                $eventData = [];

                foreach ($event['dataValues'] ?? [] as $dv) {
                    $de = $dv['dataElement'];
                    $val = $dv['value'] ?? null;

                    // Convert arrays/objects to JSON
                    if (is_array($val) || is_object($val)) $val = json_encode($val);

                    if (isset($mapping[$de])) {
                        $field = $mapping[$de];

                        // Scalars go into their own column
                        if (in_array($field, ['start_time','end_time','reporting_period','anc_staff_available','mms_training_last_year'])) {
                            $flat[$field] = $val;
                        } else {
                            // Everything else goes into event_data JSON
                            $eventData[$field] = $val;
                        }
                    }
                }

                $flat['event_data'] = !empty($eventData) ? json_encode($eventData) : null;
                $events[] = $flat;
            }

            $this->saveMmsSiteSupEventsInBatches(['events' => $events]);

            return $this->getEventsFromDb();
        }

        // Save DHIS2 events to DB in batches
        private function saveMmsSiteSupEventsInBatches($rawEvents)
        {
            $flatEvents = $rawEvents['events'] ?? [];
            if (empty($flatEvents)) {
                return ['success' => false, 'inserted' => 0, 'failed' => 0];
            }

            $batchSize = 100;
            $batches = array_chunk($flatEvents, $batchSize);

            // Use the first row to get columns
            $columns = array_keys($flatEvents[0]);
            $safeColumns = array_map(fn($c) => "`$c`", $columns);
            $placeholders = array_map(fn($c) => ":$c", $columns);

            // Build ON DUPLICATE KEY UPDATE clause
            $updateClause = implode(',', array_map(fn($c) => "`$c` = VALUES(`$c`)", $columns));

            $sql = "INSERT INTO mms_site_sup_events (" . implode(',', $safeColumns) . ")
                    VALUES (" . implode(',', $placeholders) . ")
                    ON DUPLICATE KEY UPDATE $updateClause";

            $stmt = $this->db->prepare($sql);

            $inserted = 0;
            $failed   = 0;

            foreach ($batches as $i => $batch) {
                $this->db->beginTransaction();
                try {
                    foreach ($batch as $row) {
                        // --- Auto-encode any arrays/objects to JSON ---
                        foreach ($row as $k => $v) {
                            if (is_array($v) || is_object($v)) {
                                $row[$k] = json_encode($v, JSON_UNESCAPED_UNICODE);
                            } elseif ($v === null) {
                                $row[$k] = null;
                            } else {
                                $row[$k] = (string)$v;
                            }
                        }

                        $stmt->execute($row);
                        $inserted++;
                    }
                    $this->db->commit();
                } catch (PDOException $e) {
                    $this->db->rollBack();
                    $failed += count($batch);
                    error_log("Batch {$i} failed: " . $e->getMessage());
                    break;
                }
            }

            return ['success' => $failed === 0, 'inserted' => $inserted, 'failed' => $failed];
        }


        private function getEventMapping()
        {
            return [
                // R1 & R2 survey data
                'r1_r2_data' => [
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
                ],

                // Pregnant Women (PW1–PW10) data
                'pw_data' => [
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
                ],

                // MMS stock & facility practices
                'mms_stock_data' => [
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

                ],

                // Section scores (section1–section9)
                'section_scores' => [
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

                    // Section 9_1
                    'pxSuyJYWACz' => 'section9_1_health_care_worker_knowledge',
                    'u1Hbo5sfN5d' => 'section9_1a_score',
                    'neCLMuIq2MB' => 'section9_1b_description',
                    'wBcXT4WsDFq' => 'section9_1c_solution',
                    'o8ZZJ0v4gGv' => 'section9_1d_responsible',
                    'vciMXBfzVrZ' => 'section9_1e_resolved',

                    // Section 9_2
                    'pYSkvKVhd8m' => 'section9_2_data_checks',
                    'QFvhrzTCnBH' => 'section9_2a_score',
                    'qjS7AFrunPV' => 'section9_2b_description',
                    'hHxv37rGdTi' => 'section9_2c_solution',
                    'mqEim25cw4d' => 'section9_2d_responsible',
                    'FjqRmfiGJFm' => 'section9_2e_resolved',

                    // Section 9_3
                    'YTYsOL65gAL' => 'section9_3_recording_reporting',
                    'x8xMHMznqYM' => 'section9_3a_score',
                    'lof1KfQ4ooy' => 'section9_3b_description',
                    'hmP5U50sQUV' => 'section9_3c_solution',
                    'zsdnQbeA1Ck' => 'section9_3d_responsible',
                    'XsV21maLy1W' => 'section9_3e_resolved',

                    // Section 9_4
                    'dg0CpziB9ot' => 'section9_4_distribution_practices',
                    'UpEXEA7QeAd' => 'section9_4a_score',
                    'Soq1yqgo8Aw' => 'section9_4b_description',
                    'iR7vLDZw04T' => 'section9_4c_solution',
                    'sjasXQqoEhp' => 'section9_4d_responsible',
                    'ipONGkmIN7K' => 'section9_4e_resolved',

                    // Section 9_5
                    'npJR67VR7qW' => 'section9_5_anemia_testing_management',
                    'K5Vmmn4rbQM' => 'section9_5a_score',
                    'g6D2kGHZbVe' => 'section9_5b_description',
                    'jTupShK50zK' => 'section9_5c_solution',
                    'kOT8xh8Mdyf' => 'section9_5d_responsible',
                    'sahjVd0CYCb' => 'section9_5e_resolved',

                    // Section 9_6
                    'bOicIoeOZ8o' => 'section9_6_counseling',
                    'Od7Rv0d6cyW' => 'section9_6a_score',
                    'qLcvTXAz7pu' => 'section9_6b_description',
                    'XkqkLaGWcDQ' => 'section9_6c_solution',
                    'jieDbgAOotS' => 'section9_6d_responsible',
                    'R2ypFAE5vx7' => 'section9_6e_resolved',

                    // Section 9_7
                    'HBaDz6uc0yB' => 'section9_7_stock_management',
                    'XsxnFrwduP7' => 'section9_7a_score',
                    'S0s06lro1YD' => 'section9_7b_description',
                    'WLq8jZYybD2' => 'section9_7c_solution',
                    'ZcZLH5QnNBu' => 'section9_7d_responsible',
                    'B1rqWvfugsB' => 'section9_7e_resolved',

                    // Section 9_8
                    'dJyPG0U6AXm' => 'section9_8_other',
                    'z9V8cPB8B76' => 'section9_8a_score',
                    'sTAvvGSDiz3' => 'section9_8b_description',
                    'bTsCnMLCYfq' => 'section9_8c_solution',
                    'NJBBSh7Dr6m' => 'section9_8d_responsible',
                    'YVB57znT3kK' => 'section9_8e_resolved',

                    // Section 9_9
                    'ikhkTxvRLnT' => 'section9_9_adherence_pregnant_women',
                    'hcOo5Gy4b8P' => 'section9_9a_score',
                    'ExwJsQ4FmWo' => 'section9_9b_description',
                    'cUOzBiYSsFR' => 'section9_9c_solution',
                    'atRT0VCZB1T' => 'section9_9d_responsible',
                    'uFlj6uhpGyk' => 'section9_9e_resolved',
                ],

            ];
        }
        private function getFlatMapping()
        {
            $nested = $this->getEventMapping();
            $flat = [];
            foreach ($nested as $group) {
                foreach ($group as $deId => $fieldName) {
                    $flat[$deId] = $fieldName;
                }
            }
            return $flat; 
        }

        public function getEventsFromDbPaginated($length = 50, $start = 0, $search = '', $orderColumn = 0, $orderDir = 'DESC', $from = null, $to = null)
        {
            $db = $this->db;
            $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);

            // ---------------- SCALAR COLUMNS ----------------
            $scalarColumns = [
                'eventDate', 'facility', 'start_time', 'end_time', 'reporting_period',
                'anc_staff_available', 'mms_training_last_year', 'lastUpdated', 'createdBy', 'event_id', 'id'
            ];

            // ---------------- JSON COLUMNS ----------------
            $allMappedColumns = array_values($this->getFlatMapping());
            // Exclude duplicates with scalar columns
            $jsonColumns = array_filter($allMappedColumns, fn($col) => !in_array($col, $scalarColumns));

            // ---------------- ORDER COLUMN ----------------
            $allColumns = array_merge($scalarColumns, $jsonColumns);

            if (is_numeric($orderColumn)) {
                $index = (int)$orderColumn;
                $orderColumn = $allColumns[$index] ?? 'lastUpdated';
            } elseif (!in_array($orderColumn, $allColumns)) {
                $orderColumn = 'lastUpdated';
            }
            $orderDir = strtoupper($orderDir) === 'DESC' ? 'DESC' : 'ASC';

            // ---------------- WHERE CLAUSES ----------------
            $whereClauses = [];
            $params = [];

            if (!empty($search)) {
                $search = "%$search%";
                $searchCols = ['facility', 'eventDate', 'start_time', 'end_time'];
                $searchConditions = [];

                foreach ($searchCols as $i => $col) {
                    $param = ":s{$i}";
                    $searchConditions[] = "$col LIKE $param";
                    $params[$param] = $search;
                }

                foreach ($jsonColumns as $i => $col) {
                    $param = ":js{$i}";
                    $searchConditions[] = "JSON_UNQUOTE(JSON_EXTRACT(event_data, '$.\"$col\"')) LIKE $param";
                    $params[$param] = $search;
                }

                $whereClauses[] = '(' . implode(' OR ', $searchConditions) . ')';
            }

            if (!empty($from)) {
                $whereClauses[] = "DATE(eventDate) >= :from";
                $params[':from'] = $from;
            }
            if (!empty($to)) {
                $whereClauses[] = "DATE(eventDate) <= :to";
                $params[':to'] = $to;
            }

            $whereSql = !empty($whereClauses) ? ' WHERE ' . implode(' AND ', $whereClauses) : '';

            // ---------------- TOTALS ----------------
            $total = (int)$db->query("SELECT COUNT(*) FROM mms_site_sup_events")->fetchColumn();

            if (!empty($whereSql)) {
                $countStmt = $db->prepare("SELECT COUNT(*) FROM mms_site_sup_events $whereSql");
                foreach ($params as $k => $v) $countStmt->bindValue($k, $v);
                $countStmt->execute();
                $filtered = (int)$countStmt->fetchColumn();
            } else {
                $filtered = $total;
            }

            // ---------------- SELECT DATA ----------------
            $jsonSelect = [];
            foreach ($jsonColumns as $col) {
                $jsonSelect[] = "COALESCE(JSON_UNQUOTE(JSON_EXTRACT(event_data, '$.\"$col\"')), '') AS `$col`";
            }

            $selectColumns = implode(',', array_merge($scalarColumns, $jsonSelect));
            $sql = "SELECT $selectColumns FROM mms_site_sup_events $whereSql ORDER BY $orderColumn $orderDir LIMIT :start, :length";

            $stmt = $db->prepare($sql);
            foreach ($params as $k => $v) $stmt->bindValue($k, $v);
            $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
            $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'total' => $total,
                'filtered' => $filtered,
                'data' => $data
            ];
        }

        public function getEventsCount($from = null, $to = null) 
        {
            $sql = "SELECT COUNT(*) as total FROM mms_site_sup_events WHERE 1=1";

            if ($from) $sql .= " AND eventDate >= :from";
            if ($to) $sql .= " AND eventDate <= :to";

            $stmt = $this->db->prepare($sql);
            if ($from) $stmt->bindValue(':from', $from);
            if ($to) $stmt->bindValue(':to', $to);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        }

        public function getMmsSupervisionEvents($from = null, $to = null)
        {
            $db = $this->db;
            $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);

            // ---------------- SCALAR COLUMNS ----------------
            $scalarColumns = [
                'id', 'event_id', 'eventDate', 'facility', 'start_time', 'end_time',
                'reporting_period', 'anc_staff_available', 'mms_training_last_year',
                'lastUpdated', 'createdBy'
            ];

            // ---------------- JSON COLUMNS ----------------
            $allMappedColumns = array_values($this->getFlatMapping());
            $jsonColumns = array_filter($allMappedColumns, fn($col) => !in_array($col, $scalarColumns));

            // ---------------- WHERE CLAUSES ----------------
            $whereClauses = [];
            $params = [];

            if (!empty($from)) {
                $whereClauses[] = "DATE(eventDate) >= :from";
                $params[':from'] = $from;
            }

            if (!empty($to)) {
                $whereClauses[] = "DATE(eventDate) <= :to";
                $params[':to'] = $to;
            }

            $whereSql = !empty($whereClauses) ? ' WHERE ' . implode(' AND ', $whereClauses) : '';

            // ---------------- SELECT DATA ----------------
            $jsonSelect = [];
            foreach ($jsonColumns as $col) {
                // Extract JSON key or return empty string if missing
                $jsonSelect[] = "COALESCE(JSON_UNQUOTE(JSON_EXTRACT(event_data, '$.\"$col\"')), '') AS `$col`";
            }

            $selectColumns = implode(',', array_merge($scalarColumns, $jsonSelect));
            $sql = "SELECT $selectColumns FROM mms_site_sup_events $whereSql ORDER BY eventDate DESC";

            $stmt = $db->prepare($sql);
            foreach ($params as $k => $v) {
                $stmt->bindValue($k, $v);
            }
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }



        
}