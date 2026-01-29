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
			<th>CODE</th>
			<th>NAME</th>
            <th>SERIAL NO.</th>
            <th>CATEGORY</th>
            <th>BRAND</th>
            <th>MODEL</th></tr>";
	//replace this variable with appropriate field name
	$term = $_REQUEST["term"];
	$query = "SELECT * FROM fixed_asset_item
		WHERE asset_code LIKE '%$term%'
        OR asset_name LIKE '%$term%'
        OR serial_no LIKE '%$term%'
		ORDER BY asset_name ASC LIMIT 50 ";
	
	$result = $conn->query($query);
	$rowno = 1;
	while ($row = $result->fetch(PDO::FETCH_ASSOC)){
		$class = ($rowno % 2 == 0 ? "class='alternate'" : "");
		$str .= 
			"<tr $class>
			<td><a href='' onclick='item_select(" . '"' .$row['id'] . '"' . ", ".'"'.$row['asset_name'].'"' .");return false;'>" . $row['asset_code']  . "</a></td>
			<td>".$row['asset_name']."</td>
            <td>".$row['serial_no']."</td>
            <td>".$row['brand']."</td>
            <td>".$row['model']."</td>" . 
			"</tr>";
		$rowno++;
	}
	$str .= "</table>";
	echo $str;
?>
