<?php
// set the base apps path
set_include_path(realpath($_SERVER['DOCUMENT_ROOT']));

require_once "config/system.php";
require_once "config/functions.php";

$system = new System;
?>

<!DOCTYPE html>
<html>

<head>
	<base href="/" />
	<title>UDM & TMP</title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="shortcut icon" href="assets/media/logos/<?= strtolower($system->App->title) ?>-small.svg" />
	<!--begin::Fonts(mandatory for all pages)-->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
	<!--end::Fonts-->
	<!--begin::Vendor Stylesheets(used for this page only)-->
	<link href="assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
	<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin="" />
	<link rel="stylesheet" href="assets/plugins/custom/jstree/jstree.bundle.css" />
	<!--end::Vendor Stylesheets-->
	<!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
	<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
	<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
	<!--end::Global Stylesheets Bundle-->
</head>
<body  id="kt_body" style="background-image: url()" data-kt-aside-minimize="on" class="page-loading-enabled page-loading header-fixed header-tablet-and-mobile-fixed aside-fixed aside-secondary-enabled">
    <!--begin::Theme mode setup on page load-->
	<script>
		var defaultThemeMode = "light";
		var themeMode;
		if (document.documentElement) {
			if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
				themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
			} else {
				if (localStorage.getItem("data-bs-theme") !== null) {
					themeMode = localStorage.getItem("data-bs-theme");
				} else {
					themeMode = defaultThemeMode;
				}
			}
			if (themeMode === "system") {
				themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
			}
			document.documentElement.setAttribute("data-bs-theme", themeMode);
		}
	</script>
	<!--end::Theme mode setup on page load-->
    <?php

    global $PDO;

    $conn = General::connectToDatabase();

    // Function to extract the UUID from the URL in PHP
    function extractUUIDFromURL() {
        $url = $_SERVER['REQUEST_URI'];
        $segments = explode('/', $url);
        $lastSegment = end($segments);
        $uuidSegments = explode('-', $lastSegment);
        if (count($uuidSegments) === 5) {
            $uuid = implode('-', $uuidSegments);
            return $uuid;
        } else {
            return null;
        }
    }

    $uuid = extractUUIDFromURL();

    // Prepare and execute the query with parameters
    $query = "SELECT system_id FROM flw_appl_plan WHERE sharing_code = :uuid";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':uuid', $uuid, PDO::PARAM_STR);
    $stmt->execute();

    // Fetch the result
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    try {
        // Check if a row was found
        if ($row) {
            $sid = $row['system_id'];

            // Query for type_attachment 15
            $query15 = "SELECT url, attachment_type, name 
                    FROM flw_appl_attachments 
                    WHERE system_id = :sid 
                    AND attachment_type = 15 
                    AND mime_type IN ('application/pdf') 
                    ORDER BY attachment_date DESC 
                    LIMIT 1";

            // Query for type_attachment 16
            $query16 = "SELECT url, attachment_type, name 
                    FROM flw_appl_attachments 
                    WHERE system_id = :sid 
                    AND attachment_type = 16 
                    AND mime_type IN ('application/pdf') 
                    ORDER BY attachment_date DESC 
                    LIMIT 1";

            // Query for type_attachment 17
            $query17 = "SELECT url, attachment_type, name 
                    FROM flw_appl_attachments 
                    WHERE system_id = :sid 
                    AND attachment_type = 86 
                    AND mime_type IN ('application/pdf') 
                    ORDER BY attachment_date DESC 
                    LIMIT 1";

            // Combine the results using UNION
            $finalQuery = "($query15) UNION ($query16) UNION ($query17)";

            // Prepare and execute the final query with parameters
            $stmt2 = $conn->prepare($finalQuery);
            $stmt2->bindParam(':sid', $sid, PDO::PARAM_INT);
            $stmt2->execute();

            // Fetch the result
            $attachments = []; // Initialize an array to store attachments
            while ($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                $attachment = [
                    'url' => $row2['url'],
                    'attachment_type' => $row2['attachment_type'],
                    'details' => $row2['name']
                ];
                $attachments[] = $attachment;
            }

            // Now $attachments contains the attachments with URL, attachment_type, and details
    
            // Decode all the URLs in the array
            $decodedAttachments = [];
            foreach ($attachments as $attachment) {
                $decodedUrl = base64_decode($attachment['url']);
                if ($decodedUrl !== false) {
                    $attachment['url'] = $decodedUrl; // Replace the base64 URL with the decoded URL
                    $decodedAttachments[] = $attachment;
                } else {
                    // Handle the case where decoding fails (e.g., invalid base64)
                    echo "Error decoding URL: " . $attachment['url'];
                }
            }

            // var_dump($decodedAttachments); // This will show you the array of URLs retrieved from the database
        } else {
            // Handle the case where no matching row was found
            echo "No matching row found.";
        }
    } catch (PDOException $e) {
        // Handle database connection or query errors
        die("Error: " . $e->getMessage());
    }

    // Close database connection
    $conn = null;
    ?>

    <?php
    $detail =  Survey::projectDetails($sid, '1', '0');  

    $contact = Survey::projectDetails($detail[0]['system_id'], '3', '0');
    $attach_udm = Survey::projectDetails($detail[0]['system_id'], '2', '1');
    $attach_tpm = Survey::projectDetails($detail[0]['system_id'], '2', '2');

    $providerId = $detail[0]['utility_provider'];
    // $provider = json_decode(file_get_contents("https://app.kudr.my/gateway/internal/provider/$providerId"));
    $provider = General::getProvider($providerId);
    ?>

    <!--begin::Root-->
	<div class="d-flex flex-column flex-root">
		<!--begin::Page-->
		<div class="page d-flex flex-row flex-column-fluid">
			<!--begin::Wrapper-->
			<div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
				<!--begin::Content-->
				<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
					<!--begin::Container-->
					<div class="container-xxl" id="kt_content_container">

						<!--begin::Navbar-->
                        <div class="card mt-10 mb-6 mb-xl-8">
                            <div class="card-body pt-9 pb-0">
                                <!--begin::Details-->
                                <div class="d-flex flex-wrap flex-sm-nowrap mb-6">
                                    <!--begin::Image-->
                                    <div class="d-flex flex-center flex-shrink-0 bg-light rounded w-150px h-150px w-lg-150px me-7 mb-4">
                                        <img class="mw-100px mw-lg-150px" src="<?php echo $provider->logo ?>" alt="<?php echo $provider->name ?>" />
                                    </div>
                                    <!--end::Image-->
                                    <!--begin::Wrapper-->
                                    <div class="flex-grow-1">
                                        <!--begin::Head-->
                                        <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                            <!--begin::Details-->
                                            <div class="d-flex flex-column">
                                                <!--begin::Status-->
                                                <div class="d-flex align-items-center mb-1">
                                                    <a href="javascript:void()" class="text-gray-800 text-hover-primary fs-2 fw-bold me-3" style="min-width: 150px;"><?php if ($detail[0]['reference_no'] !== null) { echo $detail[0]['reference_no']; } else { echo '-'; } ?></a>
                                                    <!-- <span class="badge badge-light-<?php echo $detail[0]['status_color'] ?> me-auto"><?php echo $detail[0]['project_status'] ?></span> -->
                                                </div>
                                                <!--end::Status-->
                                                <!--begin::Description-->
                                                <div class="d-flex">
                                                    <?php $dist = explode(",", $detail[0]['district_name']);
                                                    $colors = array('primary', 'info', 'success', 'danger', 'warning', 'dark');
                                                    shuffle($colors);
                                                    foreach ($dist as $row) {
                                                        echo '<span class="badge badge-light-' . array_shift($colors) . ' me-2">' . $row . '</span>';
                                                    }
                                                    ?>
                                                </div>
                                                <div class="d-flex"><span class="text-gray-600 fs-4"><?php echo $detail[0]['project_title']; ?></span></div>

                                                <!--end::Description-->
                                            </div>
                                            <!--end::Details-->
                                        </div>
                                        <!--end::Head-->
                                        <!--begin::Info-->
                                        <div class="d-flex flex-wrap justify-content-start">
                                            <!--begin::Stats-->
                                            <div class="d-flex flex-wrap">
                                                <!--begin::Stat-->
                                                <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                    <!--begin::Number-->
                                                    <div class="d-flex align-items-center">
                                                        <div class="fs-4 fw-bold"><?php echo $detail[0]['provider_name'] ?></div>
                                                    </div>
                                                    <!--end::Number-->
                                                    <!--begin::Label-->
                                                    <div class="fw-semibold fs-6 text-gray-400">Penyedia Utiliti</div>
                                                    <!--end::Label-->
                                                </div>
                                                <!--end::Stat-->
                                                <!--begin::Stat-->
                                                <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                    <!--begin::Number-->
                                                    <div class="d-flex align-items-center">
                                                        <div class="fs-4 fw-bold"><?php echo $detail[0]['application_date'] ?></div>
                                                    </div>
                                                    <!--end::Number-->
                                                    <!--begin::Label-->
                                                    <div class="fw-semibold fs-6 text-gray-400">Tarikh Permohonan</div>
                                                    <!--end::Label-->
                                                </div>
                                                <!--end::Stat-->
                                                <!--begin::Stat-->
                                                <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                    <!--begin::Number-->
                                                    <div class="d-flex align-items-center">
                                                        <div class="fs-4 fw-bold" data-kt-countup="true" data-kt-countup-value="<?php echo $detail[0]['application_length'] ?>"><?php echo $detail[0]['application_length'] ?></div>
                                                        <span class="fs-4 fw-bold"> m</span>
                                                    </div>
                                                    <!--end::Number-->
                                                    <!--begin::Label-->
                                                    <div class="fw-semibold fs-6 text-gray-400">Jarak Permohonan</div>
                                                    <!--end::Label-->
                                                </div>
                                                <!--end::Stat-->
                                            </div>
                                            <!--end::Stats-->
                                        </div>
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Details-->
                            </div>
                        </div>
                        <!--end::Navbar-->

                        <!--begin::myTabContent-->
                        <div class="tab-content" id="myTabContent">
                            <!--begin::tab Lampiran-->
                            <div class="tab-pane fade show active mb-10" id="kt_vtab_pane_3">
                                <!--begin::Card body-->
                                <div class="card-body">
                                   <!--begin::Content-->
                                    <div class="form d-flex flex-column flex-lg-row">
                                        <!--begin::View File column-->
                                        <div class="d-flex flex-column flex-lg-row-fluid gap-7 gap-lg-10">
                                            <!--begin::Order details-->
                                            <div class="card card-flush py-4">
                                                <!--begin::Card header-->
                                                <div class="card-header">
                                                    <div class="card-title">
                                                        <h2>Senarai Lampiran</h2>
                                                    </div>
                                                </div>
                                                <!--end::Card header-->
                                                <div class="separator"></div>

                                                <!--begin::myTabContent-->
                                                <div id="myTabContent">
                                                    <!--begin::tab udm-->
                                                    <div id="tab-udm" class="doc-content current">
                                                        <!--begin::Card body-->
                                                        <div class="card-body pt-0">
                                                            <?php if (!empty($decodedAttachments)) { ?>
                                                                <!--begin::Folder Name-->
                                                                <div class="d-flex flex-column gap-5 gap-md-7 mb-6 mt-6">
                                                                    <!--begin::Title-->
                                                                    <!-- <div class="fs-3 fw-bold mb-n2">UDM</div> -->
                                                                    <!--end::Title-->
                                                                </div>
                                                                <!--end::Folder Name-->

                                                                <!--begin::Row-->
                                                                <div class="row g-6 g-xl-9 mb-6 mb-xl-9">
                                                                    <?php 
                                                                    // var_dump($decodedAttachments);
                                                                    foreach($decodedAttachments as $row) {
                                                                        // Use regular expression to extract "TMP" or "UDM" from the URL for each URL
                                                                        if ($row['attachment_type'] == '15') {
                                                                            $fileDisplay = 'Pelan Infrastruktur Utiliti';
                                                                        } else if ($row['attachment_type'] == '16') {
                                                                            $fileDisplay = 'Pelan Kawalan Trafik';
                                                                        } else if ($row['attachment_type'] == '86') {
                                                                            $fileDisplay = 'Pelan Siap Bina';
                                                                        } else {
                                                                            $fileDisplay = 'Tidak Diketahui';
                                                                        }
                                                                    ?>
                                                                    <!--begin::Col-->
                                                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                                                        <!--begin::Card-->
                                                                        <div class="card h-100 hover-scale ">
                                                                            <!--begin::Card body-->
                                                                            <div class="card-body d-flex justify-content-center text-center flex-column p-8">
                                                                                <!--begin::Overlay-->
                                                                                <a class="text-gray-800 text-hover-primary d-flex flex-column" data-fslightbox="pdf" href="#<?php echo $row['url']; ?>">
                                                                                    <!--begin::Image-->
                                                                                    <div class="overlay-wrapper symbol symbol-45px mb-3 mt-1">
                                                                                        <img src="assets/media/files/pdf.svg" class="theme-light-show" alt="" />
                                                                                        <!-- <img src="assets/media/files/pdf-dark.svg" class="theme-dark-show" alt="" /> -->
                                                                                    </div>
                                                                                    <!--end::Image-->
                                                                                    <!--begin::Title-->
                                                                                    <div class="fs-6 fw-bold mb-2"><?php echo $fileDisplay; ?></div>
                                                                                    <!--end::Title-->
                                                                                </a>
                                                                                <!--end::Overlay-->
                                                                            </div>
                                                                            <!--end::Card body-->
                                                                        </div>
                                                                        <!--end::Card-->
                                                                    </div>
                                                                    <!--end::Col-->

                                                                    <div style="display: none;">
                                                                        <div id="<?php echo $row['url']; ?>">
                                                                            <iframe
                                                                                class="embed-responsive-item card-rounded"
                                                                                src="<?php echo $row['url']; ?>"
                                                                                width="940"
                                                                                height="680"
                                                                                frameBorder="0"
                                                                                allow="autoplay; fullscreen"
                                                                                allowfullscreen="allowfullscreen"
                                                                            ></iframe>
                                                                        </div>
                                                                    </div>

                                                                    <?php } ?>
                                                                </div>
                                                                <!--end:Row-->
                                                            <?php } else { ?>
                                                                <!--begin::Row-->
                                                                <div class="row g-6 g-xl-9 mb-6 mb-xl-9 text-center">
                                                                    <!--begin::Empty-->
                                                                    <div data-kt-search-element="empty" class="text-center">
                                                                        <!--begin::Message-->
                                                                        <div class="fw-semibold py-10 text-center px-5">
                                                                            <div class="text-gray-600 fs-3 mb-2">Tiada Lampiran</div>
                                                                            <div class="text-muted fs-6"></div>
                                                                        </div>
                                                                        <!--end::Message-->
                                                                        <!--begin::Illustration-->
                                                                        <div class="text-center px-5">
                                                                            <img src="assets/media/illustrations/empty/Files.svg" alt="" class="w-100 h-200px" />
                                                                        </div>
                                                                        <!--end::Illustration-->
                                                                    </div>
                                                                    <!--end::Empty-->
                                                                </div>
                                                                <!--end:Row-->
                                                            <?php } ?>
                                                        </div>
                                                        <!--end::Card body-->
                                                    </div>
                                                    <!--end::tab udm-->
                                                </div>
                                                <!--end::myTabContent-->

                                                
                                            </div>
                                            <!--end::Order details-->
                                        </div>
                                        <!--end::View File column-->
                                    </div>
                                    <!--end::Content-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::tab Lampiran-->
                        </div>
                        <!--end::myTabContent-->

					</div>
					<!--end::Container-->
				</div>
				<!--end::Content-->

			</div>
			<!--end::Wrapper-->
		</div>
		<!--end::Page-->
	</div>
	<!--end::Root-->

    <script>
        // Function to extract the UUID from the URL
        function extractUUIDFromURL() {
            var url = window.location.href;
            var segments = url.split('/');
            var lastSegment = segments[segments.length - 1]; // Get the last segment
            var uuidSegments = lastSegment.split('-'); // Split the last segment by hyphen
            if (uuidSegments.length === 5) {
                var uuid = uuidSegments.join('-'); // Rejoin the UUID segments with hyphen
                return uuid;
            } else {
                return null; // Return null if the segment doesn't match the UUID pattern
            }
        }

        // Example of how to use the extracted UUID
        var uuid = extractUUIDFromURL();

        if (uuid !== null) { 
            console.log("UUID from URL: " + uuid);
            // Your JavaScript code here, including QR code generation and countdown.
            // You can keep the JavaScript code you had in your original code.
        } else {
            console.error("Invalid UUID in URL");
        }

    </script>
    <script src="assets/plugins/custom/fslightbox/fslightbox.bundle.js"></script>
</body>

</html>
