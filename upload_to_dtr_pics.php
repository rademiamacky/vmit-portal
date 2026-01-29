<?php
   require("./php/conn.php");
   require("./php/functions.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = connect(CONN_STRING, USER, PASSWORD);
$conn->query("SET NAMES 'utf8'");
$conn->query("SET CHARACTER SET utf8");
   
   if ( 0 < $_FILES['file']['error'] ) {
        echo 'Error: ' . $_FILES['file']['error'] . '<br>';
    }
    else {
         $path = $_FILES['file']['name'];
         $ext = pathinfo($path, PATHINFO_EXTENSION);
         $new_filename = new_id($conn).".".$ext;
         if(move_uploaded_file($_FILES['file']['tmp_name'], '../emp-portal/dtr_pics/' . $new_filename)){
            echo $new_filename; 
         }
        
    }

?>