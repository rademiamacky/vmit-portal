<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["or_no_search"] != ""){ 
		$or_no = $_POST["or_no_search"]; 
		if ($where == "") $where = " WHERE or_no LIKE '%" . $or_no . "%' "; 
		else $where .= " AND or_no LIKE '%" . $or_no . "%' "; 
	}				
					
	if ($_POST["or_date_search"] != ""){ 
		$or_date = $_POST["or_date_search"]; 
		if ($where == "") $where = " WHERE or_date = '$or_date' "; 
		else $where .= " AND or_date = '$or_date' "; 
	}	

	if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '".$subsidiary_id."' "; 
		else $where .= " AND subsidiary_id = '".$subsidiary_id."' "; 
	}
			
	if ($_POST["bs_no_search"] != ""){ 
		$bs_no = $_POST["bs_no_search"]; 
		if ($where == "") $where = " WHERE bs_no LIKE '%" . $bs_no . "%' "; 
		else $where .= " AND bs_no LIKE '%" . $bs_no . "%' "; 
	}		
					
	if ($where != ""){
		$query =  "SELECT *
			FROM collection
			$where  
			ORDER BY collection_date DESC, or_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM collection
			ORDER BY collection_date DESC, or_no ASC
			LIMIT $rows OFFSET $offset";
	}
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
	    	$code_subsidiary = get_field_value($conn, $row['subsidiary_id'], "code_subsidiary", "subsidiary");

	    	$client = "";
	    	$client_principal = "";
	    	if($code_subsidiary == "VMIT"){ //VMIT
	    		$client = select_value_by_id($conn, $row['client_id'], "name_client", "clients");
	    	} else if($code_subsidiary == "VLTS"){ //VLTS
	    		$client = select_value_by_id($conn, $row['client_id'], "name_client", "vlts_clients");
	    	} else if($code_subsidiary == "VPMS"){ //VPMS
	    		$client = select_value_by_id($conn, $row['client_id'], "name_client", "vpms_clients");
	    	} 
	    	
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . format_date($row['collection_date']) . "</td>
					<td>" . $row['or_no'] . "</td>
					<td>" . $client . "</td>
					<td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
					<td align='right'>" . number_format($row['total_amount'], 2) . "</td>
					<td align='right'>" . number_format($row['tax_amount'], 2) . "</td>
					<td align='right'>" . number_format($row['collected_amount'], 2) . "</td>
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
			