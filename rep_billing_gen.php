<?php
    require("./php/conn.php");
    require("./php/functions.php");
    require("./php/Classes/PHPExcel.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    error_reporting(E_ALL & ~E_DEPRECATED);
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

	$str = "";
	$where = "";
	$date_from = $_POST['date_from'];
	$date_to = $_POST['date_to'];

	$subsidiary_id = $_POST['subsidiary_id'];
	$client_id = (isset($_POST['client_id']) ? $_POST['client_id'] : "");

	if($subsidiary_id != ""){
		$where .= " AND subsidiary_id = '$subsidiary_id'";
	}

	if($client_id != ""){
		$where .= " AND client_id = '$client_id'";
	}

	//excel
    $inputFileName = 'rep_billing.xls';
    $objPHPExcel = PHPExcel_IOFactory::load('assets/' . $inputFileName);
    $objPHPExcel->setActiveSheetIndex(0);
    $excel_row = 9; //starting cell
    $border_style= array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN,'color' => array('argb' => '000000'),)));

    $objPHPExcel->getActiveSheet()->SetCellValue("D6", format_date($date_from) . " to " . format_date($date_to)); 

	$str = "<table class='table table-striped table-bordered'>
		<thead style='background-color: #11518c; text-align: center;'>
	       <tr>
	          <th style='color:#ffffff; width: 50px '></th>
	          <th style='color:#ffffff;vertical-align:middle'>DATE BILLED</th>
	          <th style='color:#ffffff;vertical-align:middle'>DUE DATE</th>
	          <th style='color:#ffffff;vertical-align:middle'>BILLING STMNT NO.</th>
	          <th style='color:#ffffff;vertical-align:middle'>TRANSACTION NO.</th>
	          <th style='color:#ffffff;vertical-align:middle'>SUBSIDIARY</th>
	          <th style='color:#ffffff;vertical-align:middle'>CLIENT</th>
	          <th style='color:#ffffff;vertical-align:middle'>AMOUNT</th>
	          <th style='color:#ffffff;vertical-align:middle'>VAT</th>
	          <th style='color:#ffffff;vertical-align:middle'>AMOUNT DUE</th>
	          <th style='color:#ffffff;vertical-align:middle'>STATUS</th>
	          <th style='color:#ffffff;vertical-align:middle'>O.R. NO.</th>
	          <th style='color:#ffffff;vertical-align:middle'>COLLECTED DATE</th>
	          
	    </thead>";

	$query = "SELECT *
		FROM billing
		WHERE (bill_date BETWEEN '$date_from' AND '$date_to')
		$where
		ORDER BY bill_date, invoice_no";
	$res = $conn->query($query);
	if($res->rowCount() > 0){
		$rowno = 1;
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$ref_no = "";
			$code_sub = select_value_by_id($conn, $row['subsidiary_id'], "code_subsidiary", "subsidiary");
			$client= "";
			if($row['client_ref_no'] != ""){
				$ref_no = $row['client_ref_no'];
				$client = get_field_value($conn, $row['client_id'], "name_client", "clients");
			}else if($row['vlts_ref_no'] != ""){
				$ref_no = $row['vlts_ref_no'];
				$client = get_field_value($conn, $row['client_id'], "name_client", "vlts_clients");
			}else if($row['trans_no'] != ""){
				$ref_no = $row['trans_no'];
				$client = get_field_value($conn, $row['client_id'], "name_client", "vpms_clients");
			}

			$status = "RECEIVABLES";
			$orno = "";
			$or_date = "";
			$query_sub = "SELECT * FROM collection_item WHERE billing_id = '".$row['id']."' AND collection_id IN (SELECT id FROM collection)";
			$res_sub = $conn->query($query_sub);
			if($row_sub = $res_sub->fetch(PDO::FETCH_ASSOC)){
				$status = "COLLECTED";
				$orno = select_value_by_id($conn, $row_sub['collection_id'], "or_no", "collection");
				$or_date = select_value_by_id($conn, $row_sub['collection_id'], "or_date", "collection");
			}
			

			$str .= "<tr><td>".$rowno."</td>
				<td>".format_date($row['bill_date'])."</td>
				<td>".format_date($row['due_date'])."</td>
				<td>".$row['invoice_no']."</td>
				<td>".$ref_no."</td>
				<td>".$code_sub."</td>
				<td>".$client."</td>
				<td>". number_format($row['amount_due'], 2)."</td>
				<td>". number_format($row['amount_vat'], 2)."</td>
				<td>". number_format($row['amount_billed'], 2)."</td>
				<td>".$status."</td>
				<td>".$orno."</td>
				<td>".($or_date != "" ? format_date($or_date) : "")."</td></tr>";

			$excel_col = "A";
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $rowno); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, format_date($row['bill_date'])); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, format_date($row['due_date'])); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $row['invoice_no']); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $ref_no); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $code_sub); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $client); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $row['amount_due']); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $row['amount_vat']); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $row['amount_billed']); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $status); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, $orno); 
			$excel_col++;
			$objPHPExcel->getActiveSheet()->SetCellValue($excel_col.$excel_row, ($or_date != "" ? format_date($or_date) : "")); 
			$excel_col++;

			$rowno++;
			$excel_row++;
		}

		$objPHPExcel->getActiveSheet()->SetCellValue("A".$excel_row, "TOTAL : "); 
		$objPHPExcel->getActiveSheet()->SetCellValue("H".$excel_row, "=SUM(H9:H".($excel_row-1).")"); 
		$objPHPExcel->getActiveSheet()->SetCellValue("I".$excel_row, "=SUM(I9:I".($excel_row-1).")"); 
		$objPHPExcel->getActiveSheet()->SetCellValue("J".$excel_row, "=SUM(J9:J".($excel_row-1).")"); 

		$objPHPExcel->getActiveSheet()->getStyle("H9:J".$excel_row)->getNumberFormat()->setFormatCode("#,##0.00");
		$objPHPExcel->getActiveSheet()->getStyle("A9:M".$excel_row)->applyFromArray($border_style);
	}else{
		$str .= "<tr><td colspan='13'>NO RECORD TO DISPLAY</td></tr>";
	}

	$str .= "</table>";
	$output_file = "files/billing-summary-".new_id($conn).".xls";
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, "Excel5");
    $objWriter->save($output_file);

    $str = "<a href='" . $output_file . "' target='_blank'><b>DOWNLOAD EXCEL HERE >></b></a><br/><br/>".$str;

	echo "<br/>".$str;
?>