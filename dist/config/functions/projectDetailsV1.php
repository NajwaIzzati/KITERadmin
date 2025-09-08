<?php
set_include_path(realpath($_SERVER['DOCUMENT_ROOT']));
require_once 'config/DBFactory.php';
require_once 'config/components.php';

class DetailsV1
{
    private $dbFactory;

    private $Widget;

    private $Card;

    public function __construct()
    {
        $this->dbFactory = new DBConnectionFactory();
        $this->Widget = new Widget();
        $this->Card = new Card();
    }

    public static function getProjectDetails($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT entries.system_id, entries.old_system_id, entries.utility_provider AS \"provider_id\", entries.reference_no, entries.application_date, entries.districts, entries.state, entries.old_system, entries.project_costs,
                    ls_statuses.status, ls_statuses.color AS \"status_color\", entries.project_title, entries.submitted_at AS \"submitted_date\", entries.project_date,
                    ( SELECT array_to_string(array_agg(DISTINCT sys_upi.district_name), ','::text) AS array_to_string
                        FROM sys_upi
                        WHERE sys_upi.state_code::text = entries.state::text AND (sys_upi.district_code::text = ANY (entries.districts::text[]))) AS districts,
                    (SELECT SUM(road_length) FROM flw_appl_roads WHERE flw_appl_roads.system_id = entries.system_id AND active = true) AS application_length,
                    CASE 
                        WHEN entries.application_code = 'KT' THEN 'Kerja Terancang'
                        WHEN entries.application_code = 'KP' THEN 'Kerja Pengalihan'
                        ELSE '-'
                    END AS application_code
                FROM public.flw_appl_entries entries
                LEFT JOIN ctrl_statuses ctrl_status ON entries.system_id::text = ctrl_status.system_id::text
                LEFT JOIN ls_statuses ON ls_statuses.id = ctrl_status.status_id
                WHERE entries.system_id = :systemid ";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getContactDetails($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT entries.system_id,
        entries.old_system_id,
        contact_info.id,
        contact_info.full_name,
        contact_info.email,
        contact_info.phone_no,
        contact_info.company_name,
        contact_info.position,
        contact_info.type,
        contact_info.address_1,
        contact_info.address_2,
        contact_info.postcode,
        contact_info.city,
        contact_info.state, 
        contact_type.name AS name_contact_type
 FROM flw_appl_entries entries
 LEFT JOIN flw_appl_contacts contact_info
   ON (entries.old_system_id IS NOT NULL AND entries.old_system_id = contact_info.old_system_id)
   OR (entries.old_system_id IS NULL AND entries.system_id = contact_info.system_id)
 LEFT JOIN ls_type_contacts contact_type
   ON contact_info.type = contact_type.id
 WHERE entries.system_id = :systemid AND contact_info.type IS NOT NULL";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getContactDetails2($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT verifies.system_id, verifies.gis_assignee, verifies.pil_submitted_by, verifies.pkd_assignee, users.username, users.profile_pic, hr.first_name, 
        hr.position, hr.phone_no, hr.email, hr.first_address, hr.second_address, hr.postcode
        FROM flw_appl_verifies verifies
        LEFT JOIN sys_users users ON verifies.gis_assignee = users.username
        LEFT JOIN sys_hr_employee hr ON users.employee_id = hr.id
        WHERE system_id = :systemid ";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getContactPKDDetails($sysid) {
        $db = General::connectToDatabase();

        $query = "SELECT report.system_id, report.site_officer, hr.first_name, 
        hr.position, hr.phone_no, hr.email, hr.first_address, hr.second_address, hr.postcode
        FROM ctrl_site_report report
        LEFT JOIN sys_users users ON report.site_officer = users.username
        LEFT JOIN sys_hr_employee hr ON users.employee_id = hr.id
        WHERE report.system_id = :systemid ";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getContactSurveyDetails($sysid) {
        $db = General::connectToDatabase();

        $query = "SELECT report.system_id, report.created_id, hr.first_name, 
        hr.position, hr.phone_no, hr.email, hr.first_address, hr.second_address, hr.postcode
        FROM flw_survey_reports_udm report
        LEFT JOIN sys_users users ON report.created_id = users.username
        LEFT JOIN sys_hr_employee hr ON users.employee_id = hr.id
        WHERE report.system_id = :systemid ";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getRoadDetails($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT id, road_name, system_id, road_length, 
                    LEFT(latitude_start::text, 10) || ', ' || LEFT(longitude_start::text, 12) AS coor_start, 
                    LEFT(latitude_end::text, 10) || ', ' || LEFT(longitude_end::text, 12) AS coor_end,
                    ( SELECT array_to_string(array_agg(DISTINCT method.method), ','::text) AS array_to_string
                        FROM ls_work_methods method
                        WHERE method.id::text = ANY (flw_appl_roads.method::text[])) AS methods
	                FROM flw_appl_roads WHERE system_id = :systemid AND active = true ORDER BY road_name ASC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getLTADetails($sysid) {
        $db = General::connectToDatabase();

        $query = "SELECT calendar.title, calendar.start, calendar.end, calendar.description, calendar.location, lsAuthority.sort_name, lsAuthority.logo, employee.first_name
	                FROM flw_calendars calendar 
                    LEFT JOIN ls_authorities lsAuthority ON calendar.authority_id = lsAuthority.id
                    LEFT JOIN sys_users users ON calendar.creator = users.username
                    LEFT JOIN sys_hr_employee employee ON users.employee_id = employee.id
                    WHERE calendar.system_id = :systemid " ;
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getAuthorityDetails($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT authority.system_id, authority.old_system_id, lsAuthority.id AS authority_id, lsAuthority.logo AS authority_logo, 
                    lsAuthority.name AS authority_name, entries.created_at AS application_date, entries.submitted_at, permit.dt_wpal_submitted AS permit_dt_wpal_submitted, 
                    permit.dt_wpal_checked AS permit_dt_wpal_checked, permit.dt_appl_ltr_created AS permit_dt_appl_ltr_created, permit.dt_appl_ltr_recieved AS permit_dt_appl_ltr_recieved, 
                    permit.dt_auth_ltr_created AS permit_dt_auth_ltr_created, permit.dt_auth_ltr_send AS permit_dt_auth_ltr_send, permit.dt_appv_ltr_created AS permit_dt_appv_ltr_created, 
                    permit.dt_appv_received AS permit_dt_appv_received, permit.dt_wp_recog_created AS permit_dt_wp_recog_created, permit.no_wp_recog AS permit_no_wp_recog, 
                    permit.dt_wp_recog_notify AS permit_dt_wp_recog_notify, permit.dt_wp_recog_submit AS permit_dt_wp_recog_submit, permit.wp_recog_received_by AS permit_wp_recog_received_by, 
                    permit.dt_wday_strt, permit.dt_wday_end, permit.dt_wend_strt, permit.dt_wend_end, notice.dt_ws_ltr_created AS notice_dt_ws_ltr_created, notice.dt_ws_ltr_received AS notice_dt_ws_ltr_received, 
                    notice.dt_ws AS notice_dt_ws, notice.dt_wf AS notice_dt_wf, notice.dt_wf_ltr_created AS notice_dt_wf_ltr_created, notice.dt_wf_ltr_received AS notice_dt_wf_ltr_received, 
                    notice.dt_ws_auth_ltr_send AS notice_dt_ws_auth_ltr_send, cpc.dt_appl_ltr_created AS cpc_dt_appl_ltr_created, cpc.dt_appl_ltr_received AS cpc_dt_appl_ltr_received, 
                    cpc.dt_auth_ltr_created AS cpc_dt_auth_ltr_created, cpc.dt_auth_ltr_send AS cpc_dt_auth_ltr_send, cpc.dt_dlp_start, cpc.dt_dlp_end, 
		            cpc.dt_appv_ltr_created AS cpc_dt_appv_ltr_created, cpc.dt_appv_ltr_received AS cpc_dt_appv_ltr_received, cpc.dt_wf_recog_created AS cpc_dt_wf_recog_created, 
                    cpc.no_wf_recog, cpc.dt_wf_recog_notify, ccc.dt_cmgd_appl_ltr_created, ccc.dt_cmgd_appl_ltr_received, ccc.dt_cmgd_auth_ltr_created, ccc.dt_cmgd_auth_send, 
                    ccc.dt_cmgd_appv_ltr_created, ccc.dt_cmgd_appv_ltr_received, ccc.dt_ccc_auth_ltr_created, ccc.dt_ccc_auth_send, ccc.dt_ccc_appv_ltr_created, ccc.dt_ccc_appv_received, 
                    ccc.no_ccc_recog, ccc.dt_ccc_recog_notify, ccc.dt_ccc_recog_created, wc.dt_auth_ltr_created AS wc_dt_auth_ltr_created, wc.dt_auth_ltr_send AS wc_dt_auth_ltr_send, 
                    wc.dt_appv_ltr_created AS wc_dt_appv_ltr_created, wc.dt_appv_ltr_received AS wc_dt_appv_ltr_received, wc.no_voucher AS wc_no_voucher, wc.amount AS wc_amount, 
                    sv.calendar_sv_date, sv.actual_sv_date, wy.dt_auth_ltr_created AS wy_dt_auth_ltr_created, wy.dt_auth_ltr_send AS wy_dt_auth_ltr_send, wy.dt_appv_ltr AS wy_dt_appv_ltr, 
                    wy.dt_appv_ltr_received AS wy_dt_appv_ltr_received, wy.dt_fb_ltr_created AS wy_dt_fb_ltr_created, wy.dt_fb_ltr_send AS wy_dt_fb_ltr_send
                FROM ctrl_authorities authority
                LEFT JOIN ls_authorities lsAuthority ON authority.authority_id = lsAuthority.id
                LEFT JOIN flw_appl_entries entries ON authority.system_id = entries.system_id
                LEFT JOIN flw_work_permit permit ON permit.id = ANY(ARRAY[authority.work_permit_id]::integer[])
                LEFT JOIN flw_work_notice notice ON authority.work_notice_id = notice.id
                LEFT JOIN flw_work_finish cpc ON authority.work_finish_id = cpc.id
                LEFT JOIN flw_work_defects ccc ON authority.work_defects_id = ccc.id
                LEFT JOIN flw_deposit_returns wc ON authority.deposit_returns_id = wc.id
                LEFT JOIN view_report_sitevisit sv ON authority.system_id = sv.system_id AND authority.authority_id = sv.authority_id
                LEFT JOIN flw_wayleave wy ON wy.id = ANY(ARRAY[authority.wayleave_id]::integer[])
                WHERE authority.system_id = :systemid ";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    private function getAttachments($sysid)
    {
        $db = $this->dbFactory->createConnection();

        $query = "SELECT attachments.id AS attach_id, attachments.system_id, attachments.name, attachments.url, attachments.attachment_date, attachments.attachment_type, 
        attachments.size, attachments.mime_type, attachments.user_added, attachments.authority, attachments.chronology_id, ls_attach.details, ls_attach.code_name, 
        ls_attach.status_id,
        CASE
            WHEN ls_attach.status_id IN (4,6,8,14,24,16,27,28,36,35,33,34,1,9,2,31,30) THEN 'izin lalu'
            WHEN ls_attach.status_id IN (72,70,71,73,74,92,94,95,93,96) THEN 'permit'
            WHEN ls_attach.status_id IN (79,80,81) THEN 'notis'
            WHEN ls_attach.status_id IN (88,120,121,122,123,125) THEN 'cpc'
            WHEN ls_attach.status_id IN (134,136,137,138,139,140,141,142,143) THEN 'ccc'
            WHEN ls_attach.status_id IN (144,146,147,148) THEN 'wc'
            WHEN ls_attach.status_id IN (46,55) THEN 'ukur'
            WHEN ls_attach.status_id IN (102,109) THEN 'pelan'
            ELSE 'unknown'
        END AS phase, entries.submitted_at, entries.reference_no, extract(year from entries.submitted_at) AS year, attachments.old_system_id, attachments.old_wl_id, attachments.old_sv_id
        FROM flw_appl_attachments attachments
        LEFT JOIN ls_attachments ls_attach ON attachments.attachment_type = ls_attach.id
        LEFT JOIN flw_appl_entries entries ON attachments.system_id = entries.system_id
        WHERE attachments.system_id = :systemid ";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getAuthorityCronology($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT authority.system_id, lsAuthority.id AS authority_id, lsAuthority.sort_name
            FROM ctrl_authorities authority
            LEFT JOIN ls_authorities lsAuthority ON authority.authority_id = lsAuthority.id
            WHERE authority.system_id = :systemid";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getCronologyDetails($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT chronology.system_id, chronology.old_system_id, chronology.type, chronology.username, chronology.created_at, chronology.authority_id, chronology.status_id, chronology.department, status.id AS status_id, status.flow_name, status.icon, notes.details AS note_details, attach.name as attach_name, attach.url, attach.mime_type, attach.size, attach.chronology_id AS chronology_id, users.name AS user_name
        FROM ctrl_chronologies chronology
        LEFT JOIN ls_statuses status ON chronology.status_id = status.id 
        LEFT JOIN flw_appl_notes notes ON chronology.id = notes.chronology_id
        LEFT JOIN flw_appl_attachments attach ON chronology.id = attach.chronology_id
        LEFT JOIN view_users users ON chronology.username = users.username
        WHERE chronology.system_id = :systemid AND status_id !=0 
        ORDER BY chronology.created_at DESC ";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getCronologyAuthDetails($sysid, $authorityid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT chronology.system_id, chronology.type, chronology.username, chronology.created_at, chronology.authority_id, chronology.status_id, chronology.department, status.id AS status_id, status.flow_name, status.icon, notes.details AS note_details, attach.name as attach_name, attach.url, attach.mime_type, attach.size, attach.chronology_id AS chronology_id, users.name AS user_name
        FROM ctrl_chronologies chronology
        LEFT JOIN ls_statuses status ON chronology.status_id = status.id 
        LEFT JOIN flw_appl_notes notes ON chronology.id = notes.chronology_id
        LEFT JOIN flw_appl_attachments attach ON chronology.id = attach.chronology_id
        LEFT JOIN view_users users ON chronology.username = users.username
        WHERE chronology.system_id = :systemid AND status_id !=0 AND chronology.authority_id = :authorityid
        ORDER BY chronology.created_at DESC ";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->bindParam(':authorityid', $authorityid);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getWorkflowDetails($sysid, $phase)
    {
        $db = General::connectToDatabase();

        $query = "SELECT ls_attach.id, ls_attach.details, ls_attach.flow_phase, flw_attach.system_id, flw_attach.name, flw_attach.url, 
        flw_attach.attachment_date, flw_attach.attachment_type, flw_attach.user_added, flw_attach.mime_type, flw_attach.size,
            CASE 
                WHEN flw_attach.attachment_type IS NOT NULL THEN 'Selesai'
                ELSE 'Belum Selesai'
            END AS badge_status
        FROM ls_attachments ls_attach
        LEFT JOIN flw_appl_attachments flw_attach ON ls_attach.id = flw_attach.attachment_type AND flw_attach.system_id = :systemid
        WHERE ls_attach.flow_phase = :phase
        ORDER BY ls_attach.id ASC ";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid);
        $stmt->bindParam(':phase', $phase);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $data;
    }

    public static function getReferenceNo($systemId)
    {
        $conn = General::connectToDatabase();

        // Construct the SQL query to retrieve the submission code
        $sql = "SELECT reference_no FROM flw_appl_entries WHERE system_id = :systemId";

        // Prepare and execute the query
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':systemId' => $systemId
        ]);

        // Fetch the submission code
        $referenceNo = $stmt->fetchColumn();

        // Close the database connection
        $conn = null;

        return $referenceNo;
    }

    public function getStatus($dbTable, $department, $systemId)
    {
        $conn = General::connectToDatabase();

        $sql = "SELECT status_id FROM $dbTable WHERE department = :department AND system_id = :systemId LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':department', $department);
        $stmt->bindParam(':systemId', $systemId);
        $stmt->execute();
        $result = $stmt->fetchColumn();
        $conn = null;
        return $result;
    }

    public function __call($method, $args)
    {
        if ($method === 'details') {
            $sysid = $args[0];
            $getData = $this->getProjectDetails($sysid);
            return $this->Widget->get('project-details-v1', $getData);

        } else if ($method === 'applications') {
            $sysid = $args[0];
            $getData = $this->getContactDetails($sysid);
            return $this->Card->get('pd-' . $method . '-v1', $getData);

        } else if ($method === 'attachments') {
            $sysid = $args[0];
            $getData = $this->getAttachments($sysid);
            return $this->Card->get('pd-' . $method . '-v1', $getData);

        } else if ($method === 'cronology') {
            $sysid = $args[0];
            $getData = $this->getCronologyDetails($sysid);
            return $this->Card->get('pd-' . $method . '-v1', $getData);

        } else if ($method === 'workflow') {
            $getData = '';
            return $this->Card->get('pd-' . $method . '-v1', $getData);
        }

    }

}