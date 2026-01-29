<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
			
	$query =  "SELECT * FROM wtax ORDER BY freq, tax_amount_from ASC";
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){
        $freq = "";
	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
            if($row['freq'] != $freq){
                $freq = $row['freq'];
                $rowno = 1;
            }
            $str .= "<tr>
				<td><a href='#' onclick='details(".'"'.$row['id'].'"'.")'>".$row['freq']."</a></td>
				<td>" . $rowno . "</a></td>
				<td>" . number_format($row['tax_amount_from'],2) . "</td>
                <td>" . number_format($row['tax_amount_to'],2) . "</td>
				<td>" . number_format($row['fix_tax'],2) . "</td>
                <td>" . number_format($row['rate_excess'],2) . "%</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='6'>NO RECORDS FOUND!</td></tr>";
	}

	

	echo $str;
?>		
			