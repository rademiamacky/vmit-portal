<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["code_post_search"] != ""){ 
		$code_post = $_POST["code_post_search"]; 
		if ($where == "") $where = " WHERE code_post LIKE '%" . $code_post . "%' "; 
		else $where .= " AND code_post LIKE '%" . $code_post . "%' "; 
	}				
					
	if ($_POST["name_post_search"] != ""){ 
		$name_post = $_POST["name_post_search"]; 
		if ($where == "") $where = " WHERE name_post LIKE '%" . $name_post . "%' "; 
		else $where .= " AND name_post LIKE '%" . $name_post . "%' "; 
	}				
				
					
	if ($where != ""){
		$query =  "SELECT *
			FROM post
			$where  
			ORDER BY 2 ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM post
			ORDER BY 2 ASC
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
					<td>" . $row['code_post'] . "</td>
					<td>" . $row['name_post'] . "</td>
					<td>" . get_field_value($conn, $row['approver_post_id'], "name_post", "post") . "</td>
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
			