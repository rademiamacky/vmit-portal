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

	$qchk = "SELECT * FROM emp_hr_docs WHERE emp_id = '".$_POST['emp_id']."' AND hr_docs_id = '".$_POST['hr_docs_id']."' AND date_submitted = '".$_POST['date_submitted']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Employee with the same submission date and docs type already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}


	$query = "UPDATE emp_hr_docs SET 
        emp_id = '".$_POST['emp_id']."',
		hr_docs_id = '".$_POST['hr_docs_id']."',
		date_submitted = '".($_POST['date_submitted'] != "" ? date("Y-m-d", strtotime($_POST['date_submitted'])) : "1970-01-01")."',
        date_expire = '".($_POST['date_expire'] != "" ? date("Y-m-d", strtotime($_POST['date_expire'])) : "1970-01-01")."',
        emp_hr_docs_remarks = '".$_POST['emp_hr_docs_remarks']."',
        filename = '".$_POST['filename']."',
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
		