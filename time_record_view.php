<?php
    require("./php/conn.php");
    require("./php/functions.php");
    require("./php/Classes/PHPExcel.php");

    error_reporting(E_ERROR | E_PARSE);
    ini_set('display_errors', TRUE);
    

    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

    //excel
    $inputFileName = 'time_records.xlsx';
    $objPHPExcel = PHPExcel_IOFactory::load('templates/' . $inputFileName);
    $objPHPExcel->setActiveSheetIndex(0);
    $excel_row = 5; //starting cell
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
    $payroll_from = get_field_value($conn, $pay_period_id, "payroll_from", "pay_period");
    $payroll_to = get_field_value($conn, $pay_period_id, "payroll_to", "pay_period");
    $pay_group_arr = array();

    $objPHPExcel->getActiveSheet()->SetCellValue("A2", format_date($payroll_from) . " - " . format_date($payroll_to)); 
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
    $str .= '<table class="table table-striped table-bordered" >
        <thead style="background-color: #11518c; text-align: center;vertical-align:middle">
        <tr>
            <th style="color:#ffffff; width: 150px "></th>
            <th style="color:#ffffff; ">EMPLOYEE</th>
            <th style="color:#ffffff; ">PAY GROUP</th>
            <th style="color:#ffffff; ">REG. DAYS</th>
            <th style="color:#ffffff; ">REG. HOLIDAYS</th>
            <th style="color:#ffffff; ">SPC. HOLIDAYS</th>
            <th style="color:#ffffff; ">LEAVES</th>
            <th style="color:#ffffff; ">REG. OT</th>
            <th style="color:#ffffff; ">REST DAY OT</th>
            <th style="color:#ffffff; ">REG. HOL. OT</th>
            <th style="color:#ffffff; ">SPC. HOL. OT</th>
            <th style="color:#ffffff; ">DBL. HOL. OT</th>
            <th style="color:#ffffff; ">ABSENCES</th>
        <th style="color:#ffffff; ">LATE</th>
        <th style="color:#ffffff; ">UNDERTIME</th>
        </tr>
        </thead>
        <tbody>';
    
    $query = "SELECT time_record.*, emp.emp_no, emp.lname, emp.fname 
        FROM time_record 
        LEFT JOIN emp  ON time_record.emp_id = emp.id
        WHERE pay_period_id = '".$pay_period_id."' ORDER BY lname";
    $res = $conn->query($query);
    $rowno = 0;
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        
            $rowno++;
            $str .= "<tr><td>".$rowno."</td>
                <td>".$row['lname']. ",". $row['fname']."</td>
                <td>".get_field_value($conn, $row['pay_group_id'], "name_pay_group", "pay_group")."</td>
                <td>".$row['days_in']."</td>
                <td>".$row['days_reg_hol']."</td>
                <td>".$row['days_spc_hol']."</td>
                <td>".$row['days_leave']."</td>
                <td>".$row['reg_ot']."</td>
                <td>".$row['rest_ot']."</td>
                <td>".$row['reg_hol_ot']."</td>
                <td>".$row['spc_hol_ot']."</td>
                <td>".$row['dbl_hol_ot']."</td>
                <td>".$row['days_abs']."</td>
                <td>".$row['late_hrs']."</td>
                <td>".$row['ut_hrs']."</td></tr>";
        //excel
        $objPHPExcel->getActiveSheet()->SetCellValue("A".$excel_row, $row['emp_no']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("B".$excel_row, $row['lname']. ",". $row['fname']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("C".$excel_row, get_field_value($conn, $row['pay_group_id'], "name_pay_group", "pay_group")); 
        $objPHPExcel->getActiveSheet()->SetCellValue("D".$excel_row, $row['days_in']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("E".$excel_row, $row['days_reg_hol']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("F".$excel_row, $row['days_spc_hol']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("G".$excel_row, $row['days_leave']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("H".$excel_row, $row['reg_ot']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("I".$excel_row, $row['rest_ot']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("J".$excel_row, $row['reg_hol_ot']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("K".$excel_row, $row['spc_hol_ot']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("L".$excel_row, $row['dbl_hol_ot']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("M".$excel_row, $row['days_abs']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("N".$excel_row, $row['late_hrs']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("O".$excel_row, $row['ut_hrs']); 
        $objPHPExcel->getActiveSheet()->getStyle('A'.$excel_row.":O".$excel_row)->applyFromArray($border_style);
        $excel_row++;
    }
    $str .= "</tbody></table>";

    $output_file = "files/".$pay_period_id.".xlsx";
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    //$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel); 
    $objWriter->save($output_file);

    $str = "<br/><a href='" . $output_file . "' target='_blank'><b>DOWNLOAD EXCEL HERE >></b></a><br/>" . $str;
	echo $str;
?>
		