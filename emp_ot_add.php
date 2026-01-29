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

	$qchk = "SELECT * FROM emp_ot WHERE emp_id = '".$_POST['emp_id']."' AND ot_date = '".$_POST['ot_date']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Employee with the same OT date already exists. No record has been saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}


    //CHECK TIME VALIDITY
    if($_POST['from_time'] > $_POST['to_time'] ){
        $result = array(
            'success' => false,
            'message' => "Invalid time range of leave application. No record has been saved."
            );
        $str = json_encode($result);
        echo $str; 
        exit;
    }


    //CHECK OT TYPE IF HOLIDAY
    $ot_date = $_POST['ot_date'];
    $ot_type_id = "";
    $reg_ot = "N";
    $reg_hol = "N";
    $spc_hol = "N";
    $dbl_hol = "N";
    $res_day = "N";

    //GET IF HOLIDAY
    $qchk = "SELECT * FROM holiday WHERE date_holiday = '".$ot_date."'";
    $rchk = $conn->query($qchk);
    if($rchk->rowCount() > 0){
        if($rowchk = $rchk->fetch(PDO::FETCH_ASSOC)){
            if($rowchk['hol_type'] == "REG"){
                $reg_hol = "Y";
            }else{
                $spc_hol = "Y";
            }
        }
    }
    //GET IF REST DAY OT
    $shift_id = get_field_value($conn, $_POST['emp_id'], "shift_id", "emp");
    $restDay1 = get_field_value($conn, $shift_id, "rest_day1", "shift");
    $restDay2 = get_field_value($conn, $shift_id, "rest_day2", "shift");
    $restDay1 = strtoupper($restDay1);
    $restDay2 = strtoupper($restDay2);
    $day = date("D", strtotime($_POST['ot_date']));
    if($day == $restDay1 || $day == $restDay2){
        $res_day = "Y";
    }
    //GET OT_TYPE_ID
    $qchk = "SELECT * FROM ot_type WHERE reg_ot = '".$reg_ot."' AND reg_hol = '".$reg_hol."' AND spc_hol = '".$spc_hol."' AND dbl_hol = '".$dbl_hol."' AND res_day = '".$res_day."'";
    $rchk = $conn->query($qchk);
    if($rchk->rowCount() > 0){
        if($rowchk = $rchk->fetch(PDO::FETCH_ASSOC)){
            $ot_type_id = $rowchk['id'];
        }
    }
    if($ot_type_id == ""){ //GET REGULAR OT
            $qchk = "SELECT * FROM ot_type WHERE reg_ot = 'Y' AND reg_hol = 'N' AND spc_hol = 'N' AND dbl_hol = 'N' AND res_day = 'N'";
        $rchk = $conn->query($qchk);
        if($rchk->rowCount() > 0){
            if($rowchk = $rchk->fetch(PDO::FETCH_ASSOC)){
                $ot_type_id = $rowchk['id'];
            }
        }
    }
    
    //COMPUTE HRS
    $start = strtotime($_POST['from_time']);
    $end = strtotime($_POST['to_time']);
    $total_hrs = (($end - $start) / 60)/60;

    $ref_no = "";
    $qCheck = "SELECT MAX(ref_no) AS ref_no FROM emp_ot WHERE ref_no LIKE '%EOT".date("ym")."%'";
    $rCheck = $conn->query($qCheck);
    if($rCheck->rowCount()>0){
        if($rowCheck = $rCheck->fetch(PDO::FETCH_ASSOC)){
            if($rowCheck['ref_no'] != ""){
                $subs = substr($rowCheck['ref_no'], -3, 3);
                $subs = $subs + 1;
                $ref_no = "EOT".date("ym"). str_pad($subs, '3', '0', STR_PAD_LEFT);
            }else{
                $ref_no = "EOT".date("ym"). "001";
            }
        }
    }
    else{
        $ref_no = "EOT".date("ym"). "001";
    }

	$query = "INSERT emp_ot SET id = '".$_POST['id']."',
        ref_no = '".$ref_no."',
        ot_date = '".$_POST['ot_date']."',
        emp_id = '".$_POST['emp_id']."',
		ot_type_id = '".$ot_type_id."',
		from_time = '".$_POST['from_time']."',
        to_time = '".$_POST['to_time']."',
        total_hrs = ".$total_hrs.",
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
		