var cost_center_id_ = "";
var bus_location_id_ = ""
$(document).ready(function(){		
	on_new();		

	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);
    
    $("#subsidiary_id").on("change", subsidiary_change);

    $("#name_supplier").autocomplete ({
        
		source : function (request, callback){
            if($("#subsidiary_id").val() == ""){
                alert("Select Business Unit first before searching supplier.");
                return;
            }
			var data = { term : request.term, subsidiary_id : $("#subsidiary_id").val() };
			
			$.ajax ({
				url : "supplier_lookup.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#supplier_list").html(response);
				}
			});
		}
	});

    $("#req_lname").autocomplete ({
        
		source : function (request, callback){
            if($("#subsidiary_id").val() == ""){
                alert("Select Business Unit first before searching employee.");
                return;
            }
			var data = { term : request.term, subsidiary_id : $("#subsidiary_id").val() };
			
			$.ajax ({
				url : "emp_lookup_subsidiary.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#req_list").html(response);
				}
			});
		}
	});

    $("#amount_due").autocomplete ({
        
		source : function (request, callback){
            
			var data = { term : request.term, supplier_id : $("#supplier_id").val() };
			
			$.ajax ({
				url : "compute_net_amount.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
                        var response = format_number(xhr.responseText, 2);
                        if($("#supplier_id").val() != ""){
							$("#amount_net").val(response);
							var vat = format_number($("#amount_due").val() - $("#amount_net").val(), 2);
							$("#amount_vat").val(vat);
						}else{
							$("#amount_net").val($("#amount_due").val());
							var vat = format_number(0, 2);
							$("#amount_vat").val(vat);
						}
						
				}
			});
		}
	});

    $("#app_lname").autocomplete ({
        
		source : function (request, callback){
            var data = { term : request.term };
			
			$.ajax ({
				url : "emp_lookup.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#app_list").html(response);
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
          url: 'upload_to_files.php', // point to server-side PHP script 
          dataType: 'text',  // what to expect back from the PHP script, if anything
          cache: false,
          contentType: false,
          processData: false,
          data: form_data,                         
          type: 'post',
          success: function(php_script_response){
          	  $("#filename").val(php_script_response);
              $("#uploading").html("Uploaded File<br/><a href='files/"+php_script_response+"' target='_blank'>"+php_script_response+"</a>");
              $("#delete").show();
          }
       }); 
	});
});

function subsidiary_change(){
    
    var params = "subsidiary_id=" + $("#subsidiary_id").val();
	$.ajax({
		type: 'POST',
		url: 'expenses_subsidiary_change.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			$("#cost_center_id").html(data['cost_center']);

			if(cost_center_id_ != ""){
				$("#cost_center_id").val(cost_center_id_);
			}
		}
	});
}

function supplier_select(id, name_supplier){
    $("#supplier_id").val(id);
    $("#name_supplier").val(name_supplier);
    $("#supplier_list").html("");
}

function emp_select(id, emp_name){
    $("#approved_by_id").val(id);
    $("#app_lname").val(emp_name);
    $("#app_list").html("");
}

function req_emp_select(id, emp_name){
    $("#requested_by_id").val(id);
    $("#req_lname").val(emp_name);
    $("#req_list").html("");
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
            $("#delete").hide();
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adexpenses 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#trans_date").val() == ""){
		alert("Transaction Date is required.");
		return false;
	}
	if($("#subsidiary_id").val() == ""){
		alert("Business Unit is required.");
		return false;
	}

	if($("#supplier_id").val() == "" && $("#payee").val() == ""){
		alert("Supplier or Payee is required.");
		return false;
	}

    if($("#supplier_id").val() != "" && $("#payee").val() != ""){
		alert("Please provide either supplier or payee only.");
		return false;
	}
    if($("#account_id").val() == ""){
		alert("Account is required.");
		return false;
	}

    if($("#cost_center_id").val() == ""){
		alert("Payment Method is required.");
		return false;
	}

    if($("#amount_due").val() == "" || $("#amount_due").val() == "0" ){
		alert("Due Amount is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'expenses_add.php',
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
		alert("Transaction Date is required.");
		return false;
	}
	if($("#subsidiary_id").val() == ""){
		alert("Business Unit is required.");
		return false;
	}

	if($("#supplier_id").val() == "" && $("#payee").val() == ""){
		alert("Supplier or Payee is required.");
		return false;
	}

    if($("#supplier_id").val() != "" && $("#payee").val() != ""){
		alert("Please provide either supplier or payee only.");
		return false;
	}
    if($("#account_id").val() == ""){
		alert("Account is required.");
		return false;
	}

    if($("#cost_center_id").val() == ""){
		alert("Payment Method is required.");
		return false;
	}

    if($("#amount_due").val() == "" || $("#amount_due").val() == "0" ){
		alert("Due Amount is required.");
		return false;
	}
	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'expenses_update.php',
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
	

	$("#id").val("");
	$("#ref_no").val("");
	$("#trans_ref_no").val("");
	$("#trans_date").val("");

    $("#supplier_id").val("");
    $("#name_supplier").val("");
	$("#supplier_list").html("");
    
	$("#account_id").val("");
    $("#payee").val("");
    $("#check_no").val("");
    $("#check_date").val("");
	$("#subsidiary_id").val("");
	$("#amount_due").val("0");
	$("#amount_vat").val("0");
	$("#amount_net").val("0");
	$("#filename").val("");
	$("#files").val("");
	$("#remarks").val("");

	$("#requested_by_id").val("");
    $("#req_lname").val("");
	$("#req_list").html("");

	$("#approved_by_id").val("");
    $("#app_lname").val("");
	$("#app_list").html("");

    $("#uploading").html("");
	$("#delete").hide();
    $("#message").html("");

	cost_center_id_ = "";
	bus_location_id_ = "";
	subsidiary_change();
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'expenses_search.php',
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
    $("#supplier_list").html("");
    $("#req_list").html("");
    $("#app_list").html("");
	$("#message").html("");
	var params = "id=" + id + "&table=expenses";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adexpenses 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#ref_no").val(data.ref_no);
			$("#trans_ref_no").val(data.trans_ref_no);
			$("#trans_date").val(data.trans_date);
            $("#supplier_id").val(data.supplier_id);
            supplier_after_select(data.supplier_id);
            $("#account_id").val(data.account_id);
            $("#payee").val(data.payee);
            
            $("#check_no").val(data.check_no);
            $("#check_date").val(data.check_date);
            $("#subsidiary_id").val(data.subsidiary_id);
			cost_center_id_ = data.cost_center_id;
			bus_location_id_ = data.bus_location_id;
            
            subsidiary_change();
            $("#amount_due").val(data.amount_due);
            $("#amount_vat").val(data.amount_vat);
            $("#amount_net").val(data.amount_net);
            $("#remarks").val(data.remarks);
            $("#requested_by_id").val(data.requested_by_id);
            $("#approved_by_id").val(data.approved_by_id);
            
            $("#filename").val(data.filename);
            $("#uploading").html("Uploaded File<br/><a href='files/"+data.filename+"' target='_blank'>"+data.filename+"</a>");
            emp_req_after_select(data.requested_by_id, "req");
            emp_app_after_select(data.approved_by_id, "app");
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
            $("#delete").show();
		}
	});
}

function emp_req_after_select(id){
    var params = "id=" + id + "&table=emp";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
            $("#req_lname").val(data.lname + ", " + data.fname);
            
		}
	});
}
function emp_app_after_select(id){
    var params = "id=" + id + "&table=emp";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
            $("#app_lname").val(data.lname + ", " + data.fname);
            
		}
	});
}
function supplier_after_select(id){
    
    var params = "id=" + id +
		"&table=supplier";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
            $("#name_supplier").val(data.name_supplier);
            
		}
	});
}
function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=expenses";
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

function delete_file(){
	$("#uploading").html("");
	$("#filename").val("");
	$("#delete").hide();
}