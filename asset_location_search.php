<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["asset_location_code_search"] != ""){ 
		$asset_location_code = $_POST["asset_location_code_search"]; 
		if ($where == "") $where = " WHERE asset_location_code LIKE '%" . $asset_location_code . "%' "; 
		else $where .= " AND asset_location_code LIKE '%" . $asset_location_code . "%' "; 
	}				
					
	if ($_POST["asset_location_name_search"] != ""){ 
		$asset_location_name = $_POST["asset_location_name_search"]; 
		if ($where == "") $where = " WHERE asset_location_name LIKE '%" . $asset_location_name . "%' "; 
		else $where .= " AND asset_location_name LIKE '%" . $asset_location_name . "%' "; 
	}
    
    if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id_search = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '".$subsidiary_id_search."' "; 
		else $where .= " AND subsidiary_id = '".$subsidiary_id_search."' "; 
	}
					
	if ($where != ""){
		$query =  "SELECT *
			FROM asset_location
			$where  
			ORDER BY asset_location_name ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM asset_location
			ORDER BY asset_location_name ASC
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
					<td>" . $row['asset_location_code'] . "</td>
					<td>" . $row['asset_location_name'] . "</td>
					<td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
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
			