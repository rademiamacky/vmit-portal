<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

    ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["ref_no_search"] != ""){ 
		$ref_no = $_POST["ref_no_search"]; 
		if ($where == "") $where = " WHERE ref_no LIKE '%" . $ref_no . "%' "; 
		else $where .= " AND ref_no LIKE '%" . $ref_no . "%' "; 
	}				
					
	if ($_POST["check_no_search"] != ""){ 
		$check_no = $_POST["check_no_search"]; 
		if ($where == "") $where = " WHERE check_no LIKE '%" . $check_no . "%' "; 
		else $where .= " AND check_no LIKE '%" . $check_no . "%' "; 
	}	

	if ($_POST["supplier_search"] != ""){ 
		$supplier = $_POST["supplier_search"]; 
		if ($where == "") $where = " WHERE (supplier.name_supplier LIKE '%".$supplier."%' OR payee LIKE '%".$supplier."%') "; 
		else $where .= " AND (supplier.name_supplier LIKE '%".$supplier."%' OR payee LIKE '%".$supplier."%')  "; 
	}					
				
	if ($_POST["cost_center_id_search"] != ""){ 
		$cost_center_id = $_POST["cost_center_id_search"]; 
		if ($where == "") $where = " WHERE cost_center_id = '".$cost_center_id."' "; 
		else $where .= " AND cost_center_id = '".$cost_center_id."' "; 
	}

	if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE cash_exp.subsidiary_id = '".$subsidiary_id."' "; 
		else $where .= " AND cash_exp.subsidiary_id = '".$subsidiary_id."' "; 
	}	

					
	if ($where != ""){
		$query =  "SELECT check_exp.*
			FROM check_exp
			LEFT JOIN supplier ON check_exp.supplier_id = supplier.id
			$where  
			ORDER BY check_date DESC, ref_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT check_exp.*
			FROM check_exp
			LEFT JOIN supplier ON check_exp.supplier_id = supplier.id
			ORDER BY check_date DESC, ref_no ASC
			LIMIT $rows OFFSET $offset";
	}
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
	    	$supplier = $row['payee'];
	    	if($row['supplier_id'] != ''){
	    		$supplier = select_value_by_id($conn, $row['supplier_id'], "name_supplier", "supplier");
	    	}
		    $str .= "<tr>
					<td align='center'>
					<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
						 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
					</td>
					<td>" . format_date($row['check_date']) . "</td>
					<td>" . $row['ref_no'] . "</td>
					<td>" . $row['check_no'] . "</td>
					<td>" . $supplier . "</td>
					<td>" . select_value_by_id($conn, $row['cost_center_id'], "cost_center_name", "cost_center") . "</td>
					<td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
					<td align='right'>" . number_format($row['check_amount'],2) . "</td>
			   	</tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='8'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='8'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			