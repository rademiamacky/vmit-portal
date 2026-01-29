<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["asset_code_search"] != ""){ 
		$asset_code = $_POST["asset_code_search"]; 
		if ($where == "") $where = " WHERE asset_code LIKE '%" . $asset_code . "%' "; 
		else $where .= " AND asset_code LIKE '%" . $asset_code . "%' "; 
	}				
					
	if ($_POST["asset_name_search"] != ""){ 
		$asset_name = $_POST["asset_name_search"]; 
		if ($where == "") $where = " WHERE asset_name LIKE '%" . $asset_name . "%' "; 
		else $where .= " AND asset_name LIKE '%" . $asset_name . "%' "; 
	}	

	if ($_POST["serial_no_search"] != ""){ 
		$serial_no = $_POST["serial_no_search"]; 
		if ($where == "") $where = " WHERE serial_no LIKE '%" . $serial_no . "%' "; 
		else $where .= " AND serial_no LIKE '%" . $serial_no . "%' "; 
	}
    
    if ($_POST["fixed_asset_cat_id_search"] != ""){ 
		$fixed_asset_cat_id = $_POST["fixed_asset_cat_id_search"]; 
		if ($where == "") $where = " WHERE fixed_asset_cat_id = '".$fixed_asset_cat_id."' "; 
		else $where .= " AND fixed_asset_cat_id = '".$fixed_asset_cat_id."' "; 
	}
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM fixed_asset_item
			$where  
			ORDER BY asset_code, asset_name ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM fixed_asset_item
			ORDER BY asset_code, asset_name ASC
			LIMIT $rows OFFSET $offset";
	}
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$current_location = select_value_by_id($conn, $row['asset_location_id'], "asset_location_name", "asset_location");
			//GET FROM ACCTABILTY
			$query_sub = "SELECT accountability_item.*, accountability.asset_location_id 
				FROM accountability_item
				INNER JOIN accountability ON accountability_item.accountability_id = accountability.id
				WHERE accountability_item.fixed_asset_item_id = '".$row['id']."' ORDER BY accountability.trans_date DESC LIMIT 1";
			$res_sub = $conn->query($query_sub);
			if($res_sub->rowCount() > 0){
				if($row_sub = $res_sub->fetch(PDO::FETCH_ASSOC)){
					$current_location = select_value_by_id($conn, $row_sub['asset_location_id'], "asset_location_name", "asset_location");
				}
			}

		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . $row['asset_code'] . "</td>
					<td>" . $row['asset_name'] . "</td>
                    <td>" . $row['serial_no'] . "</td>
					<td>" . select_value_by_id($conn, $row['fixed_asset_cat_id'], "fixed_asset_cat_name", "fixed_asset_cat") . "</td>
                    <td>" . $row['brand'] . "</td>
                    <td>" . $row['model'] . "</td>
                    <td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
                    <td>" . $current_location . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='9'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='9'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			