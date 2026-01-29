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
	$client_id = $_POST['client_id'];
	$subsidiary_id = $_POST['subsidiary_id'];
	$code_subsidiary = select_value_by_id($conn, $subsidiary_id, "code_subsidiary", "subsidiary");

	$client_principal_ids = "";

	if($code_subsidiary == "VMIT"){
		$query = "SELECT * FROM vmit_clients_principals ORDER BY name_principal";
		$res = $conn->query($query);
		$client_principal_ids .= "<option value=''></option>";
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$client_principal_ids .= "<option value='".$row['id']."'>".$row['name_principal']."</option>";
		}
	}else if($code_subsidiary == "VLTS"){
		$query = "SELECT * FROM vlts_clients_agent ORDER BY name_clients_agent";
		$res = $conn->query($query);
		$client_principal_ids .= "<option value=''></option>";
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$client_principal_ids .= "<option value='".$row['id']."'>".$row['name_clients_agent']."</option>";
		}
	}else if($code_subsidiary == "VPMS"){
		$query = "SELECT * FROM vpms_clients_principals ORDER BY name_principal";
		$res = $conn->query($query);
		$client_principal_ids .= "<option value=''></option>";
		while($row = $res->fetch(PDO::FETCH_ASSOC)){
			$client_principal_ids .= "<option value='".$row['id']."'>".$row['name_principal']."</option>";
		}
	}

	$result = array(
		'success' => true,
		'message' => "",
		'client_principal_ids' => $client_principal_ids
	);
	$str = json_encode($result);
	
	echo $str;
?>
		