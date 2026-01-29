<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
	ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["payroll_date_from_search"] != ""){ 
		$payroll_date_from = $_POST["payroll_date_from_search"]; 
		if ($where == "") $where = " WHERE (payroll_date >= '".$payroll_date_from."') "; 
		else $where .= " AND (payroll_date >= '".$payroll_date_from."') "; 
	}				
					
	if ($_POST["payroll_date_to_search"] != ""){ 
		$payroll_date_to = $_POST["payroll_date_to_search"]; 
		if ($where == "") $where = " WHERE (payroll_date <= '".$payroll_date_to."') "; 
		else $where .= " AND (payroll_date <= '".$payroll_date_to."') "; 
	}
	if ($_POST["freq_search"] != ""){ 
		$freq = $_POST["freq_search"]; 
		if ($where == "") $where = " WHERE freq = '".$freq."' "; 
		else $where .= " AND freq = '".$freq."' "; 
	}					
					
	if ($where != ""){
		$query =  "SELECT *
			FROM pay_period
			$where  
			ORDER BY payroll_date DESC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM pay_period
			ORDER BY payroll_date DESC
			LIMIT $rows OFFSET $offset";
	}
    echo $query;
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
		    $str .= "<tr>
				<td align='center'>
				<a href='#' onclick='details(".'"'.$row['id'].'"'.")'>
					 $rowno | <i class = 'mdi mdi-pencil-circle'></i> </a></td>
				</td>
					<td>" . format_date($row['payroll_date']) . "</td>
                    <td>" . format_date($row['payroll_from']) . "</td>
                    <td>" . format_date($row['payroll_to']) . "</td>
					<td>" . $row['w_tax'] . "</td>
					<td>" . $row['w_sss'] . "</td>
					<td>" . $row['w_phic'] . "</td>
					<td>" . $row['w_hdmf'] . "</td>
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
			