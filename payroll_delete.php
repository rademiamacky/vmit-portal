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

	$pay_period_id = $_POST['pay_period_id'];
    $pay_group_arr = array();

    //GET SELECTED PAY GROUPS
    $query = "SELECT * FROM pay_group";
    $res = $conn->query($query);
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        if(isset($_POST[$row['id']])){
            array_push($pay_group_arr, $row['id']);
            //DELETE TO OVERWRITE
            $conn->query("DELETE FROM payroll WHERE pay_period_id = '".$pay_period_id."' 
            AND pay_group_id = '".$row['id']."'");
            echo "DELETE FROM payroll WHERE pay_period_id = '".$pay_period_id."' 
            AND pay_group_id = '".$row['id']."'";
        }
    }

    
    echo "Records deleted successfully.";
?>