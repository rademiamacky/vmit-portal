<?php
	require('./include/header.inc');
     error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
?>
<style>
    img {
    box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.5);
}

.div-image {
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* Ensures space between the image and button */
    align-items: center;
    height: 200px;  /* Adjust as needed */
    padding: 15px;
    margin-top: 5px;
    margin-bottom: 5px;
    border: 1px solid #cccfcd;
    border-radius: 5px;
    position: relative; /* Allows absolute positioning of the button */
}

.zoom-image {
    transition: transform 0.3s ease-in-out;  /* Smooth transition */
    cursor: pointer;  /* Change cursor on hover */
}

.zoom-image:hover {
    transform: scale(1.2);  /* Scale the image to 120% */
}

.button-container {
    width: 100%; /* Make button full width */
    position: absolute;
    bottom: 10px; /* Position button at the bottom with a small margin */
    left: 0;
    text-align: center;
}

.btn-block {
    width: 80%; /* Adjust the button width */
    margin: auto; /* Center the button */
}
</style>
<?php
    if (is_logged()){
    include('./include/menu.php');
    
    $fixed_asset_item_docs_id = $_GET['id'];
    $fixed_asset_item_id = select_value_by_id($conn, $fixed_asset_item_docs_id, "fixed_asset_item_id", "fixed_asset_item_docs");
    $asset_docs_id = select_value_by_id($conn, $fixed_asset_item_docs_id, "asset_docs_id", "fixed_asset_item_docs");
    $asset_name = select_value_by_id($conn, $fixed_asset_item_id, "asset_name", "fixed_asset_item");
    $asset_docs_name = select_value_by_id($conn, $asset_docs_id, "asset_docs_name", "asset_docs");
?>
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
      <div class="row">
         	<div class="col-12 d-flex no-block align-items-center">
              	<h4 class="page-title" style='color:black;' ><?php echo $asset_name . "<i style='color:green'> - ".$asset_docs_name."</i>"; ?></h4>
                <?php echo "<a href='zip.php?id=".$fixed_asset_item_docs_id."' style='padding-left:10px;color:red;'>Download All</a>"; ?>
            </div>
       	</div>
    </div>

	<div class="container-fluid">
      	<div class="row">
      		<!-- Tabs -->
              <div class="card">
                <div class="row">
                <?php 
                    $query = "SELECT * FROM fixed_asset_item_docs_files 
                        WHERE fixed_asset_item_docs_id = '$fixed_asset_item_docs_id' 
                        ORDER BY prio ";
                    //    echo $query;
                    $res = $conn->query($query);
                    while($row = $res->fetch(PDO::FETCH_ASSOC)){
                        echo "<div class='col-lg-2' style='text-align:center;padding-bottom:5px;'>";
                        echo "<div class='col-lg-12 div-image'>";
                        $filePath = "uploads/".$fixed_asset_item_docs_id."/".$row['filename'];
                        if(isImage($filePath)){
                            if(file_exists("thumbnails/".$row['filename'])){
                                
                                echo "<a href='".$filePath."' target='_blank'><img src='thumbnails/".$row['filename']."' class='img-fluid zoom-image'/></a>";
                            }else{
                                createTN($filePath, "thumbnails/".$row['filename']);
                                echo "<a href='".$filePath."' target='_blank'><img src='thumbnails/".$row['filename']."' class='img-fluid zoom-image'/></a>";
                            }
                            
                        }else{
                            $fileMimeType = mime_content_type($filePath);
                            if($fileMimeType == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" || $fileMimeType == "xls"){
                                echo "<a href='".$filePath."' target='_blank'><img src='assets/images/excel-icon.png' class='img-fluid zoom-image'/></a>";
                            }else if($fileMimeType == "application/pdf"){
                                echo "<a href='".$filePath."' target='_blank'><img src='assets/images/pdf-icon.png' class='img-fluid zoom-image'/></a>";
                            }else{
                                echo $row['file_desc']. $fileMimeType;
                            }
                            
                        }
                        echo "<div class='button-container'>
                            <a href='download.php?filename=".$row['filename']."&folder=".$fixed_asset_item_docs_id."'>
                                <input type='button' class='btn btn-info btn-block' value='Download'/>
                            </a>
                        </div>";
                        echo "</div>";
                        echo "</div>";
                       
                    }
                ?> 
                </div>
              </div>
      	</div>
    </div><!--- END CONTAINER-FLUID -->

<?php 
  include("./include/footer_logged.inc");
?>
<?php
	}else{
		echo "<h2>Please <a href='index.php'>log in</a> to access this page.</h2>";
	}
?>
<?php
	include("./include/footer.inc");
?>