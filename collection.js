var client_id_ = "";
$(document).ready(function(){		
	on_new();		

	//setup_button_events("collection", collection, collectionUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);

	$("#subsidiary_id").on("change", subsidiary_onchange);

	$("#bs_no").autocomplete ({
		source : function (request, callback){
			if($("#subsidiary_id").val() == ""){
				alert("Select subsidiary first.");
				return false;
			}
			if($("#client_id").val() == ""){
				alert("Select client first.");
				return false;
			}
			var data = { term : request.term, subsidiary_id : $("#subsidiary_id").val(), client_id : $("#client_id").val() };
			
			$.ajax ({
				url : "billing_item_lookup.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#billing_item_list").html(response);
				}
			});
		}
	});

});

function subsidiary_onchange(){
	$("#client_id").html("");
	
	var params = "subsidiary_id=" + $("#subsidiary_id").val();
	$.ajax({
		type: 'POST',
		url: 'get_clients.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			if(data.success){
				$("#client_id").html(data.client_ids);
				if(client_id_ != "new"){
					$("#client_id").val(client_id_);
				}
			}else{
				alert(data.message);
			}
		}
	});
}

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
			get_collection_items();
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adcollection 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#collection_date").val() == ""){
		alert("Collected Date is required.");
		return false;
	}
	if($("#or_date").val() == ""){
		alert("O.R. Date is required.");
		return false;
	}

	if($("#or_no").val() == ""){
		alert("O.R. No. is required.");
		return false;
	}

	if($("#subsidiary_id").val() == ""){
		alert("Subsidiary is required.");
		return false;
	}

	if($("#client_id").val() == ""){
		alert("Client is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'collection_add.php',
		data: params,
		success: function(data){
			alert(data);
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
	if($("#collection_date").val() == ""){
		alert("Collected Date is required.");
		return false;
	}
	if($("#or_date").val() == ""){
		alert("O.R. Date is required.");
		return false;
	}

	if($("#or_no").val() == ""){
		alert("O.R. No. is required.");
		return false;
	}

	if($("#subsidiary_id").val() == ""){
		alert("Subsidiary is required.");
		return false;
	}

	if($("#client_id").val() == ""){
		alert("Client is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'collection_update.php',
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
	client_id_ = "new";
	$('#collection_date').val('');
	$('#or_date').val('');
	$('#total_amount').val('0');
	$('#tax_amount').val('0');
	$('#collected_amount').val('0');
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
		url: 'collection_search.php',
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
		"&table=collection";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adcollection 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#collection_date").val(data.collection_date);
			$("#ref_no").val(data.ref_no);
			$("#or_date").val(data.or_date);
			$("#or_no").val(data.or_no);
			$("#subsidiary_id").val(data.subsidiary_id);
			client_id_ = data.client_id;
			subsidiary_onchange();
			$("#billing_id").val(data.billing_id);
			$("#client_id").val(data.client_id);
			$("#total_amount").val(data.total_amount);
			$("#tax_amount").val(data.tax_amount);
			$("#collected_amount").val(data.collected_amount);
			$("#remarks").val(data.remarks);

			get_collection_items();
			get_encoded();
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
		}
	});
}

function get_encoded(){
	var params = "id=" + $("#id").val() +
		"&table=cash_exp";
	$.ajax({
		type: 'POST',
		url: 'get_encoded_by.php',
		data: params,
		success: function(data){
			$("#encoded_by").html(data);
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=collection";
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

function get_collection_items(){
	$("#collection_item_list").html("<img src='../assets/img/loading.gif' style='width:15%' />");
	var params = "collection_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'collection_item_list.php',
		data: params,
		success: function(data){
			$("#collection_item_list").html(data);
			compute_total();
		}
	});
}

function billing_select(id){
	var params = "billing_id=" + id + 
		"&collection_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'collection_item_add.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			alert(data.message);
			$("#billing_item_list").html("");
			$("#bs_no").val("");
			get_collection_items();
			
		}
	});
}

function delete_collection_item(id){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + id +
		"&table=collection_item";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			get_collection_items();
		}
	});
}

function compute_total(){
	var params = "id=" + $("#id").val() + 
		"&subsidiary_id=" + $("#subsidiary_id").val();
	$.ajax({
		type: 'POST',
		url: 'collection_compute.php',
		data: params,
		success: function(data){
			
			data = JSON.parse(data);
			$("#total_amount").val(data.total_amount);
			$("#tax_amount").val(data.tax_amount);
			$("#collected_amount").val(data.collected_amount);
		}
	});
}