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

    $query = "INSERT fixed_asset_item_docs_files SET id = UUID(),
        fixed_asset_item_docs_id = '".$_POST['fixed_asset_item_docs_id']."',
		filename = '".$_POST['filename']."',
		file_desc = '".$_POST['file_desc']."',
        prio = '".date("Y-m-d H:i:s")."'";
	$res = $conn->query($query);
    $conn->query("INSERT error_log SET id = UUID(), query_log ='".urlencode($query)."', error_log = 'added in fixed asset item docs_files', login_id = '".$_SESSION['login_id']."', date_log = '".date("Y-m-d H:i:s")."'");
	try{
		$result = array(
				'success' => true,
				'message' => "Record saved successfully."
				);
		$str = json_encode($result);
		
	}catch(PDOException $e){
		$result = array(
				'success' => false,
				'message' => "Error saving. ". $e
				);
		$str = json_encode($result);
		
	}
	echo $str;
?>
		