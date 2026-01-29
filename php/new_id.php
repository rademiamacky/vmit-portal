<?php
	session_start();
    require('./conn.php');
    require('./functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);
    
	echo new_id($conn);
?>
