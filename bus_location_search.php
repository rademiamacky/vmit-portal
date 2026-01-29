<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["code_bus_location_search"] != ""){ 
		$code_bus_location = $_POST["code_bus_location_search"]; 
		if ($where == "") $where = " WHERE code_bus_location LIKE '%" . $code_bus_location . "%' "; 
		else $where .= " AND code_bus_location LIKE '%" . $code_bus_location . "%' "; 
	}				
					
	if ($_POST["name_bus_location_search"] != ""){ 
		$name_bus_location = $_POST["name_bus_location_search"]; 
		if ($where == "") $where = " WHERE name_bus_location LIKE '%" . $name_bus_location . "%' "; 
		else $where .= " AND name_bus_location LIKE '%" . $name_bus_location . "%' "; 
	}
    
    if ($_POST["subsidiary_id_search"] != ""){ 
		$subsidiary_id = $_POST["subsidiary_id_search"]; 
		if ($where == "") $where = " WHERE subsidiary_id = '".$subsidiary_id."' "; 
		else $where .= " AND subsidiary_id = '".$subsidiary_id."' "; 
	}
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM bus_location
			$where  
			ORDER BY name_bus_location ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM bus_location
			ORDER BY name_bus_location ASC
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
					<td>" . $row['code_bus_location'] . "</td>
					<td>" . $row['name_bus_location'] . "</td>
					<td>" . select_value_by_id($conn, $row['subsidiary_id'], "name_subsidiary", "subsidiary") . "</td>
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
			