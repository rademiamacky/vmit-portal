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
    
    if ($_POST["ot_type_id_search"] != ""){ 
		$ot_type_id = $_POST["ot_type_id_search"]; 
		if ($where == "") $where = " WHERE emp_ot.ot_type_id = '".$ot_type_id."'"; 
		else $where .= " AND emp_ot.ot_type_id = '".$ot_type_id."'"; 
	}
    
    if ($_POST["ot_date_from_search"] != ""){ 
		$ot_date_from = $_POST["ot_date_from_search"]; 
		if ($where == "") $where = " WHERE (emp_ot.ot_date >= '".$ot_date_from."')"; 
		else $where .= " AND (emp_ot.ot_date >= '".$ot_date_from."')"; 
	}

    if ($_POST["ot_date_to_search"] != ""){ 
		$ot_date_to = $_POST["ot_date_to_search"]; 
		if ($where == "") $where = " WHERE (emp_ot.ot_date <= '".$ot_date_to."')"; 
		else $where .= " AND (emp_ot.ot_date <= '".$ot_date_to."')"; 
	}
				
					
	if ($where != ""){
		$query =  "SELECT emp_ot.*, emp.lname, emp.fname, ot_type.name_ot_type
			FROM emp_ot
            LEFT JOIN emp ON emp_ot.emp_id = emp.id
            LEFT JOIN ot_type ON emp_ot.ot_type_id = ot_type.id
			$where  
			ORDER BY emp_ot.ot_date DESC, emp.lname ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT emp_ot.*, emp.lname, emp.fname, ot_type.name_ot_type
            FROM emp_ot
            LEFT JOIN emp ON emp_ot.emp_id = emp.id
            LEFT JOIN ot_type ON emp_ot.ot_type_id = ot_type.id
			ORDER BY emp_ot.ot_date DESC, emp.lname ASC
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
					<td>" . format_date($row['ot_date']) . "</td>
					<td>" . $row['ref_no'] . "</td>
                    <td>" . $row['lname'] . ", ". $row['fname'] . "</td>
					<td>" . $row['name_ot_type'] . "</td>
                    <td>" . $row['from_time'] . "</td>
                    <td>" . $row['to_time'] . "</td>
                    <td>" . number_format($row['total_hrs'],2) . "</td>
                    <td align='center'>" . $status . "</td>
                    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='9'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='9'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			