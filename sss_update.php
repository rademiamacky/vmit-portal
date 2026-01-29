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

	$qchk = "SELECT * FROM sss WHERE salary_from = '".str_replace(",","", $_POST['salary_from'])."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Salary From already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
	$qchk = "SELECT * FROM sss WHERE salary_to = '".str_replace(",","", $_POST['salary_to'])."' AND id != '".$_POST['id']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Salary To already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}

    $salary_from = ($_POST['salary_from'] == "" ? 0 : str_replace(",", "",$_POST['salary_from']));	
    $salary_to = ($_POST['salary_to'] == "" ? 0 : str_replace(",", "",$_POST['salary_to']));	
    $ss_er_cont = ($_POST['ss_er_cont'] == "" ? 0 : str_replace(",", "",$_POST['ss_er_cont']));	
    $ss_ee_cont = ($_POST['ss_ee_cont'] == "" ? 0 : str_replace(",", "",$_POST['ss_ee_cont']));
    $ec_er_cont = ($_POST['ec_er_cont'] == "" ? 0 : str_replace(",", "",$_POST['ec_er_cont']));	
    $ec_ee_cont = ($_POST['ec_ee_cont'] == "" ? 0 : str_replace(",", "",$_POST['ec_ee_cont']));	
    $wisp_er_cont = ($_POST['wisp_er_cont'] == "" ? 0 : str_replace(",", "",$_POST['wisp_er_cont']));	
    $wisp_ee_cont = ($_POST['wisp_ee_cont'] == "" ? 0 : str_replace(",", "",$_POST['wisp_ee_cont']));	

	$query = "UPDATE sss SET 
        salary_from = '".$salary_from."',
		salary_to = '".$salary_to."',
		ss_er_cont = '".$ss_er_cont."',
        ss_ee_cont = '".$ss_ee_cont."',
        ec_er_cont = '".$ec_er_cont."',
        ec_ee_cont = '".$ec_ee_cont."',
        wisp_er_cont = '".$wisp_er_cont."',
        wisp_ee_cont = '".$wisp_ee_cont."',
		encoded_by_id = '".$_SESSION['login_id']."',
		date_log = NOW()
        WHERE id = '".$_POST['id']."'";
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
		