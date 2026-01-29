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

	if(!isset($_SESSION['login_id'])){
		$result = array(
				'success' => false,
				'message' => "Your session has expired. Please relogin."
				);
		$str = json_encode($result);
		echo $str;
		exit;
	}

	$str = "";
	$clients = "";
	$subsidiary_id = $_POST['subsidiary_id'];
	$code_subsidiary = select_value_by_id($conn, $subsidiary_id, "code_subsidiary", "subsidiary");
	if($code_subsidiary == "VMIT"){
		$query = "SELECT * FROM clients ORDER BY name_client";
		$res = $conn->query($query);
		$clients .= "<option value=''></option>";
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$clients .= "<option value='".$row['id']."'>".$row['name_client']."</option>";
		}	
	}else if($code_subsidiary == "VLTS"){
		$query = "SELECT * FROM vlts_clients ORDER BY name_client";
		$res = $conn->query($query);
		$clients .= "<option value=''></option>";
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$clients .= "<option value='".$row['id']."'>".$row['name_client']."</option>";
		}
	}else if($code_subsidiary == "VPMS"){
		$query = "SELECT * FROM vpms_clients ORDER BY name_client";
		$res = $conn->query($query);
		$clients .= "<option value=''></option>";
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$clients .= "<option value='".$row['id']."'>".$row['name_client']."</option>";
		}
	}

	$result = array(
		'success' => true,
		'message' => "",
		'client_ids' => $clients
	);
	$str = json_encode($result);
	
	echo $str;
?>
		