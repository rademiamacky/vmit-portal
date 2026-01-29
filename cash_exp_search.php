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
		
	if ($_POST["date_trans_search"] != ""){ 
		$date_trans = $_POST["date_trans_search"]; 
		if ($where == "") $where = " WHERE date_trans = '".$date_trans."' "; 
		else $where .= " AND date_trans = '".$date_trans."' "; 
	}				
					
	if ($_POST["ref_no_search"] != ""){ 
		$ref_no = $_POST["ref_no_search"]; 
		if ($where == "") $where = " WHERE ref_no LIKE '%" . $ref_no . "%' "; 
		else $where .= " AND ref_no LIKE '%" . $ref_no . "%' "; 
	}	

	if ($_POST["supplier_search"] != ""){ 
		$supplier = $_POST["supplier_search"]; 
		if ($where == "") $where = " WHERE (supplier.name_supplier LIKE '%".$supplier."%' OR payee LIKE '%".$supplier."%') "; 
		else $where .= " AND (supplier.name_supplier LIKE '%".$supplier."%' OR payee LIKE '%".$supplier."%')  "; 
	}	

	if ($_POST["account_id_search"] != ""){ 
		$account_id = $_POST["account_id_search"]; 
		if ($where == "") $where = " WHERE account_id = '".$account_id."' "; 
		else $where .= " AND account_id = '".$account_id."' "; 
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
		$query =  "SELECT cash_exp.*
			FROM cash_exp
			LEFT JOIN supplier ON cash_exp.supplier_id = supplier.id
			$where  
			ORDER BY date_trans DESC, ref_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT cash_exp.*
			FROM cash_exp
			LEFT JOIN supplier ON cash_exp.supplier_id = supplier.id
			ORDER BY date_trans DESC, ref_no ASC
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
					<td>" . format_date($row['date_trans']) . "</td>
					<td>" . $row['ref_no'] . "</td>
					<td>" . $supplier . "</td>
					<td>" . select_value_by_id($conn, $row['account_id'], "account_name", "account") . "</td>
					<td>" . select_value_by_id($conn, $row['cost_center_id'], "cost_center_name", "cost_center") . "</td>
					<td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
					<td>" . number_format($row['amount_due'], 2) ."</td>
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
			