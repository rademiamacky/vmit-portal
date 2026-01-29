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

	$qchk = "SELECT * FROM ot_type WHERE code_ot_type = '".$_POST['code_ot_type']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Code already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $qchk = "SELECT * FROM ot_type WHERE name_ot_type = '".$_POST['name_ot_type']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Overtime name already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

	$rate_ot = ($_POST['rate_ot'] != "" ? $_POST['rate_ot'] : 0);

	$query = "UPDATE ot_type SET 
		code_ot_type = '".$_POST['code_ot_type']."',
		name_ot_type = '".$_POST['name_ot_type']."',
		rate_ot = '".$_POST['rate_ot']."',
        reg_ot = '".$_POST['reg_ot']."',
        res_day = '".$_POST['res_day']."',
        reg_hol = '".$_POST['reg_hol']."',
        spc_hol = '".$_POST['spc_hol']."',
        dbl_hol = '".$_POST['dbl_hol']."',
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
	echo $str;
?>
		