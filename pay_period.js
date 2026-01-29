
$(document).ready(function(){		
	on_new();		

	//setup_button_events("pay_period", pay_period, pay_periodUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);

	if($("#is_w_tax").click(function(){
		if($("#is_w_tax").is(':checked')){
			$("#w_tax").val("Y");
		}else{
			$("#w_tax").val("N");
		}
	}));

	if($("#is_w_sss").click(function(){
		if($("#is_w_sss").is(':checked')){
			$("#w_sss").val("Y");
		}else{
			$("#w_sss").val("N");
		}
	}));

	if($("#is_w_phic").click(function(){
		if($("#is_w_phic").is(':checked')){
			$("#w_phic").val("Y");
		}else{
			$("#w_phic").val("N");
		}
	}));

	if($("#is_w_hdmf").click(function(){
		if($("#is_w_hdmf").is(':checked')){
			$("#w_hdmf").val("Y");
		}else{
			$("#w_hdmf").val("N");
		}
	}));

	if($("#is_w_13th_mo").click(function(){
		if($("#is_w_13th_mo").is(':checked')){
			$("#w_13th_mo").val("Y");
		}else{
			$("#w_13th_mo").val("N");
		}
	}));
});

function on_new(){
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adpay_period 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#payroll_date").val() == ""){
		alert("Payroll Date is required.");
		return false;
	}
	if($("#freq").val() == ""){
		alert("Frequency is required.");
		return false;
	}
	if($("#payroll_from").val() == ""){
		alert("From Date is required.");
		return false;
	}
	if($("#payroll_to").val() == ""){
		alert("To Date is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'pay_period_add.php',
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

function on_update(){
	if($("#payroll_date").val() == ""){
		alert("Payroll Date is required.");
		return false;
	}
	if($("#freq").val() == ""){
		alert("Frequency is required.");
		return false;
	}
	if($("#payroll_from").val() == ""){
		alert("From Date is required.");
		return false;
	}
	if($("#payroll_to").val() == ""){
		alert("To Date is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'pay_period_update.php',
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
	$('#payroll_from').val('');
	$('#payroll_to').val('');
	$('#payroll_date').val('');
	$('#form_table' + ' select').val('');
	$('#form_table' + ' textarea').val('');
	$('#form_table' + ' input').prop('checked',false);
	$('#form_table' + ' #message').html('');
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'pay_period_search.php',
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
		"&table=pay_period";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adpay_period 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#payroll_from").val(data.payroll_from);
			$("#payroll_to").val(data.payroll_to);
			$("#payroll_date").val(data.payroll_date);
			$("#freq").val(data.freq);
			$("#w_tax").val(data.w_tax);
			if(data.w_tax == "Y"){
				$("#is_w_tax").prop("checked", true);
			}else{
				$("#is_w_tax").prop("checked", false);
			}
			$("#w_sss").val(data.w_sss);
			if(data.w_sss == "Y"){
				$("#is_w_sss").prop("checked", true);
			}else{
				$("#is_w_sss").prop("checked", false);
			}
			
			$("#w_phic").val(data.w_phic);
			if(data.w_phic == "Y"){
				$("#is_w_phic").prop("checked", true);
			}else{
				$("#is_w_phic").prop("checked", false);
			}
			$("#w_hdmf").val(data.w_hdmf);
			if(data.w_hdmf == "Y"){
				$("#is_w_hdmf").prop("checked", true);
			}else{
				$("#is_w_hdmf").prop("checked", false);
			}
			$("#w_13th_mo").val(data.w_13th_mo);
			if(data.w_13th_mo == "Y"){
				$("#is_w_13th_mo").prop("checked", true);
			}else{
				$("#is_w_13th_mo").prop("checked", false);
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
		"&table=pay_period";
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