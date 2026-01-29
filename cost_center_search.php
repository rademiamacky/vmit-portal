<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["cost_center_code_search"] != ""){ 
		$cost_center_code = $_POST["cost_center_code_search"]; 
		if ($where == "") $where = " WHERE cost_center_code LIKE '%" . $cost_center_code . "%' "; 
		else $where .= " AND cost_center_code LIKE '%" . $cost_center_code . "%' "; 
	}				
					
	if ($_POST["cost_center_name_search"] != ""){ 
		$cost_center_name = $_POST["cost_center_name_search"]; 
		if ($where == "") $where = " WHERE cost_center_name LIKE '%" . $cost_center_name . "%' "; 
		else $where .= " AND cost_center_name LIKE '%" . $cost_center_name . "%' "; 
	}	

	if ($_POST["bank_id_search"] != ""){ 
		$bank_id = $_POST["bank_id_search"]; 
		if ($where == "") $where = " WHERE bank_id = '".$bank_id."' "; 
		else $where .= " AND bank_id = '".$bank_id."' "; 
	}	

	if($_POST['subsidiary_id_search']){
		$subsidiary_id = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '".$subsidiary_id."' "; 
		else $where .= " AND subsidiary_id = '".$subsidiary_id."' "; 
	}			
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM cost_center
			$where  
			ORDER BY cost_center_name ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM cost_center
			ORDER BY cost_center_name ASC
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
					<td>" . $row['cost_center_code'] . "</td>
					<td>" . $row['cost_center_name'] . "</td>
					<td>" . $row['account_no'] . "</td>
					<td>" . $row['account_name'] . "</td>
					<td>" . select_value_by_id($conn, $row['bank_id'], "bank_name", "bank") . "</td>
					<td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='7'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='7'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			