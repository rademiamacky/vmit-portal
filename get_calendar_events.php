<?php
	require("./php/conn.php");
    require("./php/functions.php");
    require("./php/Classes/PHPExcel.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
	$conn->query("SET NAMES 'utf8'");
	$conn->query("SET CHARACTER SET utf8");

	
	$from_date = $_GET['start'];
	$to_date = $_GET['end'];

	$titles = null;
	$types = null;
	$starts = null;
	$ends = null;
	$backgroundColor = null;
	$textColor = null;

	if($_SESSION['code_type'] == "Employee" && $_SESSION['post_type'] == "HR"){
		//IN
		$query = "SELECT COUNT(id) AS cnt, dtr_date
			FROM emp_dtr
			WHERE (dtr_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY dtr_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " on " . ($row['cnt'] > 1 ? "duties" : "duty");
				$starts[] = $row['dtr_date'];
				$ends[] = $row['dtr_date'];
				$backgroundColor[] = '#0a5bad';
				$textColor[] = '#ffffff';
			}
		}
		//LEAVES
		$query = "SELECT COUNT(id) AS cnt, trans_date
			FROM emp_leave_type
			WHERE (trans_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY trans_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " filed  " . ($row['cnt'] > 1 ? "leaves" : "leave");
				$starts[] = $row['trans_date'];
				$ends[] = $row['trans_date'];
				$backgroundColor[] = '#e3db66';
				$textColor[] = '#ffffff';
			}
		}
		//OT
		$query = "SELECT COUNT(id) AS cnt, ot_date
			FROM emp_ot
			WHERE (ot_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY ot_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " filed  " . ($row['cnt'] > 1 ? "overtimes" : "overtime");
				$starts[] = $row['ot_date'];
				$ends[] = $row['ot_date'];
				$backgroundColor[] = '#489c6c';
				$textColor[] = '#ffffff';
			}
		}
		//OT
		$query = "SELECT COUNT(id) AS cnt, trans_date
			FROM emp_loan
			WHERE (trans_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY trans_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " filed  " . ($row['cnt'] > 1 ? "loans" : "loan");
				$starts[] = $row['trans_date'];
				$ends[] = $row['trans_date'];
				$backgroundColor[] = '#71428c';
				$textColor[] = '#ffffff';
			}
		}
		//O.B.
		$query = "SELECT COUNT(id) AS cnt, trans_date
			FROM emp_ob
			WHERE (trans_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY trans_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " filed  " . ($row['cnt'] > 1 ? "Official Businesses" : "Official Business");
				$starts[] = $row['trans_date'];
				$ends[] = $row['trans_date'];
				$backgroundColor[] = '#3b738a';
				$textColor[] = '#ffffff';
			}
		}
		//PAYROLL
		$query = "SELECT COUNT(id) AS cnt, payroll_date
			FROM pay_period
			WHERE (payroll_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY payroll_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = "Payday";
				$starts[] = $row['payroll_date'];
				$ends[] = $row['payroll_date'];
				$backgroundColor[] = '#d15a52';
				$textColor[] = '#ffffff';
			}
		}
	}else{
		//RFQ
			$query = "SELECT COUNT(id) AS cnt, trans_date
			FROM qtp_m
			WHERE (trans_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY trans_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " QTPs";
				$starts[] = $row['trans_date'];
				$ends[] = $row['trans_date'];
				$backgroundColor[] = '#0a5bad';
				$textColor[] = '#ffffff';
			}
		}

		//QTP
		$query = "SELECT COUNT(id) AS cnt, trans_date
			FROM rfq_m
			WHERE (trans_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY trans_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " RFQs";
				$starts[] = $row['trans_date'];
				$ends[] = $row['trans_date'];
				$backgroundColor[] = '#098262';
				$textColor[] = '#ffffff';
			}
		}

		//PO
		$query = "SELECT COUNT(id) AS cnt, trans_date
			FROM po_m
			WHERE (trans_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY trans_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " POs";
				$starts[] = $row['trans_date'];
				$ends[] = $row['trans_date'];
				$backgroundColor[] = '#aba502';
				$textColor[] = '#ffffff';
			}
		}

		//DEL
		$query = "SELECT COUNT(id) AS cnt, del_date
			FROM del_m
			WHERE (del_date BETWEEN '$from_date' AND '$to_date')
			GROUP BY del_date";
		$stmnt = $conn->query($query);

		if ($stmnt){
			while ($row = $stmnt->fetch(PDO::FETCH_ASSOC)){
				$titles[] = $row['cnt'] . " POs";
				$starts[] = $row['del_date'];
				$ends[] = $row['del_date'];
				$backgroundColor[] = '#bf260d';
				$textColor[] = '#ffffff';
			}
		}
	}
	
	
	

	$events = null;
	
	for ($i = 0; $i < sizeof($titles); $i++){
		$events[] = 
			array(
				'title' => $titles[$i],
				'start' => $starts[$i],
				'end' => $ends[$i],
				'backgroundColor' => $backgroundColor[$i],
				'textColor' => $textColor[$i]
			);
	}
	
	echo json_encode($events);
?>