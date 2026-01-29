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

	$str = "<table class='table table-striped table-bordered'>
		<tr style='background-color:black;color:white;text-align:center'>
			<th>P.O. NO.</th>
			<th>DATE</th>
			<th>DELIVERY NO.</th></tr>";
	//replace this variable with appropriate field name
	$ref_no = $_REQUEST["term"];
	$code_subsidiary = select_value_by_id($conn, $_REQUEST['subsidiary_id'], "code_subsidiary", "subsidiary");
	$query = "SELECT * FROM po_m
		WHERE client_ref_no LIKE '%$ref_no%' 
		AND clients_id = '".$_REQUEST['client_id']."'
		AND id NOT IN (SELECT vmit_po_m_id FROM billing)
		ORDER BY trans_date DESC, client_ref_no ASC LIMIT 50 ";
	
	$result = $conn->query($query);
	$rowno = 1;
	while ($row = $result->fetch(PDO::FETCH_ASSOC)){
		$class = ($rowno % 2 == 0 ? "class='alternate'" : "");
		$dr_no = "";
		$qsub = "SELECT * FROM del_m WHERE po_m_id = '".$row['id']."'";
		$ressub= $conn->query($qsub);
		if($rowsub = $ressub->fetch(PDO::FETCH_ASSOC)){
			$dr_no = $rowsub['ref_no_del'];
		}
		
		$str .= 
			"<tr $class>
			<td><a href='' onclick='trans_select(" . '"' .$row['id'] .'",' .'"'.$code_subsidiary.'",'. '"'. $row['client_ref_no'].'"' . ");return false;'>" . $row['client_ref_no']  . "</a></td>
			<td>".date("M d, Y", strtotime($row['trans_date']))."</td>
			<td>".$dr_no."</td>" . 
			"</tr>";
		$rowno++;
	}
	$str .= "</table>";
	echo $str;
?>
