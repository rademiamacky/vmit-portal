<?php
// Function to recursively add files to the zip
function addFilesToZip($folderPath, &$zipArchive, $folderName) {
    $files = scandir($folderPath);
    foreach ($files as $file) {
        if ($file == '.' || $file == '..') {
            continue;
        }
        $filePath = $folderPath . DIRECTORY_SEPARATOR . $file;
        if (is_dir($filePath)) {
            // If it's a directory, recursively add its content
            addFilesToZip($filePath, $zipArchive, $folderName . DIRECTORY_SEPARATOR . $file);
        } else {
            // If it's a file, add it to the zip archive
            $zipArchive->addFile($filePath, $folderName . DIRECTORY_SEPARATOR . $file);
        }
    }
}

// Script to create a zip file and download it
$folderToZip = 'uploads/'.$_GET['id']; // Path to the folder you want to zip
$zipFileName = basename($folderToZip) . '.zip'; // Name of the zip file
$tempZipFile = tempnam(sys_get_temp_dir(), $zipFileName); // Temporary file

$zip = new ZipArchive();
if ($zip->open($tempZipFile, ZipArchive::CREATE) === TRUE) {
    addFilesToZip($folderToZip, $zip, basename($folderToZip));
    $zip->close();

    // Set headers to trigger download
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $zipFileName . '"');
    header('Content-Length: ' . filesize($tempZipFile));

    // Read the file and output its content
    readfile($tempZipFile);

    // Delete the temporary file
    unlink($tempZipFile);
} else {
    echo 'Failed to create zip file.';
}
exit;
?>
