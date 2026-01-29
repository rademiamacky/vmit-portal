<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_FILES['file'])){
    if ( 0 < $_FILES['file']['error'] ) {
        echo 'Error: ' . $_FILES['file']['error'] . '<br>';
    }
    else {
         $path = $_FILES['file']['name'];
         $ext = pathinfo($path, PATHINFO_EXTENSION);
         $filename = $_POST['emp_id'].".".$ext;
         if(move_uploaded_file($_FILES['file']['tmp_name'], 'assets/images/' . $filename)){
            convertImage('assets/images/' . $filename, 'assets/images/' . $filename, 90);
            echo $filename; 
         }
        
    }
}else{
    if ( 0 < $_FILES['file2']['error'] ) {
        echo 'Error: ' . $_FILES['file2']['error'] . '<br>';
    }
    else {
         $path = $_FILES['file2']['name'];
         $ext = pathinfo($path, PATHINFO_EXTENSION);
         $filename = $_POST['emp2_id']."_dig.".$ext;
         if(move_uploaded_file($_FILES['file2']['tmp_name'], 'assets/images/' . $filename)){
            convertImage('assets/images/' . $filename, 'assets/images/' . $filename, 90);
            echo $filename; 
         }
        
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