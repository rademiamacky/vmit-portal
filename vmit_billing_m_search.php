<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["invoice_no_search"] != ""){ 
		$invoice_no = $_POST["invoice_no_search"]; 
		if ($where == "") $where = " WHERE invoice_no LIKE '%" . $invoice_no . "%' "; 
		else $where .= " AND invoice_no LIKE '%" . $invoice_no . "%' "; 
	}	

	if ($_POST["ref_no_search"] != ""){ 
		$ref_no = $_POST["ref_no_search"]; 
		if ($where == "") $where = " WHERE po_m.ref_no LIKE '%" . $ref_no . "%' "; 
		else $where .= " AND po_m.ref_no LIKE '%" . $ref_no . "%' "; 
	}	

	if ($_POST["clients_id_search"] != ""){ 
		$clients_id = $_POST["clients_id_search"]; 
		if ($where == "") $where = " WHERE vmit_billing_m.clients_id = '".$clients_id."' "; 
		else $where .= " AND vmit_billing_m.clients_id = '".$clients_id."' "; 
	}			
					
	if ($where != ""){
		$query =  "SELECT vmit_billing_m.*, po_m.ref_no
			FROM vmit_billing_m
			LEFT JOIN po_m ON vmit_billing_m.po_m_id = po_m.id
			$where  
			ORDER BY vmit_billing_m.bill_date DESC, vmit_billing_m.invoice_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT vmit_billing_m.*, po_m.ref_no
			FROM vmit_billing_m
			LEFT JOIN po_m ON vmit_billing_m.po_m_id = po_m.id
			ORDER BY vmit_billing_m.bill_date DESC, vmit_billing_m.invoice_no ASC
			LIMIT $rows OFFSET $offset";
	}
	echo $query;
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
		   
/*		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . date("M d, Y", strtotime($row['bill_date'])) . "</td>
					<td>" . $row['invoice_no'] . "</td>
					<td>" . $row['ref_no'] . "</td>
					<td>" . get_field_value($conn, $row['clients_id'], "name_client", "clients") . "</td>
					<td align='right'>" . number_format($row['unit_price'], 2) . "</td>
					<td align='right'>" . number_format($row['vat_amount'], 2) . "</td>
					<td align='right'>" . number_format($row['amount_due'], 2) . "</td>
					<td>" . get_field_value($conn, $row['prepared_by_id'], "CONCAT(lname, ', ', fname)", "emp") . "</td>
			    </tr>";
		    $rowno++;
		    */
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
			