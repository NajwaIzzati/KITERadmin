<?php
// STUB: Assign to malik
// set the base apps path
set_include_path(realpath($_SERVER['DOCUMENT_ROOT']));
require_once "config/system.php";

class ProjectDetails
{
    public static function projectDetailsNew($sid)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare('SELECT * FROM view_operation_tasks LEFT JOIN sys_users ON sys_users.username = view_operation_tasks."gis_assignee" LEFT JOIN sys_hr_employee ON sys_hr_employee.id = sys_users.employee_id WHERE system_id = :sid');
        $stmt->bindParam(':sid', $sid);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function getOfficer($id)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare('SELECT * FROM flw_appl_contacts WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function getAuthorities($sid)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare('SELECT *,flw_appl_reports.approval_date,flw_wayleave.dt_auth_ltr_created, flw_wayleave.dt_auth_ltr_send, flw_wayleave.dt_appv_ltr, flw_wayleave.dt_appv_ltr_received, flw_wayleave.dt_fb_ltr_created, flw_wayleave.dt_fb_ltr_send, flw_work_permit.dt_wpal_submitted, flw_work_permit.dt_wpal_checked, flw_work_permit.dt_auth_ltr_created, flw_work_permit.dt_auth_ltr_send, flw_work_permit.dt_appv_ltr_created, flw_work_permit.dt_appv_received, flw_work_permit.no_wp_recog, flw_work_permit.dt_wp_recog_notify, flw_work_permit.dt_wp_recog_submit, flw_work_permit.wp_recog_received_by, flw_work_notice.dt_ws_ltr_created, flw_work_notice.dt_ws_ltr_received, flw_work_notice.dt_wf_ltr_created, flw_work_notice.dt_wf_ltr_received, flw_work_notice.dt_ws, flw_work_notice.dt_wf, flw_work_finish.dt_auth_ltr_created, flw_work_finish.dt_auth_ltr_send
                FROM ctrl_authorities 
                LEFT JOIN ls_authorities ON ls_authorities.id = ctrl_authorities.authority_id 
                LEFT JOIN flw_appl_reports ON ctrl_authorities.flw_appl_report_id = flw_appl_reports.id
                LEFT JOIN flw_wayleave ON flw_wayleave.id = ANY(ctrl_authorities.wayleave_id)
                LEFT JOIN flw_work_permit ON flw_work_permit.id = ANY(ctrl_authorities.work_permit_id)
                LEFT JOIN flw_work_notice ON ctrl_authorities.work_notice_id = flw_work_notice.id
                LEFT JOIN flw_work_finish ON ctrl_authorities.work_finish_id = flw_work_finish.id
                WHERE ctrl_authorities.system_id = :sid');
        $stmt->bindParam(':sid', $sid);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function getAttachments($sid, $phase)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare('SELECT flw_appl_attachments.id, flw_appl_attachments.url, flw_appl_attachments.attachment_date, flw_appl_attachments.attachment_type, ls_attachments.details, ls_attachments.phase
                FROM flw_appl_attachments 
                LEFT JOIN ls_attachments ON flw_appl_attachments.attachment_type = ls_attachments.id 
                WHERE system_id = :sid AND phase = :phase ORDER BY attachment_type ASC');
        $stmt->bindParam(':sid', $sid);
        $stmt->bindParam(':phase', $phase);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function getCronologies($sid, $authorityid = null)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        if (is_null($authorityid)) {
            $stmt = $conn->prepare('SELECT flw_appl_chronologies.notes, flw_appl_chronologies.created_at, flw_appl_chronologies.user, flw_appl_chronologies.attachment_id, flw_appl_chronologies.notes, ls_appl_status.ms_status, sys_users.profile_pic, sys_hr_employee.first_name, sys_hr_employee.last_name
                FROM flw_appl_chronologies 
                LEFT JOIN ls_appl_status ON flw_appl_chronologies.status_id = ls_appl_status.id 
                LEFT JOIN sys_users ON flw_appl_chronologies.user = sys_users.username 
                LEFT JOIN sys_hr_employee ON sys_users.employee_id = sys_hr_employee.id 
                -- LEFT JOIN flw_appl_attachments ON flw_appl_attachments.id = ANY(flw_appl_chronologies.attachment_id) 
                -- LEFT JOIN ls_attachments ON flw_appl_attachments.attachment_type = ls_attachments.id
                WHERE flw_appl_chronologies.system_id = :sid 
                ORDER BY flw_appl_chronologies.id DESC ');

            $stmt->bindParam(':sid', $sid);

        } else {
            $stmt = $conn->prepare('SELECT flw_appl_chronologies.notes, flw_appl_chronologies.created_at, flw_appl_chronologies.user, flw_appl_chronologies.attachment_id, flw_appl_chronologies.notes, ls_appl_status.ms_status, sys_users.profile_pic, sys_hr_employee.first_name, sys_hr_employee.last_name
                FROM flw_appl_chronologies 
                LEFT JOIN ls_appl_status ON flw_appl_chronologies.status_id = ls_appl_status.id 
                LEFT JOIN sys_users ON flw_appl_chronologies.user = sys_users.username 
                LEFT JOIN sys_hr_employee ON sys_users.employee_id = sys_hr_employee.id 
                -- WHERE flw_appl_chronologies.system_id = :sid AND flw_appl_chronologies.authority_id = :authorityid
                WHERE flw_appl_chronologies.system_id = :sid AND :authorityid = ANY(flw_appl_chronologies.authority_id)
                -- WHERE flw_appl_chronologies.system_id = :sid 
                ORDER BY flw_appl_chronologies.id DESC ');

            $stmt->bindParam(':sid', $sid);
            $stmt->bindParam(':authorityid', $authorityid);
            // $stmt->bindParam(':authorityid', $authorityid, PDO::PARAM_INT); // Assuming $authorityid is an integer
        }
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function getDocCronologies($id)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare('SELECT flw_appl_attachments.id, flw_appl_attachments.url, flw_appl_attachments.attachment_date, flw_appl_attachments.attachment_type, ls_attachments.details
                FROM flw_appl_attachments 
                LEFT JOIN ls_attachments ON flw_appl_attachments.attachment_type = ls_attachments.id 
                WHERE flw_appl_attachments.id = :id ORDER BY attachment_type ASC');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function getWorkFlow($sid, $phase)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare("SELECT ls_attachments.*,
                                CASE 
                                    WHEN flw_appl_attachments.attachment_type IS NOT NULL THEN 'Selesai'
                                    ELSE 'Belum Selesai'
                                END AS badge_status
                            FROM ls_attachments
                                LEFT JOIN flw_appl_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
                                    AND flw_appl_attachments.system_id = :sid
                                LEFT JOIN ls_appl_status ON ls_attachments.status_id = ls_appl_status.id 
                            WHERE phase = :phase ORDER BY sequence ASC ");

        $stmt->bindParam(':sid', $sid);
        $stmt->bindParam(':phase', $phase);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function countWorkFlow($sid, $phase)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare("SELECT 
                                COUNT(CASE WHEN badge_status = 'Belum Selesai' THEN 1 END) AS pending,
                                COUNT(CASE WHEN badge_status = 'Selesai' THEN 1 END) AS done
                            FROM 
                                (
                                    SELECT 
                                        CASE 
                                            WHEN flw_appl_attachments.attachment_type IS NOT NULL THEN 'Selesai'
                                            ELSE 'Belum Selesai'
                                        END AS badge_status
                                    FROM public.ls_attachments
                                    LEFT JOIN public.flw_appl_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
                                        AND flw_appl_attachments.system_id = :sid 
                                    WHERE phase = :phase
                                ) AS subquery; ");

        $stmt->bindParam(':sid', $sid);
        $stmt->bindParam(':phase', $phase);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function getAuthorityData($sid)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare('SELECT authority_id, authority, system_id FROM project_detail_view WHERE system_id = :sid');
        $stmt->bindParam(':sid', $sid);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }


    // jgn buang lagi sbb ad yg guna
    public static function chronologyDetails($id, $selection)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        try {
            // Execute a SELECT query on the database
            if ($selection == 1) {
                //for query all record log
                $query = "SELECT
                    sys_record_changelog.id AS \"RecordId\",
                    sys_record_changelog.new_status AS \"NewStatus\",
                    sys_record_changelog.new_timestamp AS \"NewTimestamp\",
                    sys_record_changelog.details AS \"Details\",
                    sys_users.profile_pic AS \"ProfilePic\",
                    sys_record_changelog.username AS \"Username\",
                    sys_hr_employee.first_name as \"FirstName\",
                    ls_appl_status.icon as \"StatusIcon\",
                    ls_appl_status.ms_status as \"StatusName\",
                    ls_authorities.id as \"AuthorityID\",
                    flw_appl_notes.notes as \"Notes\"
                    FROM sys_record_changelog
                    LEFT JOIN sys_users ON sys_users.username = sys_record_changelog.username
                    LEFT JOIN sys_hr_employee ON sys_hr_employee.id = sys_users.employee_id
                    LEFT JOIN ls_appl_status ON ls_appl_status.id = sys_record_changelog.new_status
                    LEFT JOIN ls_authorities ON ls_authorities.id = sys_record_changelog.authority
                    LEFT JOIN flw_appl_notes ON flw_appl_notes.id = sys_record_changelog.notes_id
                    WHERE sys_record_changelog.system_id = '$id'
                    ORDER BY sys_record_changelog.new_timestamp DESC";

            } else if ($selection == 2) {
                //for query record log based on authority only
                $query = "SELECT
                    sys_record_changelog.id AS \"RecordId\",
                    sys_record_changelog.new_status AS \"NewStatus\",
                    sys_record_changelog.new_timestamp AS \"NewTimestamp\",
                    sys_record_changelog.details AS \"Details\",
                    sys_users.profile_pic AS \"ProfilePic\",
                    sys_hr_employee.first_name as \"FirstName\",
                    ls_appl_status.icon as \"StatusIcon\",
                    ls_appl_status.ms_status as \"StatusName\",
                    ls_authorities.id as \"AuthorityID\",
                    ls_authorities.name as \"Authority\"
                    FROM sys_record_changelog
                    LEFT JOIN sys_users ON sys_users.username = sys_record_changelog.username
                    LEFT JOIN sys_hr_employee ON sys_hr_employee.id = sys_users.employee_id
                    LEFT JOIN ls_appl_status ON ls_appl_status.id = sys_record_changelog.new_status
                    LEFT JOIN ls_authorities ON ls_authorities.id = sys_record_changelog.authority
                    WHERE sys_record_changelog.authority is not null
                    AND sys_record_changelog.system_id = '$id'
                    ORDER BY ls_authorities.name DESC";

            } else if ($selection == 3) {
                //for query all record log
                $query = "SELECT
                    sys_record_changelog.id AS \"RecordId\",
                    sys_record_changelog.new_status AS \"NewStatus\",
                    sys_record_changelog.new_timestamp AS \"NewTimestamp\",
                    sys_record_changelog.details AS \"Details\",
                    sys_users.profile_pic AS \"ProfilePic\",
                    sys_record_changelog.username AS \"Username\",
                    sys_hr_employee.first_name as \"FirstName\",
                    ls_appl_status.icon as \"StatusIcon\",
                    ls_appl_status.ms_status as \"StatusName\",
                    ls_authorities.id as \"AuthorityID\",
                    flw_appl_notes.notes as \"Notes\"
                    FROM sys_record_changelog
                    LEFT JOIN sys_users ON sys_users.username = sys_record_changelog.username
                    LEFT JOIN sys_hr_employee ON sys_hr_employee.id = sys_users.employee_id
                    LEFT JOIN ls_appl_status ON ls_appl_status.id = sys_record_changelog.new_status
                    LEFT JOIN ls_authorities ON ls_authorities.id = sys_record_changelog.authority
                    LEFT JOIN flw_appl_notes ON flw_appl_notes.id = sys_record_changelog.notes_id
                    WHERE sys_record_changelog.system_id = '$id' AND sys_record_changelog.new_status IN (0, 1, 2, 3, 7, 8, 9)
                    ORDER BY sys_record_changelog.new_timestamp DESC";

            }

            $stmt = $conn->prepare($query);
            $stmt->execute();

            // Fetch the result
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // create an array to hold the query result
            $data = array();

            // fetch the rows from the query result as an associative array
            while ($row = $result) {
                $data[] = $row;
            }

            // convert the result to a Array
            $detail = $data;

            // Close the database connection
            $conn = null;

            return $detail;
        } catch (PDOException $e) {
            // Close the PDO connection
            $conn = null;

            die("Database error: " . $e->getMessage());

        }
    }

    public static function aliranKerja($id, $type)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        //for query all record log
        if ($type == 1) {
            $query = "SELECT
            sys_record_changelog.id AS \"RecordId\",
            sys_record_changelog.new_status AS \"NewStatus\",
            sys_record_changelog.new_timestamp AS \"NewTimestamp\",
            sys_record_changelog.details AS \"Details\",
            sys_users.profile_pic AS \"ProfilePic\",
            sys_hr_employee.first_name as \"FirstName\",
            ls_appl_status.icon as \"StatusIcon\",
            ls_appl_status.ms_status as \"StatusName\",
            ls_authorities.id as \"AuthorityID\"
            FROM sys_record_changelog
            LEFT JOIN sys_users ON sys_users.username = sys_record_changelog.username
            LEFT JOIN sys_hr_employee ON sys_hr_employee.id = sys_users.employee_id
            LEFT JOIN ls_appl_status ON ls_appl_status.id = sys_record_changelog.new_status
            LEFT JOIN ls_authorities ON ls_authorities.id = sys_record_changelog.authority
            WHERE sys_record_changelog.system_id = '$id'
            ORDER BY sys_record_changelog.new_timestamp ASC";
        }

        // Prepare the statement
        $stmt = $conn->prepare($query);

        // Execute the query
        $stmt->execute();

        // Fetch the rows as an associative array
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Close the database connection
        $conn = null;

        return $data;
    }

    public static function getDocuments($id)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        $stmt = $conn->prepare('SELECT * FROM flw_appl_attachments WHERE system_id = :id AND attachment_type IN (1,2,3,4)');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $conn = null;
        return $result;
    }

    public static function aliranKerjaData($id, $status, $type = null)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        // for lawatan tapak
        if ($type == 1) {
            //for query all record log
            $query = "SELECT
            sys_record_changelog.id AS \"RecordId\",
            sys_record_changelog.new_status AS \"NewStatus\",
            sys_record_changelog.old_status AS \"OldStatus\",
            sys_record_changelog.new_timestamp AS \"NewTimestamp\",
            sys_record_changelog.details AS \"Details\",
            sys_users.profile_pic AS \"ProfilePic\",
            sys_hr_employee.first_name as \"FirstName\",
            sys_users.role_id as \"Role\",
            ls_appl_status.icon as \"StatusIcon\",
            ls_appl_status.color as \"StatusColor\",
            ls_appl_status.ms_status as \"StatusName\",
            ls_authorities.id as \"AuthorityID\",
            ls_authorities.name as \"AuthorityName\",
            flw_appl_notes.notes as \"Notes\",
            sys_record_changelog.username AS \"Username\"
            FROM sys_record_changelog
            LEFT JOIN sys_users ON sys_users.username = sys_record_changelog.username
            LEFT JOIN sys_hr_employee ON sys_hr_employee.id = sys_users.employee_id
            LEFT JOIN ls_appl_status ON ls_appl_status.id = sys_record_changelog.old_status
            LEFT JOIN ls_authorities ON ls_authorities.id = sys_record_changelog.authority
            LEFT JOIN flw_appl_notes ON flw_appl_notes.id = sys_record_changelog.notes_id
            WHERE sys_record_changelog.system_id = '$id' AND sys_record_changelog.new_status IN ($status)
            ORDER BY sys_record_changelog.new_timestamp ASC";
        } else {
            //for query all record log
            $query = "SELECT
            sys_record_changelog.id AS \"RecordId\",
            sys_record_changelog.new_status AS \"NewStatus\",
            sys_record_changelog.old_status AS \"OldStatus\",
            sys_record_changelog.new_timestamp AS \"NewTimestamp\",
            sys_record_changelog.details AS \"Details\",
            sys_users.profile_pic AS \"ProfilePic\",
            sys_hr_employee.first_name as \"FirstName\",
            sys_users.role_id as \"Role\",
            ls_appl_status.icon as \"StatusIcon\",
            ls_appl_status.color as \"StatusColor\",
            ls_appl_status.ms_status as \"StatusName\",
            ls_authorities.id as \"AuthorityID\",
            ls_authorities.name as \"AuthorityName\",
            flw_appl_notes.notes as \"Notes\",
            sys_record_changelog.username AS \"Username\"
            FROM sys_record_changelog
            LEFT JOIN sys_users ON sys_users.username = sys_record_changelog.username
            LEFT JOIN sys_hr_employee ON sys_hr_employee.id = sys_users.employee_id
            LEFT JOIN ls_appl_status ON ls_appl_status.id = sys_record_changelog.old_status
            LEFT JOIN ls_authorities ON ls_authorities.id = sys_record_changelog.authority
            LEFT JOIN flw_appl_notes ON flw_appl_notes.id = sys_record_changelog.notes_id
            WHERE sys_record_changelog.system_id = '$id' AND sys_record_changelog.new_status IN ($status)
            ORDER BY sys_record_changelog.new_timestamp ASC";
        }

        // Prepare the statement
        $stmt = $conn->prepare($query);

        // Execute the query
        $stmt->execute();

        // Fetch the rows as an associative array
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Close the database connection
        $conn = null;

        return $data;
    }

    public static function dataLLT($id, $authorityId)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        //for query all record log
        $query = "SELECT
            flw_appl_reports.id AS \"ReportId\",
            flw_appl_reports.report_url AS \"ReportURL\"
            FROM flw_appl_reports
            WHERE flw_appl_reports.system_id = '$id' AND flw_appl_reports.authority_id = '$authorityId'";

        // Prepare the statement
        $stmt = $conn->prepare($query);

        // Execute the query
        $stmt->execute();

        // Fetch the rows as an associative array
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Close the database connection
        $conn = null;

        return $data;
    }

    // function to retrieve ctrl_authorities is
    public static function getFlwAuthorityId($systemId, $authorityId)
    {
        $conn = General::connectToDatabase();

        $query = "SELECT id FROM ctrl_authorities WHERE system_id = :systemId AND authority_id = :authorityId";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':systemId', $systemId);
        $stmt->bindParam(':authorityId', $authorityId);
        $stmt->execute();
        $data = $stmt->fetchColumn();

        if ($data === false) {
            $data = null; // No result was found, so set $data to null
        }

        $conn = null;
        return $data;
    }

    public static function projectDetails($id, $selection, $type)
    {
        // Establish a database connection
        $conn = General::connectToDatabase();

        // Execute a SELECT query on the database
        if ($selection == 1) {
            //for query project details
            $query = "SELECT * FROM public.view_data_entry WHERE system_id = '$id'";
        } else if ($selection == 2) {
            if ($type == 1) {
                //for query attachment for izin lalu
                $attachment_type = '(1,2,3,4,5,6,7,8,9,10,11,12,13,14,17,18,19,20,21,22,23,24)';
                $query = "SELECT
                flw_appl_attachments.id AS \"AttachmentID\",
                flw_appl_attachments.url AS \"AttachmentUrl\",
                flw_appl_attachments.created_date AS \"AttacmenthDate\",
                flw_appl_attachments.attachment_type AS \"AttachmentType\",
                flw_appl_attachments.project_status AS \"AttachmentStatus\",
                ls_attachments.details as \"AttachmentDetails\",
                ls_attachments.code_name as \"AttachmentCode\"
                FROM flw_appl_attachments
                LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
                WHERE flw_appl_attachments.system_id = '$id' AND
                    flw_appl_attachments.attachment_type IN $attachment_type
                ORDER BY ls_attachments.id ASC";
            } else if ($type == 2) {
                //for query attachment for permit
                $attachment_type = '(0)';
                $query = "SELECT
               flw_appl_attachments.id AS \"AttachmentID\",
               flw_appl_attachments.url AS \"AttachmentUrl\",
               flw_appl_attachments.created_date AS \"AttacmenthDate\",
               flw_appl_attachments.attachment_type AS \"AttachmentType\",
               ls_attachments.details as \"AttachmentDetails\",
               ls_attachments.code_name as \"AttachmentCode\"
               FROM flw_appl_attachments
               LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
               WHERE flw_appl_attachments.system_id = '$id' AND
                   flw_appl_attachments.attachment_type IN $attachment_type
               ORDER BY ls_attachments.id ASC";
            } else if ($type == 3) {
                //for query attachment for cpc
                $attachment_type = '(0)';
                $query = "SELECT
                flw_appl_attachments.id AS \"AttachmentID\",
                flw_appl_attachments.url AS \"AttachmentUrl\",
                flw_appl_attachments.created_date AS \"AttacmenthDate\",
                flw_appl_attachments.attachment_type AS \"AttachmentType\",
                ls_attachments.details as \"AttachmentDetails\",
                ls_attachments.code_name as \"AttachmentCode\"
                FROM flw_appl_attachments
                LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
                WHERE flw_appl_attachments.system_id = '$id' AND
                    flw_appl_attachments.attachment_type IN $attachment_type
                ORDER BY ls_attachments.id ASC";
            } else if ($type == 4) {
                //for query attachment for ccc
                $attachment_type = '(0)';
                $query = "SELECT
               flw_appl_attachments.id AS \"AttachmentID\",
               flw_appl_attachments.url AS \"AttachmentUrl\",
               flw_appl_attachments.created_date AS \"AttacmenthDate\",
               flw_appl_attachments.attachment_type AS \"AttachmentType\",
               ls_attachments.details as \"AttachmentDetails\",
               ls_attachments.code_name as \"AttachmentCode\"
               FROM flw_appl_attachments
               LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
               WHERE flw_appl_attachments.system_id = '$id' AND
                   flw_appl_attachments.attachment_type IN $attachment_type
               ORDER BY ls_attachments.id ASC";
            } else if ($type == 5) {
                //for query attachment for wang cagaran
                $attachment_type = '(0)';
                $query = "SELECT
               flw_appl_attachments.id AS \"AttachmentID\",
               flw_appl_attachments.url AS \"AttachmentUrl\",
               flw_appl_attachments.created_date AS \"AttacmenthDate\",
               flw_appl_attachments.attachment_type AS \"AttachmentType\",
               ls_attachments.details as \"AttachmentDetails\",
               ls_attachments.code_name as \"AttachmentCode\"
               FROM flw_appl_attachments
               LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
               WHERE flw_appl_attachments.system_id = '$id' AND
                   flw_appl_attachments.attachment_type IN $attachment_type
               ORDER BY ls_attachments.id ASC";
            } else if ($type == 6) {
                //for query attachment for survey UDM
                $attachment_type = '(15)';
                $query = "SELECT
               flw_appl_attachments.id AS \"AttachmentID\",
               flw_appl_attachments.url AS \"AttachmentUrl\",
               flw_appl_attachments.created_date AS \"AttacmenthDate\",
               flw_appl_attachments.attachment_type AS \"AttachmentType\",
               ls_attachments.details as \"AttachmentDetails\",
               ls_attachments.code_name as \"AttachmentCode\"
               FROM flw_appl_attachments
               LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
               WHERE flw_appl_attachments.system_id = '$id' AND
                   flw_appl_attachments.attachment_type IN $attachment_type
               ORDER BY ls_attachments.id ASC";
            } else if ($type == 7) {
                //for query attachment for tmp
                $attachment_type = '(16)';
                $query = "SELECT
               flw_appl_attachments.id AS \"AttachmentID\",
               flw_appl_attachments.url AS \"AttachmentUrl\",
               flw_appl_attachments.created_date AS \"AttacmenthDate\",
               flw_appl_attachments.attachment_type AS \"AttachmentType\",
               ls_attachments.details as \"AttachmentDetails\",
               ls_attachments.code_name as \"AttachmentCode\"
               FROM flw_appl_attachments
               LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
               WHERE flw_appl_attachments.system_id = '$id' AND
                   flw_appl_attachments.attachment_type IN $attachment_type
               ORDER BY ls_attachments.id ASC";
            } else if ($type == 8) {
                //for query attachment for as built
                $attachment_type = '(0)';
                $query = "SELECT
               flw_appl_attachments.id AS \"AttachmentID\",
               flw_appl_attachments.url AS \"AttachmentUrl\",
               flw_appl_attachments.created_date AS \"AttacmenthDate\",
               flw_appl_attachments.attachment_type AS \"AttachmentType\",
               ls_attachments.details as \"AttachmentDetails\",
               ls_attachments.code_name as \"AttachmentCode\"
               FROM flw_appl_attachments
               LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
               WHERE flw_appl_attachments.system_id = '$id' AND
                   flw_appl_attachments.attachment_type IN $attachment_type
               ORDER BY ls_attachments.id ASC";
            } else if ($type == 9) {
                //for query attachment for wang cagaran
                $attachment_type = '(12,13)';
                $query = "SELECT
               flw_appl_attachments.id AS \"AttachmentID\",
               flw_appl_attachments.url AS \"AttachmentUrl\",
               flw_appl_attachments.created_date AS \"AttacmenthDate\",
               flw_appl_attachments.attachment_type AS \"AttachmentType\",
               ls_attachments.details as \"AttachmentDetails\",
               ls_attachments.code_name as \"AttachmentCode\"
               FROM flw_appl_attachments
               LEFT JOIN ls_attachments ON ls_attachments.id = flw_appl_attachments.attachment_type
               WHERE flw_appl_attachments.system_id = '$id' AND
                   flw_appl_attachments.attachment_type IN $attachment_type
               ORDER BY ls_attachments.id ASC";
            }
        } else if ($selection == 3) {
            //for query contact
            $query = "SELECT
            full_name AS \"FullName\",
            email AS \"Email\",
            phone_no AS \"PhoneNo\",
            position AS \"Position\",
            type AS \"Type\",
            address_1 AS \"Address1\",
            address_2 AS \"Address2\",
            postcode AS \"Postcode\",
            city AS \"City\",
            state AS \"State\"
            FROM flw_appl_contacts
            WHERE system_id = '$id'
            ORDER BY id ASC";
        } else if ($selection == 4) {
            //for query contact
            $query = "SELECT
            sys_hr_employee.first_name AS \"FirstName\",
            sys_hr_employee.email AS \"Email\",
            sys_hr_employee.phone_no AS \"PhoneNo\",
            sys_hr_employee.position AS \"Position\",
            sys_hr_employee.first_address AS \"Address1\",
            sys_hr_employee.second_address AS \"Address2\",
            sys_hr_employee.postcode AS \"Postcode\",
            sys_users.profile_pic AS \"ProfilePic\"
            FROM sys_hr_employee
            LEFT JOIN sys_users ON sys_users.employee_id = sys_hr_employee.id
            LEFT JOIN flw_appl_verifies ON flw_appl_verifies.gis_assignee = sys_users.username
            WHERE system_id = '$id' ";
        }

        $stmt = $conn->prepare($query);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ANCHOR - temporarily set data = result for report summary page
        $data = $result;

        // // create an array to hold the query result
        // $data = array();

        // // fetch the rows from the query result as an associative array
        // while ($row = $result) {
        //     $data[] = $row;
        // }

        if ($selection == 3 || $selection == 4) {
            if (count($result) == 0) {
                $detail = "no record";
            } else {
                // convert the result to a Array
                $detail = $data;
            }
        } else {
            // convert the result to a Array
            $detail = $data;
        }

        // Close the database connection
        $conn = null;

        return $detail;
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

    function authorityLog($sysid, $id)
    {
        $conn = General::connectToDatabase();

        try {
            // Execute a SELECT query on the database
            $query = "SELECT
                sys_record_changelog.id AS \"RecordId\",
                sys_record_changelog.new_status AS \"NewStatus\",
                sys_record_changelog.new_timestamp AS \"NewTimestamp\",
                sys_record_changelog.details AS \"Details\",
                sys_users.profile_pic AS \"ProfilePic\",
                sys_hr_employee.first_name as \"FirstName\",
                ls_appl_status.icon as \"StatusIcon\",
                ls_appl_status.ms_status as \"StatusName\",
                ls_authorities.id as \"AuthorityID\",
                ls_authorities.name as \"Authority\",
                flw_appl_notes.notes as \"Notes\"
                FROM sys_record_changelog
                LEFT JOIN sys_users ON sys_users.username = sys_record_changelog.username
                LEFT JOIN sys_hr_employee ON sys_hr_employee.id = sys_users.employee_id
                LEFT JOIN ls_appl_status ON ls_appl_status.id = sys_record_changelog.new_status
                LEFT JOIN ls_authorities ON ls_authorities.id = sys_record_changelog.authority
                LEFT JOIN flw_appl_notes ON flw_appl_notes.id = sys_record_changelog.notes_id
                WHERE sys_record_changelog.authority = :id
                AND sys_record_changelog.system_id = :sysid
                ORDER BY sys_record_changelog.id DESC";

            $stmt = $conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':sysid', $sysid);
            $stmt->execute();

            // Fetch the result
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // create an array to hold the query result
            $data = array();

            // fetch the rows from the query result as an associative array
            while ($row = $result) {
                $data[] = $row;
            }

            // convert the result to a Array
            $detail = $data;

            // Close the database connection
            $conn = null;

            return $detail;

        } catch (PDOException $e) {
            // Handle database errors
            die("Database error: " . $e->getMessage());
        }
    }

    function authoritiesDetails($id)
    {
        $conn = General::connectToDatabase();

        try {
            // Execute a SELECT query on the database
            $query = "SELECT * FROM public.view_authorities LEFT JOIN ls_authorities ON ls_authorities.id = view_authorities.authority_id WHERE system_id = :id";

            $stmt = $conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Fetch the result
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // create an array to hold the query result
            $data = array();

            // fetch the rows from the query result as an associative array
            while ($row = $result) {
                $data[] = $row;
            }

            // convert the result to a Array
            $detail = $data;

            // Close the database connection
            $conn = null;

            return $detail;

        } catch (PDOException $e) {
            // Close the PDO connection
            $conn = null;

            die("Database error: " . $e->getMessage());

        }
    }

}