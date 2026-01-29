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
		
	if ($_POST["name_pay_group_search"] != ""){ 
		$name_pay_group = $_POST["name_pay_group_search"]; 
		if ($where == "") $where = " WHERE name_pay_group LIKE '%" . $name_pay_group . "%' "; 
		else $where .= " AND name_pay_group LIKE '%" . $name_pay_group . "%' "; 
	}				
					
	if ($_POST["frequency_search"] != ""){ 
		$frequency = $_POST["frequency_search"]; 
		if ($where == "") $where = " WHERE frequency = '".$frequency."' "; 
		else $where .= " AND frequency = '".$frequency."' "; 
	}					
					
	if ($where != ""){
		$query =  "SELECT *
			FROM pay_group
			$where  
			ORDER BY name_pay_group ASC
			LIMIT $rows OFFSET $offset";
	}else{
		$query =  "SELECT *
			FROM pay_group
			ORDER BY name_pay_group ASC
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
					<td>" . $row['name_pay_group'] . "</td>
					<td>" . $row['frequency'] . "</td>
					<td>" . $row['w_tax'] . "</td>
					<td>" . $row['w_wtax_5'] . "</td>
					<td>" . $row['w_sss'] . "</td>
					<td>" . $row['w_sss_prov'] . "</td>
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
			