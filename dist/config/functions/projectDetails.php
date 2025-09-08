<?php
set_include_path(realpath($_SERVER['DOCUMENT_ROOT']));
require_once 'config/DBFactory.php';
require_once 'config/components.php';

class ProjectDetails
{
    private $dbFactory;
    private $Widget;
    private $Card;
    private $detectedVersion = null;

    public function __construct()
    {
        $this->dbFactory = new DBConnectionFactory();
        $this->Widget = new Widget();
        $this->Card = new Card();
    }

    /**
     * Simple version detection - check which table has the system_id
     */
    private function detectVersion($sysid)
    {
        if ($this->detectedVersion !== null) {
            return $this->detectedVersion;
        }

        $db = General::connectToDatabase();
        
        try {
            // Check V1 table first (flw_appl_entries)
            $stmt = $db->prepare("SELECT system_id FROM flw_appl_entries WHERE system_id = :sysid LIMIT 1");
            $stmt->bindParam(':sysid', $sysid, PDO::PARAM_STR);
            $stmt->execute();
            
            if ($stmt->fetch()) {
                $this->detectedVersion = 'v1';
                return 'v1';
            }
            
            // Check original table (view_tasks)
            $stmt = $db->prepare("SELECT system_id FROM view_tasks WHERE system_id = :sysid LIMIT 1");
            $stmt->bindParam(':sysid', $sysid, PDO::PARAM_STR);
            $stmt->execute();
            
            if ($stmt->fetch()) {
                $this->detectedVersion = 'original';
                return 'original';
            }
            
        } catch (Exception $e) {
            error_log("Version detection error: " . $e->getMessage());
        }
        
        // Default to v1 if unsure
        $this->detectedVersion = 'v1';
        return 'v1';
    }

    // =====================================
    // PROJECT DETAILS METHODS
    // =====================================

    /**
     * Get project details - COMPLETE VERSION
     */
    public function getProjectDetails($sysid)
    {
        $version = $this->detectVersion($sysid);
        $db = General::connectToDatabase();
        
        if ($version === 'v1') {
            // V1 Query - COMPLETE from projectDetailsV1.php
            $query = "SELECT entries.system_id, entries.old_system_id, entries.utility_provider AS \"provider_id\", 
                        entries.reference_no, entries.application_date, entries.districts, entries.state, entries.old_system, 
                        entries.project_costs, ls_statuses.status, ls_statuses.color AS \"status_color\", 
                        entries.project_title, entries.submitted_at AS \"submitted_date\", entries.project_date,
                        (SELECT string_agg(DISTINCT sys_upi.district_name, ',') 
                         FROM sys_upi 
                         WHERE sys_upi.state_code = entries.state AND sys_upi.district_code = ANY(entries.districts)) AS districts,
                        COALESCE((SELECT SUM(road_length) FROM flw_appl_roads WHERE system_id = entries.system_id AND active = true), 0) AS application_length,
                        CASE entries.application_code 
                            WHEN 'KT' THEN 'Kerja Terancang'
                            WHEN 'KP' THEN 'Kerja Pengalihan'
                            ELSE '-'
                        END AS application_code
                    FROM public.flw_appl_entries entries
                    LEFT JOIN ctrl_statuses ctrl_status ON entries.system_id = ctrl_status.system_id
                    LEFT JOIN ls_statuses ON ls_statuses.id = ctrl_status.status_id
                    WHERE entries.system_id = :systemid";
        } else {
            // Original Query - COMPLETE from projectDetails.php
            $query = "SELECT tasks.*, 
                        (SELECT SUM(road_length) 
                            FROM flw_appl_roads 
                            WHERE flw_appl_roads.system_id = tasks.system_id 
                            AND active = true) AS sitevisit_length 
                      FROM public.view_tasks tasks 
                      WHERE system_id = :systemid AND flow_department = 'operation'
                      ORDER BY created_date ASC";
        }
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // =====================================
    // CONTACT DETAILS METHODS
    // =====================================

    /**
     * Get contact details - COMPLETE VERSION
     */
    public function getContactDetails($sysid)
    {
        $version = $this->detectVersion($sysid);
        $db = General::connectToDatabase();

        if ($version === 'v1') {
            // V1 Query with old_system_id handling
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
        } else {
            // Original system query
            $db2 = $this->dbFactory->createConnection(); // Original uses instance connection
            $query = "SELECT entries.system_id, entries.contact_id, contact_info.id, contact_info.full_name, contact_info.email, contact_info.phone_no, 
        contact_info.position, contact_info.type, contact_info.address_1, contact_info.address_2, contact_info.postcode, contact_info.city, contact_info.state, 
        contact_type.name AS name_contact_type
        FROM flw_appl_entries entries
        LEFT JOIN LATERAL (
            SELECT DISTINCT ON (contacts.id) 
                   contacts.id,
                   unnest(array_agg(DISTINCT contacts.full_name)) AS full_name
            FROM flw_appl_contacts contacts
            WHERE contacts.id::text = ANY (entries.contact_id::text[])
            GROUP BY contacts.id
        ) AS unnested_contacts ON true
        LEFT JOIN flw_appl_contacts contact_info ON contact_info.id = unnested_contacts.id 
        LEFT JOIN ls_type_contacts contact_type ON contact_info.type = contact_type.id
        WHERE entries.system_id = :systemid ";
            $db = $db2; // Use instance connection for original
        }
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Get contact details 2 - V1 ONLY
     */
    public function getContactDetails2($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT verifies.system_id, verifies.gis_assignee, verifies.pil_submitted_by, verifies.pkd_assignee, users.username, users.profile_pic, hr.first_name, 
        hr.position, hr.phone_no, hr.email, hr.first_address, hr.second_address, hr.postcode
        FROM flw_appl_verifies verifies
        LEFT JOIN sys_users users ON verifies.gis_assignee = users.username
        LEFT JOIN sys_hr_employee hr ON users.employee_id = hr.id
        WHERE system_id = :systemid";
                
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Get contact PKD details - V1 ONLY
     */
    public function getContactPKDDetails($sysid) {
        $db = General::connectToDatabase();

        $query = "SELECT report.system_id, report.site_officer, hr.first_name, hr.position, 
                    hr.phone_no, hr.email, hr.first_address, hr.second_address, hr.postcode
                FROM ctrl_site_report report
                LEFT JOIN sys_users users ON report.site_officer = users.username
                LEFT JOIN sys_hr_employee hr ON users.employee_id = hr.id
                WHERE report.system_id = :systemid";
                
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Get contact survey details - V1 ONLY
     */
    public function getContactSurveyDetails($sysid) {
        $db = General::connectToDatabase();

        $query = "SELECT report.system_id, report.created_id, hr.first_name, hr.position, 
                    hr.phone_no, hr.email, hr.first_address, hr.second_address, hr.postcode
                FROM flw_survey_reports_udm report
                LEFT JOIN sys_users users ON report.created_id = users.username
                LEFT JOIN sys_hr_employee hr ON users.employee_id = hr.id
                WHERE report.system_id = :systemid";
                
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // =====================================
    // ROAD DETAILS METHODS
    // =====================================

    /**
     * Get road details - COMPLETE VERSION
     */
    public function getRoadDetails($sysid)
    {
        $version = $this->detectVersion($sysid);
        $db = General::connectToDatabase();

        if ($version === 'v1') {
            // V1 Query - Simplified coordinate formatting
            $query = "SELECT id, road_name, system_id, road_length, 
                        CONCAT(SUBSTRING(latitude_start::text, 1, 10), ', ', SUBSTRING(longitude_start::text, 1, 12)) AS coor_start, 
                        CONCAT(SUBSTRING(latitude_end::text, 1, 10), ', ', SUBSTRING(longitude_end::text, 1, 12)) AS coor_end,
                        (SELECT string_agg(DISTINCT method.method, ',') 
                         FROM ls_work_methods method 
                         WHERE method.id::text = ANY(flw_appl_roads.method::text[])) AS methods
                    FROM flw_appl_roads 
                    WHERE system_id = :systemid AND active = true 
                    ORDER BY road_name";
        } else {
            // Original Query - with methods_shortform
            $query = "SELECT id, road_name, system_id, road_length, 
                        LEFT(latitude_start::text, 10) || ', ' || LEFT(longitude_start::text, 12) AS coor_start, 
                        LEFT(latitude_end::text, 10) || ', ' || LEFT(longitude_end::text, 12) AS coor_end,
                        ( SELECT array_to_string(array_agg(DISTINCT method.name), ','::text) AS array_to_string
                            FROM ls_work_methods method
                            WHERE method.id::text = ANY (flw_appl_roads.method::text[])) AS methods,
                        ( SELECT array_to_string(array_agg(DISTINCT method.method), ','::text) AS array_to_string
                            FROM ls_work_methods method
                            WHERE method.id::text = ANY (flw_appl_roads.method::text[])) AS methods_shortform
                        FROM flw_appl_roads WHERE system_id = :systemid AND flw_appl_roads.version = 1 
                        ORDER BY road_name ASC";
        }
                
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // =====================================
    // LTA DETAILS METHODS
    // =====================================

    /**
     * Get LTA details - COMPLETE VERSION
     */
    public function getLTADetails($sysid) {
        $db = General::connectToDatabase();

        $query = "SELECT calendar.title, calendar.start, calendar.end, calendar.description, calendar.location, 
                    lsAuthority.sort_name, lsAuthority.logo, employee.first_name
                FROM flw_calendars calendar 
                LEFT JOIN ls_authorities lsAuthority ON calendar.authority_id = lsAuthority.id
                LEFT JOIN sys_users users ON calendar.creator = users.username
                LEFT JOIN sys_hr_employee employee ON users.employee_id = employee.id
                WHERE calendar.system_id = :systemid";
                
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // =====================================
    // AUTHORITY DETAILS METHODS  
    // =====================================

    /**
     * Get authority details - VERSION SPECIFIC
     */
    public function getAuthorityDetails($sysid)
    {
        $version = $this->detectVersion($sysid);
        $db = General::connectToDatabase();

        if ($version === 'v1') {
            // V1 Query - Enhanced with more fields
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
                WHERE authority.system_id = :systemid";
        } else {
            // Original Query - with ARRAY handling
            $query = "SELECT ctrl_status.system_id, ctrl_status.authority, ctrl_status.department, entries.created_at AS application_date, entries.submitted_at, 
        sv.id AS authority_id, sv.authority_name, sv.authority_logo, sv.calendar_sv_date, sv.actual_sv_date, ctrl_authorities.wayleave_id, 
        wy.dt_auth_ltr_created AS wy_dt_auth_ltr_created, wy.dt_auth_ltr_send AS wy_dt_auth_ltr_send, wy.dt_appv_ltr AS wy_dt_appv_ltr, 
        wy.dt_appv_ltr_received AS wy_dt_appv_ltr_received, wy.dt_fb_ltr_created AS wy_dt_fb_ltr_created, wy.dt_fb_ltr_send AS wy_dt_fb_ltr_send, 
        permit.dt_wpal_submitted AS permit_dt_wpal_submitted, permit.dt_wpal_checked AS permit_dt_wpal_checked, permit.dt_appl_ltr_created AS permit_dt_appl_ltr_created, 
        permit.dt_appl_ltr_recieved AS permit_dt_appl_ltr_recieved, permit.dt_auth_ltr_created AS permit_dt_auth_ltr_created, permit.dt_auth_ltr_send AS permit_dt_auth_ltr_send, 
        permit.dt_appv_ltr_created AS permit_dt_appv_ltr_created, permit.dt_appv_received AS permit_dt_appv_received, permit.dt_wp_recog_created AS permit_dt_wp_recog_created, 
        permit.no_wp_recog AS permit_no_wp_recog, permit.dt_wp_recog_notify AS permit_dt_wp_recog_notify, permit.dt_wp_recog_submit AS permit_dt_wp_recog_submit, 
        permit.wp_recog_received_by AS permit_wp_recog_received_by, permit.dt_wday_strt, permit.dt_wday_end, permit.dt_wend_strt, permit.dt_wend_end,
        notice.dt_ws_ltr_created AS notice_dt_ws_ltr_created, notice.dt_ws_ltr_received AS notice_dt_ws_ltr_received, 
        notice.dt_ws AS notice_dt_ws, notice.dt_wf AS notice_dt_wf, notice.dt_wf_ltr_created AS notice_dt_wf_ltr_created, notice.dt_wf_ltr_received AS notice_dt_wf_ltr_received, 
        notice.dt_ws_auth_ltr_send AS notice_dt_ws_auth_ltr_send, cpc.dt_appl_ltr_created AS cpc_dt_appl_ltr_created, cpc.dt_appl_ltr_received AS cpc_dt_appl_ltr_received, 
        cpc.dt_auth_ltr_created AS cpc_dt_auth_ltr_created, cpc.dt_auth_ltr_send AS cpc_dt_auth_ltr_send, cpc.dt_dlp_start, cpc.dt_dlp_end, 
		cpc.dt_appv_ltr_created AS cpc_dt_appv_ltr_created, cpc.dt_appv_ltr_received AS cpc_dt_appv_ltr_received, cpc.dt_wf_recog_created AS cpc_dt_wf_recog_created, 
        cpc.no_wf_recog, cpc.dt_wf_recog_notify, ccc.dt_cmgd_appl_ltr_created, ccc.dt_cmgd_appl_ltr_received, ccc.dt_cmgd_auth_ltr_created, ccc.dt_cmgd_auth_send, 
        ccc.dt_cmgd_appv_ltr_created, ccc.dt_cmgd_appv_ltr_received, ccc.dt_ccc_auth_ltr_created, ccc.dt_ccc_auth_send, ccc.dt_ccc_appv_ltr_created, ccc.dt_ccc_appv_received, 
        ccc.no_ccc_recog, ccc.dt_ccc_recog_notify, ccc.dt_ccc_recog_created, wc.dt_auth_ltr_created AS wc_dt_auth_ltr_created, wc.dt_auth_ltr_send AS wc_dt_auth_ltr_send, 
        wc.dt_appv_ltr_created AS wc_dt_appv_ltr_created, wc.dt_appv_ltr_received AS wc_dt_appv_ltr_received, wc.no_voucher AS wc_no_voucher, wc.amount AS wc_amount
            FROM public.ctrl_statuses ctrl_status
            LEFT JOIN flw_appl_entries entries ON ctrl_status.system_id = entries.system_id
            LEFT JOIN view_report_sitevisit sv ON ctrl_status.system_id = sv.system_id AND ctrl_status.authority = sv.authority_id
            LEFT JOIN ctrl_authorities ctrl_authorities ON ctrl_status.system_id = ctrl_authorities.system_id AND ctrl_status.authority = ctrl_authorities.authority_id
            LEFT JOIN flw_wayleave wy ON wy.id = ANY(ARRAY[ctrl_authorities.wayleave_id]::integer[])
            LEFT JOIN flw_work_permit permit ON permit.id = ANY(ARRAY[ctrl_authorities.work_permit_id]::integer[])
            LEFT JOIN flw_work_notice notice ON ctrl_authorities.work_notice_id = notice.id
            LEFT JOIN flw_work_finish cpc ON ctrl_authorities.work_finish_id = cpc.id
            LEFT JOIN flw_work_defects ccc ON ctrl_authorities.work_defects_id = ccc.id
			LEFT JOIN flw_deposit_returns wc ON ctrl_authorities.deposit_returns_id = wc.id
        WHERE ctrl_status.system_id = :systemid AND ctrl_status.authority != 0 ";
        }

        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // =====================================
    // ATTACHMENT METHODS
    // =====================================

    /**
     * Get attachments - COMPLETE VERSION
     */
    public function getAttachments($sysid)
    {
        $version = $this->detectVersion($sysid);
        
        if ($version === 'v1') {
            $db = General::connectToDatabase(); // V1 uses static connection
        } else {
            $db = $this->dbFactory->createConnection(); // Original uses instance
        }

        if ($version === 'v1') {
            // V1 Query with old_system_id handling
            $query = "SELECT attachments.id AS attach_id, attachments.system_id, attachments.name, attachments.url, 
                        attachments.attachment_date, attachments.attachment_type, attachments.size, attachments.mime_type, 
                        attachments.user_added, attachments.authority, attachments.chronology_id, ls_attach.details, 
                        ls_attach.code_name, ls_attach.status_id, attachments.version,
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
                        END AS phase, 
                        entries.submitted_at, entries.reference_no, 
                        EXTRACT(year FROM entries.submitted_at) AS year, 
                        attachments.old_system_id, attachments.old_wl_id, attachments.old_sv_id
                    FROM flw_appl_attachments attachments
                    LEFT JOIN ls_attachments ls_attach ON attachments.attachment_type = ls_attach.id
                    LEFT JOIN flw_appl_entries entries ON attachments.system_id = entries.system_id
                    WHERE attachments.system_id = :systemid
                    ORDER BY attachments.attachment_date DESC";
        } else {
            // Original system query (similar but without some V1 fields)
            $query = "SELECT attachments.id AS attach_id, attachments.system_id, attachments.name, attachments.url, 
                        attachments.attachment_date, attachments.attachment_type, attachments.size, attachments.mime_type, 
                        attachments.user_added, attachments.authority, attachments.chronology_id, ls_attach.details, 
                        ls_attach.code_name, ls_attach.status_id, attachments.version,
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
                        END AS phase
                    FROM flw_appl_attachments attachments
                    LEFT JOIN ls_attachments ls_attach ON attachments.attachment_type = ls_attach.id
                    WHERE attachments.system_id = :systemid
                    ORDER BY attachments.attachment_date DESC";
        }
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // =====================================
    // CHRONOLOGY METHODS
    // =====================================

    /**
     * Get chronology details - COMPLETE VERSION
     */
    public function getChronologyDetails($sysid)
    {
        $version = $this->detectVersion($sysid);
        $db = General::connectToDatabase();

        if ($version === 'v1') {
            // V1 query with enhanced fields
            $query = "SELECT chronology.system_id, chronology.old_system_id, chronology.type, chronology.username, 
                        chronology.created_at, chronology.authority_id, chronology.status_id, chronology.department, 
                        status.id AS status_id, status.flow_name, status.icon, notes.details AS note_details, 
                        attach.name as attach_name, attach.url, attach.mime_type, attach.size, 
                        attach.chronology_id AS chronology_id, users.name AS user_name
                    FROM ctrl_chronologies chronology
                    LEFT JOIN ls_statuses status ON chronology.status_id = status.id 
                    LEFT JOIN flw_appl_notes notes ON chronology.id = notes.chronology_id
                    LEFT JOIN flw_appl_attachments attach ON chronology.id = attach.chronology_id
                    LEFT JOIN view_users users ON chronology.username = users.username
                    WHERE chronology.system_id = :systemid AND status_id != 0 
                    ORDER BY chronology.created_at DESC";
        } else {
            // Original query with basic fields
            $query = "SELECT chronology.system_id, chronology.type, chronology.username, chronology.created_at, 
                        chronology.authority_id, chronology.status_id, chronology.department, status.id AS status_id, 
                        status.flow_name, status.icon, notes.details AS note_details, attach.name as attach_name, 
                        attach.url, attach.mime_type, attach.size, attach.chronology_id AS chronology_id, 
                        users.first_name AS user_name
                    FROM ctrl_chronologies chronology
                    LEFT JOIN ls_statuses status ON chronology.status_id = status.id 
                    LEFT JOIN flw_appl_notes notes ON chronology.id = notes.chronology_id
                    LEFT JOIN flw_appl_attachments attach ON chronology.id = attach.chronology_id
                    LEFT JOIN sys_users sysusers ON sysusers.username = chronology.username
                    LEFT JOIN sys_hr_employee users ON users.id = sysusers.employee_id
                    WHERE chronology.system_id = :systemid AND status_id != 0
                    ORDER BY chronology.created_at DESC";
        }
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Get chronology auth details - V1 ONLY
     */
    public function getChronologyAuthDetails($sysid, $authorityid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT chronology.system_id, chronology.type, chronology.username, chronology.created_at, 
                    chronology.authority_id, chronology.status_id, chronology.department, status.id AS status_id, 
                    status.flow_name, status.icon, notes.details AS note_details, attach.name as attach_name, 
                    attach.url, attach.mime_type, attach.size, attach.chronology_id AS chronology_id, 
                    users.name AS user_name
                FROM ctrl_chronologies chronology
                LEFT JOIN ls_statuses status ON chronology.status_id = status.id 
                LEFT JOIN flw_appl_notes notes ON chronology.id = notes.chronology_id
                LEFT JOIN flw_appl_attachments attach ON chronology.id = attach.chronology_id
                LEFT JOIN view_users users ON chronology.username = users.username
                WHERE chronology.system_id = :systemid AND status_id != 0 AND chronology.authority_id = :authorityid
                ORDER BY chronology.created_at DESC";
                
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->bindParam(':authorityid', $authorityid, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Get authority chronology - V1 ONLY  
     */
    public function getAuthorityChronology($sysid)
    {
        $db = General::connectToDatabase();

        $query = "SELECT authority.system_id, lsAuthority.id AS authority_id, lsAuthority.sort_name
                FROM ctrl_authorities authority
                LEFT JOIN ls_authorities lsAuthority ON authority.authority_id = lsAuthority.id
                WHERE authority.system_id = :systemid";
                
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // =====================================
    // WORKFLOW METHODS
    // =====================================

    /**
     * Get workflow details - V1 ONLY
     */
    public function getWorkflowDetails($sysid, $phase)
    {
        $db = General::connectToDatabase();

        $query = "SELECT ls_attach.id, ls_attach.details, ls_attach.flow_phase, flw_attach.system_id, 
                    flw_attach.name, flw_attach.url, flw_attach.attachment_date, flw_attach.attachment_type, 
                    flw_attach.user_added, flw_attach.mime_type, flw_attach.size,
                    CASE 
                        WHEN flw_attach.attachment_type IS NOT NULL THEN 'Selesai'
                        ELSE 'Belum Selesai'
                    END AS badge_status
                FROM ls_attachments ls_attach
                LEFT JOIN flw_appl_attachments flw_attach ON ls_attach.id = flw_attach.attachment_type 
                    AND flw_attach.system_id = :systemid
                WHERE ls_attach.flow_phase = :phase
                ORDER BY ls_attach.id";
                
        $stmt = $db->prepare($query);
        $stmt->bindParam(':systemid', $sysid, PDO::PARAM_STR);
        $stmt->bindParam(':phase', $phase, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // =====================================
    // UTILITY METHODS
    // =====================================

    /**
     * Get reference number - BOTH VERSIONS
     */
    public function getReferenceNo($systemId)
    {
        $conn = General::connectToDatabase();
        $sql = "SELECT reference_no FROM flw_appl_entries WHERE system_id = :systemId";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':systemId', $systemId, PDO::PARAM_STR);
        $stmt->execute();
        $referenceNo = $stmt->fetchColumn();
        $conn = null;
        return $referenceNo;
    }

    /**
     * Get status with security validation - ENHANCED VERSION
     */
    public function getStatus($dbTable, $department, $systemId)
    {
        // Always use V1 security approach
        $allowedTables = ['ctrl_statuses', 'flw_statuses', 'sys_statuses'];
        if (!in_array($dbTable, $allowedTables)) {
            return false;
        }

        $conn = General::connectToDatabase();
        $sql = "SELECT status_id FROM {$dbTable} WHERE department = :department AND system_id = :systemId LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':department', $department, PDO::PARAM_STR);
        $stmt->bindParam(':systemId', $systemId, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetchColumn();
        $conn = null;
        return $result;
    }

    /**
     * Get status name - ORIGINAL ONLY
     */
    public function getStatusName($statusId) {
        $conn = General::connectToDatabase();

        $sql = "SELECT flow_name FROM ls_statuses WHERE id = :statusId";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':statusId', $statusId, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetchColumn();
        $conn = null;
        return $result;
    }

    // =====================================
    // MAGIC METHOD - AUTO DETECTION
    // =====================================

    /**
     * Magic method - automatically detects version and uses appropriate widget names
     */
    public function __call($method, $args)
    {
        $sysid = $args[0] ?? null;
        $cardPrefix = 'detail-' . $method;

        switch ($method) {
            case 'details':
                $data = $this->getProjectDetails($sysid);
                return $this->Widget->get('detail-projects', $data);

            case 'attachments':
                $data = $this->getAttachments($sysid);
                return $this->Card->get($cardPrefix, $data);

            case 'chronology':
                $data = $this->getChronologyDetails($sysid);
                return $this->Card->get($cardPrefix, $data);

            case 'workflow':
                return $this->Card->get($cardPrefix, '');

            case 'applications':
                $data = $this->getContactDetails($sysid);
                return $this->Card->get($cardPrefix, $data);

            case 'maps':
                $data = $this->getProjectDetails($sysid);
                return $this->Card->get($cardPrefix, $data);

            default:
                throw new BadMethodCallException("Method {$method} not found");
        }
    }

    // =====================================
    // DEBUG METHODS
    // =====================================

    /**
     * Debug method to see what version was detected
     */
    public function getDetectedVersion($sysid)
    {
        return $this->detectVersion($sysid);
    }

    /**
     * List all available methods
     */
    public function getAvailableMethods()
    {
        return [
            'main_methods' => ['details', 'attachments', 'chronology', 'workflow', 'applications', 'maps'],
            'project_details' => ['getProjectDetails'],
            'contact_methods' => ['getContactDetails', 'getContactDetails2', 'getContactPKDDetails', 'getContactSurveyDetails'],
            'road_methods' => ['getRoadDetails'],
            'authority_methods' => ['getAuthorityDetails', 'getLTADetails'],
            'chronology_methods' => ['getChronologyDetails', 'getChronologyAuthDetails', 'getAuthorityChronology'],
            'workflow_methods' => ['getWorkflowDetails'],
            'utility_methods' => ['getReferenceNo', 'getStatus', 'getStatusName'],
            'debug_methods' => ['getDetectedVersion', 'getAvailableMethods']
        ];
    }
}