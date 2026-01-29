
$(document).ready(function(){		
	on_new();		

	//setup_button_events("supplier", supplier, supplierUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adsupplier 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#name_supplier").val() == ""){
		alert("Supplier Name is required.");
		return false;
	}
	if($("#supplier_tax_type_id").val() == ""){
		alert("VAT Rate is required.");
		return false;
	}
	if($("#subsidiary_id").val() == ""){
		alert("Subsidiary is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'supplier_add.php',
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
	if($("#name_supplier").val() == ""){
		alert("Supplier Name is required.");
		return false;
	}
	if($("#supplier_tax_type_id").val() == ""){
		alert("VAT Rate is required.");
		return false;
	}
	if($("#subsidiary_id").val() == ""){
		alert("Subsidiary is required.");
		return false;
	}
	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'supplier_update.php',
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
		url: 'supplier_search.php',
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
		"&table=supplier";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adsupplier 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#code_supplier").val(data.code_supplier);
			$("#name_supplier").val(data.name_supplier);
			$("#bus_style").val(data.bus_style);
			$("#complete_address").val(data.complete_address);
			$("#contact_no").val(data.contact_no);
			$("#email").val(data.email);
			$("#tin").val(data.tin);
			$("#website").val(data.website);
			$("#supplier_tax_type_id").val(data.supplier_tax_type_id);
			$("#subsidiary_id").val(data.subsidiary_id);
			$("#remarks").val(data.remarks);
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=supplier";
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