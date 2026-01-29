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
		
	if ($_POST["code_supplier_search"] != ""){ 
		$code_supplier = $_POST["code_supplier_search"]; 
		if ($where == "") $where = " WHERE code_supplier LIKE '%" . $code_supplier . "%' "; 
		else $where .= " AND code_supplier LIKE '%" . $code_supplier . "%' "; 
	}				
					
	if ($_POST["name_supplier_search"] != ""){ 
		$name_supplier = $_POST["name_supplier_search"]; 
		if ($where == "") $where = " WHERE name_supplier LIKE '%" . $name_supplier . "%' "; 
		else $where .= " AND name_supplier LIKE '%" . $name_supplier . "%' "; 
	}	

	if ($_POST["supplier_tax_type_id_search"] != ""){ 
		$supplier_tax_type_id = $_POST["supplier_tax_type_id_search"]; 
		if ($where == "") $where = " WHERE supplier_tax_type_id = '".$supplier_tax_type_id."' "; 
		else $where .= " AND supplier_tax_type_id = '".$supplier_tax_type_id."' "; 
	}	
	
	if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '".$subsidiary_id."' "; 
		else $where .= " AND subsidiary_id = '".$subsidiary_id."' "; 
	}	
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM supplier
			$where 
			AND vendor = 'Y'
			ORDER BY name_supplier ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM supplier
			WHERE vendor = 'Y'
			ORDER BY name_supplier ASC
			LIMIT $rows OFFSET $offset";
	}
	echo $query;
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . $row['code_supplier'] . "</td>
					<td>" . $row['name_supplier'] . "</td>
					<td>" . select_value_by_id($conn, $row['supplier_tax_type_id'], "desc_supplier_tax_type", "supplier_tax_type") . "</td>
					<td>" . $row['contact_no'] . "</td>
					<td>" . $row['email'] . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='6'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='6'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			