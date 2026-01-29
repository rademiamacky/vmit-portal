<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["code_leave_type_search"] != ""){ 
		$code_leave_type = $_POST["code_leave_type_search"]; 
		if ($where == "") $where = " WHERE code_leave_type LIKE '%" . $code_leave_type . "%' "; 
		else $where .= " AND code_leave_type LIKE '%" . $code_leave_type . "%' "; 
	}				
					
	if ($_POST["name_leave_type_search"] != ""){ 
		$name_leave_type = $_POST["name_leave_type_search"]; 
		if ($where == "") $where = " WHERE name_leave_type LIKE '%" . $name_leave_type . "%' "; 
		else $where .= " AND name_leave_type LIKE '%" . $name_leave_type . "%' "; 
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM leave_type
			$where  
			ORDER BY name_leave_type ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
            FROM leave_type
			ORDER BY name_leave_type ASC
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
					<td>" . $row['code_leave_type'] . "</td>
					<td>" . $row['name_leave_type'] . "</td>
                    <td>" . ($row['w_cred'] == "Y" ? "Yes" : "No") . "</td>
                    <td>" . ($row['w_pay'] == "Y" ? "Yes" : "No") . "</td>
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
			