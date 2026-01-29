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
            <th style='color:#ffffff; '>Image Files</th></tr></thead>";
    $str .= "<tbody>";
    $query = "SELECT * FROM fixed_asset_item_images WHERE fixed_asset_item_id = '$fixed_asset_item_id' ORDER BY order_no ASC";
    $res = $conn->query($query);
    if($res->rowCount() > 0){
        $rowno = 1;
        while($row = $res->fetch(PDO::FETCH_ASSOC)){
            $str .= "<tr><td style='text-align:center'><a href='#' style='color:red' onclick='fixed_asset_item_images_delete(".'"'.$row['id'].'"'.")'>Delete<a/></td>
                <td><a href='uploads/".$row['filename']."' target='_blank'>".$row['file_desc']."</a></td></tr>";
        }
    }else{
        $str .= "<tr><td colspan='2'>No records found.</td></tr>";
    }
    $str .= "</tbody></table>";
	echo $str;
?>
		