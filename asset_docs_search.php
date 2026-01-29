<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$where = "";

	$rows = ROWS;
	$offset = (isset($_POST["offset"]) ? $_POST["offset"] : OFFSET);		
		
	if ($_POST["asset_docs_code_search"] != ""){ 
		$asset_docs_code = $_POST["asset_docs_code_search"]; 
		if ($where == "") $where = " WHERE asset_docs_code LIKE '%" . $asset_docs_code . "%' "; 
		else $where .= " AND asset_docs_code LIKE '%" . $asset_docs_code . "%' "; 
	}				
					
	if ($_POST["asset_docs_name_search"] != ""){ 
		$asset_docs_name = $_POST["asset_docs_name_search"]; 
		if ($where == "") $where = " WHERE asset_docs_name LIKE '%" . $asset_docs_name . "%' "; 
		else $where .= " AND asset_docs_name LIKE '%" . $asset_docs_name . "%' "; 
	}		
					
	if ($where != ""){
		$query =  "SELECT *
			FROM asset_docs
			$where  
			ORDER BY order_no ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM asset_docs
			ORDER BY order_no ASC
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
					<td>" . $row['asset_docs_code'] . "</td>
					<td>" . $row['asset_docs_name'] . "</td>
					<td>" . $row['order_no'] . "</td>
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
			