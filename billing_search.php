<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["bs_no_search"] != ""){ 
		$bs_no = $_POST["bs_no_search"]; 
		if ($where == "") $where = " WHERE bs_no LIKE '%" . $bs_no . "%' "; 
		else $where .= " AND bs_no LIKE '%" . $bs_no . "%' "; 
	}				
					
	if ($_POST["invoice_no_search"] != ""){ 
		$invoice_no = $_POST["invoice_no_search"]; 
		if ($where == "") $where = " WHERE invoice_no LIKE '%" . $invoice_no . "%' "; 
		else $where .= " AND invoice_no LIKE '%" . $invoice_no . "%' "; 
	}	

	if ($_POST["vlts_ref_no_search"] != ""){ 
		$vlts_ref_no = $_POST["vlts_ref_no_search"]; 
		if ($where == "") $where = " WHERE vlts_ref_no LIKE '%" . $vlts_ref_no . "%' "; 
		else $where .= " AND vlts_ref_no LIKE '%" . $vlts_ref_no . "%' "; 
	}	

	if ($_POST["trans_no_search"] != ""){ 
		$trans_no = $_POST["trans_no_search"]; 
		if ($where == "") $where = " WHERE trans_no LIKE '%" . $trans_no . "%' "; 
		else $where .= " AND trans_no LIKE '%" . $trans_no . "%' "; 
	}	

	if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '".$subsidiary_id."' "; 
		else $where .= " AND subsidiary_id = '".$subsidiary_id."' "; 
	}

	if ($_POST["status_search"] != ""){ 
		$status = $_POST["status_search"]; 
		if ($where == ""){
			if($status == "R"){
				$where = " WHERE id NOT IN (SELECT billing_id FROM collection_item WHERE collection_id IN (SELECT id FROM collection))"; 		
			}else if($status == "O"){
				$where = " WHERE id NOT IN (SELECT billing_id FROM collection_item WHERE collection_id IN (SELECT id FROM collection)) AND due_date < CURDATE()"; 		
			} else{
				$where = " WHERE id IN (SELECT billing_id FROM collection_item WHERE collection_id IN (SELECT id FROM collection))"; 		
			}
			
		} else{
			if($status == "R"){
				$where .= " AND id NOT IN (SELECT billing_id FROM collection_item WHERE collection_id IN (SELECT id FROM collection))"; 		
			}else if($status == "O"){
				$where .= " AND id NOT IN (SELECT billing_id FROM collection_item WHERE collection_id IN (SELECT id FROM collection)) AND due_date < CURDATE()"; 		
			}else{
				$where .= " AND id IN (SELECT billing_id FROM collection_item WHERE collection_id IN (SELECT id FROM collection))"; 		
			}
		}
		
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM billing
			$where  
			ORDER BY bill_date DESC, bs_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM billing
			ORDER BY bill_date DESC, bs_no ASC
			LIMIT $rows OFFSET $offset";
	}
	
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
	    	$client = "";
	    	$client_principal = "";
	    	$trans_no = "";
	    	if($row['vmit_po_m_id'] != ""){ //VMIT
	    		$client = select_value_by_id($conn, $row['client_id'], "name_client", "clients");
	    		if($row['client_principal_id']){
	    			$client_principal = select_value_by_id($conn, $row['client_principal_id'], "name_principal", "vmit_clients_principals");	
	    		}
	    		$trans_no = "P.O. # ". $row['client_ref_no'];
	    	} else if($row['vlts_trip_ticket_id'] != ""){ //VLTS
	    		$client = select_value_by_id($conn, $row['client_id'], "name_client", "vlts_clients");
	    		if($row['client_principal_id']){
	    			$client_principal = select_value_by_id($conn, $row['client_principal_id'], "name_clients_agent", "vlts_clients_agent");	
	    		}
	    		$trans_no = "Trip Ticket # ". $row['vlts_ref_no'];
	    	} else if($row['vpms_operation_id'] != ""){ //VPMS
	    		$client = select_value_by_id($conn, $row['client_id'], "name_client", "vpms_clients");
	    		if($row['client_principal_id']){
	    			$client_principal = select_value_by_id($conn, $row['client_principal_id'], "name_principal", "vpms_clients_principals");	
	    		}
	    		$trans_no = "Offshore Ref. # ". $row['trans_no'];
	    	} 
	    	$status = "";
	    	$query_sub = "SELECT * FROM collection_item WHERE billing_id = '".$row['id']."' AND collection_id IN (SELECT id FROM collection)";
	    	$res_sub = $conn->query($query_sub);
	    	if($res_sub->rowCount() > 0){
	    		$status = "<b style='color:green'>COLLECTED</b>";
	    	}else if($row['due_date'] < date("Y-m-d")){
	    		$status = "<b style='color:red'>OVERDUE</b>";
	    	}else{
	    		$status = "<b style='color:bule'>RECEIVABLES</b>";
	    	}
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . format_date($row['bill_date']) . "</td>
					<td>" . $row['bs_no'] . "</td>
					<td>" . $row['invoice_no'] . "</td>
					<td>" . $trans_no . "</td>
					<td>" . $client . "</td>
					<td>" . $client_principal . "</td>
					<td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
					<td>" . number_format($row['amount_billed'], 2) . "</td>
					<td>" . format_date($row['due_date']) . "</td>
					<td>" . $status . "</td>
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
			