<?php
    require("./php/conn.php");
    require("./php/functions.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

	$fixed_asset_item_id = $_POST['fixed_asset_item_id'];

    $str = "<table class='table table-striped table-bordered'>
        <thead style='background-color: #11518c; text-align: center;'>
            <tr>
                <th style='color:#ffffff; width: 150px; '></th>
                <th style='color:#ffffff; '>Document Type</th>
                <th style='color:#ffffff; '>File</th>
                <th style='color:#ffffff; '>As Of</th>
                <th style='color:#ffffff; '>Expiration</th>
                <th style='color:#ffffff; '>Renewal Type</th>
            </tr></thead>";
    $str .= "<tbody>";
    $query = "SELECT fixed_asset_item_docs.*, asset_docs.order_no, asset_docs.asset_docs_name 
        FROM fixed_asset_item_docs 
        LEFT JOIN asset_docs ON fixed_asset_item_docs.asset_docs_id = asset_docs.id
        WHERE fixed_asset_item_id = '$fixed_asset_item_id' ORDER BY asset_docs.order_no ASC";
    $res = $conn->query($query);
    if($res->rowCount() > 0){
        $rowno = 1;
        while($row = $res->fetch(PDO::FETCH_ASSOC)){
            $str .= "<tr>
                <td style='text-align:center'>
                <a href='#' onclick='fixed_asset_item_docs_select(".'"'.$row['id'].'"'.")'>Update<a/> |
                    <a href='#' style='color:red' onclick='fixed_asset_item_docs_delete(".'"'.$row['id'].'"'.")'>Delete<a/>
                </td>
                <td>".$row['asset_docs_name']."</td>
                <td><a href='#' onclick='uploadFiles(".'"'.$row['id'].'"'.")' >Upload</a> | <a href='fixed_asset_item_view.php?id=".$row['id']."' target='_blank'>View</a></td>
                <td>".date("M d, Y", strtotime($row['docs_as_of']))."</td>
                <td>".date("M d, Y", strtotime($row['docs_expire']))."</td>
                <td>".$row['renew_type']."</td></tr>";
        }
    }else{
        $str .= "<tr><td colspan='6'>No records found.</td></tr>";
    }
    $str .= "</tbody></table>";
	echo $str;
?>
		