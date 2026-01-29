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
			<th>TRIP DATE</th>
			<th>DISPATCH NO.</th></tr>";
	//replace this variable with appropriate field name
	$ref_no = $_REQUEST["term"];
	$code_subsidiary = select_value_by_id($conn, $_REQUEST['subsidiary_id'], "code_subsidiary", "subsidiary");
	$query = "SELECT * FROM vpms_operation
		WHERE trans_no LIKE '%$ref_no%' 
		AND vpms_clients_id = '".$_REQUEST['client_id']."'
		AND id NOT IN (SELECT vpms_operation_id FROM billing)
		ORDER BY trans_date DESC, trans_no ASC LIMIT 50 ";
	
	$result = $conn->query($query);
	$rowno = 1;
	while ($row = $result->fetch(PDO::FETCH_ASSOC)){
		$class = ($rowno % 2 == 0 ? "class='alternate'" : "");
		
		
		$str .= 
			"<tr $class>
			<td><a href='' onclick='trans_select(" . '"' .$row['id'] .'",' .'"'.$code_subsidiary.'",'. '"'. $row['trans_no'].'"' . ");return false;'>" . $row['trans_no']  . "</a></td>
			<td>".date("M d, Y", strtotime($row['trans_date']))."</td>
			<td>".$row['dt_no']."</td>" . 
			"</tr>";
		$rowno++;
	}
	$str .= "</table>";
	echo $str;
?>
