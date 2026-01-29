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

	//CHECK DUPLICATE
	$queryChk = "SELECT * FROM accountability_item 
		WHERE accountability_id = '".$_POST['accountability_id']."' 
		AND fixed_asset_item_id = '".$_POST['fixed_asset_item_id']."'
        AND id != '".$_POST['accountability_item_id']."'";
	$resChk = $conn->query($queryChk);
	if($resChk->rowCount() > 0){
		$result = array(
			'success' => false,
			'message' => "Asset Item already exists in this records. No record saved. "
			);
		$str = json_encode($result);
		echo $str;
		exit;
	}
    $date_received = ($_POST['date_received'] != "" ? $_POST['date_received'] : "1970-01-01");
    
    $query = "UPDATE accountability_item SET 
		fixed_asset_item_id = '".$_POST['fixed_asset_item_id']."',
		date_received = '".$date_received."',
        remarks_item = '".$_POST['remarks_item']."'
        WHERE id = '".$_POST['accountability_item_id']."'";
	$res = $conn->query($query);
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
	$conn->query("INSERT error_log SET id = UUID(), query_log ='".urlencode($query)."', error_log = 'added in accountability item', login_id = '".$_SESSION['login_id']."', date_log = '".date("Y-m-d H:i:s")."'");
	echo $str;
?>