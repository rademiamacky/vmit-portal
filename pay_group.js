
$(document).ready(function(){		
	on_new();		

	//setup_button_events("pay_group", pay_group, pay_groupUI);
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
			$("#w_wtax_5").val("N");
			$("#is_w_wtax_5").prop("checked", false);
		}else{
			$("#w_tax").val("N");
		}
	}));

	if($("#is_w_wtax_5").click(function(){
		if($("#is_w_wtax_5").is(':checked')){
			$("#w_wtax_5").val("Y");
			$("#w_tax").val("N");
			$("#is_w_tax").prop("checked", false);
		}else{
			$("#w_tax_5").val("N");
		}
	}));

	if($("#is_w_sss").click(function(){
		if($("#is_w_sss").is(':checked')){
			$("#w_sss").val("Y");
		}else{
			$("#w_sss").val("N");
		}
	}));

	if($("#is_w_sss_prov").click(function(){
		if($("#is_w_sss_prov").is(':checked')){
			$("#w_sss_prov").val("Y");
		}else{
			$("#w_sss_prov").val("N");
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adpay_group 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#name_pay_group").val() == ""){
		alert("Name is required.");
		return false;
	}
	if($("#frequency").val() == ""){
		alert("Frequency is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'pay_group_add.php',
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
	if($("#name_pay_group").val() == ""){
		alert("Name is required.");
		return false;
	}
	if($("#frequency").val() == ""){
		alert("Frequency is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'pay_group_update.php',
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
	$('#w_tax').val('');
	$('#w_sss').val('');
	$('#w_sss_prov').val('');
	$('#w_phic').val('');
	$('#w_hdmf').val('');
	$('#w_hdmf').val('');
	$('#form_table' + ' input:text').val('');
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
		url: 'pay_group_search.php',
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
		"&table=pay_group";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adpay_group 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#name_pay_group").val(data.name_pay_group);
			$("#frequency").val(data.frequency);
			$("#w_tax").val(data.w_tax);
			if(data.w_tax == "Y"){
				$("#is_w_tax").prop("checked", true);
			}else{
				$("#is_w_tax").prop("checked", false);
			}
			$("#w_wtax_5").val(data.w_wtax_5);
			if(data.w_wtax_5 == "Y"){
				$("#is_w_wtax_5").prop("checked", true);
			}else{
				$("#is_w_wtax_5").prop("checked", false);
			}
			$("#w_sss").val(data.w_sss);
			if(data.w_sss == "Y"){
				$("#is_w_sss").prop("checked", true);
			}else{
				$("#is_w_sss").prop("checked", false);
			}
			$("#w_sss_prov").val(data.w_sss_prov);
			if(data.w_sss_prov == "Y"){
				$("#is_w_sss_prov").prop("checked", true);
			}else{
				$("#is_w_sss_prov").prop("checked", false);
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
			$("#tax_sched").val(data.tax_sched);
			$("#sss_sched").val(data.sss_sched);
			$("#sss_prov_sched").val(data.sss_prov_sched);
			$("#phic_sched").val(data.phic_sched);
			$("#hdmf_sched").val(data.hdmf_sched);
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=pay_group";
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