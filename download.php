<?php
// Get the filename and folder from the query parameters
$filename = $_GET['filename'];
$folder = $_GET['folder'];
$filePath = "uploads/" . $folder . "/" . $filename;

// Check if the file exists
if (file_exists($filePath)) {
    // Set the appropriate headers to trigger a file download
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
    header('Content-Length: ' . filesize($filePath));

    // Read the file and output its content
    readfile($filePath);
    exit;
} else {
    echo "File not found.". $filePath;
}
?>
