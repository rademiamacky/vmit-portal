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
    $subsidiary_id = $_REQUEST['subsidiary_id'];

	$query = "SELECT * FROM emp
		WHERE lname LIKE '%$ref_no%' AND active = 'Y'
        AND subsidiary_id = '".$subsidiary_id."'
		ORDER BY lname ASC LIMIT 50 ";
	
	$result = $conn->query($query);
    if($result->rowCount()>0){
        $rowno = 1;
        while ($row = $result->fetch(PDO::FETCH_ASSOC)){
            $class = ($rowno % 2 == 0 ? "class='alternate'" : "");
            $emp_name = $row['lname'] . ", ". $row['fname'];
            $str .= 
                "<tr $class>
                <td><a href='' onclick='req_emp_select(" . '"' .$row['id'] . '"' . ", ".'"'.$emp_name.'"' .");return false;'>" . $row['lname']  . "</a></td>
                <td>".$row['fname']."</td>
                <td>".$row['mname']."</td>
                <td>".select_value_by_id($conn, $row['post_id'], "name_post", "post")."</td>" . 
                "</tr>";
            $rowno++;
        }
    }else{
        $str .= "<tr><td colspan='4'>No record found.</td></tr>";
    }
	
	$str .= "</table>";
	echo $str;
?>
