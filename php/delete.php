<?php
	session_start();
    require('./conn.php');
    require('./functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$table = $_POST['table'];
	$id = $_POST['id'];

	//build the sql statements
	$qupdate = "DELETE FROM $table WHERE id = :id ";
	$params['id'] = $id;

	//make the update
	echo delete_data($conn, $qupdate, $params);		
?>
