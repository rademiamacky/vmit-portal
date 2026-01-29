<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["code_hr_docs_search"] != ""){ 
		$code_hr_docs = $_POST["code_hr_docs_search"]; 
		if ($where == "") $where = " WHERE code_hr_docs LIKE '%".$code_hr_docs."%' "; 
		else $where .= " AND code_hr_docs LIKE '%".$code_hr_docs."%'  "; 
	}				
					
	if ($_POST["name_hr_docs_search"] != ""){ 
		$name_hr_docs = $_POST["name_hr_docs_search"]; 
		if ($where == "") $where = " WHERE name_hr_docs LIKE '%" . $name_hr_docs . "%' "; 
		else $where .= " AND name_hr_docs LIKE '%" . $name_hr_docs . "%' "; 
	}	
	if ($_POST["req_search"] != ""){ 
		$req = $_POST["req_search"]; 
		if ($where == "") $where = " WHERE req = '".$req."' "; 
		else $where .= " AND req = '".$req."' "; 
	}			
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM hr_docs
			$where  
			ORDER BY name_hr_docs DESC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM hr_docs
			ORDER BY name_hr_docs DESC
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
					<td>" . $row['code_hr_docs'] . "</td>
					<td>" . $row['name_hr_docs'] . "</td>
					<td>" . ($row['req'] == "Y" ? "Yes" : "No") . "</td>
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
			