<?php
    require("./php/conn.php");
    require("./php/functions.php");
    require("./php/Classes/PHPExcel.php");

    error_reporting(E_ERROR | E_PARSE);
    ini_set('display_errors', TRUE);

    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

	$str = "";
    $pay_period_id = $_POST['pay_period_id'];
    $payroll_date = get_field_value($conn, $pay_period_id, "payroll_date", "pay_period");
    $payroll_from = get_field_value($conn, $pay_period_id, "payroll_from", "pay_period");
    $payroll_to = get_field_value($conn, $pay_period_id, "payroll_to", "pay_period");
    $w_13th_mo = select_value_by_id($conn, $pay_period_id, "w_13th_mo","pay_period");
    $pay_group_arr = array();

    //GET SELECTED PAY GROUPS
    $query = "SELECT * FROM pay_group";
    $res = $conn->query($query);
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        if(isset($_POST[$row['id']])){
            array_push($pay_group_arr, $row['id']);
        }
    }
    if(count($pay_group_arr) == 0){
        $str = "<br/><div class='col-lg-12 alert alert-danger'>No pay group selected.</div>";
        echo $str;
        exit;
    }
    
    
    $query = "SELECT payroll.*, emp.emp_no, emp.lname, emp.fname 
        FROM payroll 
        LEFT JOIN emp  ON payroll.emp_id = emp.id
        WHERE pay_period_id = '".$pay_period_id."' ORDER BY lname";
    $res = $conn->query($query);
    $cnt = 0;
    if($res->rowCount() > 0){
        while($row = $res->fetch(PDO::FETCH_ASSOC)){
            $conn->query("UPDATE payroll SET locked = 'Y' WHERE id = '".$row['id']."'");
            $cnt++;
        }
    }
    
    $str = $cnt . " records has been locked. It will no longer affected everytime you clicked the GENERATE button.";
	echo $str;
?>