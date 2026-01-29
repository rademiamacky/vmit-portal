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
			<th>REF. NO.</th>
			<th>TRIP DATE</th></tr>";
	//replace this variable with appropriate field name
	$ref_no = $_REQUEST["term"];
	$code_subsidiary = select_value_by_id($conn, $_REQUEST['subsidiary_id'], "code_subsidiary", "subsidiary");
	$query = "SELECT * FROM vlts_trip_ticket
		WHERE ref_no LIKE '%$ref_no%' 
		AND vlts_clients_id = '".$_REQUEST['client_id']."'
		AND id NOT IN (SELECT vlts_trip_ticket_id FROM billing)
		ORDER BY trip_date DESC, ref_no ASC LIMIT 50 ";
	
	$result = $conn->query($query);
	$rowno = 1;
	while ($row = $result->fetch(PDO::FETCH_ASSOC)){
		$class = ($rowno % 2 == 0 ? "class='alternate'" : "");
		
		
		$str .= 
			"<tr $class>
			<td><a href='' onclick='trans_select(" . '"' .$row['id'] .'",' .'"'.$code_subsidiary.'",'. '"'. $row['ref_no'].'"' . ");return false;'>" . $row['ref_no']  . "</a></td>
			<td>".date("M d, Y", strtotime($row['trip_date']))."</td>" . 
			"</tr>";
		$rowno++;
	}
	$str .= "</table>";
	echo $str;
?>
