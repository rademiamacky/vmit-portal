<?php
    require("./php/conn.php");
    require("./php/functions.php");
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    if (!empty($_FILES['files']['name'][0])) {
        foreach ($_FILES['files']['name'] as $key => $filename) {
            if ($_FILES['files']['error'][$key] === UPLOAD_ERR_OK) {
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $timestamp = time();
                $new_filename = $timestamp . '_' . $key . '.' . $ext;
                if (move_uploaded_file($_FILES['files']['tmp_name'][$key], 'uploads/' . $new_filename)) {
                    convertImage('uploads/' . $new_filename, 'uploads/' . $new_filename, 90);
                    $uploaded_files[] = array("filename" => $new_filename, "file_desc" => $filename);
                    
                }
            } else {
                echo 'Error: ' . $_FILES['files']['error'][$key] . '<br>';
            }
        }
    
        echo json_encode($uploaded_files);
    }

?>
<?php 
   function convertImage($originalImage, $outputImage, $quality)
{
    // jpg, png, gif or bmp?
    $exploded = explode('.',$originalImage);
    $ext = $exploded[count($exploded) - 1]; 

    if (preg_match('/jpg|jpeg/i',$ext))
        $imageTmp=imagecreatefromjpeg($originalImage);
    else if (preg_match('/png/i',$ext))
        $imageTmp=imagecreatefrompng($originalImage);
    else if (preg_match('/gif/i',$ext))
        $imageTmp=imagecreatefromgif($originalImage);
    else if (preg_match('/bmp/i',$ext))
        $imageTmp=imagecreatefrombmp($originalImage);
    else
        return 0;

    // quality is a value from 0 (worst) to 100 (best)
    imagejpeg($imageTmp, $outputImage, $quality);
    imagedestroy($imageTmp);

    return 1;
}

?>