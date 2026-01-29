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
			<th>LAST NAME</th>
			<th>FIRST NAME</th>
            <th>MIDDLE NAME</th>
            <th>JOB POSITION</th></tr>";
	//replace this variable with appropriate field name
	$ref_no = $_REQUEST["term"];
	$query = "SELECT * FROM emp
		WHERE lname LIKE '%$ref_no%' AND active = 'Y'
		ORDER BY lname ASC LIMIT 50 ";
	
	$result = $conn->query($query);
	$rowno = 1;
	while ($row = $result->fetch(PDO::FETCH_ASSOC)){
		$class = ($rowno % 2 == 0 ? "class='alternate'" : "");
		$emp_name = $row['lname'] . ", ". $row['fname'];
		$str .= 
			"<tr $class>
			<td><a href='' onclick='emp_select(" . '"' .$row['id'] . '"' . ", ".'"'.$emp_name.'"' .");return false;'>" . $row['lname']  . "</a></td>
			<td>".$row['fname']."</td>
            <td>".$row['mname']."</td>
            <td></td>" . 
			"</tr>";
		$rowno++;
	}
	$str .= "</table>";
	echo $str;
?>
