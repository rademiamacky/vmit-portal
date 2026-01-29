
$(document).ready(function(){		
	on_new();	
	
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);
	$("#btn_print").click(on_print);

	$("#ref_no").autocomplete ({
		source : function (request, callback)
		{
			if($("#vlts_clients_id").val() == ""){
				alert("Select client first.");
				return false;
			}
			var data = { term : request.term, vlts_clients_id : $("#vlts_clients_id").val() };
			
			$.ajax ({
				url : "vlts_trip_ticket_lookup.php",
				data : data,
				complete : function (xhr, result)
					{
						if (result != "success") return;
						var response = xhr.responseText;
						$("#vlts_trip_ticket_id_list").html(response);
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
          url: 'upload_file.php', // point to server-side PHP script 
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

function vlts_trip_ticket_select(id, ref_no, unit_price, vlts_clients_agent_id, details, bus_type){
	$("#ref_no").val(ref_no);
	$("#vlts_trip_ticket_id").val(id);
	$("#vlts_clients_agent_id").val(vlts_clients_agent_id);
	$("#unit_price").val(Number(unit_price));
	$("#vlts_trip_ticket_id_list").html("");
	$("#qty").val("1");
	$("#unit").val("WAY");
	$("#bus_type").val(bus_type);
	decode(details);
	var vat = (Number(unit_price) * (12/100));
	
	var amount_due = 0;
	if(bus_type == "LOCAL"){
		amount_due = Number(unit_price) + Number(vat);
		$("#vat_amount").val(vat);
	}else{
		amount_due = Number(unit_price);
		$("#vat_amount").val(0);
	}
	
	$("#amount_due").val(amount_due);
}

function decode(text){
	var params = "text=" + text;
	$.ajax({
		type: 'POST',
		url: 'php/decode.php',
		data: params,
		success: function(data){
			$("#description").val(data);
		}
	});
}

function on_new(){
	$("#active").val("Y");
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//added 030316 for bootstrap tabs
			
		}
	});
}

function on_add(){
	if($("#bill_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#vlts_trip_ticket_id").val() == ""){
		alert("Trip Ticket No. is required.");
		return false;
	}
	if($("#unit_price").val() == ""){
		alert("Unit Price is required.");
		return false;
	}
	if($("#vat").val() == ""){
		alert("VAT is required.");
		return false;
	}
	if($("#amount_due").val() == ""){
		alert("Amount Due is required.");
		return false;
	}

	var params = $("#form_table").serialize() + 
	"&table=vlts_billing";
	$.ajax({
		type: 'POST',
		url: 'vlts_billing_add.php',
		data: params,
		success: function(data){
			
			data = JSON.parse(data);
			if(data.success){
				$("#message").html("<div class='alert alert-success'>"+data.message+"</div>");
				$("#btn_add").hide();
				$("#btn_update").show();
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
	if($("#vlts_trip_ticket_id").val() == ""){
		alert("Trip Ticket No. is required.");
		return false;
	}
	if($("#unit_price").val() == ""){
		alert("Unit Price is required.");
		return false;
	}
	if($("#vat").val() == ""){
		alert("VAT is required.");
		return false;
	}
	if($("#amount_due").val() == ""){
		alert("Amount Due is required.");
		return false;
	}

	var params = $("#form_table").serialize() + 
	"&table=vlts_billing";;
	$.ajax({
		type: 'POST',
		url: 'vlts_billing_update.php',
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
	$('#message').html('');
	$('#vlts_trip_ticket_id_list').html('');
	$('#uploading').html('');
	$('#unit_price').val("");
	$('#vat_amount').val("");
	$('#amount_due').val("");
	$('#bill_date').val("");
	$('#due_date').val("");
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
		url: 'vlts_billing_search.php',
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
	$("#vlts_trip_ticket_id_list").html("");
	var params = "id=" + id +
		"&table=vlts_billing";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//added 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#vlts_clients_id").val(data.vlts_clients_id);
			$("#vlts_trip_ticket_id").val(data.vlts_trip_ticket_id);
			$("#bill_date").val(data.bill_date);
			$("#due_date").val(data.due_date);
			$("#invoice_no").val(data.invoice_no);
			$("#vlts_invoice_no").val(data.vlts_invoice_no);
			$("#terms").val(data.terms);
			$("#qty").val(data.qty);
			$("#unit").val(data.unit);
			$("#description").val(data.description);
			$("#unit_price").val(data.unit_price);
			$("#vat_amount").val(data.vat_amount);
			$("#amount_due").val(data.amount_due);
			$("#filename").val(data.filename);
			if(data.filename != ""){
				$("#uploading").html("<a href='assets/images/"+data.filename+"' target='_blank'>"+data.filename+"</a>");	
			}else{
				$("#uploading").html("<i>No attached file.</i>");
			}
			
			select_trip_ticket_no(data.vlts_trip_ticket_id);
			
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
			$("#btn_print").show();
		}
	});
}

function show_invoice_no(id){
	var params = "id=" + id +
		"&table=vlts_billing";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			$("#vlts_invoice_no").val(data.vlts_invoice_no);
			
		}
	});
}

function select_trip_ticket_no(id){
	var params = "id=" + id +
		"&table=vlts_trip_ticket";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			$("#ref_no").val(data.ref_no);
			
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=vlts_billing";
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

function on_print(){
	$("#message").html("<img src='../assets/img/loading.gif' style='width:15%' />");
	var params = "id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'vlts_billing_print.php',
		data: params,
		success: function(data){
			$("#message").html(data);
		}
	});
}
