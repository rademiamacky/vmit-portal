<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["code_dept_search"] != ""){ 
		$code_dept = $_POST["code_dept_search"]; 
		if ($where == "") $where = " WHERE code_dept LIKE '%" . $code_dept . "%' "; 
		else $where .= " AND code_dept LIKE '%" . $code_dept . "%' "; 
	}				
					
	if ($_POST["name_dept_search"] != ""){ 
		$name_dept = $_POST["name_dept_search"]; 
		if ($where == "") $where = " WHERE name_dept LIKE '%" . $name_dept . "%' "; 
		else $where .= " AND name_dept LIKE '%" . $name_dept . "%' "; 
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM dept
			$where  
			ORDER BY 2 ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM dept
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
					<td>" . $row['code_dept'] . "</td>
					<td>" . $row['name_dept'] . "</td>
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
			