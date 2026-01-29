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

	$str = "";
    $pay_period_id = $_POST['pay_period_id'];
    $date_from = get_field_value($conn, $pay_period_id, "payroll_from", "pay_period");
    $date_to = get_field_value($conn, $pay_period_id, "payroll_to", "pay_period");
    $pay_group_arr = array();

    //GET SELECTED PAY GROUPS
    $query = "SELECT * FROM pay_group";
    $res = $conn->query($query);
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        if(isset($_POST[$row['id']])){
            array_push($pay_group_arr, $row['id']);
            //DELETE TO OVERWRITE
            $conn->query("DELETE FROM time_record WHERE pay_period_id = '".$pay_period_id."' AND pay_group_id = '".$row['id']."'");
        }
    }
    if(count($pay_group_arr) == 0){
        $str = "<br/><div class='col-lg-12 alert alert-danger'>No pay group selected.</div>";
        echo $str;
        exit;
    }

    for($x=0; $x<count($pay_group_arr);$x++){
        $query = "SELECT * FROM emp WHERE pay_group_id = '".$pay_group_arr[$x]."' AND active = 'Y' ORDER BY lname";
        $res = $conn->query($query);
        while($row = $res->fetch(PDO::FETCH_ASSOC)){
            $days_leave = 0;
            $days_in = 0;
            $days_abs = 0;
            $days_reg_hol = 0;
            $days_spc_hol = 0;
            $hrs_late = 0;
            $hrs_ut = 0;
            $frequency = get_field_value($conn, $row['pay_group_id'], "frequency", "pay_group");
            $rest_day1 = get_field_value($conn, $row['shift_id'], "rest_day1", "shift");
            $rest_day2 = get_field_value($conn, $row['shift_id'], "rest_day2", "shift");
            $reg_ot_hrs = 0;
            $rest_ot_hrs = 0;
            $reg_hol_ot_hrs = 0;
            $spc_hol_ot_hrs = 0;
            $dbl_hol_ot_hrs = 0;

            //ITERATE CUTOFF
            $date_tmp = $date_from;
            while($date_tmp <= $date_to){
                //CHECK EMP DTR
                $qChk = "SELECT * FROM emp_dtr WHERE emp_id = '".$row['id']."' AND dtr_date = '".$date_tmp."'";
                $rChk = $conn->query($qChk);
                if($rChk->rowCount() > 0){
                    if($rowchk = $rChk->fetch(PDO::FETCH_ASSOC) ){
                        //CHECK IF HOLIDAY
                        $cnt = get_count($conn, "holiday", "id", " date_holiday = '".$date_tmp."'");
                        if($cnt > 0){
                            if($row['w_hol'] == "Y"){ //ADDED JUL 20, 2023
                                $hol_type = get_field_value_where($conn, "hol_type", "holiday", " date_holiday = '".$date_tmp."' ");
                                if($hol_type == "REG"){
                                    $days_reg_hol++;
                                }else{
                                    $days_spc_hol++;
                                }
                            }else{
                                $days_in++;
                            }
                            
                        }else{
                            $days_in++; //CONSIDER AS NORMAL DAY
                        }
                        if($rowchk['hrs_late'] > 0 && $row['late_exempt'] != "Y"){
                           //CHECK IF WITH O.B.
                           $cnt = get_count($conn, "emp_ob", "id", " ('".$date_tmp."' BETWEEN date_from AND date_to) 
                                AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' ");
                           if($cnt == 0){ // no o.b. detected, check leave
                                $cnt = get_count($conn, "emp_leave_type", "id", " ('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) 
                            AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' ");
                                if($cnt > 0){
                                    $leave_cnt += get_sum($conn, "emp_leave_type", "total_days", "('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) 
                                    AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' ");
                                    if($leave_cnt > 1){
                                        $days_leave++;
                                    }else{
                                        $days_leave += 0.5;
                                    }
                                }else{
                                    $hrs_late += $rowchk['hrs_late'];
                                }
                                
                           } 
                        }
                        //GET UT
                        if($rowchk['hrs_ut'] > 0 && $row['ut_exempt'] != "Y"){
                            //CHECK IF WITH O.B.
                            $cnt = get_count($conn, "emp_ob", "id", " ('".$date_tmp."' BETWEEN date_from AND date_to) 
                                AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' ");
                            if($cnt == 0){ // no o.b. detected, check emp_leave_type
                                $cnt_ = get_count($conn, "emp_leave_type", "id", " ('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) 
                                AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' ");
                                if($cnt_ > 0){
                                    $leave_cnt = get_sum($conn, "emp_leave_type", "total_days", "('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) 
                                    AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' ");
                                    if($leave_cnt > 1){
                                        $days_leave++;
                                    }else{
                                        $days_leave += 0.5;
                                    }
                                }else{ //still no leave
                                    $hrs_ut += $rowchk['hrs_ut'];
                                } 
                            }                         
                        }
                        //CHECK IF HAS OT
                        $cnt = get_count($conn, "emp_ot", "id", " ot_date = '".$date_tmp."'
                                AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' ");
                        if($cnt > 0){
                            $ot_type_id = get_field_value_where($conn, "ot_type_id", "emp_ot", " ot_date = '".$date_tmp."' AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' LIMIT 1");
                            $total_hrs = get_field_value_where($conn, "total_hrs", "emp_ot", " ot_date = '".$date_tmp."' AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' LIMIT 1");
                            $reg_ot = get_field_value($conn, $ot_type_id, "reg_ot", "ot_type");
                            $reg_hol = get_field_value($conn, $ot_type_id, "reg_hol", "ot_type");
                            $spc_hol = get_field_value($conn, $ot_type_id, "spc_hol", "ot_type");
                            $dbl_hol = get_field_value($conn, $ot_type_id, "dbl_hol", "ot_type");
                            $res_day = get_field_value($conn, $ot_type_id, "res_day", "ot_type");
                            if($reg_ot == "Y"){
                                $reg_ot_hrs += $total_hrs;
                            }else if($reg_hol == "Y"){
                                $reg_hol_ot_hrs += $total_hrs;
                            }else if($spc_hol == "Y"){
                                $spc_hol_ot_hrs += $total_hrs;
                            }else if($dbl_hol == "Y"){
                                $dbl_hol_ot_hrs += $total_hrs;
                            }else if($res_day == "Y"){
                                $rest_ot_hrs += $total_hrs;
                            }
                            
                        }
                    }
                }else{ 
                    $day = strtoupper(date('D', strtotime($date_tmp)));
                    if($day != $rest_day1 && $day != $rest_day2){ //DID NOT FALL AS REST DAY
                        //CHECK IF on leave
                        $cnt = get_count($conn, "emp_leave_type", "id", " ('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y'");
                        if($cnt > 0){ //check if with pay
                            $leave_type_id = get_field_value_where($conn, "leave_type_id", "emp_leave_type", "('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' LIMIT 1");
                            $total_days = get_field_value_where($conn, "total_days", "emp_leave_type", "('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' LIMIT 1");
                            $ref_no = get_field_value_where($conn, "ref_no", "emp_leave_type", "('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) AND emp_id = '".$row['id']."' AND approved = 'Y' AND approved2 = 'Y' LIMIT 1");
                            
                            $w_pay = get_field_value($conn, $leave_type_id, "w_pay", "leave_type");
                            if($w_pay == "Y"){
                                if($total_days >= 1){
                                    $days_leave++;
                                }else if($total_days >= 0.51){
                                    $days_leave++;
                                }else if($total_days <= 0.50){
                                    $days_leave += 0.5;
                                }
                                //echo $row['lname'] . " - ".$ref_no . " ". $total_days . " - " . $days_leave ."<br/>";
                            }else{
                                if($frequency != "Daily" && $frequency != "Weekly"){
                                    $days_abs++;
                                }
                                
                                
                            }
                        }else{ //check if o.b.
                            //CHECK IF WITH O.B.
                            $cnt = get_count($conn, "emp_ob", "id", " ('".$date_tmp."' BETWEEN date_from AND date_to) 
                                AND emp_id = '".$row['id']."'  AND approved = 'Y' AND approved2 = 'Y' ");
                            if($cnt == 0){ // no o.b. detected
                                 
                                 //CONSIDER AS ABSENT IF NOT DTR EXEMPT
                                if($row['dtr_exempt'] == "N"){
                                    if($frequency != "Daily" && $frequency != "Weekly"){
                                        $days_abs++;
                                    }
                                    echo $row['lname'] . " ". $row['fname']. " ".$date_tmp . $row['dtr_exempt']. "  <br/>";
                                }
                                
                            } else { //CONSIDER AS IN
                                $days_in++;
                            }
                        }
                    }
                }
                
                $date_tmp = date('Y-m-d', strtotime("+1 day", strtotime($date_tmp)));
            }


            $qInsert = "INSERT time_record SET id = UUID(), emp_id = '".$row['id']."',
                pay_period_id ='".$pay_period_id."',
                pay_group_id = '".$pay_group_arr[$x]."',
                days_in = '".$days_in."',
                days_abs = '".$days_abs."',
                days_leave = '".$days_leave."',
                days_reg_hol = '".$days_reg_hol."',
                days_spc_hol = '".$days_spc_hol."',
                reg_ot = '".$reg_ot_hrs."',
                rest_ot = '".$rest_ot_hrs."',
                reg_hol_ot = '".$reg_hol_ot_hrs."',
                spc_hol_ot = '".$spc_hol_ot_hrs."',
                dbl_hol_ot = '".$dbl_hol_ot_hrs."',
                late_hrs = '".$hrs_late."',
                ut_hrs = '".$hrs_ut."'";
            $conn->query($qInsert);
        }
    }

	//echo $str;
?>