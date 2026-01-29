<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["account_code_search"] != ""){ 
		$account_code = $_POST["account_code_search"]; 
		if ($where == "") $where = " WHERE account_code LIKE '%" . $account_code . "%' "; 
		else $where .= " AND account_code LIKE '%" . $account_code . "%' "; 
	}				
					
	if ($_POST["account_name_search"] != ""){ 
		$account_name = $_POST["account_name_search"]; 
		if ($where == "") $where = " WHERE account_name LIKE '%" . $account_name . "%' "; 
		else $where .= " AND account_name LIKE '%" . $account_name . "%' "; 
	}	

	if ($_POST["account_type_id_search"] != ""){ 
		$account_type_id = $_POST["account_type_id_search"]; 
		if ($where == "") $where = " WHERE account_type_id = '".$account_type_id."' "; 
		else $where .= " AND account_type_id = '".$account_type_id."' "; 
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM account
			$where  
			ORDER BY account_name ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM account
			ORDER BY account_name ASC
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
					<td>" . $row['account_code'] . "</td>
					<td>" . $row['account_name'] . "</td>
					<td>" . select_value_by_id($conn, $row['account_type_id'], "account_type_name", "account_type") . "</td>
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
			