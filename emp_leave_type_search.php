<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);
    ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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
    
    if ($_POST["leave_type_id_search"] != ""){ 
		$leave_type_id = $_POST["leave_type_id_search"]; 
		if ($where == "") $where = " WHERE emp_leave_type.leave_type_id = '".$leave_type_id."'"; 
		else $where .= " AND emp_leave_type.leave_type_id = '".$leave_type_id."'"; 
	}
    
    if ($_POST["date_leave_from_search"] != ""){ 
		$date_leave_from = $_POST["date_leave_from_search"]; 
		if ($where == "") $where = " WHERE (emp_leave_type.date_leave_from >= '".$date_leave_from."')"; 
		else $where .= " AND (emp_leave_type.date_leave_from >= '".$date_leave_from."')"; 
	}

    if ($_POST["date_leave_to_search"] != ""){ 
		$date_leave_to = $_POST["date_leave_to_search"]; 
		if ($where == "") $where = " WHERE (emp_leave_type.date_leave_from <= '".$date_leave_to."')"; 
		else $where .= " AND (emp_leave_type.date_leave_from <= '".$date_leave_to."')"; 
	}
				
					
	if ($where != ""){
		$query =  "SELECT emp_leave_type.*, emp.lname, emp.fname, leave_type.name_leave_type
			FROM emp_leave_type
            LEFT JOIN emp ON emp_leave_type.emp_id = emp.id
            LEFT JOIN leave_type ON emp_leave_type.leave_type_id = leave_type.id
			$where  
			ORDER BY emp_leave_type.trans_date DESC, emp.lname ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT emp_leave_type.*, emp.lname, emp.fname, leave_type.name_leave_type
            FROM emp_leave_type
            LEFT JOIN emp ON emp_leave_type.emp_id = emp.id
            LEFT JOIN leave_type ON emp_leave_type.leave_type_id = leave_type.id
			ORDER BY emp_leave_type.trans_date DESC, emp.lname ASC
			LIMIT $rows OFFSET $offset";
	}
    echo $query;
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
            $status = "PENDING FOR APPROVAL";
            if($row['approved'] == "Y" && $row['approved2'] == "Y"){
                $status = "<b style='color:green'>APPROVED</b>";
            }else if($row['reject'] == "Y"){
                $status = "<b style='color:red'>REJECTED</b>";
            }else if($row['approved'] == "Y" || $row['approved2'] == "Y"){
                $status = "<b style='color:blue'>PENDING FOR APPROVAL</b>";
            }
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . format_date($row['trans_date']) . "</td>
					<td>" . $row['ref_no'] . "</td>
                    <td>" . $row['lname'] . ", ". $row['fname'] . "</td>
					<td>" . $row['name_leave_type'] . "</td>
                    <td>" . ($row['date_leave_from'] == $row['date_leave_to'] ? format_date($row['date_leave_from']) : format_date($row['date_leave_from']) . " - ". format_date($row['date_leave_to']) ) . "</td>
                    <td align='center'>" . $status . "</td>
                    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='7'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='7'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			