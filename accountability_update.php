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

    $query = "UPDATE accountability SET 
        trans_date = '".$_POST['trans_date']."',
		asset_location_id = '".$_POST['asset_location_id']."',
		emp_id = '".$_POST['emp_id']."',
        issued_to = '".$_POST['issued_to']."',
        use_type = '".$_POST['use_type']."',
        issued_by_id = '".$_POST['issued_by_id']."',
        received_by = '".$_POST['received_by']."',
        remarks = '".$_POST['remarks']."',
        encoded_by_id = '".$_SESSION['login_id']."',
		date_log = NOW()
        WHERE id = '".$_POST['id']."'";
	$res = $conn->query($query);
	try{
		$result = array(
				'success' => true,
				'message' => "Record saved successfully."
				);
		$str = json_encode($result);
		
	}catch(PDOException $e){
		$result = array(
				'success' => false,
				'message' => "Error saving. ". $e
				);
		$str = json_encode($result);
		
	}
	$conn->query("INSERT error_log SET id = UUID(), query_log ='".urlencode($query)."', error_log = 'added in accountability', login_id = '".$_SESSION['login_id']."', date_log = '".date("Y-m-d H:i:s")."'");
	echo $str;
?>