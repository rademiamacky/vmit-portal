<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["vlts_invoice_no_search"] != ""){ 
		$vlts_invoice_no_search = $_POST["vlts_invoice_no_search"]; 
		if ($where == "") $where = " WHERE vlts_invoice_no LIKE '%" . $vlts_invoice_no_search . "%' "; 
		else $where .= " AND vlts_invoice_no LIKE '%" . $vlts_invoice_no_search . "%' "; 
	}	
	if ($_POST["invoice_no_search"] != ""){ 
		$invoice_no = $_POST["invoice_no_search"]; 
		if ($where == "") $where = " WHERE invoice_no LIKE '%" . $invoice_no . "%' "; 
		else $where .= " AND invoice_no LIKE '%" . $invoice_no . "%' "; 
	}	

	if ($_POST["ref_no_search"] != ""){ 
		$ref_no = $_POST["ref_no_search"]; 
		if ($where == "") $where = " WHERE vlts_trip_ticket.ref_no LIKE '%" . $ref_no . "%' "; 
		else $where .= " AND vlts_trip_ticket.ref_no LIKE '%" . $ref_no . "%' "; 
	}	

	if ($_POST["vlts_clients_id_search"] != ""){ 
		$vlts_clients_id = $_POST["vlts_clients_id_search"]; 
		if ($where == "") $where = " WHERE vlts_billing.vlts_clients_id = '".$vlts_clients_id."' "; 
		else $where .= " AND vlts_billing.vlts_clients_id = '".$vlts_clients_id."' "; 
	}			
					
	if ($where != ""){
		$query =  "SELECT vlts_billing.*, vlts_trip_ticket.ref_no
			FROM vlts_billing
			LEFT JOIN vlts_trip_ticket ON vlts_billing.vlts_trip_ticket_id = vlts_trip_ticket.id
			$where  
			ORDER BY vlts_billing.bill_date DESC, vlts_billing.invoice_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT vlts_billing.*, vlts_trip_ticket.ref_no
			FROM vlts_billing
			LEFT JOIN vlts_trip_ticket ON vlts_billing.vlts_trip_ticket_id = vlts_trip_ticket.id
			ORDER BY vlts_billing.bill_date DESC, vlts_billing.invoice_no ASC
			LIMIT $rows OFFSET $offset";
	}
	//echo $query;
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . format_date($row['bill_date']) . "</td>
					<td>" . $row['vlts_invoice_no'] . "</td>
					<td>" . $row['invoice_no'] . "</td>
					<td>" . $row['ref_no'] . "</td>
					<td>" . get_field_value($conn, $row['vlts_clients_id'], "name_client", "vlts_clients") . "</td>
					<td align='right'>" . number_format($row['unit_price'], 2) . "</td>
					<td align='right'>" . number_format($row['vat_amount'], 2) . "</td>
					<td align='right'>" . number_format($row['amount_due'], 2) . "</td>
					<td>" . ($row['due_date'] != "1970-01-01" ?format_date($row['due_date']) : "") . "</td>
					<td>" . get_field_value($conn, $row['prepared_by_id'], "CONCAT(lname, ', ', fname)", "emp") . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='11'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='11'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			