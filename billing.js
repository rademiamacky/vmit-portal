var client_id_ = "";
var client_principal_id_ = "";
$(document).ready(function(){		
	on_new();		

	//setup_button_events("billing", billing, billingUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);
	$("#btn_print").click(on_print);

	$("#subsidiary_id").on("change", subsidiary_onchange);
	$("#client_id").on("change", client_onchange);

	$("#vlts_ref_no").autocomplete ({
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
				url : "vlts_trip_ticket_lookup.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#vlts_trip_ticket_list").html(response);
				}
			});
		}
	});
	$("#trans_no").autocomplete ({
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
				url : "vpms_operation_lookup.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#vpms_operation_list").html(response);
				}
			});
		}
	});
	$("#client_ref_no").autocomplete ({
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
				url : "vmit_po_lookup.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#po_m_list").html(response);
				}
			});
		}
	});
	$('#files').on('change', function(){
		$("#uploading").html("<img src='../assets/img/loading.gif' />");
		var file_data = $('#files').prop('files')[0];   
      	var form_data = new FormData();       
      	form_data.append('file', file_data);           
      	$.ajax({
          url: 'upload_file_billing.php', // point to server-side PHP script 
          dataType: 'text',  // what to expect back from the PHP script, if anything
          cache: false,
          contentType: false,
          processData: false,
          data: form_data,                         
          type: 'post',
          success: function(php_script_response){
          	  $("#filename").val(php_script_response);
              $("#uploading").html("<a href='assets/images/"+php_script_response+"' target='_blank'>"+php_script_response+"</a>");

          }
       }); 
	});
});

function subsidiary_onchange(){
	$("#client_id").html("");
	$("#client_principal_id").html("");
	$("#client_ref_no").val("");
	$("#po_m_id").val("");
	$("#vlts_ref_no").val("");
	$("#vlts_trip_ticket_id").val("");
	$("#trans_no").val("");
	$("#vpms_operation_id").val("");
	$("#po_m_list").html("");
	$("#vlts_trip_ticket_list").html("");
	$("#vpms_operation_list").html("");


	var params = "subsidiary_id=" + $("#subsidiary_id").val();
	$.ajax({
		type: 'POST',
		url: 'get_clients.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			if(data.success){
				$("#client_id").html(data.client_ids);
			}else{
				alert(data.message);
			}
		}
	});
}

function client_onchange(){
	var params = "client_id=" + $("#client_id").val() + 
		"&subsidiary_id=" + $("#subsidiary_id").val();
		
	$.ajax({
		type: 'POST',
		url: 'get_client_principals.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			if(data.success){
				$("#client_principal_id").html(data.client_principal_ids);
				if(client_id_ != "new"){
					$("#client_id").val(client_id_);
					$("#client_principal_id").val(client_principal_id_);
				}
			}else{
				alert(data.message);
			}
		}
	});
}

function trans_select(id, code, ref_no){
	if (!confirm("Are you sure you want to select this?")) return;
	var params = "id=" +id + 
		"&subsidiary_id=" + $("#subsidiary_id").val() + 
		"&billing_id=" + $("#id").val() ;
	$.ajax({
		type: 'POST',
		url: 'billing_trans_select.php',
		data: params,
		success: function(data){
			//$("#message").html(data);
			$("#po_m_list").html("");
			$("#vlts_trip_ticket_list").html("");
			$("#vpms_operation_list").html("");
			
			$("#po_m_id").val("");
			$("#vlts_trip_ticket_id").val("");
			$("#vpms_operation_id").val("");

			$("#client_ref_no").val("");
			$("#vlts_ref_no").val("");
			$("#trans_no").val("");

			if(code == "VMIT"){
				$("#po_m_id").val(id);
				$("#client_ref_no").val(ref_no);
			}else if(code == "VLTS"){
				$("#vlts_trip_ticket_id").val(id);
				$("#vlts_ref_no").val(ref_no);
			}else if(code == "VPMS"){
				$("#vpms_operation_id").val(id);
				$("#trans_no").val(ref_no);
			}
			get_billing_item_list();
			compute_amount();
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
			$("#btn_print").hide();
			get_billing_item_list();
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
			$("#btn_print").hide();
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adbilling 030316 for bootstrap tabs
			get_billing_item_list();
		}
	});
}

function on_add(){
	if($("#bill_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#due_date").val() == ""){
		alert("Due Date is required.");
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

	if($("#amount_due").val() == "" || $("#amount_due").val() == "0"){
		alert("Amount Due is required.");
		return false;
	}

	if($("#amount_billed").val() == "" || $("#amount_billed").val() == "0"){
		alert("Total Amount Due is required.");
		return false;
	}

	var params = $("#form_table").serialize() + 
		"&table=billing";
	$.ajax({
		type: 'POST',
		url: 'billing_add.php',
		data: params,
		success: function(data){
			alert(data);
			data = JSON.parse(data);
			if(data.success){
				$("#message").html("<div class='alert alert-success'>"+data.message+"</div>");
				$("#btn_add").hide();
				$("#btn_print").show();
				$("#btn_search").click();
			}else{
				$("#message").html("<div class='alert alert-danger'>"+data.message+"</div>");
			}
		}
	});
}

function on_update(){
	if($("#bill_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#due_date").val() == ""){
		alert("Due Date is required.");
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

	if($("#amount_due").val() == "" || $("#amount_due").val() == "0"){
		alert("Amount Due is required.");
		return false;
	}

	if($("#amount_billed").val() == "" || $("#amount_billed").val() == "0"){
		alert("Total Amount Due is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'billing_update.php',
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
	client_id_ = "new";
	client_principal_id_ = "";
	$('#id').val('');
	$('#bill_date').val('');
	$('#due_date').val('');
	$('#po_m_id').val('');
	$('#vlts_trip_ticket_id').val('');
	$('#vpms_operation_id').val('');
	$('#form_table' + ' input:text').val('');
	$('#form_table' + ' select').val('');
	$('#form_table' + ' textarea').val('');
	$('#form_table' + ' input').prop('checked',false);
	$('#form_table' + ' #message').html('');
	$("#po_m_list").html("");
	$("#vlts_trip_ticket_list").html("");
	$("#vpms_operation_list").html("");
	$('#amount_due').val('0');
	$('#amount_vat').val('0');
	$('#amount_billed').val('0');
	$('#files').val("");
	$('#filename').val('');
	$("#uploading").html("");
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'billing_search.php',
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
		"&table=billing";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adbilling 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#type").val("update");
			$("#id").val(data.id);
			$("#bill_date").val(data.bill_date);
			$("#due_date").val(data.due_date);
			$("#bs_no").val(data.bs_no);
			$("#invoice_no").val(data.invoice_no);
			$("#terms").val(data.terms);
			$("#subsidiary_id").val(data.subsidiary_id);
			client_id_ = data.client_id;
			client_principal_id_ = data.client_principal_id;
			subsidiary_onchange();
			client_onchange();
			$("#client_id").val(data.client_id);
			$("#client_principal_id").val(data.client_principal_id);
			$("#vmit_po_m_id").val(data.vmit_po_m_id);
			$("#vlts_trip_ticket_id").val(data.vlts_trip_ticket_id);
			$("#vpms_operation_id").val(data.vpms_operation_id);
			$("#amount_due").val(data.amount_due);
			$("#amount_vat").val(data.amount_vat);
			$("#amount_billed").val(data.amount_billed);
			$("#filename").val(data.filename);
			if(data.filename != ""){
				$("#uploading").html("<a href='assets/images/"+data.filename+"' target='_blank'>"+data.filename+"</a>");
			}
			$("#client_ref_no").val(data.client_ref_no);
			$("#vlts_ref_no").val(data.vlts_ref_no);
			$("#trans_no").val(data.trans_no);
			get_billing_item_list();
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
			$("#btn_print").show();
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=billing";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			client_id_ = "new";
			client_principal_id_ = "new";
			$("#btn_search").click();
			$("#btn_print").hide();
			on_new();
			$("#message").html("<div class='alert alert-success'>Record deleted successfully.</div>");
		}
	});
}

function get_billing_item_list(){
	$("#billing_item_list").html("<img src='../assets/img/loading.gif' style='width:15%' />");
	var params = "billing_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'billing_item_list.php',
		data: params,
		success: function(data){
			$("#billing_item_list").html(data);
		}
	});
}

function compute_amount(){
	var params = "billing_id=" + $("#id").val() + 
		"&subsidiary_id=" + $("#subsidiary_id").val();
	$.ajax({
		type: 'POST',
		url: 'billing_item_computation.php',
		data: params,
		success: function(data){
		
			data = JSON.parse(data);
			$("#amount_due").val(data.amount_due);
			$("#amount_vat").val(data.amount_vat);
			$("#amount_billed").val(data.amount_billed);
		}
	});
}

function on_print(){
	$("#message").html("<img src='../assets/img/loading.gif' style='width:15%' />");
	var params = "id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'billing_print.php',
		data: params,
		success: function(data){
			$("#message").html(data);
		}
	});
}