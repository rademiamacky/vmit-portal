<?php
    require("./php/conn.php");
    require("./php/functions.php");
    require("./php/fpdf.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    error_reporting(E_ERROR | E_PARSE);
    ini_set('display_errors', TRUE);

    $conn = connect(CONN_STRING, USER, PASSWORD);
    $conn->query("SET NAMES 'utf8'");
    $conn->query("SET CHARACTER SET utf8");

    $page = new FPDF('P', "mm", "A4");
    $page->SetMargins(5,10,5);
    $page->AddPage('P');
    $page->SetFont(FONT_NAME, "", FONT_SIZE);   
    $page->SetAutoPageBreak(true, 10);
    $id = $_POST['id'];
    $invoice_no = get_field_value($conn, $id, "invoice_no", "billing");
    $bs_no = get_field_value($conn, $id, "bs_no", "billing");
    $subsidiary_id = get_field_value($conn, $id, "subsidiary_id", "billing");
    $code_sub = get_field_value($conn, $subsidiary_id, "code_subsidiary", "subsidiary");

    $page->SetXY(0, 15);
    $page->SetFont("Arial", "B", 12);

    $page->Cell(210, 5,  "VERTEX MARITIME INTERNATIONAL TRADING INC.", 0, 0, "C");
    $page->SetFont("Arial", "", 9);
    $page->SetXY(0, $page->GetY() + 4);
    $page->Cell(210, 5,  "Unit 201 2/F Bachrach Bldg. II, 23rd St. cor. Railroad Drive", 0, 0, "C");
    $page->SetXY(0, $page->GetY() + 4);
    $page->Cell(210, 5,  "Zone 68, Barangay 653, Port Area, Manila", 0, 0, "C");
    $page->SetXY(0, $page->GetY() + 4);
    $page->Cell(210, 5,  "VAT Reg. TIN-009-719-104-00000", 0, 0, "C");

    $page->SetFont("Arial", "B", 10);
    $page->SetXY(0, $page->GetY() + 10);
    $page->Cell(210, 5,  "BILLING STATEMENT", 0, 0, "C");
    $page->SetXY(150, $page->GetY());
    $page->Cell(40, 5,  "NO. ". ($invoice_no != '' ? $invoice_no : $bs_no) , 0, 0, "L");

    $client_id = get_field_value($conn, $id, "client_id", "billing");
    $client_principal_id = get_field_value($conn, $_POST['id'], "client_principal_id", "billing");
    $tin = "";
    $address = "";
    $bus_style = "";
    $bus_type = "LOCAL";
    $direct_bill = "N";
    if($code_sub == "VLTS"){
        $name_principal = get_field_value($conn, $client_principal_id, "name_clients_agent", "vlts_clients_agent");
        $name_client = get_field_value($conn, $client_id, "name_client", "vlts_clients");
        if($client_principal_id != ""){
            $direct_bill = get_field_value($conn, $client_principal_id, "direct_bill", "vlts_clients_agent");
            if($direct_bill == "Y"){
                $tin = get_field_value($conn, $client_principal_id, "tin", "vlts_clients_agent");    
                $address = get_field_value($conn, $client_id, "complete_address", "vlts_clients");
                $bus_style = get_field_value($conn, $client_id, "bus_style", "vlts_clients");
                $bus_type = get_field_value($conn, $client_principal_id, "bus_type", "vlts_clients_agent");
            }else{
                $tin = get_field_value($conn, $client_id, "tin", "vlts_clients");
                $address = get_field_value($conn, $client_id, "complete_address", "vlts_clients");
                $bus_style = get_field_value($conn, $client_id, "bus_style", "vlts_clients");
                $bus_type = get_field_value($conn, $client_principal_id, "bus_type", "vlts_clients_agent");
            }
        }else{
            $tin = get_field_value($conn, $client_id, "tin", "vlts_clients");
            $address = get_field_value($conn, $client_id, "complete_address", "vlts_clients");
            $bus_style = get_field_value($conn, $client_id, "bus_style", "vlts_clients");
        }
    }else if($code_sub == "VPMS"){
        $name_principal = get_field_value($conn, $client_principal_id, "name_principal", "vpms_clients_principals");
        $name_client = get_field_value($conn, $client_id, "name_client", "vpms_clients");

        if($client_principal_id != ""){
            $tin = get_field_value($conn, $client_principal_id, "tin", "vpms_clients_principals");
            $address = get_field_value($conn, $client_principal_id, "complete_address", "vpms_clients_principals");
            $bus_style = get_field_value($conn, $client_principal_id, "bus_style", "vpms_clients_principals");
            $bus_type = get_field_value($conn, $client_principal_id, "bus_type", "vpms_clients_principals");
        }else{
            $tin = get_field_value($conn, $client_id, "tin", "vpms_clients");
            $address = get_field_value($conn, $client_id, "complete_address", "vpms_clients");
            $bus_style = get_field_value($conn, $client_id, "bus_style", "vpms_clients");
        }
    }else if($code_sub == "VMIT"){
        $name_principal = get_field_value($conn, $client_principal_id, "name_principal", "vmit_clients_principals");
        $name_client = get_field_value($conn, $client_id, "name_client", "clients");

        if($client_principal_id != ""){
            $tin = get_field_value($conn, $client_principal_id, "tin", "vmit_clients_principals");
            $address = get_field_value($conn, $client_principal_id, "complete_address", "vmit_clients_principals");
            $bus_style = get_field_value($conn, $client_principal_id, "bus_style", "vmit_clients_principals");
            $bus_type = get_field_value($conn, $client_principal_id, "bus_type", "vmit_clients_principals");
        }else{
            $tin = get_field_value($conn, $client_id, "tin", "clients");
            $address = get_field_value($conn, $client_id, "complete_address", "clients");
            $bus_style = get_field_value($conn, $client_id, "bus_style", "clients");
        }
    }
    
    $page->SetFont("Arial", "B", 9);
    $page->SetXY(10, $page->GetY() + 10);
    $y1 = $page->GetY();
    if($client_principal_id != ""){
        $page->Cell(41, 4,  "SERVICE RENDERED TO :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        if($direct_bill == "Y"){
            $page->Cell(89, 4, $name_principal, 0, 0, "L");
        }else{
            $page->Cell(89, 4, $name_client, 0, 0, "L");    
        }
        
        $page->SetFont("Arial", "B", 9);
        $page->Cell(13, 4,  "DATE : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(35, 4,  format_date(get_field_value($conn, $_POST['id'], "bill_date", "billing")), 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetXY(10, $page->GetY() + 4);
        $y2 = $page->GetY();
        $page->Cell(17, 4,  "", 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetX(10);
        if($direct_bill == "Y"){
            $page->Cell(10, 4,  "c/o : ", 0, 0, "L");
            $page->SetFont("Arial", "", 9);
            $page->Cell(120, 4,  $name_client, 0, 0, "L");
        }else{
            $page->Cell(20, 4,  "PRINCIPAL : ", 0, 0, "L");
            $page->SetFont("Arial", "", 9);
            $page->Cell(110, 4,  $name_principal, 0, 0, "L");    
        }
        
        $page->SetFont("Arial", "B", 9);
        $page->Cell(10, 4,  "TIN : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(40, 4,  ($tin != "" ? $tin : "N/A"), 0, 0, "L");
        $page->SetXY(10, $page->GetY() + 4);
        $page->SetFont("Arial", "B", 9);
        $page->Cell(30, 4,  "BUSINESS STYLE :", 0, 0, "L");    
        $y3 = $page->GetY();
        $page->SetFont("Arial", "", 9);
        $page->Cell(100, 4,  $bus_style, 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetXY(140, $y3);
        $page->Cell(17, 4,  "TERMS : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->SetXY(154, $y3);
        //$page->Cell(33, 4,  get_field_value($conn, $_POST['id'], "terms", "billing"), 0, 0, "L");
        $page->MultiCell(50, 4, "Due upon receipt of this statement", 0, "L");
        $page->SetXY(10, $y3 + 4);
        $page->SetFont("Arial", "B", 9);
        $page->Cell(20, 4,  "ADDRESS :", 0, 0, "L");
        $page->SetXY(30, $y3 + 4);
        $page->SetFont("Arial", "", 9);
        $page->MultiCell(110, 4, $address, 0, "L");
        $y4 = $page->GetY();

        //$page->Line(45, $y1 + 4, 135, $y1 + 4);
        //$page->Line(152, $y1 + 4, 195, $y1 + 4);
        //$page->Line(27, $y2 + 4, 135, $y2 + 4);
        //$page->Line(150, $y2 + 4, 195, $y2 + 4);
        //$page->Line(37, $y3 + 4, 135, $y3 + 4);
        //$page->Line(155, $y3 + 4, 195, $y3 + 4);
        //$page->Line(27, $y4, 195, $y4);
    }else{
        $page->Cell(41, 4,  "SERVICE RENDERED TO :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(89, 4, $name_client, 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->Cell(13, 4,  "DATE : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(35, 4,  format_date(get_field_value($conn, $_POST['id'], "bill_date", "billing")), 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetXY(10, $page->GetY() + 4);
        $y2 = $page->GetY();
        $page->Cell(30, 4,  "BUSINESS STYLE :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(100, 4,  $bus_style, 0, 0, "L");
        $page->SetXY(140, $y2);
        $page->SetFont("Arial", "B", 9);
        $page->Cell(10, 4,  "TIN : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(40, 4,  ($tin != "" ? $tin : "N/A"), 0, 0, "L");
        $page->SetXY(10, $page->GetY() + 4);
        $page->SetFont("Arial", "B", 9);
        
        $y3 = $page->GetY();
        $page->Cell(20, 4,  "ADDRESS :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->MultiCell(105, 4, $address, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetXY(140, $y3);
        $page->Cell(17, 4,  "TERMS : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->SetXY(154, $y3);
        //$page->Cell(33, 4,  get_field_value($conn, $_POST['id'], "terms", "billing"), 0, 0, "L");
        $page->MultiCell(40, 4, "Due upon receipt of this statement", 0, "L");
        $page->SetXY(10, $y3 + 4);
        //$page->SetXY(10, $page->GetY() + 4);
        
        //$page->Line(45, $y1 + 4, 135, $y1 + 4);
        //$page->Line(152, $y1 + 4, 195, $y1 + 4);
        //$page->Line(37, $y2 + 4, 135, $y2 + 4);
        //$page->Line(150, $y2 + 4, 195, $y2 + 4);
        //$page->Line(27, $y3 + 4, 135, $y3 + 4);
        //$page->Line(155, $y3 + 4, 195, $y3 + 4);
    }
    
    

    $page->SetXY(10, $page->GetY() + 5);
    $page->SetFont("Arial", "B", 9);
    $page->Cell(25, 5,  "QUANTITY", 1, 0, "C");
    $page->Cell(20, 5,  "UNIT", 1, 0, "C");
    $page->Cell(90, 5,  "DESCRIPTION", 1, 0, "C");
    $page->Cell(25, 5,  "UNIT PRICE", 1, 0, "C");
    $page->Cell(25, 5,  "AMOUNT", 1, 0, "C");
    $first_y = $page->GetY() + 5;
    $page->SetXY(10, $page->GetY() + 5);
    if($code_sub == "VLTS"){
        for ($i=0; $i <= 25 ; $i++) { 
            $page->Cell(25, 5,  "", 1, 0, "C");
            $page->Cell(20, 5,  "", 1, 0, "C");
            $page->Cell(90, 5,  "", 1, 0, "C");
            $page->Cell(25, 5,  "", 1, 0, "C");
            $page->Cell(25, 5,  "", 1, 0, "C");
            $page->SetXY(10, $page->GetY() + 5);
        }
        $last_y = $page->GetY();
        $qty = "";
        $unit = "";
        $desc_item = "";
        $unit_price = "";
        $total_amount = "";
        $page->SetFont("Arial", "", 9);
        $page->SetXY(10, $first_y);
        $query_sub = "SELECT * FROM billing_item WHERE billing_id = '$id' ORDER BY order_no";
        $res_sub = $conn->query($query_sub);
        $next_y = "";
        while($row_sub = $res_sub->fetch(PDO::FETCH_ASSOC)){
            $qty = $row_sub['qty'];
            $unit = $row_sub['unit'];
            $desc_item = $row_sub['desc_item'];
            $unit_price = $row_sub['unit_price'];
            $amount = $row_sub['amount'];
            $total_amount += $amount;
            if($row_sub['order_no'] == 1){
                $page->SetXY(10, $first_y);
            }else{
                $page->SetXY(10, $next_y);
            }
            /*else if($row_sub['order_no'] == 2){
                $page->SetXY(10,94);
            }else if($row_sub['order_no'] == 3){
                $page->SetXY(10,99);
            }else if($row_sub['order_no'] == 4){
                $page->SetXY(10,104);
            }else if($row_sub['order_no'] == 5){
                $page->SetXY(10,109);
            }else if($row_sub['order_no'] == 6){
                $page->SetXY(10,114);
            }
            */

            $page->Cell(25, 5,  ($qty > 0 ? is_decimal($qty) ? number_format($qty, 1) : number_format($qty, 0) : ""), 0, 0, "C");
            $page->Cell(20, 5,  $y. " ".$unit, 0, 0, "C");
            $page->MultiCell(90, 5,  urldecode($desc_item), 0, "L");
            $next_y = $page->GetY();
            if($row_sub['order_no'] == "1"){
                $page->SetXY(145, $first_y);
            }else{
                $page->SetXY(145, $next_y - 5);    
            }
            
            $page->Cell(25, 5, ($unit_price > 0 ? " P".number_format($unit_price, 2) : ""), 0, 0, "R");
            $page->Cell(25, 5,  ($amount > 0 ? "P". number_format($amount, 2) : ""), 0, 0, "R");
            
            
        }
    
        
        
        

        $amount_vat = get_field_value($conn, $id, "amount_vat", "billing");
        $amount_billed = get_field_value($conn, $id, "amount_billed", "billing");

        $page->SetXY(10, $last_y);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(20, 5,  "", 1, 0, "L");
        $page->Cell(60, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "Total Sales (VAT Inclusive)", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(20, 5,  "", 1, 0, "L");
        $page->Cell(60, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "Less: VAT", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VATable Sales", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "LOCAL" ? "P".number_format($total_amount, 2) : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Total", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VAT-Exempt Sales", 1, 0, "L");
        $page->Cell(40, 5,  "-", 1, 0, "C");
        $page->Cell(55, 5,  "Less: SC/PWD-Discount", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "Zero Rated Sales", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "FOREIGN" ? $bus_type : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Amount Due", 1, 0, "L");
        $page->Cell(25, 5,  "P".number_format($total_amount, 2), 1, 0, "R");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VAT Amount", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "LOCAL" ? number_format($amount_vat, 2) : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Add: VAT", 1, 0, "L");
        $page->Cell(25, 5,  ($bus_type == "LOCAL" ? number_format($amount_vat, 2) : "-"), 1, 0, "R");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(105, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "TOTAL AMOUNT DUE", 1, 0, "L");
        $page->Cell(25, 5,  "P".number_format($amount_billed, 2), 1, 0, "R");

        $vlts_trip_ticket_id = get_field_value($conn, $_POST['id'], "vlts_trip_ticket_id", "billing");
        $prepared_by_id = get_field_value($conn, $vlts_trip_ticket_id, "prepared_by_id", "vlts_trip_ticket");
        $prepared_by = get_field_value($conn, $prepared_by_id, "CONCAT(fname, ' ', lname)", "emp");
        $prep_esig =  get_field_value($conn, $prepared_by_id, "dig_signature", "emp");

        $authorized_id = get_field_value($conn, $_POST['id'], "prepared_by_id", "billing");
        $authorized = get_field_value($conn, $authorized_id, "CONCAT(fname, ' ', lname)", "emp");
        $auth_esig =  get_field_value($conn, $authorized_id, "dig_signature", "emp");

    
        if($auth_esig != "" && file_exists("../portal/assets/images/".$auth_esig)){
            $filepath = "../portal/assets/images/".$auth_esig;
            convertImage($filepath, $filepath, 90);
            $page->Image($filepath, 147, $page->GetY() + 23, 20, 10, "jpg");  
        }
        $page->SetFont("Arial", "BI", 8);
        $page->SetXY(10, $page->GetY() + 10);
        $page->Cell(105, 4,  "PAYMENT SHOULD BE MADE VIA BANK TRANSFER", 0, 0, "L");
        $page->SetXY(10, $page->GetY() + 4);
        $page->Cell(105, 4,  "PAYMENT DETAILS", 0, 0, "L");
        $page->SetFont("Arial", "BI", 8);
        $page->SetXY(10, $page->GetY() + 4);
        $page->Cell(105, 4,  "Bank Account Name: ", 0, 0, "L");
        $page->SetFont("Arial", "I", 8);
        $page->SetXY(40, $page->GetY() );
        $page->Cell(105, 4,  "VERTEX MARITIME INTERNATIONAL TRADING INC.", 0, 0, "L");
        $page->SetFont("Arial", "BI", 8);
        $page->SetXY(10, $page->GetY() + 4);
        
        $page->Cell(105, 4,  "Bank Name: ", 0, 0, "L");
        $page->SetFont("Arial", "I", 8);
        $page->SetXY(27, $page->GetY() );
        $page->Cell(105, 4,  "BDO Unibank", 0, 0, "L");
        $page->SetFont("Arial", "BI", 8);
        $page->SetXY(10, $page->GetY() + 4);
        
        $page->Cell(105, 4,  "Bank Branch Address: ", 0, 0, "L");
        $page->SetFont("Arial", "I", 8);
        $page->SetXY(41, $page->GetY() );
        $page->Cell(105, 4,  "048 Taft Ave. - J. Nakpil Malate, Manila", 0, 0, "L");
        $page->SetFont("Arial", "BI", 8);
        $page->SetXY(10, $page->GetY() + 4);
        $y = $page->GetY();
        $page->Cell(105, 4,  "Account Number: ", 0, 0, "L");
        $page->SetFont("Arial", "I", 8);
        $page->SetXY(35, $page->GetY() );
        $page->Cell(105, 4,  "000488024990", 0, 0, "L");
        $page->SetXY(125, $y);
        $page->SetFont("Arial", "", 8);
        $page->Cell(60, 5,  $authorized, 0, 0, "C");
        $page->SetXY(125, $page->GetY() + 5);
        
        $page->Cell(60, 5,  "Authorized Signature", 0, 0, "C");
        $page->Line(131, $page->GetY(), 180, $page->GetY());

        $filename = select_value_by_id($conn, $vlts_trip_ticket_id, "filename", "vlts_trip_ticket");
        if($filename != "" && file_exists("../logistics/assets/images/".$filename)){
            $page->AddPage('P');
            $filepath = "../logistics/assets/images/".$filename;
            convertImage($filepath, $filepath, 90);
            $page->Image($filepath, 10, $page->GetY() + 5, 190, 270, "jpg");  
        }
        $filename2 = select_value_by_id($conn, $vlts_trip_ticket_id, "filename2", "vlts_trip_ticket");
        if($filename2 != "" && file_exists("../logistics/assets/images/".$filename2)){
            $page->AddPage('P');
            $filepath = "../logistics/assets/images/".$filename2;
            convertImage($filepath, $filepath, 90);
            $page->Image($filepath, 10, $page->GetY() + 5, 190, 270, "jpg");  
        }
        $filename3 = select_value_by_id($conn, $vlts_trip_ticket_id, "filename3", "vlts_trip_ticket");
        if($filename3 != "" && file_exists("../logistics/assets/images/".$filename3)){
            $page->AddPage('P');
            $filepath = "../logistics/assets/images/".$filename3;
            convertImage($filepath, $filepath, 90);
            $page->Image($filepath, 10, $page->GetY() + 5, 190, 270, "jpg");  
        }
    }else if($code_sub == "VPMS"){
        for ($i=0; $i <= 25 ; $i++) { 
            $page->Cell(25, 5,  "", 1, 0, "C");
            $page->Cell(20, 5,  "", 1, 0, "C");
            $page->Cell(90, 5,  "", 1, 0, "C");
            $page->Cell(25, 5,  "", 1, 0, "C");
            $page->Cell(25, 5,  "", 1, 0, "C");
            $page->SetXY(10, $page->GetY() + 5);
        }
        $last_y = $page->GetY();
        $qty = "";
        $unit = "";
        $desc_item = "";
        $unit_price = "";
        $amount = "";
        $query_sub = "SELECT * FROM billing_item WHERE billing_id = '$id'";
        $res_sub = $conn->query($query_sub);
        if($row_sub = $res_sub->fetch(PDO::FETCH_ASSOC)){
            $qty = $row_sub['qty'];
            $unit = $row_sub['unit'];
            $desc_item = $row_sub['desc_item'];
            $unit_price = $row_sub['unit_price'];
            $amount = $row_sub['amount'];
        }
    
        
        $page->SetFont("Arial", "", 9);
        $page->SetXY(10, $first_y);
        $page->Cell(25, 5,  $qty, 0, 0, "C");
        $page->Cell(20, 5,  $unit, 0, 0, "C");
        $page->MultiCell(90, 5,  urldecode($desc_item), 0, "C");
        $page->SetXY(145, $first_y);
        $page->Cell(25, 5,  "P".number_format($unit_price, 2), 0, 0, "C");
        $page->Cell(25, 5,  "P". number_format($amount, 2), 0, 0, "C");

        $amount_vat = get_field_value($conn, $id, "amount_vat", "billing");
        $amount_billed = get_field_value($conn, $id, "amount_billed", "billing");

        $page->SetXY(10, $last_y);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(20, 5,  "", 1, 0, "L");
        $page->Cell(60, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "Total Sales (VAT Inclusive)", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(20, 5,  "", 1, 0, "L");
        $page->Cell(60, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "Less: VAT", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VATable Sales", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "LOCAL" ? "P".number_format($amount, 2) : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Total", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VAT-Exempt Sales", 1, 0, "L");
        $page->Cell(40, 5,  "-", 1, 0, "C");
        $page->Cell(55, 5,  "Less: SC/PWD-Discount", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "Zero Rated Sales", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "FOREIGN" ? $bus_type : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Amount Due", 1, 0, "L");
        $page->Cell(25, 5,  "P".number_format($amount, 2), 1, 0, "C");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VAT Amount", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "LOCAL" ? number_format($amount_vat, 2) : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Add: VAT", 1, 0, "L");
        $page->Cell(25, 5,  ($bus_type == "LOCAL" ? number_format($amount_vat, 2) : "-"), 1, 0, "C");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(105, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "TOTAL AMOUNT DUE", 1, 0, "L");
        $page->Cell(25, 5,  "P".number_format($amount_billed, 2), 1, 0, "C");

        $vpms_operation_id = get_field_value($conn, $_POST['id'], "vpms_operation_id", "billing");
        $prepared_by_id = get_field_value($conn, $vpms_operation_id, "prepared_by_id", "vpms_operation");
        $prepared_by = get_field_value($conn, $prepared_by_id, "CONCAT(fname, ' ', lname)", "emp");
        $prep_esig =  get_field_value($conn, $prepared_by_id, "dig_signature", "emp");

        $authorized_id = get_field_value($conn, $_POST['id'], "prepared_by_id", "vlts_billing");
        $authorized = get_field_value($conn, $authorized_id, "CONCAT(fname, ' ', lname)", "emp");
        $auth_esig =  get_field_value($conn, $authorized_id, "dig_signature", "emp");

        if($prep_esig != "" && file_exists("../portal/assets/images/".$prep_esig)){
            $filepath = "../portal/assets/images/".$prep_esig;
            convertImage($filepath, $filepath, 90);
            $page->Image($filepath, 45, $page->GetY() + 15, 20, 10, "jpg");  
        }
        if($auth_esig != "" && file_exists("../portal/assets/images/".$auth_esig)){
            $filepath = "../portal/assets/images/".$auth_esig;
            convertImage($filepath, $filepath, 90);
            $page->Image($filepath, 147, $page->GetY() + 15, 20, 10, "jpg");  
        }
        $page->SetXY(0, $page->GetY() + 25);
        $page->Cell(105, 5,  $prepared_by, 0, 0, "C");
        $page->Cell(105, 5,  $authorized, 0, 0, "C");
        $page->SetXY(0, $page->GetY() + 5);
        $page->Cell(105, 5,  "Prepared by", 0, 0, "C");
        $page->Cell(105, 5,  "Authorized Signature", 0, 0, "C");
        $page->Line(25, $page->GetY(), 85, $page->GetY());
        $page->Line(130, $page->GetY(), 185, $page->GetY());
    }else if($code_sub == "VMIT"){
        $page->SetFont("Arial", "", 9);
        $rowno = 0;
        $qty = "";
        $unit = "";
        $desc_item = "";
        $unit_price = "";
        $amount = "";
        $before_y = "";
        $query_sub = "SELECT * FROM billing_item WHERE billing_id = '$id'";
        $res_sub = $conn->query($query_sub);
        while($row_sub = $res_sub->fetch(PDO::FETCH_ASSOC)){
            $rowno++;
            $qty = $row_sub['qty'];
            $unit = $row_sub['unit'];
            $desc_item = $row_sub['desc_item'];
            $unit_price = $row_sub['unit_price'];
            $amount = $row_sub['amount'];

            $before_y = $page->GetY();
            $page->SetXY(55, $before_y);
            $page->MultiCell(90, 5,  $desc_item, 1,"L");
            $after_y = $page->GetY();
            $height = $after_y - $before_y;
            $page->SetXY(10, $before_y);
            $page->Cell(25, ($height > 5 ? $height : 5),  $qty, 1, 0, "C");
            $page->Cell(20, ($height > 5 ? $height : 5),  $unit, 1, 0, "C");
            $page->SetX($page->GetX() + 90);
            $page->Cell(25, ($height > 5 ? $height : 5),  $unit_price, 1, 0, "C");
            $page->Cell(25, ($height > 5 ? $height : 5),  number_format($amount, 2), 1, 0, "C");
            $page->SetXY(10, $page->GetY() + $height);
/*
            
            
            
            
            
  */          
        }
        
        if($rowno < 27){
            $x = 27 - $rowno;
            for ($i=0;  $i < $x ; $i++) { 
                $page->Cell(25, 5,  "", 1, 0, "C");
                $page->Cell(20, 5,  "", 1, 0, "C");
                $page->Cell(90, 5,  "", 1, 0, "C");
                $page->Cell(25, 5,  "", 1, 0, "C");
                $page->Cell(25, 5,  "", 1, 0, "C");
                $page->SetXY(10, $page->GetY() + 5);
            }
        }
        
        

        $amount_vat = get_field_value($conn, $id, "amount_vat", "billing");
        $amount_billed = get_field_value($conn, $id, "amount_billed", "billing");

        //$page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(20, 5,  "", 1, 0, "L");
        $page->Cell(60, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "Total Sales (VAT Inclusive)", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(20, 5,  "", 1, 0, "L");
        $page->Cell(60, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "Less: VAT", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VATable Sales", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "LOCAL" ? "P".number_format($amount, 2) : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Total", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VAT-Exempt Sales", 1, 0, "L");
        $page->Cell(40, 5,  "-", 1, 0, "C");
        $page->Cell(55, 5,  "Less: SC/PWD-Discount", 1, 0, "L");
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "Zero Rated Sales", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "FOREIGN" ? $bus_type : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Amount Due", 1, 0, "L");
        $page->Cell(25, 5,  "P".number_format($amount, 2), 1, 0, "C");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(25, 5,  "", 1, 0, "L");
        $page->Cell(40, 5,  "VAT Amount", 1, 0, "L");
        $page->Cell(40, 5,  ($bus_type == "LOCAL" ? number_format($amount_vat, 2) : "-"), 1, 0, "C");
        $page->Cell(55, 5,  "Add: VAT", 1, 0, "L");
        $page->Cell(25, 5,  ($bus_type == "LOCAL" ? number_format($amount_vat, 2) : "-"), 1, 0, "C");
        $page->SetXY(10, $page->GetY() + 5);
        $page->Cell(105, 5,  "", 1, 0, "L");
        $page->Cell(55, 5,  "TOTAL AMOUNT DUE", 1, 0, "L");
        $page->Cell(25, 5,  "P".number_format($amount_billed, 2), 1, 0, "C");

        $vmit_po_m_id = get_field_value($conn, $_POST['id'], "vmit_po_m_id", "billing");
        $prepared_by_id = get_field_value($conn, $vmit_po_m_id, "prepared_by_id", "po_m");
        $prepared_by = get_field_value($conn, $prepared_by_id, "CONCAT(fname, ' ', lname)", "emp");
        $prep_esig =  get_field_value($conn, $prepared_by_id, "dig_signature", "emp");

        $authorized_id = get_field_value($conn, $_POST['id'], "prepared_by_id", "vlts_billing");
        $authorized = get_field_value($conn, $authorized_id, "CONCAT(fname, ' ', lname)", "emp");
        $auth_esig =  get_field_value($conn, $authorized_id, "dig_signature", "emp");

        if($prep_esig != "" && file_exists("../portal/assets/images/".$prep_esig)){
            $filepath = "../portal/assets/images/".$prep_esig;
            convertImage($filepath, $filepath, 90);
            $page->Image($filepath, 45, $page->GetY() + 15, 20, 10, "jpg");  
        }
        if($auth_esig != "" && file_exists("../portal/assets/images/".$auth_esig)){
            $filepath = "../portal/assets/images/".$auth_esig;
            convertImage($filepath, $filepath, 90);
            $page->Image($filepath, 147, $page->GetY() + 15, 20, 10, "jpg");  
        }
        $page->SetXY(0, $page->GetY() + 25);
        $page->Cell(105, 5,  $prepared_by, 0, 0, "C");
        $page->Cell(105, 5,  $authorized, 0, 0, "C");
        $page->SetXY(0, $page->GetY() + 5);
        $page->Cell(105, 5,  "Prepared by", 0, 0, "C");
        $page->Cell(105, 5,  "Authorized Signature", 0, 0, "C");
        $page->Line(25, $page->GetY(), 85, $page->GetY());
        $page->Line(130, $page->GetY(), 185, $page->GetY());
    }
    

    $inputFileName = ($invoice_no != '' ? $invoice_no : $bs_no).".pdf";
    if(file_exists("files/".$inputFileName)) {
        unlink("files/".$inputFileName);
    }
    $page->Output('files/'.$inputFileName,'F');

    $output_file = "./files/" . $inputFileName;

    $str = "<a href='".$output_file."' target='_blank'><b>DOWNLOAD HERE >></a></b><br/>";

    echo $str;
?>

<?php 
    function convertImage($originalImage, $outputImage, $quality){
        // jpg, png, gif or bmp?
        $exploded = explode('.',$originalImage);
        $ext = $exploded[count($exploded) - 1]; 

        if (preg_match('/jpg|jpeg/i',$ext))
            $imageTmp=imagecreatefromjpeg($originalImage);
        else if (preg_match('/png/i',$ext))
            $imageTmp=imagecreatefrompng($originalImage);
        else if (preg_match('/gif/i',$ext))
            $imageTmp=imagecreatefromgif($originalImage);
        else if (preg_match('/bmp/i',$ext))
            $imageTmp=imagecreatefrombmp($originalImage);
        else
            return 0;

        // quality is a value from 0 (worst) to 100 (best)
        imagejpeg($imageTmp, $outputImage, $quality);
        imagedestroy($imageTmp);

        return 1;
    }
?>