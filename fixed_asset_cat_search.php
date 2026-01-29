<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["fixed_asset_cat_code_search"] != ""){ 
		$fixed_asset_cat_code = $_POST["fixed_asset_cat_code_search"]; 
		if ($where == "") $where = " WHERE fixed_asset_cat_code LIKE '%" . $fixed_asset_cat_code . "%' "; 
		else $where .= " AND fixed_asset_cat_code LIKE '%" . $fixed_asset_cat_code . "%' "; 
	}				
					
	if ($_POST["fixed_asset_cat_name_search"] != ""){ 
		$fixed_asset_cat_name = $_POST["fixed_asset_cat_name_search"]; 
		if ($where == "") $where = " WHERE fixed_asset_cat_name LIKE '%" . $fixed_asset_cat_name . "%' "; 
		else $where .= " AND fixed_asset_cat_name LIKE '%" . $fixed_asset_cat_name . "%' "; 
	}		
					
	if ($where != ""){
		$query =  "SELECT *
			FROM fixed_asset_cat
			$where  
			ORDER BY fixed_asset_cat_name ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM fixed_asset_cat
			ORDER BY fixed_asset_cat_name ASC
			LIMIT $rows OFFSET $offset";
	}
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . $row['fixed_asset_cat_code'] . "</td>
					<td>" . $row['fixed_asset_cat_name'] . "</td>
					<td>" . select_value_by_id($conn, $row['account_id'], "account_name", "account") . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='4'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='4'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			