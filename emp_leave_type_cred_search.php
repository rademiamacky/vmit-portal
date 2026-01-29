<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$temp = "";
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
		if ($where == "") $where = " WHERE emp_leave_type_cred.leave_type_id = '".$leave_type_id."'"; 
		else $where .= " AND emp_leave_type_cred.leave_type_id = '".$leave_type_id."'"; 
	}
    
    if ($_POST["year_search"] != ""){ 
		$year = $_POST["year_search"]; 
		if ($where == "") $where = " WHERE emp_leave_type_cred.leave_year = '".$year."'"; 
		else $where .= " AND emp_leave_type_cred.leave_year = '".$year."'"; 
	}
				
					
	if ($where != ""){
		$query =  "SELECT emp_leave_type_cred.*, emp.lname, emp.fname, leave_type.name_leave_type
			FROM emp_leave_type_cred
            LEFT JOIN emp ON emp_leave_type_cred.emp_id = emp.id
            LEFT JOIN leave_type ON emp_leave_type_cred.leave_type_id = leave_type.id
			$where  
			ORDER BY emp_leave_type_cred.leave_year DESC, emp.lname ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT emp_leave_type_cred.*, emp.lname, emp.fname, leave_type.name_leave_type
            FROM emp_leave_type_cred
            LEFT JOIN emp ON emp_leave_type_cred.emp_id = emp.id
            LEFT JOIN leave_type ON emp_leave_type_cred.leave_type_id = leave_type.id
			ORDER BY emp_leave_type_cred.leave_year DESC, emp.lname ASC
			LIMIT $rows OFFSET $offset";
	}
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$leave_cred = $row['leave_credits'];
			$leave_year = $row['leave_year'];
			$leave_accum = 0;
			$leave_rem = 0;
			$reg_year = "";
			$date_reg = "";

			//get filed leaves
			if(is_numeric($leave_cred)){
				$temp .= $date_reg . " : " . $leave_cred. "<br/>";
				$qchk = "SELECT SUM(total_days) AS total FROM emp_leave_type WHERE emp_id = '".$row['emp_id']."' AND leave_type_id = '".$row['leave_type_id']."' AND YEAR(date_leave_from) = '".$row['leave_year']."' AND approved = 'Y' AND approved2 = 'Y' AND reject !='Y'";

				$temp = $qchk;
				$rchk = $conn->query($qchk);
				if($rchk->rowCount() > 0){
					if($rowChk = $rchk->fetch(PDO::FETCH_ASSOC)){
						$leave_accum = $rowChk['total'];
						if($leave_accum > 0){
							$leave_rem = $leave_cred - $leave_accum;
							
						}
						
					}
					$leave_cred = number_format($leave_cred, 2);
				}
			}
			
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . $leave_year  . "</td>
					<td>" . $row['lname'] . ", ". $row['fname'] . "</td>
					<td>" . $row['name_leave_type'] . "</td>
                    <td>" . $leave_cred . "</td>
					<td>" . number_format((float) ($leave_accum ?? 0), 2) . "</td>
					<td>" . number_format($leave_rem, 2) . "</td>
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