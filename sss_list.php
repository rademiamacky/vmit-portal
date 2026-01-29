<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
			
	$query =  "SELECT * FROM sss ORDER BY salary_from ASC";
	$stmnt = $conn->query($query);

	if ($stmnt->rowCount() > 0){

	    $rowno = 1;
	    while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
            $total_er = $row['ss_er_cont'] + $row['ec_er_cont'] + $row['wisp_er_cont'];
            $total_ee = $row['ss_ee_cont'] + $row['ec_ee_cont'] + $row['wisp_ee_cont'];
            $total = $total_er + $total_ee;
		    $str .= "<tr>
				<td align='center'>
				    $rowno
				</td>
					<td><a href='#' onclick='details(".'"'.$row['id'].'"'.")'>" . number_format($row['salary_from'],2) . "</a></td>
					<td>" . number_format($row['salary_to'],2) . "</td>
                    <td>" . number_format($row['ss_er_cont'],2) . "</td>
					<td>" . number_format($row['ss_ee_cont'],2) . "</td>
                    <td>" . number_format($row['ss_er_cont'] + $row['ss_ee_cont'] ,2) . "</td>
                    <td>" . number_format($row['ec_er_cont'],2) . "</td>
                    <td>" . number_format($row['ec_ee_cont'],2) . "</td>
                    <td>" . number_format($row['ec_er_cont'] + $row['ec_ee_cont'] ,2) . "</td>
                    <td>" . number_format($row['wisp_er_cont'],2) . "</td>
                    <td>" . number_format($row['wisp_ee_cont'],2) . "</td>
                    <td>" . number_format($row['wisp_er_cont'] + $row['wisp_ee_cont'] ,2) . "</td>
                    <td>" . number_format($total_er ,2) . "</td>
                    <td>" . number_format($total_ee ,2) . "</td>
                    <td>" . number_format($total ,2) . "</td>
			    </tr>";
		    $rowno++;
	    }
	}else{
		$str .= "<tr><td colspan='15'>NO RECORDS FOUND!</td></tr>";
	}

	

	echo $str;
?>		
			