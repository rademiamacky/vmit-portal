<?php
    require("./php/conn.php");
    require("./php/functions.php");
    session_start();
    date_default_timezone_set('Asia/Manila');
    
    $conn = connect(CONN_STRING, USER, PASSWORD);
    $conn->query("SET NAMES 'utf8'");
    $conn->query("SET CHARACTER SET utf8");
    
    $emp_id = $_POST['emp_id'];
    $leave_type_filter = isset($_POST['leave_type_id']) ? $_POST['leave_type_id'] : "";
    
    // Get employee info
    $query_emp = "SELECT * FROM emp WHERE id = '$emp_id'";
    $res_emp = $conn->query($query_emp);
    if($res_emp->rowCount() == 0){
        $result = array(
            'success' => false,
            'message' => "Employee not found."
        );
        echo json_encode($result);
        exit;
    }
    
    $row_emp = $res_emp->fetch(PDO::FETCH_ASSOC);
    $emp_name = $row_emp['lname'] . ", " . $row_emp['fname'] . " " . $row_emp['mname'];
    $date_reg = $row_emp['date_reg'];
    
    $date_reg_display = ($date_reg != "" && $date_reg != null && $date_reg != "1970-01-01") 
        ? date("F d, Y", strtotime($date_reg)) 
        : "Not Set";
    
    // Build leave type query
    $leave_query = "SELECT * FROM leave_type";
    if($leave_type_filter != ""){
        $leave_query .= " WHERE id = '$leave_type_filter'";
    }
    $leave_query .= " ORDER BY name_leave_type";
    
    $res_leave = $conn->query($leave_query);
    
    $table_rows = "";
    
    while($row = $res_leave->fetch(PDO::FETCH_ASSOC)){
        $cnt_credit = 0;
        $cnt_accum = 0;
        $cycle_period = "";
        $date_from = date("Y-01-01");
        $date_to = date("Y-12-31");
        
        if($row['id'] == "e0984448-1ebf-11ee-9d65-3cecef31c47c"){ // VL - Vacation Leave
            if($date_reg != "" && $date_reg != null && $date_reg != "1970-01-01"){
                $reg_date = new DateTime($date_reg);
                $today = new DateTime();
                
                // Get the day and month of regularization
                $reg_day = (int)$reg_date->format('d');
                $reg_month = (int)$reg_date->format('n');
                $current_year = (int)$today->format('Y');
                $current_month = (int)$today->format('n');
                $current_day = (int)$today->format('d');
                
                // Determine the start of the current leave cycle (last anniversary)
                if ($current_month > $reg_month || ($current_month == $reg_month && $current_day >= $reg_day)) {
                    $cycle_start_year = $current_year;
                } else {
                    $cycle_start_year = $current_year - 1;
                }
                
                // Create cycle start date
                $cycle_start = new DateTime($cycle_start_year . '-' . str_pad($reg_month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($reg_day, 2, '0', STR_PAD_LEFT));
                
                // Calculate months from cycle_start to today
                $diff = $cycle_start->diff($today);
                $total_months = $diff->y * 12 + $diff->m;
                
                // Check if we've passed the credit date this month
                if ($current_day >= $reg_day) {
                    $cnt_credit = $total_months + 1;
                } else {
                    $cnt_credit = $total_months;
                }
                
                $date_from = $cycle_start->format('Y-m-d');
                $cycle_end = clone $cycle_start;
                $cycle_end->modify('+1 year -1 day');
                $date_to = $cycle_end->format('Y-m-d');
                
                $cycle_period = date("M d, Y", strtotime($date_from)) . " - " . date("M d, Y", strtotime($date_to));
                
                // GET THE ACCUM
                $query_accum = "SELECT COALESCE(SUM(total_days), 0) AS total_accum 
                                FROM emp_leave_type 
                                WHERE emp_id = '$emp_id' 
                                AND leave_type_id = '".$row['id']."' 
                                AND date_leave_from >= '$date_from' 
                                AND date_leave_to <= '$date_to' 
                                AND approved = 'Y' 
                                AND approved2 = 'Y' 
                                AND reject != 'Y'";
                $res_accum = $conn->query($query_accum);
                if($row_accum = $res_accum->fetch(PDO::FETCH_ASSOC)){
                    $cnt_accum = $row_accum['total_accum'];
                }
                
            } else {
                $cnt_credit = "NO REG DATE";
                $cycle_period = "N/A";
            }
            
        } else if($row['id'] == "ede8ca84-1ebf-11ee-9d65-3cecef31c47c"){ // SL - Sick Leave
            if($date_reg != "" && $date_reg != null && $date_reg != "1970-01-01"){
                $reg_date = new DateTime($date_reg);
                $today = new DateTime();
                
                // Get the day and month of regularization for SL cycle
                $reg_day = (int)$reg_date->format('d');
                $reg_month = (int)$reg_date->format('n');
                $current_year = (int)$today->format('Y');
                $current_month = (int)$today->format('n');
                $current_day = (int)$today->format('d');
                
                // Calculate first anniversary date
                $first_anniversary = clone $reg_date;
                $first_anniversary->modify('+1 year');
                
                // Check if we're still in the first year (before first anniversary)
                if($today < $first_anniversary){
                    // First year - 1 credit on first day of reg + 1 credit per completed month
                    $diff = $reg_date->diff($today);
                    $cnt_credit = $diff->m + ($diff->y * 12) + 1; // +1 for first day credit on date_reg
                    
                    // Cycle is from reg_date to first_anniversary - 1 day
                    $date_from = $reg_date->format('Y-m-d');
                    $cycle_end = clone $first_anniversary;
                    $cycle_end->modify('-1 day');
                    $date_to = $cycle_end->format('Y-m-d');
                } else {
                    // After first anniversary - automatic 12 credits
                    $cnt_credit = 12;
                    
                    // Determine the current cycle (anniversary to anniversary)
                    if ($current_month > $reg_month || ($current_month == $reg_month && $current_day >= $reg_day)) {
                        $cycle_start_year = $current_year;
                    } else {
                        $cycle_start_year = $current_year - 1;
                    }
                    
                    // Create cycle start date
                    $cycle_start = new DateTime($cycle_start_year . '-' . str_pad($reg_month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($reg_day, 2, '0', STR_PAD_LEFT));
                    $date_from = $cycle_start->format('Y-m-d');
                    
                    $cycle_end = clone $cycle_start;
                    $cycle_end->modify('+1 year -1 day');
                    $date_to = $cycle_end->format('Y-m-d');
                }
                
                $cycle_period = date("M d, Y", strtotime($date_from)) . " - " . date("M d, Y", strtotime($date_to));
                
                // GET THE ACCUM
                $query_accum = "SELECT COALESCE(SUM(total_days), 0) AS total_accum 
                                FROM emp_leave_type 
                                WHERE emp_id = '$emp_id' 
                                AND leave_type_id = '".$row['id']."' 
                                AND date_leave_from >= '$date_from' 
                                AND date_leave_to <= '$date_to' 
                                AND approved = 'Y' 
                                AND approved2 = 'Y' 
                                AND reject != 'Y'";
                $res_accum = $conn->query($query_accum);
                if($row_accum = $res_accum->fetch(PDO::FETCH_ASSOC)){
                    $cnt_accum = $row_accum['total_accum'];
                }
                
            } else {
                $cnt_credit = "NO REG DATE";
                $cycle_period = "N/A";
            }
            
        } else { // Other leave types - get from emp_leave_type_cred
            $query_cred = "SELECT leave_credits FROM emp_leave_type_cred 
                           WHERE emp_id = '$emp_id' 
                           AND leave_type_id = '".$row['id']."' 
                           AND leave_year = '".date("Y")."'";
            $res_cred = $conn->query($query_cred);
            if($res_cred->rowCount() > 0){
                $row_cred = $res_cred->fetch(PDO::FETCH_ASSOC);
                $cnt_credit = $row_cred['leave_credits'];
            } else {
                $cnt_credit = 0;
            }
            
            $cycle_period = "Jan 01, " . date("Y") . " - Dec 31, " . date("Y");
            
            // GET ACCUM for other leave types
            $query_accum = "SELECT COALESCE(SUM(total_days), 0) AS total_accum 
                            FROM emp_leave_type 
                            WHERE emp_id = '$emp_id' 
                            AND leave_type_id = '".$row['id']."' 
                            AND date_leave_from >= '$date_from' 
                            AND date_leave_to <= '$date_to' 
                            AND approved = 'Y' 
                            AND approved2 = 'Y' 
                            AND reject != 'Y'";
            $res_accum = $conn->query($query_accum);
            if($row_accum = $res_accum->fetch(PDO::FETCH_ASSOC)){
                $cnt_accum = $row_accum['total_accum'];
            }
        }
        
        // Calculate remaining
        $cnt_rem = is_numeric($cnt_credit) ? $cnt_credit - $cnt_accum : 0;
        
        // Highlight VL and SL rows
        $row_class = "";
        if($row['id'] == "e0984448-1ebf-11ee-9d65-3cecef31c47c" || $row['id'] == "ede8ca84-1ebf-11ee-9d65-3cecef31c47c"){
            $row_class = "style='background-color: #d4edda;'"; // Light green for pro-rated leaves
        }
        
        $table_rows .= "<tr $row_class>";
        $table_rows .= "<td>".$row['name_leave_type']."</td>";
        $table_rows .= "<td>".$cycle_period."</td>";
        $table_rows .= "<td class='text-center'>$cnt_credit</td>";
        $table_rows .= "<td class='text-center'>$cnt_accum</td>";
        $table_rows .= "<td class='text-center'>$cnt_rem</td>";
        $table_rows .= "</tr>";
    }
    
    $result = array(
        'success' => true,
        'emp_name' => $emp_name,
        'date_reg' => $date_reg_display,
        'table_rows' => $table_rows
    );
    
    echo json_encode($result);
?>
