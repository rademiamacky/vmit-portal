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
    $payroll_date = get_field_value($conn, $pay_period_id, "payroll_date", "pay_period");
    $pay_freq = select_value_by_id($conn, $pay_period_id, "freq","pay_period");
    $w_13th_mo = select_value_by_id($conn, $pay_period_id, "w_13th_mo","pay_period");

    $pay_group_arr = array();

    //GET SELECTED PAY GROUPS
    $query = "SELECT * FROM pay_group";
    $res = $conn->query($query);
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        if(isset($_POST[$row['id']])){
            array_push($pay_group_arr, $row['id']);
            //DELETE TO OVERWRITE
            $conn->query("DELETE FROM payroll WHERE pay_period_id = '".$pay_period_id."' 
            AND pay_group_id = '".$row['id']."'  AND locked != 'Y'");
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
            $basic_pay = 0;
            $reg_hol_pay = 0;
            $spc_hol_pay = 0;
            $leave_pay = 0;
            $ot_pay = 0;
            $other_income = 0;
            $pay_13th = 0;
            $gross_pay = 0;
            $late_ded = 0;
            $ut_ded = 0;
            $absences_ded = 0;
            $loans_ded = 0;
            $other_ded = 0;
            $sss_ee = 0;
            $sss_er = 0;
            $sss_ec_ee = 0;
            $sss_ec_er = 0;
            $sss_wisp_ee = 0;
            $sss_wisp_er = 0;
            $phic_ee = 0;
            $phic_er = 0;
            $hdmf_ee = 0;
            $hdmf_er = 0;
            $wtax = 0;
            $net_pay = 0;
            $month_rate = 0;
            $day_rate = 0;
            $allowance = $row['allowance'];

            $month_rate = $row['month_rate'];
            $day_rate = $row['day_rate'];
            $hr_rate = $day_rate / 8;
            $frequency = select_value_by_id($conn, $row['pay_group_id'], "frequency", "pay_group");
            

            //GET TIME RECORDS
            $days_in = get_field_value_where($conn, "days_in", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $days_reg_hol = get_field_value_where($conn, "days_reg_hol", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $days_spc_hol = get_field_value_where($conn, "days_spc_hol", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $days_leave = get_field_value_where($conn, "days_leave", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $reg_ot = get_field_value_where($conn, "reg_ot", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $rest_ot = get_field_value_where($conn, "rest_ot", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $reg_hol_ot = get_field_value_where($conn, "reg_hol_ot", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $spc_hol_ot = get_field_value_where($conn, "spc_hol_ot", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $dbl_hol_ot = get_field_value_where($conn, "dbl_hol_ot", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $late_hrs = get_field_value_where($conn, "late_hrs", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $ut_hrs = get_field_value_where($conn, "ut_hrs", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            $days_abs = get_field_value_where($conn, "days_abs", "time_record", " pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['id']."'");
            
            if($frequency == "Daily" || $frequency == "Weekly"){
                $basic_pay = $days_in * $day_rate;
            }else if($frequency == "Semi-Monthly"){
                $basic_pay = $month_rate / 2;
            }else if($frequency == "Monthly"){
                $basic_pay = $month_rate;
            }else if($frequency == "Hourly"){
                $basic_pay = $days_in * $day_rate;
            }
            //COMPUTE REG HOL PAY
            if($row['w_hol'] == "Y"){
                if($frequency == "Daily" || $frequency == "Weekly"){
                    $reg_hol_pay = ($days_reg_hol * 2) * $day_rate; 
                }else{
                    $reg_hol_pay = $days_reg_hol * $day_rate; 
                }
            }
            
            
            //COMPUTE SPC HOL PAY
            if($row['w_hol'] == "Y"){
                if($frequency == "Daily" || $frequency == "Weekly"){
                    $spc_hol_pay = ( $days_spc_hol * 8) * ($hr_rate * 1.30);
                }else{
                    $spc_hol_pay = ( $days_spc_hol * 8) * ($hr_rate * 0.30);
                    
                }
            }
            
            
            
            //COMPUTE LEAVES PAY
            if($frequency == "Semi-Monthly" || $frequency == "Monthly"){
                $leave_pay = $days_leave * $day_rate;
                $basic_pay -= $leave_pay;
            }else if($frequency == "Daily" || $frequency == "Weekly"){
                $leave_pay = $days_leave * $day_rate;
            }
            //COMPUTE OT PAY
            if($reg_ot > 0){ //REG OT
                $ot_pay += ($hr_rate * 1.25) * $reg_ot;
            }
            if($rest_ot > 0){ //REST DAY OT
                $ot_pay += ($hr_rate * 1.30) * $rest_ot;
            }
            if($reg_hol_ot > 0){ //REG HOLDAY OT
                $ot_pay += ($hr_rate * 2 * 1.30) * $reg_hol_ot;
            }
            if($spc_hol_ot > 0){ //SPC HOLDAY OT
                $ot_pay += ($hr_rate * 1.30) * $spc_hol_ot;
            }
            if($dbl_hol_ot > 0){ //DBL HOLDAY OT
                $ot_pay += ($hr_rate * 3) * $dbl_hol_ot;
            }
            //GET OTHER INCOME
            $qIncome = "SELECT * FROM emp_income_type WHERE emp_id = '".$row['id']."' AND ('".$payroll_date."' BETWEEN effective_date_from AND effective_date_to)";
            $resIncome = $conn->query($qIncome);
            if($resIncome->rowCount() > 0){
                while($rowIncome = $resIncome->fetch(PDO::FETCH_ASSOC)){
                    if($pay_freq == $rowIncome['freq']){ 
                        $other_income += $rowIncome['income_amount'];
                    }else if($rowIncome['freq'] == "3"){ //ADD
                        $other_income += $rowIncome['income_amount'];
                    }
                }
            }
            //INSERT 13TH MO. PAY HERE


            
            $gross_pay = $basic_pay + $reg_hol_pay + $spc_hol_pay + $leave_pay + $ot_pay + $other_income + $pay_13th + $allowance;

            //COMPUTE LATE
            if($late_hrs > 0){
                $late_ded = ($hr_rate * $late_hrs);
            }
            //COMPUTE UT
            if($ut_hrs > 0){
                $ut_ded = ($hr_rate * $ut_hrs);
            }
            //COMPUTE ABSENCES
            if($days_abs > 0){
                $absences_ded = ($day_rate * $days_abs);
            }
            //COMPUTE LOAN
            $qLoan = "SELECT * FROM emp_loan WHERE emp_id = '".$row['id']."' AND ('".$payroll_date."' BETWEEN effective_date_from AND effective_date_to) AND approved = 'Y' AND approved2 = 'Y'";
            echo $row['lname'] . " ". $qLoan . "<br/>";
            $resLoan = $conn->query($qLoan);
            if($resLoan->rowCount() > 0){
                while($rowLoan = $resLoan->fetch(PDO::FETCH_ASSOC)){
                    if($pay_freq == $rowLoan['freq']){ 
                        $loans_ded += $rowLoan['ded_amort'];
                    }else if($rowLoan['freq'] == "3"){ //ADD
                        $loans_ded += $rowLoan['ded_amort'];
                    }
                }
            }
            //COMPUTE OTHER DED
            $qLoan = "SELECT * FROM emp_ded_type WHERE emp_id = '".$row['id']."' AND ('".$payroll_date."' BETWEEN effective_date_from AND effective_date_to) ";
            echo $row['lname'] . " ". $qLoan . "<br/>";
            $resLoan = $conn->query($qLoan);
            if($resLoan->rowCount() > 0){
                while($rowLoan = $resLoan->fetch(PDO::FETCH_ASSOC)){
                    $ded_sched = select_value_by_id($conn, $rowLoan['ded_type_id'], "ded_sched", "ded_type");
                    if($pay_freq == $rowLoan['freq']){ 
                        if($ded_sched == 1 ){
                            $other_ded += $rowLoan['ded_amount'];
                        }else{
                            $other_ded += ($rowLoan['ded_amount'] / 2);
                        }
                        
                    }else if($rowLoan['freq'] == "3"){ //ADD
                        if($ded_sched == 1 ){
                            $other_ded += $rowLoan['ded_amount'];
                        }else{
                            $other_ded += ($rowLoan['ded_amount'] / 2);
                        }
                    }
                }
            }
            //COMPUTE SSS
            $w_sss = select_value_by_id($conn, $pay_group_arr[$x], "w_sss", "pay_group");
            $w_sss_period = select_value_by_id($conn, $pay_period_id, "w_sss", "pay_period");
            if($w_sss == "Y" && $w_sss_period == "Y"){
                $qSSS = "SELECT * FROM sss WHERE ('".$month_rate."' BETWEEN salary_from AND salary_to) ORDER BY salary_from ASC LIMIT 1";
                $resSSS = $conn->query($qSSS);
                if($resSSS->rowCount() > 0){
                    if($rowSSS = $resSSS->fetch(PDO::FETCH_ASSOC)){
                        $sss_ee = $rowSSS['ss_ee_cont'];
                        $sss_er = $rowSSS['ss_er_cont'];
                        $sss_ec_ee = 0;
                        $sss_ecc_er = 0;
                        $sss_wisp_ee = $rowSSS['wisp_ee_cont'];
                        $wisp_er_cont = $rowSSS['wisp_er_cont'];
                    }
                }
            }
            //COMPUTE PHIC
            $w_phic = select_value_by_id($conn, $pay_group_arr[$x], "w_phic", "pay_group");
            $w_phic_period = select_value_by_id($conn, $pay_period_id, "w_phic", "pay_period");
            if($w_phic == "Y" && $w_phic_period == "Y"){
                if($month_rate <= 10000){
                    $phic_ee = 250; //225 IN 2023, 200 IN 2022, 250 IN 2024
                    $phic_er = 250; //225 IN 2023, 200 IN 2022, 250 IN 2024
                }else if($month_rate >= 90000){
                    $phic_ee = 5000 / 2; //4050 IN 2023, 5000 IN 2024
                    $phic_er = 5000 / 2; //4050 IN 2023, 5000 IN 2024
                }else{
                    $phic_ee = ($month_rate * 0.05) / 2; //4.5% IN 2023, 5% IN 2024
                    $phic_er = ($month_rate * 0.05) / 2; //4.5% IN 2023, 5% IN 2024
                }
            }
            //COMPUTE HMDF
            $w_hdmf = select_value_by_id($conn, $pay_group_arr[$x], "w_hdmf", "pay_group");
            $w_hdmf_period = select_value_by_id($conn, $pay_period_id, "w_hdmf", "pay_period");
            if($w_hdmf == "Y" && $w_hdmf_period == "Y"){
                $hdmf_ee = 200; //200 IN 2024
                $hdmf_er = 200; //200 IN 2024
            }

            $taxable_income = $month_rate - ($sss_ee + $sss_wisp_ee + $phic_ee + $hdmf_ee);
            $w_tax = select_value_by_id($conn, $pay_group_arr[$x], "w_tax", "pay_group");
            $w_wtax_5 = select_value_by_id($conn, $pay_group_arr[$x], "w_wtax_5", "pay_group");
            $w_tax_period = select_value_by_id($conn, $pay_period_id, "w_tax", "pay_period");
            echo $taxable_income . " WTAX : ". $row['w_wtax'] ."<br/>";
            //COMPUTE WTAX BASED ON PAY GROUP
            if($row['w_wtax'] == "Y" && $w_tax == "Y" && $w_tax_period == "Y"){
                $qTax = "SELECT * FROM wtax WHERE ($taxable_income BETWEEN tax_amount_from AND tax_amount_to) AND freq = 'Monthly'";
                echo $qTax."<br/>";
                $conn->query("INSERT query_log SET id = UUID(),  content = '$qTax', date_log = NOW()");
                $resTax = $conn->query($qTax);
                $base_tax = 0;
                $pct = 0;
                $fix_tax = 0;
                if($resTax->rowCount() > 0){
                    if($rowTax = $resTax->fetch(PDO::FETCH_ASSOC)){
                        $base_tax = $rowTax['tax_amount_from'];
                        $fix_tax = $rowTax['fix_tax'];
                        $pct = $rowTax['rate_excess'];
                        $wtax = (($taxable_income - $base_tax)  * ($pct/100) )+ $fix_tax;
                        $wtax = ($wtax / 2);
                        echo $taxable_income. " " . $base_tax . " " . $fix_tax . " ". $pct . " ". $wtax;
                    }
                }
            }else if($row['w_wtax_5'] == "Y" && $w_wtax_5 == "Y" && $w_tax_period == "Y"){ //BASED ON WTAX 5%
                $wtax = ($taxable_income * 0.05) / 2;
                $conn->query("INSERT query_log SET id = UUID(),  content = 'WTAX SSS : ".$sss_ee."', date_log = NOW()");
            }
            $sss_ee = ($sss_ee / 2);
            $sss_er = ($sss_er / 2);
            $sss_ec_ee = ($sss_ec_ee / 2);
            $sss_ec_er = ($sss_ec_er / 2);
            $sss_wisp_ee = ($sss_wisp_ee / 2);
            $sss_wisp_er = ($sss_wisp_er / 2);
            $phic_ee = ($phic_ee / 2);
            $phic_er = ($phic_er / 2);
            $hdmf_ee = ($hdmf_ee / 2);
            $hdmf_er = ($hdmf_er / 2);

            $gross_ded = $late_ded + 
                $ut_ded + 
                $absences_ded + 
                $loans_ded + 
                $other_ded + 
                $sss_ee + 
                $sss_ec_ee + 
                $sss_wisp_ee + 
                $phic_ee + 
                $hdmf_ee + 
                $wtax;
            $net_pay = $gross_pay - $gross_ded;

            $qInsert = "INSERT payroll SET id = UUID(), 
                emp_id = '".$row['id']."',
                pay_period_id ='".$pay_period_id."',
                pay_group_id = '".$pay_group_arr[$x]."',
                basic_pay = '".$basic_pay."',
                reg_hol_pay = '".$reg_hol_pay."',
                spc_hol_pay = '".$spc_hol_pay."',
                leave_pay = '".$leave_pay."',
                ot_pay = '".$ot_pay."',
                other_income = '".$other_income."',
                pay_13th = '".$pay_13th."',
                allowance = '".$allowance."',
                gross_pay = '".$gross_pay."',
                late_ded = '".$late_ded."',
                ut_ded = '".$ut_ded."',
                absences_ded = '".$absences_ded."',
                loans_ded = '".$loans_ded."',
                other_ded = '".$other_ded."',
                sss_ee = '".$sss_ee."',
                sss_er = '".$sss_er."',
                sss_ec_ee = '".$sss_ec_ee."',
                sss_ec_er = '".$sss_ec_er."',
                sss_wisp_ee = '".$sss_wisp_ee."',
                sss_wisp_er = '".$sss_wisp_er."',
                phic_ee = '".$phic_ee."',
                phic_er = '".$phic_er."',
                hdmf_ee = '".$hdmf_ee."',
                hdmf_er = '".$hdmf_er."',
                wtax = '".$wtax."',
                gross_ded = '".$gross_ded."',
                net_pay = '".$net_pay."',
                prepared_by_id = '".$_SESSION['login_id']."',
                date_processed = CURDATE(),
                posted = 'N'";
                //echo $qInsert . "<br/>";
            $conn->query($qInsert);
        }
    }

	//echo $str;
?>