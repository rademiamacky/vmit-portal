
$(document).ready(function(){		
	on_new();		
	$("#bdate").datepicker();
	$("#hired_date").datepicker();
	$("#date_reg").datepicker();
	//setup_button_events("emp", emp, empUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);

	$('#submit').click(function(){
		$("#photo_preview").show();
		$('#photo_preview').attr('src', "images/loading.gif");
		var file_data = $('#files').prop('files')[0];   
      	var form_data = new FormData();                  
      	form_data.append('file', file_data);
      	form_data.append('emp_id', $("#id").val());
      	$.ajax({
          url: 'emp_upload.php', // point to server-side PHP script 
          dataType: 'text',  // what to expect back from the PHP script, if anything
          cache: false,
          contentType: false,
          processData: false,
          data: form_data,                         
          type: 'post',
          success: function(php_script_response){
          	  $("#image_file").val(php_script_response);
              $('#photo_preview').attr('src', "assets/images/" + php_script_response);

          }
       }); 
	});
	$('#submit2').click(function(){
		$("#signature_preview").show();
		$('#signature_preview').attr('src', "images/loading.gif");
		var file_data = $('#files2').prop('files')[0];   
      	var form_data = new FormData();                  
      	form_data.append('file2', file_data);
      	form_data.append('emp2_id', $("#id").val());
      	$.ajax({
          url: 'emp_upload.php', // point to server-side PHP script 
          dataType: 'text',  // what to expect back from the PHP script, if anything
          cache: false,
          contentType: false,
          processData: false,
          data: form_data,                         
          type: 'post',
          success: function(php_script_response){
          	  $("#dig_signature").val(php_script_response);
              $('#signature_preview').attr('src', "assets/images/" + php_script_response);

          }
       }); 
	});

	if($("#is_late_exempt").click(function(){
		if($("#is_late_exempt").is(':checked')){
			$("#late_exempt").val("Y");
		}else{
			$("#late_exempt").val("N");
		}
	}));

	if($("#is_ut_exempt").click(function(){
		if($("#is_ut_exempt").is(':checked')){
			$("#ut_exempt").val("Y");
		}else{
			$("#ut_exempt").val("N");
		}
	}));

	if($("#is_dtr_exempt").click(function(){
		if($("#is_dtr_exempt").is(':checked')){
			$("#dtr_exempt").val("Y");
		}else{
			$("#dtr_exempt").val("N");
		}
	}));

	if($("#is_w_wtax").click(function(){
		if($("#is_w_wtax").is(':checked')){
			$("#w_wtax").val("Y");
			$("#w_wtax_5").val("N");
			$("#is_w_wtax_5").prop("checked", false);
		}else{
			$("#w_wtax").val("N");
		}
	}));

	if($("#is_w_wtax_5").click(function(){
		if($("#is_w_wtax_5").is(':checked')){
			$("#w_wtax_5").val("Y");
			$("#w_wtax").val("N");
			$("#is_w_wtax").prop("checked", false);
		}else{
			$("#w_wtax_5").val("N");
		}
	}));

	if($("#is_w_hol").click(function(){
		if($("#is_w_hol").is(':checked')){
			$("#w_hol").val("Y");
		}else{
			$("#w_hol").val("N");
		}
	}));
	
});


function on_new(){
	$('#photo_preview').attr('src', "../assets/img/profile.png");
	$('#signature_preview').attr('src', "../assets/img/dig_signature.png");
	on_clear();
	$.ajax({
		type: 'POST',
		url: 'php/new_id.php',
		data: null,
		success: function(data){
			$("#id").val(data);
			$("#btn_add").show();
			$("#btn_new").show();
			$("#btn_update").hide();
			$("#btn_delete").hide();

		}
	});
}

function on_new_search(){
	$('#photo_preview').attr('src', "../assets/img/profile.png");
	$('#signature_preview').attr('src', "../assets/img/dig_signature.png");
	on_clear();
	$.ajax({
		type: 'POST',
		url: 'php/new_id.php',
		data: null,
		success: function(data){
			$("#id").val(data);
			$("#btn_add").show();
			$("#btn_new").show();
			$("#btn_update").hide();
			$("#btn_delete").hide();
			$('.nav-tabs a[href="#tab_2"]').tab('show');//added 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	
	if($("#fname").val() == ""){
		alert("First Name is required.");
		return false;
	}
	if($("#lname").val() == ""){
		alert("Last Name is required.");
		return false;
	}
	if($("#address").val() == ""){
		alert("Complete Address is required.");
		return false;
	}
	if($("#bdate").val() == ""){
		alert("Birth Date is required.");
		return false;
	}
	if($("#post_id").val() == ""){
		alert("Job Position is required.");
		return false;
	}
	if($("#dept_id").val() == ""){
		alert("Department is required.");
		return false;
	}
	if($("#day_rate").val() == ""){
		alert("Daily Rate is required.");
		return false;
	}
	if($("#month_rate").val() == ""){
		alert("Monthly Rate is required.");
		return false;
	}

	if($("#pay_group_id").val() == ""){
		alert("Pay Group is required.");
		return false;
	}
	if($("#shift_id").val() == ""){
		alert("Shift is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_add.php',
		data: params,
		success: function(data){
			//alert(data);
			data = JSON.parse(data);
			if(data.success){
				$("#message").html("<div class='alert alert-success'>"+data.message+"</div>");
				$("#btn_add").hide();
				$("#btn_search").click();
			}else{
				$("#message").html("<div class='alert alert-danger'>"+data.message+"</div>");
			}
		}
	});
}

function on_update(){
	
	if($("#fname").val() == ""){
		alert("First Name is required.");
		return false;
	}
	if($("#lname").val() == ""){
		alert("Last Name is required.");
		return false;
	}
	if($("#address").val() == ""){
		alert("Complete Address is required.");
		return false;
	}
	if($("#bdate").val() == ""){
		alert("Birth Date is required.");
		return false;
	}
	if($("#post_id").val() == ""){
		alert("Job Position is required.");
		return false;
	}
	if($("#dept_id").val() == ""){
		alert("Department is required.");
		return false;
	}
	if($("#day_rate").val() == ""){
		alert("Daily Rate is required.");
		return false;
	}
	if($("#month_rate").val() == ""){
		alert("Monthly Rate is required.");
		return false;
	}

	if($("#pay_group_id").val() == ""){
		alert("Pay Group is required.");
		return false;
	}
	if($("#shift_id").val() == ""){
		alert("Shift is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_update.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			if(data.success){
				$("#message").html("<div class='alert alert-success'>"+data.message+"</div>");
				$("#btn_add").hide();
				$("#btn_search").click();
			}else{
				$("#message").html("<div class='alert alert-danger'>"+data.message+"</div>");
			}
		}
	});
}

function on_clear(){
	$('#id').val('');
	$('#emp_id').val('');
	$('#image_file').val('');
	$('#dig_signature').val('');
	$('#allowance').val('0');
	$('#form_table' + ' input:text').val('');
	$('#form_table' + ' select').val('');
	$('#form_table' + ' textarea').val('');
	$('#form_table' + ' input').prop('checked',false);
	$('#form_table' + ' #message').html('');
	$('#form_table' + ' #last_update').html('');
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_search.php',
		data: params,
		success: function(data){
			$("#div_result").html(data);
			$("#btn_next").click(browse_next);
			$("#btn_prev").click(browse_prev);
		}
	});
}

function browse_next(){
	var rows = Number($("#rows").val());
	var offset = Number($("#offset").val()) + Number(rows);
	$("#offset").val(offset);
	$("#btn_search").click();
}
function browse_prev(){
	var rows = Number($("#rows").val());
	var offset = Number($("#offset").val()) - Number(rows);
	if (offset < 0) offset = 0;
	$("#offset").val(offset);
	$("#btn_search").click();
}

function details(id){
	$("#message").html("");
	var params = "id=" + id +
		"&table=emp";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//added 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#emp_no").val(data.emp_no);
			$("#lname").val(data.lname);
			$("#fname").val(data.fname);
			$("#mname").val(data.mname);
			$("#mobile_no").val(data.mobile_no);
			$("#email").val(data.email);
			$("#address").val(data.address);
			$("#gender").val(data.gender);
			$("#cstatus").val(data.cstatus);
			$("#bdate").val(data.bdate);
			$("#hired_date").val(data.hired_date);
			$("#post_id").val(data.post_id);
			$("#dept_id").val(data.dept_id);
			$("#subsidiary_id").val(data.subsidiary_id);
			$("#sss_no").val(data.sss_no);
			$("#phic_no").val(data.phic_no);
			$("#hdmf_no").val(data.hdmf_no);
			$("#bank_acct_no").val(data.bank_acct_no);
			$("#bank").val(data.bank);
			$("#tin").val(data.tin);
			$("#day_rate").val(data.day_rate);
			$("#month_rate").val(data.month_rate);
			$("#pay_group_id").val(data.pay_group_id);
			$("#shift_id").val(data.shift_id);
			$("#image_file").val(data.image_file);
			$("#dig_signature").val(data.dig_signature);
			$("#emergency_contact_name").val(data.emergency_contact_name);
			$("#emergency_contact_no").val(data.emergency_contact_no);
			$("#emergency_contact_relation").val(data.emergency_contact_relation);
			$("#login_name").val(data.login_name);
			$("#login_pass").val(data.login_pass);
			$("#active").val(data.active);
			$("#remarks").val(data.remarks);
			$("#allowance").val(data.allowance);
			$("#comp_email").val(data.comp_email);
			$("#blood_type").val(data.blood_type);
			$("#date_reg").val(data.date_reg);
			if(data.image_file != ""){
				$('#photo_preview').attr('src', "assets/images/"+data.image_file);	
			}else{
				$('#photo_preview').attr('src', "../assets/img/profile.png");
			}
			if(data.dig_signature != ""){
				$('#signature_preview').attr('src', "assets/images/"+data.dig_signature);	
			}else{
				$('#signature_preview').attr('src', "../assets/img/dig_signature.png");
			}
			$("#late_exempt").val(data.late_exempt);
			if(data.late_exempt == "Y"){
				$("#is_late_exempt").prop("checked", true);
			}else{
				$("#is_late_exempt").prop("checked", false);
			}
			$("#ut_exempt").val(data.ut_exempt);
			if(data.ut_exempt == "Y"){
				$("#is_ut_exempt").prop("checked", true);
			}else{
				$("#is_ut_exempt").prop("checked", false);
			}
			$("#dtr_exempt").val(data.ut_exempt);
			if(data.ut_exempt == "Y"){
				$("#is_dtr_exempt").prop("checked", true);
			}else{
				$("#is_dtr_exempt").prop("checked", false);
			}
			$("#w_wtax").val(data.w_wtax);
			if(data.w_wtax == "Y"){
				$("#is_w_wtax").prop("checked", true);
			}else{
				$("#is_w_wtax").prop("checked", false);
			}
			$("#w_wtax_5").val(data.w_wtax_5);
			if(data.w_wtax_5 == "Y"){
				$("#is_w_wtax_5").prop("checked", true);
			}else{
				$("#is_w_wtax_5").prop("checked", false);
			}
			$("#w_hol").val(data.w_hol);
			if(data.w_hol == "Y"){
				$("#is_w_hol").prop("checked", true);
			}else{
				$("#is_w_hol").prop("checked", false);
			}
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=emp";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			
			$("#btn_search").click();
			on_new();
			$("#message").html("<div class='alert alert-success'>Record deleted successfully.</div>");
		}
	});
}