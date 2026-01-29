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

	$qchk = "SELECT * FROM emp_leave_type WHERE emp_id = '".$_POST['emp_id']."' AND leave_type_id = '".$_POST['leave_type_id']."' AND (date_leave_from BETWEEN '".$_POST['date_leave_from']."' AND '".$_POST['date_leave_to']."')";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "There is an existing records that will be affected with your current Date Leave From application. No record has been saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $qchk = "SELECT * FROM emp_leave_type WHERE emp_id = '".$_POST['emp_id']."' AND leave_type_id = '".$_POST['leave_type_id']."' AND (date_leave_to BETWEEN '".$_POST['date_leave_from']."' AND '".$_POST['date_leave_to']."')";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "There is an existing records that will be affected with your current Date Leave To application. No record has been saved."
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
    if($_POST['date_leave_from'] > $_POST['date_leave_to'] ){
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
    if($_POST['date_leave_from'] == $_POST['date_leave_to'] ){
        $total_days = 1;

        $start = strtotime($_POST['from_time']);
        $end = strtotime($_POST['to_time']);
        $total_hrs = (($end - $start) / 60)/60;
        if($total_hrs < 8){
            $total_days = $total_hrs / 8;
        }
        
    }else{
        $from_date = $_POST['date_leave_from'];
        $to_date = $_POST['date_leave_to'];
        while($from_date <= $to_date){
            $day = strtoupper(date('D', strtotime($from_date)));
            if($day != $rest_day1 && $day != $rest_day2){
                $total_days++;
            }
            
            $from_date = date('Y-m-d', strtotime($from_date . ' +1 day'));
        }
        $total_hrs = 8;
        
    }
    //get leave credits
    $leave_cred = 0;
    if($_POST['leave_type_id'] == "e0984448-1ebf-11ee-9d65-3cecef31c47c"){
                $leave_cred = "";
                //GET DATE REGULARIZED
                $date_reg = get_field_value($conn, $_POST['emp_id'], "date_reg", "emp");
                if($date_reg != "" &&  $date_reg != "1970-01-01"){
                    $reg_year = date("Y", strtotime($date_reg));
                    if(date("Y") > $reg_year){ //If not the same year of regularization
                        $leave_cred = $monthNumber = date('n');
                    }else{
                        $start = new DateTime($date_reg);

                        // Get current date
                        $now = new DateTime(); // or set manually: new DateTime('2025-07-19')

                        // Calculate difference
                        $diff = $start->diff($now);

                        // Total months passed (years * 12 + months) + 1 to include the start month
                        $leave_cred = ($diff->y * 12 + $diff->m) + 1;
                    }
                    
                    $leave_cred = number_format($leave_cred, 2);
                }else{
                    
                    $result = array(
                        'success' => false,
                        'message' => "This leave type requires date of regularization, save one first. No record has been saved."
                        );
                    $str = json_encode($result);
                    echo $str; 
                    exit;
                }
    }else if ($_POST['leave_type_id'] == "ede8ca84-1ebf-11ee-9d65-3cecef31c47c"){ //GET SL
                
                //GET DATE REGULARIZED
                $date_reg = get_field_value($conn, $_POST['emp_id'], "date_reg", "emp");
                if($date_reg != "" && $date_reg != null && $date_reg != "1970-01-01"){
                    $reg_date = new DateTime($date_reg);
                    $today = new DateTime();
                    
                    // Get the day and month of regularization for SL cycle
                    $reg_day = (int)$reg_date->format('d');
                    $reg_month = (int)$reg_date->format('n');
                    $current_year = (int)$today->format('Y');
                    $current_month = (int)$today->format('n');
                    $current_day = (int)$today->format('d');
                    
                    // Calculate first anniversary date
                    $first_anniversary = clone $reg_date;
                    $first_anniversary->modify('+1 year');
                    
                    // Check if we're still in the first year (before first anniversary)
                    if($today < $first_anniversary){
                        // First year - 1 credit on first day of reg + 1 credit per completed month
                        $diff = $reg_date->diff($today);
                        $leave_cred = $diff->m + ($diff->y * 12) + 1; // +1 for first day credit on date_reg
                        
                        // Cycle is from reg_date to first_anniversary - 1 day
                        $date_from = $reg_date->format('Y-m-d');
                        $cycle_end = clone $first_anniversary;
                        $cycle_end->modify('-1 day');
                        $date_to = $cycle_end->format('Y-m-d');
                    } else {
                        // After first anniversary - automatic 12 credits
                        $leave_cred = 12;
                        
                        // Determine the current cycle (anniversary to anniversary)
                        if ($current_month > $reg_month || ($current_month == $reg_month && $current_day >= $reg_day)) {
                            $cycle_start_year = $current_year;
                        } else {
                            $cycle_start_year = $current_year - 1;
                        }
                        
                        // Create cycle start date
                        $cycle_start = new DateTime($cycle_start_year . '-' . str_pad($reg_month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($reg_day, 2, '0', STR_PAD_LEFT));
                        $date_from = $cycle_start->format('Y-m-d');
                        
                        $cycle_end = clone $cycle_start;
                        $cycle_end->modify('+1 year -1 day');
                        $date_to = $cycle_end->format('Y-m-d');
                    }
                    
                    $leave_cred = number_format($leave_cred, 2);
                    
                }else{
                    $result = array(
                        'success' => false,
                        'message' => "This leave type requires date of regularization, save one first. No record has been saved."
                        );
                    $str = json_encode($result);
                    echo $str; 
                    exit;
                }

                
    }else{
        $qchk = "SELECT * FROM emp_leave_type_cred WHERE emp_id = '".$_POST['emp_id']."' AND leave_type_id = '".$_POST['leave_type_id']."' AND leave_year = '".date("Y")."'";
        $rchk = $conn->query($qchk);
        if($rchk->rowCount() > 0){
            if($rowChk = $rchk->fetch(PDO::FETCH_ASSOC)){
                $leave_cred = $rowChk['leave_credits'];
            }
        }else{
            $result = array(
                'success' => false,
                'message' => "Employee has no credit on the chosen leave type. No record has been saved."
                );
            $str = json_encode($result);
            echo $str; 
            exit;
            
        }
    }

    
    //CHECK PAST RECORD THAT IS STILL PENDING FOR APPROVAL
    $qchk = "SELECT * FROM emp_leave_type WHERE emp_id = '".$_POST['emp_id']."' AND leave_type_id = '".$_POST['leave_type_id']."' AND YEAR(date_leave_from) = '".date("Y")."' AND (approved != 'Y' OR approved2 != 'Y') AND reject != 'Y'";
    $rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
            'success' => false,
            'message' => "A pending for approval leave application for the chosen leave type has been detected. No record has been saved."
            );
        $str = json_encode($result);
        echo $str; 
        exit;
	}

    //CHECK PAST RECORDS
    $leave_rem = 0;
    $leave_accum = 0;
    $qchk = "SELECT SUM(total_days) AS total FROM emp_leave_type WHERE emp_id = '".$_POST['emp_id']."' AND leave_type_id = '".$_POST['leave_type_id']."' AND YEAR(date_leave_from) = '".date("Y")."' AND approved = 'Y' AND approved2 = 'Y' AND reject !='Y'";
    $rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		if($rowChk = $rchk->fetch(PDO::FETCH_ASSOC)){
            $leave_accum = $rowChk['total'];
            if($leave_accum > 0){
                $leave_rem = $leave_cred - $leave_accum;
            }else{
                $leave_accum = 0;
                $leave_rem = $leave_cred;
            }
            
        }
	}
    //IF EXCEED LEAVE CREDITS/REMAING
    if($total_days > $leave_rem ) {
               $result = array(
                    'success' => false,
                    'message' => "The leave you are about to file will exceed the maximum leave credits or has already reached the maximum leave credits. No record has been saved."
                    );
                $str = json_encode($result);
                echo $str; 
                exit;
    }

    

    $ref_no = "";
    $qCheck = "SELECT MAX(ref_no) AS ref_no FROM emp_leave_type WHERE ref_no LIKE '%ELV".date("ym")."%'";
    $rCheck = $conn->query($qCheck);
    if($rCheck->rowCount()>0){
        if($rowCheck = $rCheck->fetch(PDO::FETCH_ASSOC)){
            if($rowCheck['ref_no'] != ""){
                $subs = substr($rowCheck['ref_no'], -3, 3);
                $subs = $subs + 1;
                $ref_no = "ELV".date("ym"). str_pad($subs, '3', '0', STR_PAD_LEFT);
            }else{
                $ref_no = "ELV".date("ym"). "001";
            }
        }
    }
    else{
        $ref_no = "ELV".date("ym"). "001";
    }

	$query = "INSERT emp_leave_type SET id = '".$_POST['id']."',
        ref_no = '".$ref_no."',
        trans_date = '".$_POST['trans_date']."',
        emp_id = '".$_POST['emp_id']."',
		leave_type_id = '".$_POST['leave_type_id']."',
		date_leave_from = '".$_POST['date_leave_from']."',
        date_leave_to = '".$_POST['date_leave_to']."',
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
		