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

	$qchk = "SELECT * FROM emp_dtr WHERE emp_id = '".$_POST['emp_id']."' AND dtr_date = '".$_POST['dtr_date']."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Employee and DTR date already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
    //CHECK IF HAS SHIFT TAGGED
    $shift_id = "";
    $qchk = "SELECT * FROM emp WHERE id = '".$_POST['emp_id']."'";
	$rchk = $conn->query($qchk);
	if($rowchk = $rchk->fetch(PDO::FETCH_ASSOC)){
		$shift_id = $rowchk['shift_id'];
	}
    if($shift_id == ""){
        $result = array(
            'success' => false,
            'message' => "Employee has no shift detected. No record saved."
            );
        $str = json_encode($result);
        echo $str; 
        exit;
    }
    //CHECK TIME VALIDITY
    if($_POST['pm_out'] != ""){
        if($_POST['am_in'] > $_POST['pm_out'] ){
            $result = array(
                'success' => false,
                'message' => "Invalid time range. No record has been saved."
                );
            $str = json_encode($result);
            echo $str; 
            exit;
        }
    }
    //GET DTR SETUP
    $late_exempt = get_field_value($conn, $_POST['emp_id'],"late_exempt", "emp");
    $ut_exempt = get_field_value($conn, $_POST['emp_id'],"ut_exempt", "emp");
    $hrs_late = 0;
    $hrs_ut = 0;
    $shift_am_in = get_field_value($conn, $shift_id, "am_in", "shift");
    $shift_pm_out = get_field_value($conn, $shift_id, "pm_out", "shift");
    $shift_grace = get_field_value($conn, $shift_id, "grace", "shift");
    $shift_flexi = get_field_value($conn, $shift_id, "flexi", "shift");
    $am_in = $_POST['am_in'];
    $pm_out = $_POST['pm_out'];
    
    //COMPUTE LATE
    if($late_exempt != "Y"){
        if($am_in > $shift_am_in){
            $timeIn = $am_in; // Actual time in
            $scheduledTimeIn = $shift_am_in; // Scheduled time in

            // Convert time strings to timestamps
            $timeInTimestamp = strtotime($timeIn);
            $scheduledTimeInTimestamp = strtotime($scheduledTimeIn);

            // Calculate the time difference in seconds
            $timeDifference = $timeInTimestamp - $scheduledTimeInTimestamp;

            // Convert the time difference to minutes
            $timeDifferenceMinutes = round($timeDifference / 60);

            if($shift_grace < $timeDifferenceMinutes){
                $hrs_late = number_format($timeDifferenceMinutes/60, 2);
            }
            
        }
    }
    //COMPUTE UNDERTIME
    if($ut_exempt != "Y"){
        if($pm_out < $shift_pm_out){
            $timeOut = $pm_out; // Actual time in
            $scheduledTimeOut = $shift_pm_out; // Scheduled time in

            // Convert time strings to timestamps
            $timeOutTimestamp = strtotime($timeOut);
            $scheduledTimeOutTimestamp = strtotime($scheduledTimeOut);

            // Calculate the time difference in seconds
            $timeDifference = $scheduledTimeOutTimestamp - $timeOutTimestamp;

            // Convert the time difference to minutes
            $timeDifferenceMinutes = round($timeDifference / 60);

            $hrs_ut = number_format($timeDifferenceMinutes/60, 2);

        }
    }
    //CHECK IF FLEXI, get if service rendered is more then 8 hrs
    if($shift_flexi == "Y" && $_POST['pm_out'] != ""){
        $in = $am_in;
        $out = $pm_out; // Scheduled time in

        // Convert time strings to timestamps
        $timeInTimestamp = strtotime($in);
        $timeOutTimestamp = strtotime($out);

        // Calculate the time difference in seconds
        $timeDifference = $timeOutTimestamp - $timeInTimestamp;

        // Convert the time difference to minutes
        $timeDifferenceMinutes = round($timeDifference / 60);

        $totalHrs = number_format($timeDifferenceMinutes/60, 2);
        $totalHrs -= 1;
        if($totalHrs >= 8){
            $hrs_late = 0;
            $hrs_ut = 0;
        }
    }

	$query = "UPDATE emp_dtr SET 
        emp_id = '".$_POST['emp_id']."',
		dtr_date = '".$_POST['dtr_date']."',
        shift_id = '".$shift_id."',
        am_in = '".$_POST['am_in']."',
        pm_out = '".$_POST['pm_out']."',
        hrs_late = '".$hrs_late."',
        hrs_ut = '".$hrs_ut."',
        ip_address = '',
        location_log = '".$_POST['location_log']."',
        filename = '".$_POST['filename']."',
        filename2 = '".$_POST['filename2']."',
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
		