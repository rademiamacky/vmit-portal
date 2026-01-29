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

	$qchk = "SELECT * FROM emp_ob WHERE emp_id = '".$_POST['emp_id']."' AND (date_from BETWEEN '".$_POST['date_from']."' AND '".$_POST['date_to']."')";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "There is an existing records that will be affected with your current Date From application. No record has been saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $qchk = "SELECT * FROM emp_ob WHERE emp_id = '".$_POST['emp_id']."' AND (date_to BETWEEN '".$_POST['date_from']."' AND '".$_POST['date_to']."')";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "There is an existing records that will be affected with your current Date To application. No record has been saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
    //CHECK IF HAS SHIFT
    $shift_id = "";
    $qchk = "SELECT * FROM emp WHERE id = '".$_POST['emp_id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() == 0){
		$result = array(
				'success' => false,
				'message' => "Employee has no schedule detected. No record has been saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}else{
        if($rowChk = $rchk->fetch(PDO::FETCH_ASSOC)){
            $shift_id = $rowChk['shift_id'];
        }
    }

    //CHECK DATE & TIME VALIDITY
    if($_POST['date_from'] > $_POST['date_to'] ){
        $result = array(
            'success' => false,
            'message' => "Invalid date range of leave application. No record has been saved."
            );
        $str = json_encode($result);
        echo $str; 
        exit;
    }
    if($_POST['from_time'] > $_POST['to_time'] ){
        $result = array(
            'success' => false,
            'message' => "Invalid time range of leave application. No record has been saved."
            );
        $str = json_encode($result);
        echo $str; 
        exit;
    }
    //GET REST DAYS
    $rest_day1 = get_field_value($conn, $shift_id, "rest_day1", "shift");
    $rest_day2 = get_field_value($conn, $shift_id, "rest_day2", "shift");
    $am_in = get_field_value($conn, $shift_id, "am_in", "shift"); 
    $pm_out = get_field_value($conn, $shift_id, "pm_out", "shift"); 
    //GET TOTAL DAYS AND HRS
    if($_POST['date_from'] == $_POST['date_to'] ){
        $total_days = 1;

        $start = strtotime($_POST['from_time']);
        $end = strtotime($_POST['to_time']);
        $total_hrs = (($end - $start) / 60)/60;
        
        
    }else{
        $from_date = $_POST['date_from'];
        $to_date = $_POST['date_to'];
        while($from_date <= $to_date){
            $day = strtoupper(date('D', strtotime($from_date)));
            if($day != $rest_day1 && $day != $rest_day2){
                $total_days++;
            }
            
            $from_date = date('Y-m-d', strtotime($from_date . ' +1 day'));
        }
        $total_hrs = 8;
        
    }


    $ref_no = "";
    $qCheck = "SELECT MAX(ref_no) AS ref_no FROM emp_ob WHERE ref_no LIKE '%EOB".date("ym")."%'";
    $rCheck = $conn->query($qCheck);
    if($rCheck->rowCount()>0){
        if($rowCheck = $rCheck->fetch(PDO::FETCH_ASSOC)){
            if($rowCheck['ref_no'] != ""){
                $subs = substr($rowCheck['ref_no'], -3, 3);
                $subs = $subs + 1;
                $ref_no = "EOB".date("ym"). str_pad($subs, '3', '0', STR_PAD_LEFT);
            }else{
                $ref_no = "EOB".date("ym"). "001";
            }
        }
    }
    else{
        $ref_no = "EOB".date("ym"). "001";
    }

	$query = "INSERT emp_ob SET id = '".$_POST['id']."',
        ref_no = '".$ref_no."',
        trans_date = '".$_POST['trans_date']."',
        emp_id = '".$_POST['emp_id']."',
		date_from = '".$_POST['date_from']."',
        date_to = '".$_POST['date_to']."',
        from_time = '".$_POST['from_time']."',
        to_time = '".$_POST['to_time']."',
        total_days = ".$total_days.",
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
		