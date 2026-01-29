<?php
	//this file is application specific
	$local = true;
	if ($local){
		define('CONN_STRING', 'mysql:host=localhost;dbname=vmit');
		define('USER', 'root');
		define('PASSWORD', 'root');
	}else{
		define('CONN_STRING', 'mysql:host=localhost;dbname=veterxhp_vhp');
		define('USER', 'veterxhp_vhp');
		define('PASSWORD', 'v3rt3xph1l!');
	}

	define('APP_NAME', 'VERTEX ADMIN PORTAL');
	define('APP_DESC', 'Vertex Admin Portal ');
	define( 'DOMAIN', 'VHPH');

	define('COMPANY', 'VERTEX');
	define( 'APP_LOGO', './images/smalllogo.jpg' );

	/** navigation **/
	define('ROWS', 10);
	define('OFFSET', 0);

	/** start of PDF related **/
	define('PAPER_SIZE', 'A4');
	define('PAPER_ORIENTATION', 'P');
	define('PRINT_WIDTH_PORTRAIT', 210); //210 x 297 for A4, 216 x 280 for Letter
	define('PRINT_WIDTH_LANDSCAPE', 297);
	define('FONT_NAME', 'Arial');
	define('FONT_SIZE', 8);
	define('FONT_SIZE_TITLE', 10);
	define('FONT_HEIGHT', 5);
	define('CELL_WIDTH_SMALL', 10);
	define('CELL_WIDTH_WIDE', 15);
	
	define('X_LEFT', 10);
	define('Y_TOP', 10);
	define('Y_BOTTOM', 5);

	define('FPDF_FONTPATH','php/font/');
	/** end of PDF related **/
	
	define('BROWSE_LIMIT', 1000);
	
	function log_in($conn, $login_name, $login_pass){	
		$login_name = str_replace(";", "", $login_name);
	    $login_pass = str_replace(";", "", $login_pass);

		$query = "SELECT *
			FROM login 
			WHERE login_name = :login_name
			AND login_pass = :login_pass 
			AND active = 'Y'";
			
		$stmnt = $conn->prepare($query);

        $stmnt->bindValue(':login_name', $login_name);
    	$stmnt->bindValue(':login_pass', $login_pass);
	
	
		try{
			 $stmnt->execute();
			if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){

				$_SESSION['login_id'] = $row['id'];
				$_SESSION['emp_id'] = "";
				$_SESSION['subsidiary_id'] = "";
				$_SESSION['login_name'] = $row['login_name'];
				$_SESSION['code_type'] = $row['code_type'];
				$_SESSION['domain'] = DOMAIN;
			//	echo $_SESSION['login_id'];
			}else{
				//check if employee
				$query = "SELECT * 
					FROM emp 
					WHERE login_name = '$login_name'
					AND login_pass = '$login_pass'
					AND active = 'Y' ";
				$stmnt = $conn->query($query);
				if ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
					$domain = "";
					$query_ = "SELECT * FROM subsidiary WHERE id = '".$row['subsidiary_id']."'";
					$res_ = $conn->query($query_);
					if($row_ = $res_->fetch(PDO::FETCH_ASSOC)){
						$domain = $row_['code_subsidiary'];
						$_SESSION['err_log'] = "You have no right to access this portal.";
					}
					if($domain == DOMAIN){
						$_SESSION['login_id'] = $row['id'];
						$_SESSION['emp_id'] = $row['id'];
						$_SESSION['subsidiary_id'] = $row['subsidiary_id'];
						$_SESSION['login_name'] = $row['login_name'];
						$_SESSION['code_type'] = "Employee";
						$_SESSION['post_type'] = get_field_value($conn, $row['post_id'], "code_post", "post");
						$_SESSION['mgt_level'] = get_field_value($conn, $row['post_id'], "mgt_level", "post");
						if($_SESSION['mgt_level'] == "Y"){
							$_SESSION['code_type'] = "System Administration";
						}
						$_SESSION['dept'] = get_field_value($conn, $row['dept_id'], "code_dept", "dept");

						$_SESSION['domain'] = DOMAIN;
					}

				//	echo "Employee";
				}else{
				//	echo "No Employee";
				}
			}
		}catch(PDOException $e){
			echo $e;
		}
	}
	
	function log_out(){
		$_SESSION['login_id'] = null;
		$_SESSION['emp_id'] = null;
		$_SESSION['login_name'] = null;
		$_SESSION['subsidiary_id'] = null;
		$_SESSION['code_type'] = null;
		$_SESSION['domain'] = null;
	}
?>