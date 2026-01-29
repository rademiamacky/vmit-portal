<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["code_income_type_search"] != ""){ 
		$code_income_type = $_POST["code_income_type_search"]; 
		if ($where == "") $where = " WHERE code_income_type LIKE '%" . $code_income_type . "%' "; 
		else $where .= " AND code_income_type LIKE '%" . $code_income_type . "%' "; 
	}				
					
	if ($_POST["name_income_type_search"] != ""){ 
		$name_income_type = $_POST["name_income_type_search"]; 
		if ($where == "") $where = " WHERE name_income_type LIKE '%" . $name_income_type . "%' "; 
		else $where .= " AND name_income_type LIKE '%" . $name_income_type . "%' "; 
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM income_type
			$where  
			ORDER BY name_income_type ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM income_type
			ORDER BY name_income_type ASC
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
					<td>" . $row['code_income_type'] . "</td>
					<td>" . $row['name_income_type'] . "</td>
					<td>" . number_format($row['max_amount'], 2) . "</td>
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
			