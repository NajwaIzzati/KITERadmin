<?php
$file = base64_decode($_GET['file']);

// Decode URL only if it's encoded
if (preg_match('/%[0-9A-Fa-f]{2}/', $file)) {
    $file = urldecode($file);
}

// Parse the URL into components
$parsed_url = parse_url($file);

// Extract the path and query
$path = $parsed_url['path'];
$query = isset($parsed_url['query']) ? '?' . $parsed_url['query'] : '';

// Find the last part of the path (after the last '/')
$path_parts = pathinfo($path);
$directory = $path_parts['dirname']; // Directory path
$filename = $path_parts['basename']; // File name

if (!empty($_GET['filename'])) {
    $file_name = $_GET['filename'];
} else {
    $file_name = $filename;
}

// Encode the filename
$encoded_filename = rawurlencode($filename);

// Reassemble the URL with the encoded filename and original query parameters
$encoded_url = $parsed_url['scheme'] . '://' . $parsed_url['host'] . $directory . '/' . $encoded_filename . $query;

// Serve ZIP file only if requested explicitly via a specific parameter
if ($_GET['mime'] === 'application/zip' && isset($_GET['download'])) {
    // Set headers for download when explicitly requested (with download=1 in the query)
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $file_name . '"');
    header('Content-Transfer-Encoding: binary');
    header('Accept-Ranges: bytes');
} elseif ($_GET['mime'] === 'application/zip') {
    // If ZIP file is not requested for download, simply return a message
    echo "Please click the download button to download the ZIP file.";
    exit; // Stop further script execution
} else {
    // For other file types (e.g., PDFs), serve inline
    header("Content-Type: " . htmlspecialchars($_GET['mime'], ENT_QUOTES, 'UTF-8'));
    header('Content-Disposition: inline; filename="' . $file_name . '"');
    header('Content-Transfer-Encoding: binary');
    header('Accept-Ranges: bytes');
}

// Create a stream context with options to disable SSL verification
$options = [
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
    ],
];

$context = stream_context_create($options);

// Use the stream context with readfile
readfile($encoded_url, false, $context);