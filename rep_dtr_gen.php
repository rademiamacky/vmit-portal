<?php
    require("./php/conn.php");
    require("./php/functions.php");
    require("./php/Classes/PHPExcel.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

    $date_from = date("Y-m-d", strtotime($_POST['date_from']));
	$date_to = date("Y-m-d", strtotime($_POST['date_to']));
    $pay_group_id = $_POST['pay_group_id'];
    $emp_id = $_POST['emp_id'];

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

    $objPHPExcel = PHPExcel_IOFactory::load('templates/rep_dtr.xlsx');
    $objPHPExcel->setActiveSheetIndex(0);
    $excel_row = 6; //starting cell

    $objPHPExcel->getActiveSheet()->SetCellValue("A3", format_mysql_date($date_from) . " - " . format_mysql_date($date_to)); 

    $str = "<div class='col-lg-12' style='margin-left:15px;margin-top:20px;margin-bottom:10px;'>
        <h3>Employee Daily Time Records</h3>
        ".format_mysql_date($date_from) . " - " . format_mysql_date($date_to)."
        </div>";
    $where = "";

    if($pay_group_id != ""){
        $where .= " AND emp.pay_group_id = '".$pay_group_id."'";
    }

    if($emp_id != ""){
        $where .= " AND emp.id = '".$emp_id."'";        
    }

    $query = "SELECT * FROM emp WHERE active = 'Y' $where ORDER BY lname ";
    $res = $conn->query($query);
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        $days_in = 0;
        $total_hrs_late = 0;
        $total_hrs_ut = 0;
        $str .= "<table class='table'>
            <tr><td colspan='4'><b>EMPLOYEE</b> : " . $row['lname'] . ", ". $row['fname'] . " " . $row['mname']."</td>
                <td colspan='3'><b>PAY GROUP</b> : ".select_value_by_id($conn, $row['pay_group_id'], "name_pay_group", "pay_group")."</td></tr>
            <tr><td colspan='4'><b>POSITION</b> : " . select_value_by_id($conn, $row['post_id'], "name_post", "post")."</td>
                <td colspan='3'><b>DEPARTMENT</b> : ".select_value_by_id($conn, $row['dept_id'], "name_dept", "dept")."</td></tr>";
        $str .= "<tr><td style='background-color: #000000;color:#ffffff;text-align:center'>DATE</td>
                <td style='background-color: #000000;color:#ffffff;text-align:center'>DAY</td>
                <td style='background-color: #000000;color:#ffffff;text-align:center'>SCHED</td>
                <td style='background-color: #000000;color:#ffffff;text-align:center'>TIME IN</td>
                <td style='background-color: #000000;color:#ffffff;text-align:center'>TIME OUT</td>
                <td style='background-color: #000000;color:#ffffff;text-align:center'>LATE HRS.</td>
                <td style='background-color: #000000;color:#ffffff;text-align:center'>UT HRS.</td>
            </tr>";
        //ITERATE DATE
        $objPHPExcel->getActiveSheet()->SetCellValue("A".$excel_row, "EMPLOYEE : ".  $row['lname'] . ", ". $row['fname'] . " " . $row['mname']); 
        $objPHPExcel->getActiveSheet()->SetCellValue("D".$excel_row, "PAY GROUP : ".  select_value_by_id($conn, $row['pay_group_id'], "name_pay_group", "pay_group")); 
        $objPHPExcel->getActiveSheet()->SetCellValue("E".$excel_row, "POSITION : ".  select_value_by_id($conn, $row['post_id'], "name_post", "post")); 
        $objPHPExcel->getActiveSheet()->SetCellValue("G".$excel_row, "POSITION : ".  select_value_by_id($conn, $row['dept_id'], "name_dept", "dept")); 
        $objPHPExcel->getActiveSheet()->getStyle('A'.$excel_row.":G".$excel_row)->applyFromArray($border_style);
        $objPHPExcel->getActiveSheet()->mergeCells('A'.$excel_row.':C'.$excel_row);
        $objPHPExcel->getActiveSheet()->mergeCells('E'.$excel_row.':F'.$excel_row);

        $excel_row++;
        $date_tmp = $date_from;
        while($date_tmp <= $date_to){
            
            $shift_id = get_field_value_where($conn, "shift_id", "emp_dtr", " emp_id = '".$row['id']."' AND dtr_date = '".$date_tmp."'");
            $am_in = get_field_value_where($conn, "am_in", "emp_dtr", " emp_id = '".$row['id']."' AND dtr_date = '".$date_tmp."'");
            $pm_out = get_field_value_where($conn, "pm_out", "emp_dtr", " emp_id = '".$row['id']."' AND dtr_date = '".$date_tmp."'");

            $hrs_late = get_field_value_where($conn, "hrs_late", "emp_dtr", " emp_id = '".$row['id']."' AND dtr_date = '".$date_tmp."'");
            
            $hrs_ut = get_field_value_where($conn, "hrs_ut", "emp_dtr", " emp_id = '".$row['id']."' AND dtr_date = '".$date_tmp."'");

            $sched = select_value_by_id($conn, $shift_id, "CONCAT(am_in, ' - ', pm_out)", "shift");
            $rest_day1 = select_value_by_id($conn, $shift_id, "rest_day1", "shift");
            $rest_day2 = select_value_by_id($conn, $shift_id, "rest_day2", "shift");

            $shift_rest_day1 = select_value_by_id($conn, $row['shift_id'], "rest_day1", "shift");
            $shift_rest_day2 = select_value_by_id($conn, $row['shift_id'], "rest_day2", "shift");

            $day = date("D", strtotime($date_tmp));
            $cnt = get_count($conn, "emp_dtr", "id", " emp_id = '".$row['id']."' AND dtr_date = '".$date_tmp."'");
            if($cnt > 0){
                $style = "";
                //check if holiday
                $cnt2 = get_count($conn, "holiday", "id" , " date_holiday = '".$date_tmp."'");
                if($cnt2 > 0){
                    $style = "style='background-color:#84e8b0'";
                }
                //check if rest day
                if(strtoupper($day) == $rest_day1 || strtoupper($day) == $rest_day2){
                    $style = "style='background-color:#d9db63'";
                }
                $str .= "<tr $style><td>".format_mysql_date($date_tmp)."</td>
                    <td>".$day."</td>
                    <td>".$sched ."</td>
                    <td>".$am_in."</td>
                    <td>".$pm_out."</td>
                    <td style = 'text-align:center'>".($hrs_late > 0 ? "<i style='color:red'>".$hrs_late."</i>" : "")."</td>
                    <td style = 'text-align:center'>".($hrs_ut > 0 ? "<i style='color:red'>".$hrs_ut."</i>" : "")."</td></tr>";

                $objPHPExcel->getActiveSheet()->SetCellValue("A".$excel_row, format_mysql_date($date_tmp)); 
                $objPHPExcel->getActiveSheet()->SetCellValue("B".$excel_row, $day); 
                $objPHPExcel->getActiveSheet()->SetCellValue("C".$excel_row, $sched); 
                $objPHPExcel->getActiveSheet()->SetCellValue("D".$excel_row, $am_in); 
                $objPHPExcel->getActiveSheet()->SetCellValue("E".$excel_row, $pm_out); 
                $objPHPExcel->getActiveSheet()->SetCellValue("F".$excel_row, ($hrs_late > 0 ? $hrs_late : "")); 
                $objPHPExcel->getActiveSheet()->SetCellValue("G".$excel_row, ($hrs_ut > 0 ? $hrs_ut : "")); 
                
                $days_in++;
                $total_hrs_late += $hrs_late;
                $total_hrs_ut += $hrs_ut;
            }else{
                //check if holiday
                $cnt2 = get_count($conn, "holiday", "id", " date_holiday = '".$date_tmp."'");
                if($cnt2 > 0){
                    $name_holiday = get_field_value_where($conn, "name_holiday", "holiday", " date_holiday = '".$date_tmp."' ");
                    $str .= "<tr style='background-color:#84e8b0'><td>".format_mysql_date($date_tmp)."</td>
                    <td>".date("D", strtotime($date_tmp))."</td>
                    <td colspan='5'>".$name_holiday."</td>
                    </tr>";
                    $objPHPExcel->getActiveSheet()->SetCellValue("A".$excel_row, format_mysql_date($date_tmp)); 
                    $objPHPExcel->getActiveSheet()->SetCellValue("B".$excel_row, $day); 
                    $objPHPExcel->getActiveSheet()->SetCellValue("C".$excel_row, $name_holiday);
                    
                }else {
                    $objPHPExcel->getActiveSheet()->SetCellValue("A".$excel_row, format_mysql_date($date_tmp)); 
                    $objPHPExcel->getActiveSheet()->SetCellValue("B".$excel_row, $day); 
                    
                    //check if on leave
                    $cnt2 = get_count($conn, "emp_leave_type", "id", " emp_id = '".$row['id']."' AND ('".$date_tmp."' BETWEEN date_leave_from AND date_leave_to) AND approved = 'Y' AND approved2 = 'Y'");
                    if($cnt2 > 0){
                        $str .= "<tr style='background-color:#6aaade'><td>".format_mysql_date($date_tmp)."</td>
                        <td>".date("D", strtotime($date_tmp))."</td>
                        <td colspan='5'>On Leave</td>
                        </tr>";
                        $objPHPExcel->getActiveSheet()->SetCellValue("C".$excel_row, "On Leave"); 
                    }else if(strtoupper($day) == $shift_rest_day1 || strtoupper($day) == $shift_rest_day2){
                        
                        $str .= "<tr style='background-color:#d9db63'><td>".format_mysql_date($date_tmp)."</td>
                        <td>".date("D", strtotime($date_tmp))."</td>
                        <td colspan='5'>Rest Day</td>
                        </tr>";
                        $objPHPExcel->getActiveSheet()->SetCellValue("C".$excel_row, "Rest Day"); 
                    }else{
                        if($date_tmp > date("Y-m-d")){
                            $str .= "<tr><td>".format_mysql_date($date_tmp)."</td>
                            <td>".date("D", strtotime($date_tmp))."</td>
                            <td colspan='5'></td>
                            </tr>";
                        }else{
                            $str .= "<tr style='background-color:#e6654c'><td>".format_mysql_date($date_tmp)."</td>
                            <td>".date("D", strtotime($date_tmp))."</td>
                            <td colspan='5'>Absent</td>
                            </tr>";
                            $objPHPExcel->getActiveSheet()->SetCellValue("C".$excel_row, "Absent"); 
                        }
                        
                    }
                }
            }
            $objPHPExcel->getActiveSheet()->getStyle('A'.$excel_row.":G".$excel_row)->applyFromArray($border_style);
            $excel_row++;
            $date_tmp = date('Y-m-d', strtotime("+1 day", strtotime($date_tmp)));
        }
        $str .= "<tr><td colspan='5'><b>Total Days In : ".$days_in."</b></td>
            <td style = 'text-align:center'><b>".$total_hrs_late."</b></td>
            <td style = 'text-align:center'><b>".$total_hrs_ut."</b></td></tr>";

        $str .= "</table><br/>";
        $objPHPExcel->getActiveSheet()->SetCellValue("A".$excel_row, "Total Days In : ".$days_in); 
        $objPHPExcel->getActiveSheet()->SetCellValue("F".$excel_row, $total_hrs_late); 
        $objPHPExcel->getActiveSheet()->SetCellValue("G".$excel_row, $total_hrs_ut); 
        $objPHPExcel->getActiveSheet()->getStyle('A'.$excel_row.":G".$excel_row)->applyFromArray($border_style);
        $excel_row++;
        $excel_row++;
    }

    $output_file = "files/".new_id($conn).".xlsx";
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    //$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel); 
    $objWriter->save($output_file);
    
    $str = "<br/>&nbsp;&nbsp;&nbsp;<a href='" . $output_file . "' target='_blank'><b>DOWNLOAD EXCEL HERE >></b></a><br/>" . $str;
    echo $str;

?>