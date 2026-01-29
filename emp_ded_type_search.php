<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["lname_search"] != ""){ 
		$lname_search = $_POST["lname_search"]; 
		if ($where == "") $where = " WHERE emp.lname LIKE '%" . $lname_search . "%' "; 
		else $where .= " AND emp.lname LIKE '%" . $lname_search . "%' "; 
	}				
					
	if ($_POST["fname_search"] != ""){ 
		$lname_search = $_POST["fname_search"]; 
		if ($where == "") $where = " WHERE emp.fname LIKE '%" . $lname_search . "%' "; 
		else $where .= " AND emp.fname LIKE '%" . $lname_search . "%' "; 
	}	
    
    if ($_POST["ded_type_id_search"] != ""){ 
		$ded_type_id = $_POST["ded_type_id_search"]; 
		if ($where == "") $where = " WHERE emp_ded_type.ded_type_id = '".$ded_type_id."'"; 
		else $where .= " AND emp_ded_type.ded_type_id = '".$ded_type_id."'"; 
	}
    
    if ($_POST["ref_no_search"] != ""){ 
		$ref_no = $_POST["ref_no_search"]; 
		if ($where == "") $where = " WHERE emp_ded_type.ref_no LIKE '%".$ref_no."%'"; 
		else $where .= " AND emp_ded_type.ref_no LIKE '%".$ref_no."%'"; 
	}
				
					
	if ($where != ""){
		$query =  "SELECT emp_ded_type.*, emp.lname, emp.fname, ded_type.name_ded_type
			FROM emp_ded_type
            LEFT JOIN emp ON emp_ded_type.emp_id = emp.id
            LEFT JOIN ded_type ON emp_ded_type.ded_type_id = ded_type.id
			$where  
			ORDER BY emp_ded_type.trans_date DESC, emp_ded_type.ref_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT emp_ded_type.*, emp.lname, emp.fname, ded_type.name_ded_type
            FROM emp_ded_type
            LEFT JOIN emp ON emp_ded_type.emp_id = emp.id
            LEFT JOIN ded_type ON emp_ded_type.ded_type_id = ded_type.id
			ORDER BY emp_ded_type.trans_date DESC, emp_ded_type.ref_no ASC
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
					<td>" . format_date($row['trans_date']) . "</td>
                    <td>" . $row['ref_no'] . "</td>
					<td>" . $row['lname'] . ", ". $row['fname'] . "</td>
					<td>" . $row['name_ded_type'] . "</td>
                    <td>" . number_format($row['ded_amount'], 2) . "</td>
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
			