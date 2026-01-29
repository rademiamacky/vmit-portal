<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["emp_no_search"] != ""){ 
		$emp_no = $_POST["emp_no_search"]; 
		if ($where == "") $where = " WHERE emp_no LIKE '%" . $emp_no . "%' "; 
		else $where .= " AND emp_no LIKE '%" . $emp_no . "%' "; 
	}				
					
	if ($_POST["lname_search"] != ""){ 
		$lname = $_POST["lname_search"]; 
		if ($where == "") $where = " WHERE lname LIKE '%" . $lname . "%' "; 
		else $where .= " AND lname LIKE '%" . $lname . "%' "; 
	}	

	if ($_POST["fname_search"] != ""){ 
		$fname = $_POST["fname_search"]; 
		if ($where == "") $where = " WHERE fname LIKE '%" . $fname . "%' "; 
		else $where .= " AND fname LIKE '%" . $fname . "%' "; 
	}	

	if ($_POST["dept_id_search"] != ""){ 
		$dept_id = $_POST["dept_id_search"]; 
		if ($where == "") $where = " WHERE dept_id = '$dept_id' "; 
		else $where .= " AND dept_id = '$dept_id' "; 
	}			
	if ($_POST["post_id_search"] != ""){ 
		$post_id = $_POST["post_id_search"]; 
		if ($where == "") $where = " WHERE post_id = '$post_id' "; 
		else $where .= " AND post_id = '$post_id'  "; 
	}		
	if ($_POST["active_search"] != ""){ 
		$active = $_POST["active_search"]; 
		if ($where == "") $where = " WHERE active = '$active' "; 
		else $where .= " AND active = '$active'  "; 
	}		
	if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '$subsidiary_id' "; 
		else $where .= " AND subsidiary_id = '$subsidiary_id'  "; 
	}			
	if ($where != ""){
		$query =  "SELECT *
			FROM emp
			$where  
			ORDER BY emp_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM emp
			ORDER BY emp_no ASC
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
					<td>" . $row['emp_no'] . "</td>
					<td>" . $row['lname'] . "</td>
					<td>" . $row['fname'] . "</td>
					<td>" . $row['mname'] . "</td>
					<td>" . get_field_value($conn, $row['post_id'], "name_post", "post") . "</td>
					<td>" . get_field_value($conn, $row['dept_id'], "name_dept", "dept") . "</td>
					<td align='center'>" . ($row['active'] == "Y" ? "Active" : "Inactive") . "</td>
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