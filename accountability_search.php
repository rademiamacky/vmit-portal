<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["emp_id_search"] != ""){ 
		$emp_id = $_POST["emp_id_search"]; 
		if ($where == "") $where = " WHERE (emp.lname LIKE '%" . $emp_id . "%' OR emp.fname LIKE '%" . $emp_id . "%')"; 
		else $where .= " AND (emp.lname LIKE '%" . $emp_id . "%' OR emp.fname LIKE '%" . $emp_id . "%') "; 
	}	
	if ($_POST["issued_to_search"] != ""){ 
		$issued_to_search = $_POST["issued_to_search"]; 
		if ($where == "") $where = " WHERE issued_to LIKE '%" . $issued_to_search . "%'"; 
		else $where .= " AND issued_to LIKE '%" . $issued_to_search . "%' "; 
	}				
					
	if ($_POST["asset_location_id_search"] != ""){ 
		$asset_location_id = $_POST["asset_location_id_search"]; 
		if ($where == "") $where = " WHERE asset_location_id = '".$asset_location_id."' "; 
		else $where .= " AND asset_location_id = '".$asset_location_id."' "; 
	}			
					
	if ($where != ""){
		$query =  "SELECT accountability.*
			FROM accountability
			LEFT JOIN emp ON accountability.emp_id = emp.id
			$where  
			ORDER BY trans_date DESC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT accountability.*
			FROM accountability
			LEFT JOIN emp ON accountability.emp_id = emp.id
			ORDER BY trans_date DESC
			LIMIT $rows OFFSET $offset";
	}
	
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$cnt = get_count($conn, "accountability_item", "id", " accountability_id = '".$row['id']."' " );
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . date("M d, Y", strtotime($row['trans_date'])) . "</td>
					<td>" . select_value_by_id($conn, $row['asset_location_id'], "asset_location_name", "asset_location") . "</td>
                    <td>" . ($row['emp_id'] != "" ? select_value_by_id($conn, $row['emp_id'], "CONCAT(lname, ', ', fname)", "emp") : $row['issued_to'] ). "</td>
					<td>" . $row['received_by'] . "</td>
					<td style='text-align:center;'>" . $cnt . "</td>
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
			