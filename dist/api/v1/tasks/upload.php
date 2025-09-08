<?php
// set the base apps path
set_include_path(realpath($_SERVER['DOCUMENT_ROOT']));

$statusId = isset($_GET["status"]) ? $_GET["status"] : '';

require "api/header.php";
require "config/system.php";
include_once "config/functions.php";
include_once "api/functions.php";
require_once "config/DBFactory.php";

$System   = new System;
$tenant   = $System->App->title;
$ftpHost  = $System->FTPConnection->host;
$ftpPath  = $System->FTPConnection->path;
$ftp      = new FTPConnectionFactory();
$ftpConn  = $ftp->createConnection();

// check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SRIL') {
    $type       = 1;
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PP') {
    $type       = 2;
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PCT') {
    $type       = 3;
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'GL') {
    $type       = 4;
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'AKP') {
    $type       = 5;
    $message    = "Fail Arahan Kerja PIL Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PCL') {
    $type       = 6;
    $message    = "Fail Pelan Cadangan Laluan Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'LLTA') {
    $type       = 7;
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PIL') {
    $type       = 8;
    $message    = "Fail Pelan Izin Lalu Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PPCT') {
    $type       = 9;
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SH') {
    $type       = 10;
    $message    = "Sebut Harga Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SHD') {
    $type       = 11;
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'RDPIU') {
    $type       = 33;
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PIU') {
    $type       = 15;
    $message    = "Fail PIU Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PPT') {
    $type       = 16;
    $message    = "Fail PPT Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SKU') {
    $type       = 17;
}  elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ICP') {
    $type       = 21;
    $message    = "Invois Caj Pendaftaran Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'AKO') {
    $type       = 22;
    $message    = "Fail Arahan Kerja Operasi Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'RCP') {
    $type       = 23;
    $message    = "Resit Bayaran Caj Pendaftaran Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'RP') {
    $type       = 26;
    $message    = "Ringkasan Projek dan Wang Cagaran Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SPKIL') {
    $type       = 25;
    $message    = "Surat Permohonan Kelulusan Izin Lalu Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPKIL') {
    $type       = 20;
    $message    = "Bukti Penghantaran Surat Permohonan KIL Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SKIL') {
    $type       = 18;
    $message    = "Surat Kelulusan Izin Lalu Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'MKIL') {
    $type       = 19;
    $message    = "Surat Maklum Balas Kelulusan Izin Lalu Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ICPP') {
    $type       = 12;
    $message    = "Invois Caj Pendaftaran Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'RCPP') {
    $type       = 13;
    $message    = "Invois Bayaran Terima Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SPKPK') {
    $type       = 38;
    $message    = "Surat Permohonan Kelulusan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPKPK') {
    $type       = 39;
    $message    = "Akuan Serahan Permohonan Kelulusan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SKPK') {
    $type       = 40;
    $message    = "Surat Kelulusan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PPK') {
    $type       = 41;
    $message    = "Perakuan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPPK') {
    $type       = 42;
    $message    = "Akuan Serahan Perakuan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'NMK') {
    $type       = 47;
    $message    = "Notis Mula Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SMMK') {
    $type       = 48;
    $message    = "Surat Makluman Mula Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASMMK') {
    $type       = 49;
    $message    = "Akuan Serahan Makluman Mula Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SRPLPK') {
    $type       = 43;
    $message    = "Permohonan Lanjutan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SPLPK') {
    $type       = 44;
    $message    = "Surat Permohonan Lanjutan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPLPK') {
    $type       = 78;
    $message    = "Akuan Serahan Permohonan Lanjutan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SKLPK') {
    $type       = 45;
    $message    = "Surat Kelulusan Lanjutan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PLPK') {
    $type       = 46;
    $message    = "Perakuan Lanjutan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASLPPK') {
    $type       = 79;
    $message    = "Akuan Serahahan Lanjutan Perakuan Permit Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'NSK') {
    $type       = 50;
    $message    = "Notis Siap Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SRPSSK') {
    $type       = 51;
    $message    = "Permohonan Sijil Siap Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PSB') {
    $type       = 86;
    $message    = "Pelan Siap Bina Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'CDPSB') {
    $type       = 83;
    $message    = "Pelan Siap Bina Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PHDD') {
    $type       = 55;
    $message    = "Profil HDD Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SPSSK') {
    $type       = 56;
    $message    = "Surat Permohonan Sijil Siap Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPSSK') {
    $type       = 57;
    $message    = "Akuan Serahan Permohonan Sijil Siap Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SKPSSK') {
    $type       = 58;
    $message    = "Surat Kelulusan Permohonan Sijil Siap Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PSSK') {
    $type       = 59;
    $message    = "Perakuan Sijil Siap Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPKSSK') {
    $type       = 57;
    $message    = "Akuan Serahan Perakuan Kelulusan Sijil Siap Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SRPSSMK') {
    $type       = 60;
    $message    = "Permohonan Sijil Siap Memperbaiki Kecacatan Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SPSSMK') {
    $type       = 62;
    $message    = "Surat Permohonan Sijil Siap Memperbaiki Kecacatan Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPSSMK') {
    $type       = 63;
    $message    = "Akuan Serahan Permohonan Sijil Siap Memperbaiki Kecacatan Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'UPSSMK') {
    $type       = 64;
    $message    = "Ulasan Permohonan Sijil Siap Memperbaiki Kecacatan Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SPCCC') {
    $type       = 65;
    $message    = "Surat Permohonan Sijil Sempurna Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPCCC') {
    $type       = 66;
    $message    = "Akuan Serahan Permohonan Sijil Sempurna Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SKPCCC') {
    $type       = 67;
    $message    = "Surat Kelulusan Permohonan Sijil Sempurna Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'PCCC') {
    $type       = 68;
    $message    = "Perakuan Sijil Sempurna Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPKCCC') {
    $type       = 81;
    $message    = "Akuan Serahan Perakuan Kelulusan Sijil Sempurna Kerja Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SRPWC') {
    $type       = 69;
    $message    = "Permohonan Kelulusan Pemulangan Wang Cagaran Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'SPPWC') {
    $type       = 74;
    $message    = "Surat Permohonan Pemulangan Wang Cagaran Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'ASPPWC') {
    $type       = 75;
    $message    = "Akuan Serahan Permohonan Pemulangan Wang Cagaran Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'BPWC') {
    $type       = 76;
    $message    = "Baucer Pemulangan Wang Cagaran Berjaya Dimuat Naik 🎉";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['folder'] == 'DLOT') {
    $type       = 87;
    $message    = "Fail Data Lot Berjaya Dimuat Naik 🎉";
}

// get the uploaded file
$systemId       = $_POST['systemId'];
$file           = $_FILES['file'];
$fileName       = $file['name'];
$folder         = $_POST['folder'];
$authorityId    = isset($_POST['authorityId']) ? $_POST['authorityId'] : null;
$extension      = pathinfo($fileName)['extension'];
$newFileName    = Utilities::extractSystemId($systemId, 'digits') . '-' . $folder;

// Connect to the database using PDO
$db = new DBConnectionFactory();
$conn = $db->createConnection();

$attachResult = "SELECT application_date FROM flw_appl_entries WHERE system_id = :systemId";
$stmt = $conn->prepare($attachResult);

// bind parameter
$stmt->bindParam(':systemId', $systemId);

$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$date = $row['application_date'];
$year = substr($date, 0, 4);


if (
    $folder == 'AKP' ||
    $folder == 'ICPP' ||
    $folder == 'RCPP' ||
    $folder == 'NMK' ||
    $folder == 'SRPLPK' ||
    $folder == 'NSK' ||
    $folder == 'SRPSSK' ||
    $folder == 'PSB' ||
    $folder == 'PHDD' ||
    $folder == 'SRPSSMK' ||
    $folder == 'SRPWC') {

    $folderPath   = '/Projects/' . $year . '/' . $systemId . '/Documents/Submission/';
    $newFileName  = Utilities::extractSystemId($systemId, 'digits') . '-' . $folder;

} else if ($folder == 'PCL' || $folder == 'PIL' || $folder == 'DLOT') {

    $folderPath   = '/Projects/' . $year . '/' . $systemId . '/Documents/Plan/';
    $newFileName  = Utilities::extractSystemId($systemId, 'digits') . '-' . $folder;

} else if (
    $folder == 'SPKIL' ||
    $folder == 'RP' ||
    $folder == 'ASPKIL' ||
    $folder == 'SKIL' ||
    $folder == 'MKIL' ||
    $folder == 'SPKPK' ||
    $folder == 'ASPKPK' ||
    $folder == 'SKPK' ||
    $folder == 'PPK' ||
    $folder == 'ASPPK' ||
    $folder == 'SMMK' ||
    $folder == 'ASMMK' ||
    $folder == 'SPLPK' ||
    $folder == 'ASPLPK' ||
    $folder == 'SKLPK' ||
    $folder == 'PLPK' ||
    $folder == 'ASLPPK' ||
    $folder == 'SPSSK' ||
    $folder == 'ASPSSK' ||
    $folder == 'SKPSSK' ||
    $folder == 'PSSK' ||
    $folder == 'ASPKSSK' ||
    $folder == 'SPSSMK' ||
    $folder == 'ASPSSMK' ||
    $folder == 'UPSSMK' ||
    $folder == 'SPCCC' ||
    $folder == 'ASPCCC' ||
    $folder == 'SKPCCC' ||
    $folder == 'PCCC' ||
    $folder == 'ASPKCCC' ||
    $folder == 'SPPWC' ||
    $folder == 'ASPPWC' ||
    $folder == 'BPWC') {

    $folderPath   = '/Projects/' . $year . '/' . $systemId . '/Documents/Submission/';
    $newFileName  = Utilities::extractSystemId($systemId, 'digits') . '-' . $folder . '-' . $_POST['authorityId'];

} else {
    $folderPath   = '/Projects/' . $year . '/' . $systemId . '/';
    $newFileName  = Utilities::extractSystemId($systemId, 'digits') . '-' . $folder;
}

// Enable passive mode
ftp_pasv($ftpConn, true);


// Change directory to projects
if (!ftp_chdir($ftpConn, "Projects")) {
    if (ftp_mkdir($ftpConn, "Projects")) {
        ftp_chdir($ftpConn, "Projects");
        // Set permissions for the newly created directory
        ftp_chmod($ftpConn, 0755, "Projects");
    } else {
        die("Failed to create projects directory on FTP server");
    }
}

// Check if the year directory exists, create if not
$yearDirectory = $year;
if (!ftp_chdir($ftpConn, $yearDirectory)) {
    if (ftp_mkdir($ftpConn, $yearDirectory)) {
        ftp_chdir($ftpConn, $yearDirectory);
        // Set permissions for the newly created directory
        ftp_chmod($ftpConn, 0755, $yearDirectory);
    } else {
        die("Failed to create year directory on FTP server");
    }
}

// Check if the system ID directory exists, create if not
if (!ftp_chdir($ftpConn, $systemId)) {
    if (ftp_mkdir($ftpConn, $systemId)) {
        ftp_chdir($ftpConn, $systemId);
        // Set permissions for the newly created directory
        ftp_chmod($ftpConn, 0755, $systemId);
    } else {
        die("Failed to create system ID directory on FTP server");
    }
}

// Upload the file to the FTP server
if ($folder == 'RDPIU') {
    $remoteFilePath = $folderPath . "Reports/" . "Survey/" . $newFileName . '.' . $extension;
} else if($folder == 'PIU' || $folder == 'PPT') {
    $remoteFilePath = $folderPath . "Documents/" . "Plan/" . $newFileName . '.' . $extension;
} else {
    $remoteFilePath = $folderPath . $newFileName . '.' . $extension;
}

if (ftp_put($ftpConn, $remoteFilePath, $file['tmp_name'], FTP_BINARY)) {
    
    // Set permissions for the uploaded file
    ftp_chmod($ftpConn, 0755, $remoteFilePath);
    $encodedUrl = base64_encode('https://' . $ftpHost . $remoteFilePath);

} else {
    die(var_dump(error_get_last()));
}

// Retrieve the MIME type of the uploaded file
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

// Retrieve the file size in bytes
$fileSize = filesize($file['tmp_name']);

// Close the FTP connection
ftp_close($ftpConn);

// Connect to the database using PDO
$db = new DBConnectionFactory();
$conn = $db->createConnection();

$attachResult = "SELECT * FROM ls_attachments WHERE code_name = :folder";
$stmt = $conn->prepare($attachResult);

// bind parameter
$stmt->bindParam(':folder', $folder);

$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$attachId = $row['id'];
$attachDetails = $row['details'];
$created = date('Y-m-d H:i:s', time());
$attachDate = date('Y-m-d');
$user = $_SESSION['username'];
$url = $encodedUrl;

// echo 'sysid :'.$systemId.',';
// echo $fileName. ',';echo $url.',';echo $attachDate.',';echo $user.',';echo $created.',';echo $attachId.',';echo $mimeType.',';echo $fileSize.',';echo $statusId.',';echo $authorityId.',';
// exit;

$query = "INSERT INTO flw_appl_attachments (system_id, name, url, attachment_date, user_added, created_date, attachment_type, mime_type, size, authority) VALUES
(:systemId, :attachDetails, :encodeUrl, :attachDate, :user, :created, :attachId, :mimeType, :fileSize, :authorityId)";
$stmt = $conn->prepare($query);

$stmt->bindParam(':systemId', $systemId); // Assuming $systemId is defined somewhere
$stmt->bindParam(':attachDetails', $fileName);
$stmt->bindParam(':encodeUrl', $url);
$stmt->bindParam(':attachDate', $attachDate);
$stmt->bindParam(':user', $user);
$stmt->bindParam(':created', $created);
$stmt->bindParam(':attachId', $attachId);
$stmt->bindParam(':mimeType', $mimeType);
$stmt->bindParam(':fileSize', $fileSize);
$stmt->bindParam(':authorityId', $authorityId);

$result = $stmt->execute();

if (!empty($message)) {
    $msg = $message;
} else {
    $msg = '-';
}

// Finally, return a JSON
http_response_code(200);
echo json_encode([
    "systemID" => $systemId,
    "message" => $msg,
    "attachDetails" => $fileName,
    "url" => $url,
    "mimeType" => $mimeType,
    "fileSize" => $fileSize
]);

$conn = null;
