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
			<th>SUPPLIER NAME</th></tr>";
	//replace this variable with appropriate field name
	$term = $_REQUEST["term"];
    $subsidiary_id = $_REQUEST['subsidiary_id'];

	$query = "SELECT * FROM supplier
		WHERE name_supplier LIKE '%$term%' AND subsidiary_id = '".$subsidiary_id."'
		ORDER BY name_supplier ASC LIMIT 50 ";
	
	$result = $conn->query($query);
    if($result->rowCount()  > 0){
        $rowno = 1;
        while ($row = $result->fetch(PDO::FETCH_ASSOC)){
            $class = ($rowno % 2 == 0 ? "class='alternate'" : "");
            $str .= 
                "<tr $class>
                <td><a href='' onclick='supplier_select(" . '"' .$row['id'] . '"' . ", ".'"'.$row['name_supplier'].'"' .");return false;'>" . $row['name_supplier']  . "</a></td>
                
                </tr>";
            $rowno++;
        }
    }else{
        $str .= "<tr><td>No record found.</td></tr>";
    }
	
	$str .= "</table>";
	echo $str;
?>
