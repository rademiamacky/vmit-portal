<?php
    session_start();
    require('php/conn.php');
    require('php/functions.php');
    $conn = connect(CONN_STRING, USER, PASSWORD);

	$str = "";
	$accountability_id = $_POST['accountability_id'];

    $query = "SELECT * FROM accountability_item WHERE accountability_id = '$accountability_id' ORDER BY order_no";
    $res = $conn->query($query);
    if($res->rowCount() > 0){
        $rowno = 0;
        while($row = $res->fetch(PDO::FETCH_ASSOC)){
            $rowno++;
            $str .= "<tr>
                <td style='text-align:center'>
                <a href='#' onclick='accountability_item_select(".'"'.$row['id'].'"'.")'>Update<a/> |
                    <a href='#' style='color:red' onclick='accountability_item_delete(".'"'.$row['id'].'"'.")'>Delete<a/>
                </td>
                <td>".$rowno."</td>
                <td>".($row['date_received'] != '' && $row['date_received'] != '1970-01-01' ? date("M d, Y", strtotime($row['date_received']))  : "")."</td>
                <td>".select_value_by_id($conn, $row['fixed_asset_item_id'], "CONCAT(model, '/', brand)", "fixed_asset_item")."</td>
                <td>".select_value_by_id($conn, $row['fixed_asset_item_id'], "asset_name", "fixed_asset_item")."</td>
                <td>".select_value_by_id($conn, $row['fixed_asset_item_id'], "serial_no", "fixed_asset_item")."</td>
                <td>".select_value_by_id($conn, $row['fixed_asset_item_id'], "asset_code", "fixed_asset_item")."</td>
                <td>".$row['remarks_item']."</td>
                </tr>";
        }
    }else{
        $str .= "<tr><td colspan='8'>No records to display.</td></tr>";
    }
			

	echo $str;
?>		
			