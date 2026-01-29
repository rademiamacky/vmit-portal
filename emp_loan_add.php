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

    $total_days = 0;
    $total_hrs = 0;

	$qchk = "SELECT * FROM emp_loan WHERE emp_id = '".$_POST['emp_id']."' AND loan_type_id = '".$_POST['loan_type_id']."' AND (effective_date_from BETWEEN '".$_POST['effective_date_from']."' AND '".$_POST['effective_date_to']."')";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "There is an existing loan application record that will be affected by your current 'Effectivity Date From' application. No record has been saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $qchk = "SELECT * FROM emp_loan WHERE emp_id = '".$_POST['emp_id']."' AND loan_type_id = '".$_POST['loan_type_id']."' AND (effective_date_to BETWEEN '".$_POST['effective_date_from']."' AND '".$_POST['effective_date_to']."')";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "There is an existing loan application record that will be affected by your current 'Effectivity Date To' application. No record has been saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}


    //CHECK DATE & TIME VALIDITY
    if($_POST['effective_date_from'] > $_POST['effective_date_to'] ){
        $result = array(
            'success' => false,
            'message' => "Invalid date range of leave application. No record has been saved."
            );
        $str = json_encode($result);
        echo $str; 
        exit;
    }

    

    $ref_no = "";
    $qCheck = "SELECT MAX(ref_no) AS ref_no FROM emp_loan WHERE ref_no LIKE '%ELO".date("ym")."%'";
    $rCheck = $conn->query($qCheck);
    if($rCheck->rowCount()>0){
        if($rowCheck = $rCheck->fetch(PDO::FETCH_ASSOC)){
            if($rowCheck['ref_no'] != ""){
                $subs = substr($rowCheck['ref_no'], -3, 3);
                $subs = $subs + 1;
                $ref_no = "ELO".date("ym"). str_pad($subs, '3', '0', STR_PAD_LEFT);
            }else{
                $ref_no = "ELO".date("ym"). "001";
            }
        }
    }
    else{
        $ref_no = "ELO".date("ym"). "001";
    }
    $ded_amort = (str_replace(",", "",$_POST['ded_amount']) / $_POST['pay_terms']);
    $ded_amort = str_replace(",","",$ded_amort);
    
	$query = "INSERT emp_loan SET id = '".$_POST['id']."',
        ref_no = '".$ref_no."',
        trans_date = '".$_POST['trans_date']."',
        emp_id = '".$_POST['emp_id']."',
		loan_type_id = '".$_POST['loan_type_id']."',
		effective_date_from = '".$_POST['effective_date_from']."',
        effective_date_to = '".$_POST['effective_date_to']."',
        ded_amount = '".str_replace(",", "",$_POST['ded_amount'])."',
        ded_amort = '".$ded_amort."',
        pay_terms = ".$_POST['pay_terms'].",
        freq = ".$_POST['freq'].",
        remarks = '".$_POST['remarks']."',
        approved_by_id = '".$_POST['approved_by_id']."',
        approved_by_id2 = '".$_POST['approved_by_id2']."',
        date_app = '".($_POST['date_app'] != "" ? $_POST['date_app'] : "1970-01-01")."',
        date_app2 = '".($_POST['date_app2'] != "" ? $_POST['date_app2'] : "1970-01-01")."',
        approved = '".($_POST['approved_by_id'] != "" ? "Y" : "")."',
        approved2 = '".($_POST['approved_by_id2'] != "" ? "Y" : "")."',
        reject_by_id = '".$_POST['reject_by_id']."',
        reject = '".($_POST['reject_by_id'] != "" ? "Y" : "")."',
        reject_reason = '".$_POST['reject_reason']."',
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
		