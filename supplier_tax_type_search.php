<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_supplier_tax_type["offset"]) ? $_supplier_tax_type["offset"] : OFFSET);		
		
	if ($_supplier_tax_type["code_supplier_tax_type_search"] != ""){ 
		$code_supplier_tax_type = $_supplier_tax_type["code_supplier_tax_type_search"]; 
		if ($where == "") $where = " WHERE code_supplier_tax_type LIKE '%" . $code_supplier_tax_type . "%' "; 
		else $where .= " AND code_supplier_tax_type LIKE '%" . $code_supplier_tax_type . "%' "; 
	}				
					
	if ($_supplier_tax_type["desc_supplier_tax_type_search"] != ""){ 
		$desc_supplier_tax_type = $_supplier_tax_type["desc_supplier_tax_type_search"]; 
		if ($where == "") $where = " WHERE desc_supplier_tax_type LIKE '%" . $desc_supplier_tax_type . "%' "; 
		else $where .= " AND desc_supplier_tax_type LIKE '%" . $desc_supplier_tax_type . "%' "; 
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM supplier_tax_type
			$where  
			ORDER BY desc_supplier_tax_type ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM supplier_tax_type
			ORDER BY desc_supplier_tax_type ASC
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
					<td>" . $row['code_supplier_tax_type'] . "</td>
					<td>" . $row['desc_supplier_tax_type'] . "</td>
					<td>" . $row['tax_pct'] . "</td>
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
			