<?php
	function connect($conn_string, $user, $password){
		$conn = null;
		try{
			$conn = new PDO($conn_string, 
				$user, $password);
		}catch(PDOException $e){
			echo "<span style='color:red'>Cannot connect.</span><br/>";
		}
		return $conn;
	}
	
	function get_field_value($conn, $id, $field, $table_name){
		$field_value = null;
		$query = "SELECT $field FROM $table_name WHERE id = '$id'";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$field_value = $row["$field"];
		}
		return $field_value;
	}

	function select_value_by_id($conn, $id, $field, $table_name){
		$field_value = null;
		$query = "SELECT $field FROM $table_name WHERE id = '$id'";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$field_value = $row["$field"];
		}
		return $field_value;
	}

	function get_field_value_where($conn, $field, $table_name, $where){
		$field_value = null;
		$query = "SELECT $field FROM $table_name WHERE $where";
		//echo $query;
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$field_value = $row["$field"];
		}
		return $field_value;
		
	}

    function get_field_label($conn, $field_name){
		$label = "";
		$query = "SELECT field_label FROM jlabels WHERE field_name = '$field_name'";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$label = $row['field_label'];
		}
		
		if ($label != '') return $label;
		else return $field_name;
    }
	
	function look_up($conn, $table, $control_id, $display_column, $label, $where = " 1 = 1 ", $width = "100%", $required = 0){
		$str = "";
		$query = "SELECT id, $display_column FROM $table WHERE $where ORDER BY 2";
		$str .= "
		<div class='controls'>
			";
		if ($label != '')
			$str .= "<label for='$control_id' class='control-label'>" . $label . ($required == 1 ? " *" : "") . "</label>";
		$str .= "<select name='" . $control_id . "' id='" . $control_id . "' class='form-control' style='width:".$width."'>";

		$str .= "<option value=''></option>";
		
		$stmnt = $conn->query($query);
		while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$selected = '';
			if (isset($_POST[$control_id]) && $_POST[$control_id] == $row['id'])
				$selected = " selected = 'selected' ";
			
			if($control_id == "city_id"){
				$str .= "<option value='" . $row['id'] . "' $selected>" .
			 	urldecode($row[$display_column]) . "</option>";
			}else{
				$str .= "<option value='" . $row['id'] . "' $selected>" .
			 	utf8_encode($row[$display_column]) . "</option>";
			}
			
		}

		$str .= "</select>";
		$str .= "</div>";

		echo $str;
	}

	function get_sum($conn, $table, $field, $where = " 1 = 1 "){
		$sum = 0;
		$query = "SELECT SUM($field) FROM $table WHERE $where";
		//echo $query;
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_NUM)){
			$sum = $row[0];
		}
		return $sum;
	}
	
	function get_count($conn, $table, $field, $where = " 1 = 1 "){
		$sum = 0;
		$query = "SELECT COUNT($field) FROM $table WHERE $where";
	//	echo $query;
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_NUM)){
			$sum = $row[0];
		}
		return $sum;
	}	

	function random_record($conn, $table, $max, $where = " 1 = 1 "){
		$rand = rand(0, $max - 1);
		$query = "SELECT id FROM $table WHERE $where LIMIT 1 OFFSET $rand";
		$id = "";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$id = $row['id'];
		}
		return $id;
	}
	
	function save_data($conn, $qupdate, $params){

		$str = "";
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    		$conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		$stmnt = $conn->prepare($qupdate);
		
		$temp = "";
		foreach ($params as $key => $value){
			$stmnt->bindValue(':' . $key, $value);
			$temp .= $key . " = " . $value . "<br/>";
		}
		try{
			$stmnt->execute();
			$result = array(
				'success' => true,
				'message' => "The record has been saved."
				);
		}catch(PDOException $e){
			$result = array(
				'success' => false,
				'message' => $e. $qupdate. "No updates made."
					);
		}
		$str = json_encode($result);
		return $str; 
	}
	
	function delete_data($conn, $qupdate, $params){

		$str = "";
		
		$stmnt = $conn->prepare($qupdate);

		foreach ($params as $key => $value){
			$stmnt->bindValue(':' . $key, $value);
		}
		try{
			$stmnt->execute();

			$result = array(
				'success' => true,
				'message' => "Record deleted."
				);

		}catch(PDOException $e){
			$result = array(
				'success' => false,
				'message' => "Failed to delete record."
					);
		}
		$str = json_encode($result);
		return $str; 
		
	}
	
	function details($conn, $query, $params){
		$str = "";
		$stmnt = $conn->prepare($query);
		$stmnt->execute($params);
		while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$str = json_encode($row);
		}
		echo $str;
	}

	//CRUD FUNCTIONS	
	function build_insert($conn, $table){
		$qmeta = "DESCRIBE " . $table;
		$stmnt = $conn->query($qmeta);
		$qupdate = "INSERT $table SET ";
		while ($rowmeta = $stmnt->fetch(PDO::FETCH_NUM)){
			if (isset($_POST[$rowmeta[0]])){
				$qupdate .= $rowmeta[0] . " = :" . $rowmeta[0] . ",";
			}
		}
		$qupdate = substr($qupdate, 0, strlen($qupdate) - 1);
		return $qupdate;
	}
	
	function build_update($conn, $table){
		$qmeta = "DESCRIBE " . $table;
		$stmnt = $conn->query($qmeta);
		$qupdate = "UPDATE $table SET ";
		while ($rowmeta = $stmnt->fetch(PDO::FETCH_NUM)){
			if (isset($_POST[$rowmeta[0]]) && $rowmeta[0] != 'id'){
				$qupdate .= $rowmeta[0] . " = :" . $rowmeta[0] . ",";
			}
		}
		$qupdate = substr($qupdate, 0, strlen($qupdate) - 1);
		$qupdate .= " WHERE id = :id ";
			
		return $qupdate;
	}
	
	function set_params($conn, $table){
		/**** THIS FUNCTION HAS BEEN MODIFIED DUE TO COMPATIBILTY ISSUE ***/
		$cols = array(); //added 170804
		$qmeta = "DESCRIBE " . $table;
		$stmnt = $conn->query($qmeta);
		while ($rowmeta = $stmnt->fetch(PDO::FETCH_NUM)){
			if (isset($_POST[$rowmeta[0]])){
				//$$rowmeta[0] = $_POST[$rowmeta[0]];
				array_push($cols, $rowmeta[0]);//added 170804
			}
		}
		
		$params = null;
		$stmnt = $conn->query($qmeta);
		$cnt = 0; //added 170804
		while ($rowmeta = $stmnt->fetch(PDO::FETCH_NUM)){
			if (isset($_POST[$rowmeta[0]])){
				//$params[$rowmeta[0]] = $$rowmeta[0];
				$params[$rowmeta[0]] = $_POST[$cols[$cnt]]; //170804
				$cnt++;
			}
		}
		if (isset($_POST['login_id'])){
			$params['login_id'] = $_SESSION['login_id'];
		}
		if (isset($_POST['last_update'])){
			$params['last_update'] =date("Y-m-d H:i:s");
		}
		return $params;
	}
	//END OF CRUD FUNCTIONS

	function child_exists($conn, $child_id, $child_id_value, $foreign_table){
		$rowcount = 0;
		try{
			$query = "SELECT $child_id FROM $foreign_table WHERE $child_id = '$child_id_value'";
			$stmnt = $conn->prepare($query);
			$stmnt->execute($params);
			$rowcount = $stmnt->rowCount();
		}catch(PDOException $e){
			$result = array(
				'success' => false,
				'message' => "<article style='color:red'><b>" . $e . "</b></article>"
					);
		}
		return ($rowcount > 0);
	}
	
	function delete_related($conn, $child_id, $child_id_value, $foreign_table){
		try{
			$qupdate = "DELETE FROM $foreign_table WHERE $child_id = ?";
			$stmnt = $conn->prepare($query);
			$stmnt->execute(array($child_id_value));
		}catch(PDOException $e){
			$result = array(
				'success' => false,
				'message' => "<article style='color:red'><b>" . $e . "<br/>" . $qupdate . "</b>" .
					"<br/>Failed to delete records.</article>"
					);
		}
		return $result;
	}
	
	function new_id($conn){
		$query = "SELECT UUID() AS new_id";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$new_id = $row["new_id"];
		}
		return $new_id;
	}

	function is_logged(){
		return (isset($_SESSION['login_id']) && DOMAIN == $_SESSION['domain']) ;
	}

	function is_emp(){
		return ($_SESSION['code_type'] == "Employee" || $_SESSION['code_type'] == "System Administration") ;
	}

	function next_num($conn, $table, $field, $where = " 1=1 "){
		$next_val = 0;
		$query = "SELECT MAX(CAST($field AS UNSIGNED)) AS last_no FROM $table WHERE $where";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$next_val = $row['last_no'] + 1;
		}
		return $next_val;
	}

	function next_num_z_padded($conn, $table, $field, $size, $where = " 1=1 "){
		$next_val = 0;
		$query = "SELECT MAX(CAST($field AS UNSIGNED)) AS last_no FROM $table WHERE $where";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$next_val = $row['last_no'] + 1;
		}
		return str_pad($next_val, $size, '0', STR_PAD_LEFT);
	}
	
	function next_day($conn, $date, $days = 1){
		$query = "SELECT ADDDATE('$date', INTERVAL $days DAY) AS next_day";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$next_day = $row['next_day'];
		}else{
			$next_day = "";
		}
		return $next_day;
	}
	
	function today_mysql(){
		$today = new DateTime();
		$year =  date_format($today, "Y");
		$day = date_format($today, "d");
		$month = date_format($today, "m");
		$today =  $year . "-" . $month . "-" . $day;
		return $today;
	}
	
	function time_now(){
		$time_now = date("h:i");
		return $time_now;
	}

	function get_month_name($num, $full = false){
		if ($full){
			switch( $num ){
				case 1: return "January";
				case 2: return "February";
				case 3: return "March";
				case 4: return "April";
				case 5: return "May";
				case 6: return "June";
				case 7: return "July";
				case 8: return "August";
				case 9: return "September";
				case 10: return "October";
				case 11: return "November";
				case 12: return "December";
				default: return "";
			}
		}else{
			switch( $num ){
				case 1: return "Jan";
				case 2: return "Feb";
				case 3: return "Mar";
				case 4: return "Apr";
				case 5: return "May";
				case 6: return "Jun";
				case 7: return "Jul";
				case 8: return "Aug";
				case 9: return "Sep";
				case 10: return "Oct";
				case 11: return "Nov";
				case 12: return "Dec";
				default: return "";
			}
		}
	}

	function format_mysql_date($mysql_date, $format = 'US'){
		if ($mysql_date == "0000-00-00" || $mysql_date == "--" ||
			$mysql_date == "")
			return "";
		$formatted = '';
		if ($format == 'US')
			$formatted .= " " . get_month_name(substr($mysql_date, 5, 2), false) .
				" " . substr($mysql_date, 8, 2) .
				", " . substr($mysql_date, 0, 4);
		else if ($format == 'ENG')
			$formatted .= " " . substr($mysql_date, 8, 2) .
				"/" . get_month_name(substr($mysql_date, 5, 2), false) .
				"/" . substr($mysql_date, 0, 4);
		else
			$formatted .= " " . get_month_name(substr($mysql_date, 5, 2), false) .
				" " . substr($mysql_date, 0, 4) .
				", " . substr($mysql_date, 8, 2);
		
		return $formatted;
	}

	function format_to_mysql_date($date_value){
		if (strpos($date_value, "-") != 2)
			return $date_value;
		$mysql_format = substr($date_value, 6) . "-" .
			substr($date_value, 0, 2) . "-" .
			substr($date_value, 3, 2);
		return $mysql_format;
	}
	
	function random_date($conn, $from_date){
		$date = $from_date;
		
		$query = "SELECT ADDDATE('$from_date', ROUND(RAND() * 10)) AS random_date";
		$stmnt = $conn->query($query);
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$date = $row['random_date'];
		}
		return $date;
	}

	function get_date_diff($conn, $from_date, $to_date){
		$query = "SELECT DATEDIFF('$from_date', '$to_date') AS date_diff";
		$stmnt = $conn->query($query);
		$date_diff = '';
		if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
			$date_diff = $row['date_diff'];
		}
		return $date_diff;
	}

	/*************** TABLE DRAWING ****************/
	
	function table_header($header_labels, $min_width = '800'){
		$str = "";

		$str .= "<table style='min-width:800px'>";
		$str .= "<tr class='trheader'>";
		
		for ($i = 0; $i < sizeof($header_labels); $i++){
			$str .= "<td>" . $header_labels[$i] . "</td>";
		}
		
		$str .= "</tr>";
		
		return $str;
	}
	
	function query_to_csv($conn, $query, $header_labels, $path){
		
		$stmnt = $conn->query($query);
		if ( @$fp = fopen( $path, "w" ) ){

			$i = 0;
			foreach ( $header_labels as $key1 => $val1 ){
				fputs($fp, $val1 . "|");
				$i++;
			}
			fputs($fp, "\n");

	        while ( $row = mysql_fetch_array( $result, MYSQL_BOTH ) ){
				for ( $i = 0; $i < sizeof($row) ; $i++){
					$val1 = $row[$i];
					fputs($fp, $val1 . "|");
				}
				fputs($fp, "\n");
			}

			echo "<a href='" . $path . "' target='_blank'>Download CSV/TXT File</a>";
			fclose( $fp );
		}else
			echo "Problem creating the file.";
		
	}

	function csv_output($fp, $path){
		$temp_str = "<p class='error'>Failed to generate CSV/TXT file.</p>";
		if (file_exists($path))
			$temp_str = "<a href='" . $path . "' target='_blank'>Download in CSV/TXT</a>";

		return $temp_str;
	}

	/*************** PDF RELATED ******************/
	
	function pdf_output($page, $pdf_path){
		if ($page)
			$page->Output($pdf_path, 'F');			
		
		$temp_str = "<p class='error'>Failed to generate PDF file.</p>";
		if (file_exists($pdf_path))
			$temp_str = "<a href='" . $pdf_path . "' target='_blank'>Download in PDF</a>";

		return $temp_str;
	}



	/*************** END OF PDF RELATED *************/

	//third party functions

	function numberToWords ($number)
	{
	  $words = array ('zero',
		  'one',
		  'two',
		  'three',
		  'four',
		  'five',
		  'six',
		  'seven',
		  'eight',
		  'nine',
		  'ten',
		  'eleven',
		  'twelve',
		  'thirteen',
		  'fourteen',
		  'fifteen',
		  'sixteen',
		  'seventeen',
		  'eighteen',
		  'nineteen',
		  'twenty',
		  30=> 'thirty',
		  40 => 'fourty',
		  50 => 'fifty',
		  60 => 'sixty',
		  70 => 'seventy',
		  80 => 'eighty',
		  90 => 'ninety',
		  100 => 'hundred',
		  1000=> 'thousand');
	 
	  if (is_numeric ($number))
	  {
		$number = (int) round($number);
		if ($number < 0)
		{
		  $number = -$number;
		  $number_in_words = 'minus ';
		}
		if ($number > 1000)
		{
		  $number_in_words = $number_in_words . numberToWords(floor($number/1000)) . " " . $words[1000];
		  $hundreds = $number % 1000;
		  $tens = $hundreds % 100;
		  if ($hundreds > 100)
		  {
			$number_in_words = $number_in_words . ", " . numberToWords ($hundreds);
		  }
		  elseif ($tens)
		  {
			$number_in_words = $number_in_words . " and " . numberToWords ($tens);
		  }
		}
		elseif ($number > 100)
		{
		  $number_in_words = $number_in_words . numberToWords(floor ($number / 100)) . " " . $words[100];
		  $tens = $number % 100;
		  if ($tens)
		  {
			$number_in_words = $number_in_words . " and " . numberToWords ($tens);
		  }
		}
		elseif ($number > 20)
		{
		  $number_in_words = $number_in_words . " " . $words[10 * floor ($number/10)];
		  $units = $number % 10;
		  if ($units)
		  {
			$number_in_words = $number_in_words . numberToWords ($units);
		  }
		}
		else
		{
		  $number_in_words = $number_in_words . " " . $words[$number];
		}
		return $number_in_words;
	  }
	  return false;
	}
	
	function select_status($control_id){
		$str = "";
		
		$str .="<label class='control-label'>Civil Status</label>
            <div>
              <select id='$control_id' name='$control_id' class='form-control input-sm'>
                <option value='S'>Single</option>
                <option value='M'>Married</option>
                <option value='X'>Separated</option>
                <option value='W'>Widow</option>
                <option value='WR'>Widower</option>
              </select>
        </div>
        ";
		
		echo $str;
	}

	function select_sex($control_id){
		$str = "";
		
		$str .="
		<div class='controls'>
            <label class='control-label'>Gender</label>
            <div>
              <select id='$control_id' name='$control_id' class='form-control input-sm'>
                <option value='M'>Male</option>
                <option value='F'>Female</option>
              </select>
            </div>
        </div>
         ";
		
		echo $str;
	}

	function select_month($control_id){
		$str = "";
		
		$str .="
              <select id='$control_id' name='$control_id' class='form-control' >
                <option value='1'>January</option>
                <option value='2'>February</option>
                <option value='3'>March</option>
                <option value='4'>April</option>
                <option value='5'>May</option>
                <option value='6'>June</option>
                <option value='7'>July</option>
                <option value='8'>August</option>
                <option value='9'>September</option>
                <option value='10'>October</option>
                <option value='11'>November</option>
                <option value='12'>December</option>
              </select>";
		
		return $str;
	}

	function select_month_blank($control_id){
		$str = "";
		
		$str .="
              <select id='$control_id' name='$control_id' class='form-control' >
                <option value=''></option>
                <option value='1'>January</option>
                <option value='2'>February</option>
                <option value='3'>March</option>
                <option value='4'>April</option>
                <option value='5'>May</option>
                <option value='6'>June</option>
                <option value='7'>July</option>
                <option value='8'>August</option>
                <option value='9'>September</option>
                <option value='10'>October</option>
                <option value='11'>November</option>
                <option value='12'>December</option>
              </select>";
		
		return $str;
	}

	//checks the number of users online
	function PIPHP_UsersOnline($datafile, $seconds)
	{
		$ip = getenv("REMOTE_ADDR") .
			getenv("HTTP_USER_AGENT");
		$out = "";
		$online = 1;
		if (file_exists($datafile))
		{
			$users = explode("\n",
			rtrim(file_get_contents($datafile)));
			foreach($users as $user)
			{
				list($usertime, $userip) = explode('|', $user);
				if ((time() - $usertime) < $seconds &&
					$userip != $ip)
				{
					$out .= $usertime . '|' . $userip . "\n";
					++$online;
				}
			}
		}
		$out .= time() . '|' . $ip . "\n";
		file_put_contents($datafile, $out);
		return $online;
	}

	function fix_quotes($value){
		$value = stripslashes($value);
		$value = str_replace("<script>", "", $value);
		$value = str_replace("</script>", "", $value);
		$value = str_replace(");", "", $value);
		$value = str_replace(") ;", "", $value);
		//$value = htmlspecialchars($value);
		$value = str_replace("'", "''", $value);
		return $value;
    }
    
    function select_exempt($control_id){
		$str = "";
		
		$str .="
            <label class='control-label'>WTax Exemption Code</label>
              <select id='$control_id' name='$control_id' class='form-control'>
				<option></option>
                <option value='Z'>Z</option>
                <option value='S/M'>S/ME</option>
                <option value='ME1/S1'>ME1/S1</option>
                <option value='ME2/S2'>ME2/S2</option>
                <option value='ME3/S3'>ME3/S3</option>
                <option value='ME4/S4'>ME4/S4</option>
              </select>
         ";
		
		echo $str;
	}

function get_pages($conn, $query, $offset){
	$new_query = str_replace("LIMIT 10 OFFSET $offset", "", $query);
	$res = $conn->query($new_query);
	$count = ceil(($res->rowCount() / 10));
	return $count;
}
function format_date($date){
	if(strlen($date) == 10){
		return date("d M Y", strtotime($date));	
	}else{
		return date("d M Y H:i", strtotime($date));
	}
	
}

function is_decimal( $val )
{
    return is_numeric( $val ) && floor( $val ) != $val;
}

function isImage($filePath) {
    $imageInfo = getimagesize($filePath);
    return $imageInfo !== false;
}

function createTN($sourceImagePath, $thumbnailImagePath){
	$thumbnailWidth = 150;
	$thumbnailHeight = 150;

	// Get the source image dimensions
	list($sourceWidth, $sourceHeight) = getimagesize($sourceImagePath);

	// Calculate the aspect ratio
	$aspectRatio = $sourceWidth / $sourceHeight;

	if ($thumbnailWidth / $thumbnailHeight > $aspectRatio) {
		$thumbnailWidth = $thumbnailHeight * $aspectRatio;
	} else {
		$thumbnailHeight = $thumbnailWidth / $aspectRatio;
	}

	// Create a new true color image for the thumbnail
	$thumbnail = imagecreatetruecolor($thumbnailWidth, $thumbnailHeight);

	// Create the source image based on its file type
	$sourceImage = imagecreatefromjpeg($sourceImagePath);

	// Resize the source image and copy it to the thumbnail
	imagecopyresampled(
		$thumbnail,
		$sourceImage,
		0, 0, 0, 0,
		$thumbnailWidth, $thumbnailHeight,
		$sourceWidth, $sourceHeight
	);

	// Save the thumbnail to the specified path
	imagejpeg($thumbnail, $thumbnailImagePath, 90); // 90 is the quality of the output image

	// Free up memory
	imagedestroy($sourceImage);
	imagedestroy($thumbnail);
}
?>