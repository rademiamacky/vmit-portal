<?php
    require("./php/conn.php");
    require("./php/functions.php");
    require("./php/Classes/PHPExcel.php");


    ini_set('display_errors', 1);
error_reporting(E_ALL);
    

    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

    $pay_period_id = $_POST['pay_period_id'];
    $payroll_from = get_field_value($conn, $pay_period_id, "payroll_from", "pay_period");
    $payroll_to = get_field_value($conn, $pay_period_id, "payroll_to", "pay_period");
    $payroll_date = get_field_value($conn, $pay_period_id, "payroll_date", "pay_period");
    $pay_group_id = $_POST['pay_group_id'];
    $emp_id = $_POST['emp_id'];
    $str = "";
    $where = "";
    
    if($pay_group_id != ""){
        $where .= " AND payroll.pay_group_id = '".$pay_group_id."'";
    }
    if($emp_id != ""){
        $where .= " AND payroll.emp_id = '".$emp_id."'";
    }

    $str .= "<div class='row'>";
    
    $query = "SELECT payroll.*, emp.emp_no, emp.fname, emp.lname, emp.mname, 
        emp.pay_group_id, emp.post_id, emp.day_rate
        FROM payroll
        LEFT JOIN emp ON payroll.emp_id = emp.id
        WHERE payroll.pay_period_id = '".$pay_period_id."'
        $where 
        ORDER BY lname ASC";
    $res = $conn->query($query);
    if($res->rowCount() > 0){
        while($row = $res->fetch(PDO::FETCH_ASSOC)){
            $hr_rate = $row['day_rate'] / 8;
            $frequency = get_field_value($conn, $row['pay_group_id'], "frequency", "pay_group");
            $days_in = get_field_value_where($conn, "days_in", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $days_abs = get_field_value_where($conn, "days_abs", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $days_leave = get_field_value_where($conn, "days_leave", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $days_reg_hol = get_field_value_where($conn, "days_reg_hol", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $days_spc_hol = get_field_value_where($conn, "days_spc_hol", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $reg_ot = get_field_value_where($conn, "reg_ot", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $rest_ot = get_field_value_where($conn, "rest_ot", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $reg_hol_ot = get_field_value_where($conn, "reg_hol_ot", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $spc_hol_ot = get_field_value_where($conn, "spc_hol_ot", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $dbl_hol_ot = get_field_value_where($conn, "dbl_hol_ot", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $late_hrs = get_field_value_where($conn, "late_hrs", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $ut_hrs = get_field_value_where($conn, "ut_hrs", "time_record", "pay_period_id = '".$pay_period_id."' AND emp_id = '".$row['emp_id']."'");
            $str .= "<div class='col-lg-12'>
                <table style='width:100%;border:1px solid black;'>
                    <tr><td style='width:10%;padding-left:10px;'>EMPLOYEE : </td>
                        <td style='width:60%;text-align:left;'>".$row['lname'].", ". $row['fname']. " ". $row['mname']."</td>
                        <td style='width:10%;'>PERIOD :</td>
                        <td style='width:20%;text-align:right;padding-right:10px;'>".date("d/m/Y", strtotime($payroll_from)). " - ".date("d/m/Y", strtotime($payroll_to)) ."</td></tr>
                    <tr><td style='padding-left:10px;'>POSITION : </td>
                        <td>".get_field_value($conn, $row['post_id'], "name_post", "post")."</td>
                        <td>PAYROLL DATE :</td>
                        <td style='text-align:right;padding-right:10px;'>".date("d/m/Y", strtotime($payroll_date)) ."</td></tr>
                    <tr><td colspan='4'><hr/></td></tr>
                    <tr><td colspan='4'>
                        <table style='width:100%'>
                        <tr>
                            <td colspan='2' style='width:50%;padding-left:10px;'>INCOME</td>
                            <td colspan='2' style='width:50%;padding-left:10px;'>DEDUCTION</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'>Basic Pay ".($frequency == "Daily" ? "(".$days_in . " x ". number_format($row['day_rate'],2).")" : "")."</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['basic_pay'],2)."</td>
                            <td style='padding-left:10px;'>Late ".($row['late_ded'] > 0 ? "(".$late_hrs." x ".$hr_rate.")" : "")."</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['late_ded'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'>Reg. Holiday Pay ".($frequency == "Daily"  && $row['reg_hol_pay'] ? "(".$days_reg_hol . " x ". number_format($row['day_rate'],2)." x 200%)" : "")."</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['reg_hol_pay'],2)."</td>
                            <td style='padding-left:10px;'>Undertime ".($row['ut_ded'] > 0 ? "(".$ut_hrs." x ".$hr_rate.")" : "")."</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['ut_ded'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'>Spc. Holiday Pay ".($frequency == "Daily" && $row['spc_hol_pay'] ? "(".$days_spc_hol . " x ". number_format($row['day_rate'],2)." x 130%)" : "")."</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['spc_hol_pay'],2)."</td>
                            <td style='padding-left:10px;'>Absences ".($row['absences_ded'] > 0 ? "(".$days_abs." x ".$row['day_rate'].")" : "")."</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['absences_ded'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'>Leave Pay ".($frequency == "Daily" && $row['leave_pay'] > 0 ? "(".$days_leave . " x ". number_format($row['day_rate'],2)." )" : "")."</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['leave_pay'],2)."</td>
                            <td style='padding-left:10px;'>Loans/C.A.</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['loans_ded'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'>Overtime Pay</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['ot_pay'],2)."</td>
                            <td style='padding-left:10px;'>Other Deduction</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['other_ded'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'>Allowance</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['allowance'],2)."</td>
                            <td style='padding-left:10px;'>SSS</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['sss_ee'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'>Other Income</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['other_income'],2)."</td>
                            <td style='padding-left:10px;'>WISP</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['sss_wisp_ee'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'>13th Month Pay</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['pay_13th'],2)."</td>
                            <td style='padding-left:10px;'>PHIC</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['phic_ee'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'><b>Gross Pay</b></td>
                            <td style='text-align:right;padding-right:20px;'><b>".number_format($row['gross_pay'],2)."</b></td>
                            <td style='padding-left:10px;'>HDMF</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['hdmf_ee'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'></td>
                            <td style='text-align:right;padding-right:20px;'></td>
                            <td style='padding-left:10px;'>WTAX</td>
                            <td style='text-align:right;padding-right:20px;'>".number_format($row['wtax'],2)."</td>
                        </tr>
                        <tr>
                            <td style='padding-left:10px;'></td>
                            <td style='text-align:right;padding-right:20px;'></td>
                            <td style='padding-left:10px;'>Gross Deduction</td>
                            <td style='text-align:right;padding-right:20px;'><b>".number_format($row['gross_ded'],2)."</b></td>
                        </tr>
                        
                        <tr><td colspan='4'><hr/></td></tr>
                        <tr><td colspan='4' style='padding-left : 10px'><b>NET PAY : ".number_format($row['net_pay'], 2)."</b></td></tr>
                        
                        </table>

                    </td></tr>
                </table>
                <div class='row'><hr/></div>
            </div>";
            
        }
    }

    $str .= "</div>";

	echo "<a href='payslip_print.php?pay_period_id=".$pay_period_id."&pay_group_id=".$pay_group_id."&emp_id=".$emp_id."' target='_blank'>DOWNLOAD PAYSLIPS HERE >>></a>". $str;
?>
		