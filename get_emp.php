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

	$str = "";
    $pay_period_id = $_POST['pay_period_id'];
    $pay_group_id = $_POST['pay_group_id'];
    $where = "";
    if($pay_period_id != ""){
        $where .= " WHERE payroll.pay_period_id = '".$pay_period_id."'";
    }
    if($pay_group_id != ""){
        $where .= " AND payroll.pay_group_id = '".$pay_group_id."'";
    }
    if($where != ""){
        $query = "SELECT * FROM emp WHERE id IN (SELECT emp_id FROM payroll $where) ORDER BY lname";
    }else{
        $query = "SELECT * FROM emp WHERE active = 'Y' ORDER BY lname";
    }
    //echo $query;
    $res = $conn->query($query);
    $str .= "<option value=''></option>";
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        $str .= "<option value='".$row['id']."'>".$row['lname']. ", ". $row['fname']. " ".$row['mname']."</option>";
    }
    echo $str;
?>
		