<?php

// Use unified ProjectDetails class
$details = new ProjectDetails();
$systemId = $_GET['id'] ?? null;

$attachments = [];
if (!empty($systemId)) {
    try {
        $attachments = $details->getAttachments($systemId);
    } catch (Exception $e) {
        error_log("Error fetching attachments: " . $e->getMessage());
        $attachments = [];
    }
}

// Detect which version we're using
$detectedVersion = $details->getDetectedVersion($systemId);

// Define tab configurations - enhanced for both versions
$tabConfigs = [
    'wl' => ['id' => 'tab-wl', 'phase' => 'izin lalu', 'title' => 'Izin Lalu'],
    'permit' => ['id' => 'tab-permit', 'phase' => 'permit', 'title' => 'Permit Kerja'],
    'notice' => ['id' => 'tab-notice', 'phase' => 'notis', 'title' => 'Notis Kerja'],
    'cpc' => ['id' => 'tab-cpc', 'phase' => 'cpc', 'title' => 'Sijil Siap Kerja'],
    'ccc' => ['id' => 'tab-ccc', 'phase' => 'ccc', 'title' => 'Sijil Sempurna Kerja'],
    'wc' => ['id' => 'tab-wc', 'phase' => 'wc', 'title' => 'Pemulangan Wang Cagaran'],
    'udm' => ['id' => 'tab-udm', 'phase' => 'ukur', 'title' => 'UDM'],
    'tmp' => ['id' => 'tab-tmp', 'phase' => 'ukur', 'title' => 'TMP'],
    'ab' => ['id' => 'tab-ab', 'phase' => 'ukur', 'title' => 'As-Built'],
    'plan' => ['id' => 'tab-plan', 'phase' => 'pelan', 'title' => 'Pelan']
];

/**
 * Format file size with version-aware logic
 */
function formatFileSize($bytes, $version) {
    if (!is_numeric($bytes) || $bytes <= 0) return '0 bytes';
    
    if ($version === 'v1') {
        // Enhanced V1 formatting
        if ($bytes >= 1024 * 1024 * 1024) {
            return round($bytes / (1024 * 1024 * 1024), 2) . ' GB';
        } elseif ($bytes >= 1024 * 1024) {
            return round($bytes / (1024 * 1024), 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    } else {
        // Original formatting
        if ($bytes >= 1024 * 1024 * 1024) {
            return round($bytes / (1024 * 1024 * 1024), 2) . ' GB';
        } elseif ($bytes >= 1024 * 1024) {
            return round($bytes / (1024 * 1024), 2) . ' MB';
        } else {
            return round($bytes / 1024, 2) . ' KB';
        }
    }
}

/**
 * Format time ago with version-aware logic
 */
function formatTimeAgo($attachmentDate, $version) {
    if (empty($attachmentDate)) return '';
    
    try {
        $timestamp = strtotime($attachmentDate);
        if ($timestamp === false) return '';
        
        $elapsed = time() - $timestamp;
        
        if ($version === 'v1') {
            // V1 formatting
            if ($elapsed < 60) return "Just Now";
            if ($elapsed < 3600) return floor($elapsed / 60) . " Minit Lepas";
            if ($elapsed < 86400) return floor($elapsed / 3600) . " Jam Lepas";
            if ($elapsed < 2592000) return floor($elapsed / 86400) . " Hari Lepas";
            if ($elapsed < 31104000) return floor($elapsed / 2592000) . " Bulan Lepas";
            return floor($elapsed / 31104000) . " Tahun Lepas";
        } else {
            // Original formatting (in Malay)
            if ($elapsed < 3600) return floor($elapsed / 60) . " Minit Lepas";
            if ($elapsed < 86400) return floor($elapsed / 3600) . " Jam Lepas";
            if ($elapsed < 2592000) return floor($elapsed / 86400) . " Hari Lepas";
            if ($elapsed < 31104000) return floor($elapsed / 2592000) . " Bulan Lepas";
            return floor($elapsed / 31104000) . " Tahun Lepas";
        }
    } catch (Exception $e) {
        error_log("Date parsing error: " . $e->getMessage());
        return '';
    }
}

/**
 * Smart URL handling based on attachment type
 */
function getAttachmentUrl($attach, $version) {
    $attachmentType = $attach->attachment_type ?? 0;
    $url = $attach->url ?? '';
    
    if ($attachmentType == 7) {
        // Type 7: External link with base64 decode
        return base64_decode($url);
    } elseif ($attachmentType == 87) {
        // Type 87: Download link
        return "/attachments/view?file=" . urlencode($url) . "&mime=" . urlencode($attach->mime_type ?? 'application/pdf') . "&download=1";
    } else {
        // Default: View link - now opens in new tab instead of iframe
        if ($version === 'v1') {
            return base64_decode($url);
        } else {
            return "/attachments/view?file=" . urlencode($url) . "&mime=" . urlencode($attach->mime_type ?? 'application/pdf');
        }
    }
}

/**
 * Get file type icon based on mime type
 */
function getFileIcon($mimeType) {
    $mimeType = strtolower($mimeType ?? '');
    
    if (strpos($mimeType, 'pdf') !== false) {
        return 'pdf';
    } elseif (strpos($mimeType, 'image') !== false) {
        return 'image';
    } elseif (strpos($mimeType, 'word') !== false || strpos($mimeType, 'document') !== false) {
        return 'doc';
    } elseif (strpos($mimeType, 'excel') !== false || strpos($mimeType, 'spreadsheet') !== false) {
        return 'xls';
    } elseif (strpos($mimeType, 'zip') !== false || strpos($mimeType, 'archive') !== false) {
        return 'zip';
    } else {
        return 'doc';
    }
}

/**
 * Render attachment item in list view (table row format)
 */
function renderAttachmentItem($attach, $config, $key, $index, $detectedVersion) {
    // Safe property access
    $details = $attach->details ?? 'Dokumen';
    $version = $attach->version ?? '';
    $attachmentType = $attach->attachment_type ?? 0;
    $size = $attach->size ?? 0;
    $attachmentDate = $attach->attachment_date ?? '';
    $mimeType = $attach->mime_type ?? 'application/pdf';
    $userName = $attach->user_added ?? 'System';
    
    // Format data
    $sizeFormatted = formatFileSize($size, $detectedVersion);
    $attachmentUrl = getAttachmentUrl($attach, $detectedVersion);
    $titleText = $version ? htmlspecialchars($details) . ' (v' . htmlspecialchars($version) . ')' : htmlspecialchars($details);
    
    // Get file icon
    $fileIcon = getFileIcon($mimeType);
    
    // Format date for list view - date only
    $formattedDate = '';
    if (!empty($attachmentDate)) {
        try {
            $formattedDate = date('d/m/Y', strtotime($attachmentDate));
        } catch (Exception $e) {
            $formattedDate = htmlspecialchars($attachmentDate);
        }
    }
    
    echo '<tr class="attachment-item">';
    
    // File icon and name
    echo '<td class="d-flex align-items-center">';
    echo '<div class="symbol symbol-40px me-3">';
    echo '<img src="assets/media/files/' . $fileIcon . '.svg" class="theme-light-show" alt="" />';
    echo '<img src="assets/media/files/' . $fileIcon . '-dark.svg" class="theme-dark-show" alt="" />';
    echo '</div>';
    echo '<div class="d-flex flex-column">';
    echo '<a href="' . htmlspecialchars($attachmentUrl) . '" target="_blank" class="text-gray-800 text-hover-primary fs-6 fw-bold">' . $titleText . '</a>';
    echo '<span class="text-muted fs-7">' . htmlspecialchars($mimeType) . '</span>';
    echo '</div>';
    echo '</td>';
    
    // Size
    echo '<td class="text-muted fs-7">' . htmlspecialchars($sizeFormatted) . '</td>';
    
    // Upload date
    echo '<td class="text-muted fs-7">' . htmlspecialchars($formattedDate) . '</td>';
    
    // Uploaded by
    echo '<td class="text-muted fs-7">' . htmlspecialchars($userName) . '</td>';
    
    // Actions
    echo '<td>';
    echo '<div class="d-flex align-items-center gap-2">';
    echo '<a href="' . htmlspecialchars($attachmentUrl) . '" target="_blank" class="btn btn-sm btn-icon btn-primary" title="Lihat">';
    echo '<i class="fad fa-eye fs-5"></i>';
    echo '</a>';
    
    // Download button for downloadable files
    if ($attachmentType != 7) { // Not external link
        $downloadUrl = str_replace('&download=1', '', $attachmentUrl) . '&download=1';
        echo '<a href="' . htmlspecialchars($downloadUrl) . '" class="btn btn-sm btn-icon btn-secondary" title="Muat Turun">';
        echo '<i class="fad fa-download fs-5"></i>';
        echo '</a>';
    }
    
    echo '</div>';
    echo '</td>';
    
    echo '</tr>';
}

/**
 * Render attachments in list view format
 */
function renderAttachmentsContainer($matchingAttachments, $config, $key, $detectedVersion) {
    echo '<div class="table-responsive">';
    echo '<table class="table table-hover align-middle gs-0 gy-3">';
    echo '<thead class="border-bottom border-gray-200">';
    echo '<tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">';
    echo '<th class="min-w-250px">Nama Fail</th>';
    echo '<th class="min-w-100px">Saiz</th>';
    echo '<th class="min-w-150px">Tarikh Muat Naik</th>';
    echo '<th class="min-w-100px">Dimuat Naik Oleh</th>';
    echo '<th class="min-w-100px text-end">Tindakan</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    foreach ($matchingAttachments as $index => $attach) {
        renderAttachmentItem($attach, $config, $key, $index, $detectedVersion);
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}

?>

<!--begin::Attachments Layout-->
<div class="form d-flex flex-column flex-lg-row">
    <!--begin::File Structure Sidebar-->
    <div class="d-flex flex-column flex-lg-row-auto w-lg-300px mb-7 me-7 me-lg-10">
        <div class="card shadow-none border border-gray-300 border-dashed rounded">
           <span class="bg-gray-100 fs-lg fw-semibold p-4">Navigasi Fail</span>
            <!--begin::Card body-->
            <div class="card-body pt-0">
                <div class="d-flex flex-column gap-10">
                    <div id="jstree">
                        <ul>
                            <li data-tab="tab-wl" data-jstree='{ "opened" : true }'>
                                Projek
                                <ul>
                                    <li data-tab="tab-wl" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        Izin Lalu
                                    </li>
                                    <li data-tab="tab-permit" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        Permit Kerja
                                    </li>
                                    <li data-tab="tab-notice" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        Notis 
                                    </li>
                                    <li data-tab="tab-cpc" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        CPC
                                    </li>
                                    <li data-tab="tab-ccc" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        CCC
                                    </li>
                                    <li data-tab="tab-wc" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        Pemulangan Wang Cagaran
                                    </li>
                                </ul>
                            </li>
                            <li data-tab="tab-udm">
                                Ukur
                                <ul>
                                    <li data-tab="tab-udm" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        UDM
                                    </li>
                                    <li data-tab="tab-tmp" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        TMP
                                    </li>
                                    <li data-tab="tab-ab" data-jstree='{ "icon" : "fad fa-file text-gray-500 fs-2" }'>
                                        As Built
                                    </li>
                                </ul>
                            </li>
                            <li data-tab="tab-plan">
                                Pelan
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--end::Card body-->
        </div>
    </div>
    <!--end::File Structure Sidebar-->

    <!--begin::Content Area-->
    <div class="d-flex flex-column flex-lg-row-fluid gap-7 gap-lg-10">
        <div id="myTabContent">
            <?php 
            foreach ($tabConfigs as $key => $config) {
                $matchingRowsFound = false;
                $matchingAttachments = [];
                
                // Check for matching attachments
                if (!empty($attachments) && is_array($attachments)) {
                    foreach ($attachments as $attach) {
                        $attachPhase = $attach->phase ?? '';
                        if ($attachPhase === $config['phase']) {
                            $matchingRowsFound = true;
                            $matchingAttachments[] = $attach;
                        }
                    }
                }
                
                // Set current class for first tab (Izin Lalu/Wayleave)
                $currentClass = ($key === 'wl') ? ' current' : '';
                ?>
                
                <!--begin::Tab Content-->
                <div id="<?php echo $config['id'] ?>" class="doc-content<?php echo $currentClass ?>">
                    <div class="card shadow-none border border-gray-300 border-dashed rounded">
                        <?php if ($matchingRowsFound) { ?>
                            <!--begin::Header-->
                            <div class="bg-gray-100 p-4 d-flex justify-content-between align-items-center">
                                <span class="fs-lg fw-semibold">
                                    Senarai Lampiran (<?php echo htmlspecialchars($config['title']) ?>) 
                                    <span class="badge badge-light-primary ms-2"><?php echo count($matchingAttachments) ?></span>
                                </span>
                            </div>
                            <!--end::Header-->
                            
                            <div class="separator mb-5"></div>

                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <?php renderAttachmentsContainer($matchingAttachments, $config, $key, $detectedVersion); ?>
                            </div>
                            <!--end::Card body-->
                        <?php } else { ?>
                            <!--begin::Empty State-->
                            <div class="card-body pt-0">
                                <div class="row g-6 g-xl-9 mb-6 mb-xl-9 text-center">
                                    <div data-kt-search-element="empty" class="text-center">
                                        <div class="fw-semibold py-10">
                                            <div class="text-gray-600 fs-3 mb-2">Tiada Dokumen</div>
                                            <div class="text-muted fs-6">
                                                <?php echo htmlspecialchars($config['title']) ?>...
                                            </div>
                                        </div>
                                        <div class="text-center px-5">
                                            <img src="assets/media/illustrations/empty/Files.svg" alt="" class="w-100 h-200px" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Empty State-->
                        <?php } ?>
                    </div>
                </div>
                <!--end::Tab Content-->
            <?php } ?>
        </div>
    </div>
    <!--end::Content Area-->
</div>
<!--end::Attachments Layout-->

<style>
/* Custom styles for attachment list */
.attachment-item:hover {
    background-color: var(--bs-light) !important;
}

/* Table enhancements */
.table td {
    vertical-align: middle;
    border-top: 1px solid var(--bs-gray-200);
    padding: 1rem 0.75rem;
}

.table thead th {
    border-bottom: 2px solid var(--bs-gray-200);
    font-weight: 600;
}

/* Button hover effects */
.btn-icon:hover {
    transform: scale(1.05);
    transition: transform 0.2s ease;
}
</style>

<script>
// Enhanced jstree functionality
$(function () {
    // Initialize JSTree
    $('#jstree').jstree({
        "types" : {
            "default" : {
                "icon" : "fa fa-folder fs-2"
            }
        },
        "plugins": ["types"]
    }).on("select_node.jstree", function(event, node) {
        var tab_id = $(node.event.currentTarget).parent().attr('data-tab');
        if (tab_id) {
            $('.doc-content').removeClass('current');
            $("#" + tab_id).addClass('current');
        }
    });
});
</script>