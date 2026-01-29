<?php
	session_start();
    require("conn.php");
    require("functions.php");
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");
	
	log_out();

	header("Location: ../index.php");
?>