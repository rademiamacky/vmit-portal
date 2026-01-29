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

    if($_POST['trans_ref_no'] != ""){
        $qchk = "SELECT * FROM expenses WHERE supplier_id = '".$_POST['supplier_id']."' AND trans_ref_no = '".$_POST['trans_ref_no']."' ";
        $rchk = $conn->query($qchk);
        if($rchk->rowCount() > 0){
            $result = array(
                    'success' => false,
                    'message' => "A record with the same supplier and Invoice/O.R. No. already exists. No record saved."
                    );
            $str = json_encode($result);
            echo $str; 
            exit;
        }
    }
	
	$ref_no = "";
    $qCheck = "SELECT MAX(ref_no) AS ref_no FROM expenses WHERE ref_no LIKE '%EX".date("ym")."%'";
    $rCheck = $conn->query($qCheck);
    if($rCheck->rowCount()>0){
        if($rowCheck = $rCheck->fetch(PDO::FETCH_ASSOC)){
            if($rowCheck['ref_no'] != ""){
                $subs = substr($rowCheck['ref_no'], -3, 3);
                $subs = $subs + 1;
                $ref_no = "EX".date("ym"). str_pad($subs, '3', '0', STR_PAD_LEFT);
            }else{
                $ref_no = "EX".date("ym"). "001";
            }
        }
    }
    else{
        $ref_no = "EX".date("ym"). "001";
    }

	$query = "INSERT expenses SET id = '".$_POST['id']."',
        ref_no = '".$ref_no."',
		trans_ref_no = '". $_POST['trans_ref_no']."',
		trans_date = '".$_POST['trans_date']."',
        supplier_id = '".$_POST['supplier_id']."',
        account_id = '".$_POST['account_id']."',
        payee = '".$_POST['payee']."',
        cost_center_id = '".$_POST['cost_center_id']."',
        check_no = '".$_POST['check_no']."',
        check_date = '".$_POST['check_date']."',
        subsidiary_id = '".$_POST['subsidiary_id']."',
        bus_location_id = '".$_POST['bus_location_id']."',
        amount_due = '".$_POST['amount_due']."',
        amount_vat = '".$_POST['amount_vat']."',
        amount_net = '".$_POST['amount_net']."',
        filename = '".$_POST['filename']."',
        remarks = '".$_POST['remarks']."',
        requested_by_id = '".$_POST['requested_by_id']."',
        approved_by_id = '".$_POST['approved_by_id']."',
		encoded_by_id = '".$_SESSION['login_id']."',
		date_log = NOW()";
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
		