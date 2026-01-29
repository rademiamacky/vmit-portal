<?php
    require("./php/conn.php");
    require("./php/functions.php");
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    if ( 0 < $_FILES['file']['error'] ) {
        echo 'Error: ' . $_FILES['file']['error'] . '<br>';
    }
    else {
        $path = $_FILES['file']['name'];
        $ext = pathinfo($path, PATHINFO_EXTENSION);

        $timestamp = time();
        $old_filename = $_FILES['file']['name'];
        $new_filename = $timestamp . '.' . $ext;
        if(move_uploaded_file($_FILES['file']['tmp_name'], 'uploads/' . $new_filename)){
            convertImage('uploads/' . $new_filename, 'uploads/' . $new_filename, 90);
            $str = array("filename" => $new_filename, "file_desc" => $old_filename);
            $result = json_encode($str);
            echo $result;
        }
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