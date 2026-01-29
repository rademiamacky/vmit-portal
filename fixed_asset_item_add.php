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

	$qchk = "SELECT * FROM fixed_asset_item WHERE asset_name = '".$_POST['asset_name']."'";
	$rchk = $conn->query($qchk);
	if($rchk->rowCount() > 0){
		$result = array(
				'success' => false,
				'message' => "Asset Name already exists. No record saved."
				);
		$str = json_encode($result);
		echo $str; 
		exit;
	}
    $fixed_asset_cat_id = $_POST['fixed_asset_cat_id'];
    $fixed_asset_cat_code = get_field_value($conn, $fixed_asset_cat_id, "fixed_asset_cat_code", "fixed_asset_cat");
    $fixed_asset_cat_code = substr($fixed_asset_cat_code, 0, 3); 
    $asset_code = $fixed_asset_cat_code.date("Y");
    
    $query = "SELECT MAX(asset_code) AS cnt FROM fixed_asset_item WHERE asset_code LIKE '%".$asset_code."%'";
    $res = $conn->query($query);
    if($res->rowCount() > 0){
        if($ro = $res->fetch(PDO::FETCH_ASSOC)){
            $no = substr($ro['cnt'], -5, 5);
            $no = (int)$no;
			$asset_code = $asset_code . str_pad(($no+1) ,5,"0", STR_PAD_LEFT);	
		}
    }else{
        $asset_code = $asset_code ."00001";  
    }

    $acquisition_date = ($_POST['acquisition_date'] != "" && $_POST['acquisition_date'] != "1970-01-01" ? $_POST['acquisition_date'] : "1970-01-01");
    $purchase_cost = ($_POST['purchase_cost'] != "" ? $_POST['purchase_cost'] : "0");
    $useful_life_years = ($_POST['useful_life_years'] != "" ? $_POST['useful_life_years'] : "0");
    $year_model = ($_POST['year_model'] != "" ? $_POST['year_model'] : "0");
    $pass_insured_cost = "0";
    $compre_insured_cost = "0";
    $year_built = ($_POST['year_built'] != "" ? $_POST['year_built'] : "0");

    $query = "INSERT fixed_asset_item SET id = '".$_POST['id']."',
        fixed_asset_cat_id = '".$_POST['fixed_asset_cat_id']."',
		asset_code = '".$asset_code."',
		asset_name = '".$_POST['asset_name']."',
        serial_no = '".$_POST['serial_no']."',
        brand = '".$_POST['brand']."',
        model = '".$_POST['model']."',
        color = '".$_POST['color']."',
        acquisition_date = '".$acquisition_date."',
        purchase_cost = '".$purchase_cost."',
        useful_life_years = '".$useful_life_years."',
        asset_location_id = '".$_POST['asset_location_id']."',
        employee_id = '".$_POST['employee_id']."',
        subsidiary_id = '".$_POST['subsidiary_id']."',
        account_to = '".$_POST['account_to']."',
        vendor_id = '".$_POST['vendor_id']."',
        plate_no = '".$_POST['plate_no']."',
        owner_name = '".$_POST['owner_name']."',
        orig_owner_name = '".$_POST['orig_owner_name']."',
        cr_address = '".$_POST['cr_address']."',
        series = '".$_POST['series']."',
        year_model = '".$year_model."',
        engine_no = '".$_POST['engine_no']."',
        pass_insured_name = '',
        pass_insured_from = '',
        pass_insured_to = '',
        pass_insured_cost = '',
        compre_insured_name = '',
        compre_insured_from = '',
        compre_insured_to = '',
        compre_insured_cost = '',
        official_no_boat = '".$_POST['official_no_boat']."',
        owner_name_boat = '".$_POST['owner_name_boat']."',
        orig_owner_name_boat = '".$_POST['orig_owner_name_boat']."',
        address_boat = '".$_POST['address_boat']."',
        type_boat = '".$_POST['type_boat']."',
        hull_material = '".$_POST['hull_material']."',
        place_built = '".$_POST['place_built']."',
        year_built = '".$year_built."',
        length_mtr = '".$_POST['length_mtr']."',
        breadth_mtr = '".$_POST['breadth_mtr']."',
        depth_mtr = '".$_POST['depth_mtr']."',
        engine_cnt = '".$_POST['engine_cnt']."',
        kw_cnt = '".$_POST['kw_cnt']."',
        remarks = '".$_POST['remarks']."',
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
	$conn->query("INSERT error_log SET id = UUID(), query_log ='".urlencode($query)."', error_log = 'added in fixed asset item unit', login_id = '".$_SESSION['login_id']."', date_log = '".date("Y-m-d H:i:s")."'");
	echo $str;
?>