<?php
    require("./php/conn.php");
    require("./php/functions.php");
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    
     $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");


    $query = "SELECT * FROM fixed_asset_item_docs";
    $res = $conn->query($query);
    while($row = $res->fetch(PDO::FETCH_ASSOC)){
        $folderName = $row['id'];
        $str = "";
        // Check if the folder already exists
        if (!file_exists("uploads/".$folderName)) {
            // Create the folder
            if (mkdir("uploads/".$folderName, 0777, true)) {
                $str = "Folder created successfully.";
            } else {
                $str = "Failed to create folder.";
            }
        } else {
            $str = "Folder already exists.";
        }
        $query_sub = "SELECT * FROM fixed_asset_item_docs_files WHERE fixed_asset_item_docs_id = '".$row['id']."'";
        $res_sub = $conn->query($query_sub);
        if($res_sub->rowCount() == 0){
        	$qinsert = "INSERT fixed_asset_item_docs_files SET id = UUID(), fixed_asset_item_docs_id = '".$row['id']."', filename = '".$row['filename']."', file_desc = '".$row['file_desc']."', prio = '".date("YmdHis")."'";
        	$conn->query($qinsert);
        	echo $qinsert . "<br/>";
        }
        echo $str ."<br/>";
    }

?>