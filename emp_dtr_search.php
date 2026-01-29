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
    
    if ($_POST["dtr_date_from_search"] != ""){ 
		$dtr_date_from = $_POST["dtr_date_from_search"]; 
		if ($where == "") $where = " WHERE (emp_dtr.dtr_date >= '".$dtr_date_from."')"; 
		else $where .= " AND (emp_dtr.dtr_date >= '".$dtr_date_from."')"; 
	}
    
    if ($_POST["dtr_date_to_search"] != ""){ 
		$dtr_date_to = $_POST["dtr_date_to_search"]; 
		if ($where == "") $where = " WHERE (emp_dtr.dtr_date <= '".$dtr_date_to."')"; 
		else $where .= " AND (emp_dtr.dtr_date <= '".$dtr_date_to."')"; 
	}
				
					
	if ($where != ""){
		$query =  "SELECT emp_dtr.*, emp.lname, emp.fname
			FROM emp_dtr
            LEFT JOIN emp ON emp_dtr.emp_id = emp.id
			$where  
			ORDER BY emp_dtr.dtr_date DESC, emp.lname ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT emp_dtr.*, emp.lname, emp.fname
        FROM emp_dtr
        LEFT JOIN emp ON emp_dtr.emp_id = emp.id
        ORDER BY emp_dtr.dtr_date DESC, emp.lname ASC
        LIMIT $rows OFFSET $offset";
	}
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$filename = "";
			if($row['filename'] != "" && file_exists("../emp-portal/dtr_pics/". $row['filename'])){
				$filename =  "<img src='../emp-portal/dtr_pics/".$row['filename']."' style='width:150px;height:150px' />";
			}
			$filename2 = "";
			if($row['filename2'] != "" && file_exists("../emp-portal/dtr_pics/". $row['filename2'])){
				$filename2 =  "<img src='../emp-portal/dtr_pics/".$row['filename2']."' style='width:150px;height:150px' />";
			}
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . format_date($row['dtr_date']) . "</td>
                    <td>" . $row['lname'] . ", ". $row['fname'] . "</td>
					<td>" . $row['am_in'] . "</td>
                    <td>" . $row['pm_out'] . "</td>
                    <td>" . $row['hrs_late'] . "</td>
                    <td>" . $row['hrs_ut'] . "</td>
					<td align='center'>" . $filename . "</td>
					<td align='center'>" . $filename2 . "</td>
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
			