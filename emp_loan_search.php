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
    
    if ($_POST["loan_type_id_search"] != ""){ 
		$loan_type_id = $_POST["loan_type_id_search"]; 
		if ($where == "") $where = " WHERE emp_loan.loan_type_id = '".$loan_type_id."'"; 
		else $where .= " AND emp_loan.loan_type_id = '".$loan_type_id."'"; 
	}
    
    if ($_POST["date_from_search"] != ""){ 
		$date_from = $_POST["date_from_search"]; 
		if ($where == "") $where = " WHERE (emp_loan.effective_date_from >= '".$date_from."')"; 
		else $where .= " AND (emp_loan.effective_date_from >= '".$date_from."')"; 
	}

    if ($_POST["date_to_search"] != ""){ 
		$date_to = $_POST["date_to_search"]; 
		if ($where == "") $where = " WHERE (emp_loan.effective_date_from <= '".$date_to."')"; 
		else $where .= " AND (emp_loan.effective_date_from <= '".$date_to."')"; 
	}
				
					
	if ($where != ""){
		$query =  "SELECT emp_loan.*, emp.lname, emp.fname, loan_type.name_loan_type
			FROM emp_loan
            LEFT JOIN emp ON emp_loan.emp_id = emp.id
            LEFT JOIN loan_type ON emp_loan.loan_type_id = loan_type.id
			$where  
			ORDER BY emp_loan.trans_date DESC, emp.lname ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT emp_loan.*, emp.lname, emp.fname, loan_type.name_loan_type
            FROM emp_loan
            LEFT JOIN emp ON emp_loan.emp_id = emp.id
            LEFT JOIN loan_type ON emp_loan.loan_type_id = loan_type.id
			ORDER BY emp_loan.trans_date DESC, emp.lname ASC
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
            $ded_amort = ($row['ded_amount']/$row['pay_terms']);
            $freq= "";
            if($row['freq'] == "1"){
                $freq = "Every First Half";
            }else if($row['freq'] == "2"){
                $freq = "Every Second Half";
            }else if($row['freq'] == "3"){
                $freq = "Every Cut-Off";
            }
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . format_date($row['trans_date']) . "</td>
					<td>" . $row['ref_no'] . "</td>
                    <td>" . $row['lname'] . ", ". $row['fname'] . "</td>
					<td>" . $row['name_loan_type'] . "</td>
                    <td>" . number_format($row['ded_amount'],2) . "</td>
                    <td>" . number_format($ded_amort,2) . "</td>
                    <td>" . $row['pay_terms'] . "</td>
                    <td>" . $freq . "</td>
                    <td align='center'>" . $status . "</td>
                    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='10'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='10'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			