<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["code_subsidiary_search"] != ""){ 
		$code_subsidiary = $_POST["code_subsidiary_search"]; 
		if ($where == "") $where = " WHERE code_subsidiary LIKE '%" . $code_subsidiary . "%' "; 
		else $where .= " AND code_subsidiary LIKE '%" . $code_subsidiary . "%' "; 
	}				
					
	if ($_POST["name_subsidiary_search"] != ""){ 
		$name_subsidiary = $_POST["name_subsidiary_search"]; 
		if ($where == "") $where = " WHERE name_subsidiary LIKE '%" . $name_subsidiary . "%' "; 
		else $where .= " AND name_subsidiary LIKE '%" . $name_subsidiary . "%' "; 
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM subsidiary
			$where  
			ORDER BY 2 ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM subsidiary
			ORDER BY 2 ASC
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
					<td>" . $row['code_subsidiary'] . "</td>
					<td>" . $row['name_subsidiary'] . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='3'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='3'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			