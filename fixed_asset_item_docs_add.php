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
    
    $docs_as_of = ($_POST['docs_as_of'] != "" && $_POST['docs_as_of'] != "1970-01-01" ? $_POST['docs_as_of'] : "1970-01-01");
    $docs_expire = ($_POST['docs_expire'] != "" && $_POST['docs_expire'] != "1970-01-01" ? $_POST['docs_expire'] : "1970-01-01");

	$folderName = new_id($conn);
	$str = "";
	// Check if the folder already exists
	if (!file_exists("uploads/".$folderName)) {
		// Create the folder
		if (mkdir("uploads/".$folderName, 0777, true)) {
			$str = "Folder created successfully.";
		} else {
			$str = "Failed to create folder.";
		}
	} else {
		$str = "Folder already exists.";
	}

    $query = "INSERT fixed_asset_item_docs SET id = '".$folderName."',
        fixed_asset_item_id = '".$_POST['fixed_asset_item_id']."',
		asset_docs_id = '".$_POST['asset_docs_idx']."',
		filename = '',
        file_desc = '',
        docs_as_of = '".$docs_as_of."',
        docs_expire = '".$docs_expire."',
        renew_type = '".$_POST['renew_type']."',
        encoded_by_id = '".$_SESSION['login_id']."',
        date_log = '".date("Y-m-d H:i:s")."'";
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
	echo $str;
?>
		