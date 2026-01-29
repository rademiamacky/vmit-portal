<?php
	session_start();
    require('./conn.php');
    require('./functions.php');
    error_reporting(E_ALL); ini_set('display_errors', 1); 

    $conn = connect(CONN_STRING, USER, PASSWORD);

	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

	$table = $_POST['table'];
	$id = $_POST['id'];
	$str = "";
	$query = "SELECT * FROM $table WHERE id = '$id' LIMIT 1";
	
	$stmnt = $conn->query($query);
	if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
		foreach($row as $key => $value) {
			if($key == "details" || $key == "subject" || $key == "email" || $key == "company" || $key == "details" || $key == "remarks" || $key == "content" || $key == "title_notification" || $key == "contents" || $key == "description"){
				$row[$key] = urldecode($value);
			}else if($value == "1970-01-01"){
				$row[$key] = "";	
			}
			else{
				$row[$key] = $value;	
			}
			
		}
		
		$str = json_encode($row);
	}
	echo $str;
?>
