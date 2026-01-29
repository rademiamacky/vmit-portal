
$(document).ready(function(){		
	on_new();		

	//setup_button_events("accountability", accountability, accountabilityUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);

	$("#item_search").autocomplete ({
		source : function (request, callback){
			var data = { term : request.term };
			
			$.ajax ({
				url : "fixed_asset_item_lookup.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#item_list").html(response);
				}
			});
		}
	});

	// Get the modal
	var modal = document.getElementById("itemModal");
	// Get the <span> element that closes the modal
	var span = document.getElementsByClassName("close")[0];
	var btn = document.getElementById("btn_open_dlg");
	// When the user clicks on <span> (x), close the modal
	span.onclick = function() {
	modal.style.display = "none";
	}
	
	btn.onclick = function() {
		on_clear_accountability_item();
		modal.style.display = "block";

		
	}
	// When the user clicks anywhere outside of the modal, close it
	window.onclick = function(event) {
		if (event.target == modal) {
			modal.style.display = "none";
		}
	} 

	$("#btn_new_accountability_item").click(on_clear_accountability_item);
	$("#btn_add_accountability_item").click(on_add_accountability_item);
	$("#btn_update_accountability_item").click(on_update_accountability_item);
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adaccountability 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#trans_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#asset_location_id").val() == ""){
		alert("Location is required.");
		return false;
	}

	if($("#use_type").val() == ""){
		alert("Type of Use is required.");
		return false;
	}

	if($("#emp_id").val() == "" && $("#issued_to").val() == ""){
		alert("Issued to employee or Non-employee is required.");
		return false;
	}

	if($("#emp_id").val() != "" && $("#issued_to").val() != ""){
		alert("Provide either Issued to employee or Non-employee only.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'accountability_add.php',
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
	if($("#trans_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#asset_location_id").val() == ""){
		alert("Location is required.");
		return false;
	}

	if($("#use_type").val() == ""){
		alert("Type of Use is required.");
		return false;
	}

	if($("#emp_id").val() == "" && $("#issued_to").val() == ""){
		alert("Issued to employee or Non-employee is required.");
		return false;
	}

	if($("#emp_id").val() != "" && $("#issued_to").val() != ""){
		alert("Provide either Issued to employee or Non-employee only.");
		return false;
	}


	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'accountability_update.php',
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
	$('#trans_date').val('');
	$('#form_table' + ' input:text').val('');
	$('#form_table' + ' select').val('');
	$('#form_table' + ' textarea').val('');
	$('#form_table' + ' input').prop('checked',false);
	$('#form_table' + ' #message').html('');
	accountability_item_list();
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'accountability_search.php',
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
		"&table=accountability";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adaccountability 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#trans_date").val(data.trans_date);
			$("#asset_location_id").val(data.asset_location_id);
			$("#emp_id").val(data.emp_id);
			$("#issued_to").val(data.issued_to);
			$("#use_type").val(data.use_type);
			$("#issued_by_id").val(data.issued_by_id);
			$("#received_by").val(data.received_by);
			$("#remarks").val(data.remarks);
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();

			accountability_item_list();
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=accountability";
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

function accountability_item_list(){
	var params = "accountability_id=" + $("#id").val();
	$("#accountability_item_div").html("<img src='asset/images/loading.gif' />");
	$.ajax({
		type: 'POST',
		url: 'accountability_item_list.php',
		data: params,
		success: function(data){
			$("#accountability_item_div").html(data);
			
		}
	});
}

function on_clear_accountability_item(){
	$('#accountability_item_id').val('');
	$('#accountability_id').val('');
	$('#fixed_asset_item_id').val('');
	$('#item_search').val('');
	$('#date_received').val('');
	$('#remarks_item').val('');
	$("#result_item").html("");
	$("#btn_update_accountability_item").hide();
	$("#btn_add_accountability_item").show();
	
}

function item_select(id, asset_name){
	$("#item_search").val(asset_name);
	$("#fixed_asset_item_id").val(id);
	$("#item_list").html("");
}

function on_add_accountability_item(){
	if($("#fixed_asset_item_id").val() == ""){
		alert("Asset Unit is required.");
		return false;
	}

	var params = $("#form_accountability_item").serialize();
	params += "&accountability_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'accountability_item_add.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			if(data.success){
				$("#result_item").html("<div class='alert alert-success'>"+data.message+"</div>");
				$("#btn_add_accountability_item").hide();
				accountability_item_list();
			}else{
				$("#result_item").html("<div class='alert alert-danger'>"+data.message+"</div>");
			}
		}
	});
}

function accountability_item_select(id){
	var modal = document.getElementById("itemModal");
	// Get the <span> element that closes the modal
	var span = document.getElementsByClassName("close")[0];
	var btn = document.getElementById("btn_open_dlg");
	$("#result_item").html("");
	var params = "id=" + id +
		"&table=accountability_item";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			$("#accountability_item_id").val(data.id);
			$("#fixed_asset_item_id").val(data.fixed_asset_item_id);
			$("#date_received").val(data.date_received);
			$("#remarks_item").val(data.remarks_item);
			$("#btn_add_accountability_item").hide();
			$("#btn_update_accountability_item").show();

			fixed_asset_item_select();
			modal.style.display = "block";
		}
	});
}

function fixed_asset_item_select(){
	var params = "id=" + $("#fixed_asset_item_id").val() +
		"&table=fixed_asset_item";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			$("#item_search").val(data.asset_name);
			
		}
	});
}

function on_update_accountability_item(){
	var modal = document.getElementById("itemModal");
	if($("#fixed_asset_item_id").val() == ""){
		alert("Asset Unit is required.");
		return false;
	}

	var params = $("#form_accountability_item").serialize();
	params += "&accountability_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'accountability_item_update.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			alert(data.message);
			if(data.success){
				modal.style.display = "none";
				accountability_item_list();
			}
		}
	});
}

function accountability_item_delete(id){
	var modal = document.getElementById("itemModal");
	if (!confirm("Delete this record?")) return;
	var params = "id=" + id +
		"&table=accountability_item";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			alert("Record deleted successfully");
			modal.style.display = "none";
			accountability_item_list();
		}
	});
}