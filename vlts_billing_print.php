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
    $invoice_no = get_field_value($conn, $id, "invoice_no", "vlts_billing");
    $vlts_invoice_no = get_field_value($conn, $id, "vlts_invoice_no", "vlts_billing");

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
    $page->Cell(40, 5,  "NO. ". ($invoice_no != '' ? $invoice_no : $vlts_invoice_no) , 0, 0, "L");

    $client_id = get_field_value($conn, $id, "vlts_clients_id", "vlts_billing");
    $vlts_clients_agent_id = get_field_value($conn, $_POST['id'], "vlts_clients_agent_id", "vlts_billing");
    $tin = "";
    $address = "";
    $bus_style = "";
    $bus_type = "LOCAL";
    if($vlts_clients_agent_id != ""){
        $tin = get_field_value($conn, $vlts_clients_agent_id, "tin", "vlts_clients_agent");
        $address = get_field_value($conn, $vlts_clients_agent_id, "complete_address", "vlts_clients_agent");
        $bus_style = get_field_value($conn, $vlts_clients_agent_id, "bus_style", "vlts_clients_agent");
        $bus_type = get_field_value($conn, $vlts_clients_agent_id, "bus_type", "vlts_clients_agent");
    }else{
        $tin = get_field_value($conn, $client_id, "tin", "vlts_clients");
        $address = get_field_value($conn, $client_id, "complete_address", "vlts_clients");
        $bus_style = get_field_value($conn, $client_id, "bus_style", "vlts_clients");
    }
    $page->SetFont("Arial", "B", 9);
    $page->SetXY(10, $page->GetY() + 10);
    $y1 = $page->GetY();
    if($vlts_clients_agent_id != ""){
        $page->Cell(35, 4,  "Service Rendered to :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(95, 4, get_field_value($conn, $vlts_clients_agent_id, "name_clients_agent", "vlts_clients_agent"), 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->Cell(15, 4,  "Date : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(35, 4,  format_date(get_field_value($conn, $_POST['id'], "bill_date", "vlts_billing")), 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetXY(10, $page->GetY() + 4);
        $y2 = $page->GetY();
        $page->Cell(17, 4,  "", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(113, 4,  "c/o ". get_field_value($conn, $client_id, "name_client", "vlts_clients"), 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->Cell(10, 4,  "TIN : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(40, 4,  $tin, 0, 0, "L");
        $page->SetXY(10, $page->GetY() + 4);
        $page->SetFont("Arial", "B", 9);
        $page->Cell(30, 4,  "Business Style :", 0, 0, "L");    
        $y3 = $page->GetY();
        $page->SetFont("Arial", "", 9);
        $page->Cell(100, 4,  $bus_style, 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetXY(140, $y3);
        $page->Cell(17, 4,  "TERMS : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(33, 4,  get_field_value($conn, $_POST['id'], "terms", "vlts_billing"), 0, 0, "L");
        $page->SetXY(10, $page->GetY() + 4);
        $page->SetFont("Arial", "B", 9);
        $page->Cell(17, 4,  "Address :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->MultiCell(170, 4, $address, 0, "L");
        $y4 = $page->GetY();

        $page->Line(45, $y1 + 4, 135, $y1 + 4);
        $page->Line(152, $y1 + 4, 195, $y1 + 4);
        $page->Line(27, $y2 + 4, 135, $y2 + 4);
        $page->Line(150, $y2 + 4, 195, $y2 + 4);
        $page->Line(37, $y3 + 4, 135, $y3 + 4);
        $page->Line(155, $y3 + 4, 195, $y3 + 4);
        $page->Line(27, $y4, 195, $y4);
    }else{
        $page->Cell(35, 4,  "Service Rendered to :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(95, 4, get_field_value($conn, $client_id, "name_client", "vlts_clients"), 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->Cell(15, 4,  "Date : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(35, 4,  format_date(get_field_value($conn, $_POST['id'], "bill_date", "vlts_billing")), 0, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetXY(10, $page->GetY() + 4);
        $y2 = $page->GetY();
        $page->Cell(27, 4,  "Business Style :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(100, 4,  $bus_style, 0, 0, "L");
        $page->SetXY(140, $y2);
        $page->SetFont("Arial", "B", 9);
        $page->Cell(10, 4,  "TIN : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(40, 4,  $tin, 0, 0, "L");
        $page->SetXY(10, $page->GetY() + 4);
        $page->SetFont("Arial", "B", 9);
        
        $y3 = $page->GetY();
        $page->Cell(17, 4,  "Address :", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->MultiCell(170, 4, $address, 0, "L");
        $page->SetFont("Arial", "B", 9);
        $page->SetXY(140, $y3);
        $page->Cell(17, 4,  "TERMS : ", 0, 0, "L");
        $page->SetFont("Arial", "", 9);
        $page->Cell(33, 4,  get_field_value($conn, $_POST['id'], "terms", "vlts_billing"), 0, 0, "L");
        $page->SetXY(10, $page->GetY() + 4);
        
        $page->Line(45, $y1 + 4, 135, $y1 + 4);
        $page->Line(152, $y1 + 4, 195, $y1 + 4);
        $page->Line(37, $y2 + 4, 135, $y2 + 4);
        $page->Line(150, $y2 + 4, 195, $y2 + 4);
        $page->Line(27, $y3 + 4, 135, $y3 + 4);
        $page->Line(155, $y3 + 4, 195, $y3 + 4);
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
    
    for ($i=0; $i <= 25 ; $i++) { 
        $page->Cell(25, 5,  "", 1, 0, "C");
        $page->Cell(20, 5,  "", 1, 0, "C");
        $page->Cell(90, 5,  "", 1, 0, "C");
        $page->Cell(25, 5,  "", 1, 0, "C");
        $page->Cell(25, 5,  "", 1, 0, "C");
        $page->SetXY(10, $page->GetY() + 5);
    }
    $last_y = $page->GetY();
    $details = get_field_value($conn, $_POST['id'], "description", "vlts_billing");
    $unit_price = get_field_value($conn, $_POST['id'], "unit_price", "vlts_billing");
    $vat_amount = get_field_value($conn, $_POST['id'], "vat_amount", "vlts_billing");
    
    $page->SetFont("Arial", "", 9);
    $page->SetXY(10, $first_y);
    $page->Cell(25, 5,  get_field_value($conn, $_POST['id'], "qty", "vlts_billing"), 0, 0, "C");
    $page->Cell(20, 5,  get_field_value($conn, $_POST['id'], "unit", "vlts_billing"), 0, 0, "C");
    $page->MultiCell(90, 5,  urldecode($details), 0, "L");
    $page->SetXY(145, $first_y);
    $page->Cell(25, 5,  "P".number_format($unit_price, 2), 0, 0, "C");
    $page->Cell(25, 5,  "P". number_format($unit_price, 2), 0, 0, "C");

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
    $page->Cell(40, 5,  "-", 1, 0, "C");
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
    $page->Cell(40, 5,  $bus_type, 1, 0, "C");
    $page->Cell(55, 5,  "Amount Due", 1, 0, "L");
    $page->Cell(25, 5,  "P".number_format($unit_price, 2), 1, 0, "C");
    $page->SetXY(10, $page->GetY() + 5);
    $page->Cell(25, 5,  "", 1, 0, "L");
    $page->Cell(40, 5,  "VAT Amount", 1, 0, "L");
    $page->Cell(40, 5,  "-", 1, 0, "C");
    $page->Cell(55, 5,  "Add: VAT", 1, 0, "L");
    $page->Cell(25, 5,  number_format($vat_amount, 2), 1, 0, "C");
    $page->SetXY(10, $page->GetY() + 5);
    $page->Cell(105, 5,  "", 1, 0, "L");
    $page->Cell(55, 5,  "TOTAL AMOUNT DUE", 1, 0, "L");
    $page->Cell(25, 5,  "P".number_format($unit_price + $vat_amount, 2), 1, 0, "C");

    $vlts_trip_ticket_id = get_field_value($conn, $_POST['id'], "vlts_trip_ticket_id", "vlts_billing");
    $prepared_by_id = get_field_value($conn, $vlts_trip_ticket_id, "prepared_by_id", "vlts_trip_ticket");
    $prepared_by = get_field_value($conn, $prepared_by_id, "CONCAT(fname, ' ', lname)", "emp");
    $prep_esig =  get_field_value($conn, $prepared_by_id, "dig_signature", "emp");

    $authorized_id = get_field_value($conn, $_POST['id'], "prepared_by_id", "vlts_billing");
    $authorized = get_field_value($conn, $authorized_id, "CONCAT(fname, ' ', lname)", "emp");
    $auth_esig =  get_field_value($conn, $authorized_id, "dig_signature", "emp");

    if($prep_esig != "" && file_exists("../portal/assets/images/".$prep_esig)){
        $filepath = "../portal/assets/images/".$prep_esig;
        convertImage($filepath, $filepath, 90);
        $page->Image($filepath, 38, $page->GetY() + 10, 30, 20, "jpg");  
    }
    if($auth_esig != "" && file_exists("../portal/assets/images/".$auth_esig)){
        $filepath = "../portal/assets/images/".$auth_esig;
        convertImage($filepath, $filepath, 90);
        $page->Image($filepath, 142, $page->GetY() + 10, 30, 20, "jpg");  
    }
    $page->SetXY(0, $page->GetY() + 25);
    $page->Cell(105, 5,  $prepared_by, 0, 0, "C");
    $page->Cell(105, 5,  $authorized, 0, 0, "C");
    $page->SetXY(0, $page->GetY() + 5);
    $page->Cell(105, 5,  "Prepared by", 0, 0, "C");
    $page->Cell(105, 5,  "Authorized Signature", 0, 0, "C");
    $page->Line(25, $page->GetY(), 85, $page->GetY());
    $page->Line(130, $page->GetY(), 185, $page->GetY());
    
    
    //

    $inputFileName = ($invoice_no != '' ? $invoice_no : $vlts_invoice_no).".pdf";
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
    