<?php
    require("./php/conn.php");
    require("./php/functions.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

	$qchk = "SELECT * FROM emp_income_type WHERE emp_id = '".$_POST['emp_id']."' AND income_type_id = '".$_POST['income_type_id']."' AND (effective_date_from BETWEEN '".$_POST['effective_date_from']."' AND '".$_POST['effective_date_to']."')";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Employee has still active similar income. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $qchk = "SELECT * FROM emp_income_type WHERE emp_id = '".$_POST['emp_id']."' AND income_type_id = '".$_POST['income_type_id']."' AND (effective_date_to BETWEEN '".$_POST['effective_date_from']."' AND '".$_POST['effective_date_to']."')";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Employee has still active similar income. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $ref_no = "";
    $qCheck = "SELECT MAX(ref_no) AS ref_no FROM emp_income_type WHERE ref_no LIKE '%EOI".date("ym")."%'";
    $rCheck = $conn->query($qCheck);
    if($rCheck->rowCount()>0){
        if($rowCheck = $rCheck->fetch(PDO::FETCH_ASSOC)){
            if($rowCheck['ref_no'] != ""){
                $subs = substr($rowCheck['ref_no'], -3, 3);
                $subs = $subs + 1;
                $ref_no = "EOI".date("ym"). str_pad($subs, '3', '0', STR_PAD_LEFT);
            }else{
                $ref_no = "EOI".date("ym"). "001";
            }
        }
    }
    else{
        $ref_no = "EOI".date("ym"). "001";
    }

	$query = "INSERT emp_income_type SET id = '".$_POST['id']."',
        ref_no = '".$ref_no."',
        emp_id = '".$_POST['emp_id']."',
		income_type_id = '".$_POST['income_type_id']."',
        trans_date = '".$_POST['trans_date']."',
        effective_date_from = '".$_POST['effective_date_from']."',
        effective_date_to = '".$_POST['effective_date_to']."',
        income_amount = '".str_replace(",","", $_POST['income_amount'])."',
        freq = '".$_POST['freq']."',
        remarks = '".$_POST['remarks']."',
        encoded_by_id = '".$_SESSION['login_id']."',
		date_log = NOW()";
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
		