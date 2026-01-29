<?php
    require("./php/conn.php");
    require("./php/functions.php");
    require("./php/Classes/PHPExcel.php");

    error_reporting(E_ERROR | E_PARSE);
    ini_set('display_errors', TRUE);
    

    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

    
    
    $border_style= array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '000000'),)));
    $align_center = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        )
    );

    $style_font = array(
    'font'  => array(
        'bold'  => false,
        'color' => array('rgb' => '000000'),
        'size'  => 12,
        'name'  => 'Arial'
    ));

    $style_font2 = array(
    'font'  => array(
        'bold'  => true,
        'color' => array('rgb' => '000000'),
        'size'  => 12,
        'name'  => 'Arial'
    ));


	$str = "";
    $pay_period_id = $_POST['pay_period_id'];
    $payroll_date = get_field_value($conn, $pay_period_id, "payroll_date", "pay_period");
    $payroll_from = get_field_value($conn, $pay_period_id, "payroll_from", "pay_period");
    $payroll_to = get_field_value($conn, $pay_period_id, "payroll_to", "pay_period");
    $w_13th_mo = select_value_by_id($conn, $pay_period_id, "w_13th_mo","pay_period");
    $pay_group_arr = array();

    //excel
    if($w_13th_mo == "Y"){
        $inputFileName = 'payroll13.xlsx';
    }else{
        $inputFileName = 'payroll.xlsx';
    }
    
    $objPHPExcel = PHPExcel_IOFactory::load('templates/' . $inputFileName);
    $objPHPExcel->setActiveSheetIndex(0);
    $excel_row = 10; //starting cell

    $objPHPExcel->getActiveSheet()->SetCellValue("C4", format_date($payroll_date)); 
    $objPHPExcel->getActiveSheet()->SetCellValue("C5", format_date($payroll_from) . " - " . format_date($payroll_to) ); 
    //GET SELECTED PAY GROUPS
    $query = "SELECT * FROM pay_group";
    $res = $conn->query($query);
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        if(isset($_POST[$row['id']])){
            array_push($pay_group_arr, $row['id']);
        }
    }
    if(count($pay_group_arr) == 0){
        $str = "<br/><div class='col-lg-12 alert alert-danger'>No pay group selected.</div>";
        echo $str;
        exit;
    }
    $w_13th_mo = get_field_value($conn, $pay_period_id, "w_13th_mo","pay_period");

    $str .= '<table class="table table-striped table-bordered" >
        <thead style="background-color: #11518c; text-align: center;vertical-align:middle">
        <tr>
            <th style="color:#ffffff; width: 150px " rowspan="2"></th>
            <th style="color:#ffffff; " rowspan="2">EMPLOYEE</th>
            <th style="color:#ffffff;" rowspan="2">PAY GROUP</th>';
    if($w_13th_mo == "Y"){
        $str .= '<th style="color:#ffffff; " colspan="8">INCOME</th>';
    }else{
        $str .= '<th style="color:#ffffff; " colspan="7">INCOME</th>';
    }
    
    $str .= '<th style="color:#ffffff; " colspan="12">DEDUCTIONS</th>
            
            <th style="color:#ffffff; " rowspan="2">GROSS DEDUCTION</th>
            <th style="color:#ffffff; " rowspan="2">NET PAY</th>
            <th style="color:#ffffff; " rowspan="2">STATUS</th>
        </tr>
        <tr>
            <th style="color:#ffffff; ">BASIC PAY</th>
            <th style="color:#ffffff; ">REG. HOLIDAYS</th>
            <th style="color:#ffffff; ">SPC. HOLIDAYS</th>
            <th style="color:#ffffff; ">LEAVES</th>
            <th style="color:#ffffff; ">OVERTIME</th>
            <th style="color:#ffffff; ">ALLOWANCE</th>
            <th style="color:#ffffff; ">OTHER INCOME</th>';
    if($w_13th_mo == "Y"){
        $str .= '<th style="color:#ffffff; ">13TH MONTH PAY</th>';
    }
    $str .= '<th style="color:#ffffff; ">GROSS PAY</th>
            <th style="color:#ffffff; ">LATE</th>
            <th style="color:#ffffff; ">UNDERTIME</th>
            <th style="color:#ffffff; ">ABSENCES</th>
            <th style="color:#ffffff; ">LOAN</th>
            <th style="color:#ffffff; ">SSS</th>
            <th style="color:#ffffff; ">ECC</th>
            <th style="color:#ffffff; ">WISP</th>
            <th style="color:#ffffff; ">PHIC</th>
            <th style="color:#ffffff; ">HDMF</th>
            <th style="color:#ffffff; ">WHT (BIR)</th>
            <th style="color:#ffffff; ">OTHER DEDUCTION</th>
        </tr>
        </thead>
        <tbody>';
    
    $query = "SELECT payroll.*, emp.emp_no, emp.lname, emp.fname 
        FROM payroll 
        LEFT JOIN emp  ON payroll.emp_id = emp.id
        WHERE pay_period_id = '".$pay_period_id."' ORDER BY lname";
    $res = $conn->query($query);
    $rowno = 0;
    if($res->rowCount() > 0){
        while($row = $res->fetch(PDO::FETCH_ASSOC)){
        
            $rowno++;
            $str .= "<tr><td>".$rowno."</td>
                    <td><a href='#' onclick='payroll_select(".'"'.$row['id'].'"'.")'>".$row['lname']. ",". $row['fname']."</a></td>
                    <td>".get_field_value($conn, $row['pay_group_id'], "name_pay_group", "pay_group")."</td>
                    <td align='right'>". number_format($row['basic_pay'], 2)."</td>
                    <td align='right'>". number_format($row['reg_hol_pay'], 2)."</td>
                    <td align='right'>". number_format($row['spc_hol_pay'], 2) ."</td>
                    <td align='right'>". number_format($row['leave_pay'], 2) ."</td>
                    <td align='right'>". number_format($row['ot_pay'], 2) ."</td>
                    <td align='right'>". number_format($row['allowance'], 2) ."</td>
                    <td align='right'>". number_format($row['other_income'], 2) ."</td>";
            if($w_13th_mo == "Y"){
                $str .= "<td align='right'>". number_format($row['pay_13th'], 2) ."</td>";
            }    
            $locked = ($row['locked'] == "Y" ? "<i style='color:red'>LOCKED</i>" : "OPEN");
            $str .= "
                    <td align='right'>". number_format($row['gross_pay'], 2) ."</td>
                    <td align='right'>". number_format($row['late_ded'], 2) ."</td>
                    <td align='right'>". number_format($row['ut_ded'], 2) ."</td>
                    <td align='right'>". number_format($row['absences_ded'], 2) ."</td>
                    <td align='right'>". number_format($row['loans_ded'], 2) ."</td>
                    <td align='right'>". number_format($row['sss_ee'], 2) ."</td>
                    <td align='right'>". number_format($row['sss_ec_ee'], 2) ."</td>
                    <td align='right'>". number_format($row['sss_wisp_ee'], 2) ."</td>
                    <td align='right'>". number_format($row['phic_ee'], 2) ."</td>
                    <td align='right'>". number_format($row['hdmf_ee'], 2) ."</td>
                    <td align='right'>". number_format($row['wtax'], 2) ."</td>
                    <td align='right'>". number_format($row['other_ded'], 2) ."</td>
                    <td align='right'>". number_format($row['gross_ded'], 2) ."</td>
                    <td align='right'>". number_format($row['net_pay'], 2) ."</td>
                    <td align='center'>". ($row['posted'] == "Y" ? "<i style='color:green'>POSTED</i>" : "<i style='color:red'>FOR POSTING</i>") . " | ". $locked ."</td>
            </tr>";
            $days_in = get_field_value_where($conn, "days_in", "time_record", "emp_id = '".$row['emp_id']."' AND pay_period_id = '".$pay_period_id."'");
            $days_reg_hol = get_field_value_where($conn, "days_reg_hol", "time_record", "emp_id = '".$row['emp_id']."' AND pay_period_id = '".$pay_period_id."'");
            $days_spc_hol = get_field_value_where($conn, "days_spc_hol", "time_record", "emp_id = '".$row['emp_id']."' AND pay_period_id = '".$pay_period_id."'");
            $reg_ot = get_field_value_where($conn, "reg_ot", "time_record", "emp_id = '".$row['emp_id']."' AND pay_period_id = '".$pay_period_id."'");
            $days_leave = get_field_value_where($conn, "days_leave", "time_record", "emp_id = '".$row['emp_id']."' AND pay_period_id = '".$pay_period_id."'");
            $days_abs = get_field_value_where($conn, "days_abs", "time_record", "emp_id = '".$row['emp_id']."' AND pay_period_id = '".$pay_period_id."'");
            $late_hrs = get_field_value_where($conn, "late_hrs", "time_record", "emp_id = '".$row['emp_id']."' AND pay_period_id = '".$pay_period_id."'");
            $ut_hrs = get_field_value_where($conn, "ut_hrs", "time_record", "emp_id = '".$row['emp_id']."' AND pay_period_id = '".$pay_period_id."'");
            
            $col = "B";
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, $row['emp_no']); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, $row['lname']. ",". $row['fname']); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, get_field_value($conn, $row['pay_group_id'], "name_pay_group", "pay_group")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($days_in > 0 ? $days_in : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($days_reg_hol > 0 ? $days_reg_hol : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($days_spc_hol > 0 ? $days_spc_hol : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($reg_ot > 0 ? $reg_ot : ""));
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($days_leave > 0 ? $days_leave : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($days_abs > 0 ? $days_abs : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['basic_pay'] > 0 ? $row['basic_pay'] : "") ); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['reg_hol_pay'] > 0 ? $row['reg_hol_pay'] : "") ); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['spc_hol_pay'] > 0 ? $row['spc_hol_pay'] : ""));
            $col++; 
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['leave_pay'] > 0 ? $row['leave_pay'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['ot_pay'] > 0 ? $row['ot_pay'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['allowance'] > 0 ? $row['allowance'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['other_income'] > 0 ? $row['other_income'] : "")); 
            $col++;
            if($w_13th_mo == "Y"){
                $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['pay_13th'] > 0 ? $row['pay_13th'] : "")); 
                $col++;
            }
            
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['gross_pay'] > 0 ? $row['gross_pay'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['late_ded'] > 0 ? $row['late_ded'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['ut_ded'] > 0 ? $row['ut_ded'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['absences_ded'] > 0 ? $row['absences_ded'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['loans_ded'] > 0 ? $row['loans_ded'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['sss_ee'] > 0 ? $row['sss_ee'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['sss_ec_ee'] > 0 ? $row['sss_ec_ee'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['sss_wisp_ee'] > 0 ? $row['sss_wisp_ee'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['phic_ee'] > 0 ? $row['phic_ee'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['hdmf_ee'] > 0 ? $row['hdmf_ee'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['wtax'] > 0 ? $row['wtax'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['other_ded'] > 0 ? $row['other_ded'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, ($row['gross_ded'] > 0 ? $row['gross_ded'] : "")); 
            $col++;
            $objPHPExcel->getActiveSheet()->SetCellValue($col.$excel_row, $row['net_pay']); 
            $objPHPExcel->getActiveSheet()->getStyle('A'.$excel_row.":".$col.$excel_row)->applyFromArray($border_style);
            $excel_row++;
        }
        $objPHPExcel->getActiveSheet()->SetCellValue("K".$excel_row, "=SUM(K10:K".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("L".$excel_row, "=SUM(L10:L".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("M".$excel_row, "=SUM(M10:M".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("N".$excel_row, "=SUM(N10:N".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("O".$excel_row, "=SUM(O10:O".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("P".$excel_row, "=SUM(P10:P".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("Q".$excel_row, "=SUM(Q10:Q".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("R".$excel_row, "=SUM(R10:R".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("S".$excel_row, "=SUM(S10:S".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("T".$excel_row, "=SUM(T10:T".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("U".$excel_row, "=SUM(U10:U".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("V".$excel_row, "=SUM(V10:V".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("W".$excel_row, "=SUM(W10:W".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("X".$excel_row, "=SUM(X10:X".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("Y".$excel_row, "=SUM(Y10:Y".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("Z".$excel_row, "=SUM(Z10:Z".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("AA".$excel_row, "=SUM(AA10:AA".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("AB".$excel_row, "=SUM(AB10:AB".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("AC".$excel_row, "=SUM(AC10:AC".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("AD".$excel_row, "=SUM(AD10:AD".($excel_row-1).")"); 
        $objPHPExcel->getActiveSheet()->SetCellValue("AE".$excel_row, "=SUM(AE10:AE".($excel_row-1).")"); 
        if($w_13th_mo == "Y"){
            $objPHPExcel->getActiveSheet()->SetCellValue("AE".$excel_row, "=SUM(AF10:AF".($excel_row-1).")"); 
        }
        $objPHPExcel->getActiveSheet()->getStyle("K10:".$col.$excel_row )->getNumberFormat()->setFormatCode("#,##0.00");
        $objPHPExcel->getActiveSheet()->getStyle('A'.$excel_row.":".$col.$excel_row)->applyFromArray($border_style);
        $str .= "</tbody></table>";
    }else{
        if($w_13th_mo == "Y"){
            $str .= "<tr><td colspan='26'>No record to display.</td></tr>";
        }else{
            $str .= "<tr><td colspan='25'>No record to display.</td></tr>";
        }
        
    }
    

    $output_file = "files/".new_id($conn).".xlsx";
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    //$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel); 
    $objWriter->save($output_file);

    $str = "<br/><a href='" . $output_file . "' target='_blank'><b>DOWNLOAD PAYROLL REGISTER >></b></a><br/>" . $str;
	echo $str;
?>