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
    
    if ($_POST["hr_docs_id_search"] != ""){ 
		$hr_docs_id = $_POST["hr_docs_id_search"]; 
		if ($where == "") $where = " WHERE emp_hr_docs.hr_docs_id = '".$hr_docs_id."'"; 
		else $where .= " AND emp_hr_docs.hr_docs_id = '".$hr_docs_id."'"; 
	}	
				
					
	if ($where != ""){
		$query =  "SELECT emp_hr_docs.*, emp.lname, emp.fname, hr_docs.name_hr_docs
			FROM emp_hr_docs
            LEFT JOIN emp ON emp_hr_docs.emp_id = emp.id
            LEFT JOIN hr_docs ON emp_hr_docs.hr_docs_id = hr_docs.id
			$where  
			ORDER BY emp_hr_docs.date_submitted DESC, emp.lname ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT emp_hr_docs.*, emp.lname, emp.fname, hr_docs.name_hr_docs
            FROM emp_hr_docs
            LEFT JOIN emp ON emp_hr_docs.emp_id = emp.id
            LEFT JOIN hr_docs ON emp_hr_docs.hr_docs_id = hr_docs.id
			ORDER BY emp_hr_docs.date_submitted DESC, emp.lname ASC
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
					<td>" . format_date($row['date_submitted']) . "</td>
					<td>" . $row['lname'] . ", ". $row['fname'] . "</td>
					<td>" . $row['name_hr_docs'] . "</td>
                    <td>" . format_date($row['date_expire']) . "</td>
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
			