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

	$qchk = "SELECT * FROM pay_group WHERE name_pay_group = '".$_POST['name_pay_group']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Pay Group Name already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
	$w_tax = (isset($_POST['w_tax']) && $_POST['w_tax'] != "" ? $_POST['w_tax'] : "N");
	$w_wtax_5 = (isset($_POST['w_wtax_5']) && $_POST['w_wtax_5'] != "" ? $_POST['w_wtax_5'] : "N");
	$w_sss = (isset($_POST['w_sss']) && $_POST['w_sss'] != "" ? $_POST['w_sss'] : "N");
	$w_sss_prov = (isset($_POST['w_sss_prov']) && $_POST['w_sss_prov'] != "" ? $_POST['w_sss_prov'] : "N");
	$w_phic = (isset($_POST['w_phic']) && $_POST['w_phic'] != "" ? $_POST['w_phic'] : "N");
	$w_hdmf = (isset($_POST['w_hdmf']) && $_POST['w_hdmf'] != "" ? $_POST['w_hdmf'] : "N");

	$tax_sched = (isset($_POST['tax_sched']) && $_POST['tax_sched'] != "" ? $_POST['tax_sched'] : 0);
	$sss_sched = (isset($_POST['sss_sched']) && $_POST['sss_sched'] != "" ? $_POST['sss_sched'] : 0);
	$sss_prov_sched = (isset($_POST['sss_prov_sched']) && $_POST['sss_prov_sched'] != "" ? $_POST['sss_prov_sched'] : 0);
	$phic_sched = (isset($_POST['phic_sched']) && $_POST['phic_sched'] != "" ? $_POST['phic_sched'] : 0);
	$hdmf_sched = (isset($_POST['hdmf_sched']) && $_POST['hdmf_sched'] != "" ? $_POST['hdmf_sched'] : 0);

	$query = "INSERT pay_group SET id = '".$_POST['id']."',
		name_pay_group = '".$_POST['name_pay_group']."',
		frequency = '".$_POST['frequency']."',
		w_tax = '".$w_tax."',
		w_wtax_5 = '".$w_wtax_5."',
		w_sss = '".$w_sss."',
		w_sss_prov = '".$w_sss_prov."',
		w_phic = '".$w_phic."',
		w_hdmf = '".$w_hdmf."',
		tax_sched = '".$tax_sched."',
		sss_sched = '".$sss_sched."',
		sss_prov_sched = '".$sss_prov_sched."',
		phic_sched = '".$phic_sched."',
		hdmf_sched = '".$hdmf_sched."',
		login_id = '".$_SESSION['login_id']."',
		last_update = NOW()";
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
		