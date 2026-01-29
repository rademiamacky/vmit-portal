<?php
    session_start();
    require("./php/conn.php");
    require("./php/functions.php");
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["bank_id_search"] != ""){ 
		$bank_id_search = $_POST["bank_id_search"]; 
		if ($where == "") $where = " WHERE bank_id = '".$bank_id_search."' "; 
		else $where .= " AND bank_id = '".$bank_id_search."' "; 
	}				
					
	if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id_search = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '".$subsidiary_id_search."' "; 
		else $where .= " AND subsidiary_id = '".$subsidiary_id_search."' "; 
	}	

	if ($_POST["account_no_search"] != ""){ 
		$account_no_search = $_POST["account_no_search"]; 
		if ($where == "") $where = " WHERE account_no LIKE '%".$account_no_search."%' "; 
		else $where .= " AND account_no LIKE '%".$account_no_search."%' "; 
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM bank_account
			$where  
			ORDER BY bank_name ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM bank_account
			ORDER BY bank_name ASC
			LIMIT $rows OFFSET $offset";
	}
	$stmnt = $conn->query($query);
echo $query;
	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . $row['bank_name'] . "</td>
					<td>" . $row['account_no'] . "</td>
					<td>" . select_value_by_id($conn, $row['bank_id'], "bank_name", "bank") . "</td>
                    <td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='5'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='5'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			