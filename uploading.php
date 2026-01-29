<?php
    require("./php/conn.php");
    require("./php/functions.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");
	$str = "";
	if(isset($_FILES['images'])){
        for($count = 0; $count < count($_FILES['images']['name']); $count++){
            $extension = pathinfo($_FILES['images']['name'][$count], PATHINFO_EXTENSION);

            $new_name = $_FILES['images']['name'][$count];

            move_uploaded_file($_FILES['images']['tmp_name'][$count], '../assets/scanned_files/' . $new_name);
            if($_POST['table'] == "cash_exp_files"){
            	$conn->query("INSERT INTO cash_exp_files SET id = UUID(), cash_exp_id = '".$_POST['cash_exp_id']."', filename = '$new_name'");		
            }else if($_POST['table'] == "check_exp_files"){
                $conn->query("INSERT INTO check_exp_files SET id = UUID(), check_exp_id = '".$_POST['check_exp_id']."', filename = '$new_name'");      
            }
            
            
        }

        echo $str;
    }
	
?>
<?php 
   function convertImage($originalImage, $outputImage, $quality){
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