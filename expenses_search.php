<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["trans_ref_no_search"] != ""){ 
		$trans_ref_no = $_POST["trans_ref_no_search"]; 
		if ($where == "") $where = " WHERE trans_ref_no LIKE '%" . $trans_ref_no . "%' "; 
		else $where .= " AND trans_ref_no LIKE '%" . $trans_ref_no . "%' "; 
	}				
					
	if ($_POST["trans_date_search"] != ""){ 
		$trans_date = $_POST["trans_date_search"]; 
		if ($where == "") $where = " WHERE trans_date = '".$trans_date."' "; 
		else $where .= " AND trans_date = '".$trans_date."' "; 
	}	
    
    if ($_POST["supplier_id_search"] != ""){ 
		$supplier_id = $_POST["supplier_id_search"]; 
		if ($where == "") $where = " WHERE (supplier.name_supplier LIKE '%".$supplier_id."%' OR payee LIKE '%".$supplier_id."%')"; 
		else $where .= " AND (supplier.name_supplier LIKE '%".$supplier_id."%' OR payee LIKE '%".$supplier_id."%')"; 
	}	
				
	if ($_POST["account_id_search"] != ""){ 
		$account_id = $_POST["account_id_search"]; 
		if ($where == "") $where = " WHERE account_id = '".$account_id."' "; 
		else $where .= " AND account_id = '".$account_id."' "; 
	}
    
    if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '".$subsidiary_id."' "; 
		else $where .= " AND subsidiary_id = '".$subsidiary_id."' "; 
	}

	if ($where != ""){
		$query =  "SELECT expenses.*, supplier.name_supplier
			FROM expenses
            LEFT JOIN supplier ON expenses.supplier_id = supplier.id
			$where  
			ORDER BY expenses.trans_date DESC, expenses.ref_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT expenses.*, supplier.name_supplier
            FROM expenses
            LEFT JOIN supplier ON expenses.supplier_id = supplier.id
			ORDER BY expenses.trans_date DESC, expenses.ref_no ASC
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
					<td>" . format_date($row['trans_date']) . "</td>
					<td>" . $row['ref_no'] . "</td>
					<td>" . $row['trans_ref_no'] . "</td>
                    <td>" . $row['name_supplier'] . "</td>
                    <td>" . $row['payee'] . "</td>
                    <td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
                    <td>" . select_value_by_id($conn, $row['account_id'], "account_name", "account") . "</td>
                    <td>" . number_format($row['amount_net'],2 ) . "</td>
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
			