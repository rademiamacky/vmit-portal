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

    $str = "";

    $type = $_POST['type'];
    $expiry_from = $_POST['expiry_from'];
    $expiry_to = $_POST['expiry_to'];
    $expired_from = $_POST['expired_from'];
    $expired_to = $_POST['expired_to'];
    if($type == "expiring"){
        $str .= "<h3>EXPIRING ASSET DOCUMENTS WITHIN 30 DAYS</h3>";
        $str .= "<table class='table table-striped table-bordered'>";
        $str .= "<thead style='background-color: #11518c; text-align: center;'>
            <tr>
                <th style='color:#ffffff; width: 50px '></th>
                <th style='color:#ffffff; width: 150px '>ASSET UNIT</th>
                <th style='color:#ffffff; width: 150px '>DOCUMENT TYPE</th>
                <th style='color:#ffffff; width: 150px '>EXPIRATION DATE</th>
            </tr>
          </thead><tbody>";
        $query = "SELECT id, asset_docs_id, fixed_asset_item_id, docs_expire 
            FROM fixed_asset_item_docs 
            WHERE (docs_expire BETWEEN '$expiry_from' AND '$expiry_to') 
            AND fixed_asset_item_id IN (SELECT id FROM fixed_asset_item) 
            AND renew_type != 'Not Applicable'
            ORDER BY docs_expire ASC";
        //echo $query;
        $res = $conn->query($query);
        if($res->rowCount() > 0){
            $rowno = 0;
            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                if($row['docs_expire'] > date("Y-m-d")){
                    //check if has future docs
                            $query_chk = "SELECT * FROM fixed_asset_item_docs WHERE fixed_asset_item_id = '".$row['fixed_asset_item_id']."' AND asset_docs_id = '".$row['asset_docs_id']."' AND docs_expire > '".$row['docs_expire']."'";
                            $res_chk = $conn->query($query_chk);
                
                    if($res_chk->rowCount() == 0){
                        $rowno++;
                    
                        $str .= "<tr><td>".$rowno."</td>
                            <td>".select_value_by_id($conn, $row['fixed_asset_item_id'], "asset_name", "fixed_asset_item")."</td>
                            <td>".select_value_by_id($conn, $row['asset_docs_id'], "asset_docs_name", "asset_docs")."</td>
                            <td>".date("M d, Y", strtotime($row['docs_expire']))."</td></tr>";
                    }
                }
                
            }
            if($rowno == 0){
                $str .= "<tr><td colspan='4'>No records to display.</td></tr>";    
            }
        }else{
            $str .= "<tr><td colspan='4'>No records to display.</td></tr>";
        }
        
        $str .= "</tbody</table>";
    }else if($type == "expired"){
        $str .= "<h3>EXPIRED ASSET DOCUMENTS WITHIN 30 DAYS</h3>";
        $str .= "<table class='table table-striped table-bordered'>";
        $str .= "<thead style='background-color: #11518c; text-align: center;'>
            <tr>
                <th style='color:#ffffff; width: 50px '></th>
                <th style='color:#ffffff; width: 150px '>ASSET UNIT</th>
                <th style='color:#ffffff; width: 150px '>DOCUMENT TYPE</th>
                <th style='color:#ffffff; width: 150px '>EXPIRATION DATE</th>
            </tr>
          </thead><tbody>";
        $query = "SELECT id, asset_docs_id, fixed_asset_item_id, docs_expire 
            FROM fixed_asset_item_docs 
            WHERE (docs_expire BETWEEN '$expired_from' AND '$expired_to') AND fixed_asset_item_id IN (SELECT id FROM fixed_asset_item) AND renew_type != 'Not Applicable'
            ORDER BY docs_expire";
        $res = $conn->query($query);
        if($res->rowCount() > 0){
            $rowno = 0;
            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                //check if has future docs
                $query_chk = "SELECT * FROM fixed_asset_item_docs WHERE fixed_asset_item_id = '".$row['fixed_asset_item_id']."' AND asset_docs_id = '".$row['asset_docs_id']."' AND docs_expire > '".$row['docs_expire']."'";
                        $res_chk = $conn->query($query_chk);
               
                if($res_chk->rowCount() == 0){
                    $rowno++;
                   
                    $str .= "<tr><td>".$rowno."</td>
                        <td style='text-align:left'>".select_value_by_id($conn, $row['fixed_asset_item_id'], "asset_name", "fixed_asset_item")."</td>
                        <td style='text-align:left'>".select_value_by_id($conn, $row['asset_docs_id'], "asset_docs_name", "asset_docs")."</td>
                        <td>".date("M d, Y", strtotime($row['docs_expire']))."</td></tr>";
                }
            }
        }else{
            $str .= "<tr><td colspan='4'>No records to display.</td></tr>";
        }
        
        $str .= "</tbody</table>";
    }
	
	echo $str;
?>
		