<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["year_search"] != ""){ 
		$year = $_POST["year_search"]; 
		if ($where == "") $where = " WHERE YEAR(date_holiday) = '".$year."' "; 
		else $where .= " AND  YEAR(date_holiday) = '".$year."' "; 
	}				
					
	if ($_POST["name_holiday_search"] != ""){ 
		$name_holiday = $_POST["name_holiday_search"]; 
		if ($where == "") $where = " WHERE name_holiday LIKE '%" . $name_holiday . "%' "; 
		else $where .= " AND name_holiday LIKE '%" . $name_holiday . "%' "; 
	}	
	if ($_POST["hol_type_search"] != ""){ 
		$hol_type = $_POST["hol_type_search"]; 
		if ($where == "") $where = " WHERE hol_type = '".$hol_type."' "; 
		else $where .= " AND hol_type = '".$hol_type."' "; 
	}			
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM holiday
			$where  
			ORDER BY date_holiday DESC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM holiday
			ORDER BY date_holiday DESC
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
					<td>" . format_date($row['date_holiday']) . "</td>
					<td>" . $row['name_holiday'] . "</td>
					<td>" . ($row['hol_type'] == "REG" ? "Regular" : "Special Non-Working") . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='4'>NO RECORDS FOUND!</td></tr>";
	}

	$str .= "<tr><td colspan='4'>
				<input type='button' id='btn_prev' name='btn_prev' value='<' class='nav_button btn btn-info' />
				( <b>Page " . ($offset / ROWS + 1) . " of " . get_pages($conn, $query, $offset). "</b> )
				<input type='button' id='btn_next' name='btn_next' value='>' class='nav_button btn btn-info' />
				</td></tr>";
			

	echo $str;
?>		
			