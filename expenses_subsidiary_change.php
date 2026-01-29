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

	$cost_center = "";
	if($_POST['subsidiary_id'] != ""){
        $query = "SELECT * FROM cost_center WHERE subsidiary_id = '".$_POST['subsidiary_id']."' ORDER BY cost_center_name";
    }else{
        $query = "SELECT * FROM cost_center ORDER BY cost_center_name";
    }
    $res = $conn->query($query);
    $cost_center .= "<option value=''>-- Cost Center --</option>";
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        $cost_center .= "<option value='".$row['id']."'>".$row['cost_center_name']."</option>";
    }
    $bus_location = "";
    if($_POST['subsidiary_id'] != ""){
        $query = "SELECT * FROM bus_location WHERE subsidiary_id = '".$_POST['subsidiary_id']."' ORDER BY name_bus_location";
    }else{
        $query = "SELECT * FROM bus_location ORDER BY name_bus_location";
    }
    $res = $conn->query($query);
    $bus_location .= "<option value=''>-- Location --</option>";
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        $bus_location .= "<option value='".$row['id']."'>".$row['name_bus_location']."</option>";
    }

	$result = array(
        'cost_center' => $cost_center,
        'bus_location' => $bus_location
        );
    $str = json_encode($result);
	echo $str;
?>
		