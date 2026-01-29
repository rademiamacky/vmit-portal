
$(document).ready(function(){		
	on_new();		

	//setup_button_events("cash_exp", cash_exp, cash_expUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);

	$("#amount_due").autocomplete ({
		source : function (request, callback)
		{
			if($("#supplier_id").val() == "" && $("#payee").val() == ""){
				alert("Supplier or Payee is required.");
				$("#amount_due").val(0);
				return false;
			}
			if($("#supplier_id").val() != "" && $("#payee").val() != ""){
				alert("Provide either Supplier or Payee only.");
				$("#amount_due").val(0);
				return false;
			}
			var data = "amount=" + $("#amount_due").val() +
				"&supplier_id=" + $("#supplier_id").val();
			$.ajax ({
				url : "compute_tax.php",
				data : data,
				complete : function (xhr, result)
					{
						if (result != "success") return;
						var response = format_number(xhr.responseText, 2);
						$("#amount_vat").val(response);
						var total_amount = format_number($("#amount_due").val() - $("#amount_vat").val(), 2);
						$("#amount_total").val(total_amount);
					}
			});
		}
	});

	$("#supplier_id").on("change", function(){
		$("#amount_due").val(0);
		$("#amount_vat").val(0);
		$("#amount_total").val(0);
	});

	_('select_file').onchange = function(event){
        var form_data = new FormData();
        form_data.append("cash_exp_id", $("#cash_exp_id").val());
        form_data.append("table", "cash_exp_files");
        var image_number = 0;
        var error = '';
        for(var count = 0; count < _('select_file').files.length; count++){
            if(!['image/jpeg', 'image/png', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'].includes(_('select_file').files[count].type)){
                error += '<div class="alert alert-danger"><b>'+_('select_file').files[count].type+'</b> Selected File must be .jpg or .png Only.</div>';
            }else{
                form_data.append("images[]", _('select_file').files[count]);
            }
            image_number++;
        }

        if(error != ''){
            _('uploaded_image').innerHTML = error;
            _('select_file').value = '';
        } else {
            var ajax_request = new XMLHttpRequest();
            ajax_request.onreadystatechange = function() {
			    if (ajax_request.readyState == XMLHttpRequest.DONE) {
			        get_cash_exp_files();
			    }
			}
            ajax_request.open("POST", "uploading.php");
            ajax_request.upload.addEventListener('progress', function(event){
                $("#progress_bar").html("<img src='../assets/img/loading.gif' style='width:20%' />Uploading please wait....");

            });
            ajax_request.addEventListener('load', function(event){
              $("#progress_bar").hide();

                _('uploaded_image').innerHTML = '<div class="alert alert-success" style="text-align:center">' + image_number + ' Files Uploaded Successfully. </div>';
                _('select_file').value = '';

            });

            ajax_request.send(form_data);
        }

    };
});

function _(element){
    return document.getElementById(element);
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
			get_cash_exp_files();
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adcash_exp 030316 for bootstrap tabs
			get_cash_exp_files();
		}
	});
}

function on_add(){
	if($("#date_trans").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#supplier_id").val() == "" && $("#payee").val() == ""){
		alert("Supplier or Payee is required.");
		return false;
	}
	if($("#supplier_id").val() != "" && $("#payee").val() != ""){
		alert("Provide either Supplier or Payee only.");
		return false;
	}

	if($("#account_id").val() == ""){
		alert("Account Type is required.");
		return false;
	}

	if($("#cost_center_id").val() == ""){
		alert("Cost Center is required.");
		return false;
	}

	if($("#subsidiary_id").val() == ""){
		alert("Subsidiary is required.");
		return false;
	}

	if($("#amount_due").val() == "" || $("#amount_due").val() == 0){
		alert("Amount Due is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'cash_exp_add.php',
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
	if($("#date_trans").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#supplier_id").val() == "" && $("#payee").val() == ""){
		alert("Supplier or Payee is required.");
		return false;
	}
	if($("#supplier_id").val() != "" && $("#payee").val() != ""){
		alert("Provide either Supplier or Payee only.");
		return false;
	}

	if($("#account_id").val() == ""){
		alert("Account Type is required.");
		return false;
	}

	if($("#cost_center_id").val() == ""){
		alert("Cost Center is required.");
		return false;
	}

	if($("#subsidiary_id").val() == ""){
		alert("Subsidiary is required.");
		return false;
	}

	if($("#amount_due").val() == "" || $("#amount_due").val() == 0){
		alert("Amount Due is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'cash_exp_update.php',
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
	$("#encoded_by").html("");
	$('#date_trans').val('');
	$("#amount_due").val(0);
	$("#amount_vat").val(0);
	$("#amount_total").val(0);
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
		url: 'cash_exp_search.php',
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
		"&table=cash_exp";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adcash_exp 030316 for bootstrap tabs
			data = JSON.parse(data);

			$("#id").val(data.id);
			$("#ref_no").val(data.ref_no);
			$("#date_trans").val(data.date_trans);
			$("#supplier_id").val(data.supplier_id);
			$("#payee").val(data.payee);
			$("#cost_center_id").val(data.cost_center_id);
			$("#subsidiary_id").val(data.subsidiary_id);
			$("#account_id").val(data.account_id);
			$("#amount_due").val(data.amount_due);
			$("#amount_vat").val(data.amount_vat);
			$("#amount_total").val(data.amount_total);
			$("#remarks").val(data.remarks);
			$("#received_by_id").val(data.received_by_id);
			$("#approved_by_id").val(data.approved_by_id);
			get_cash_exp_files();
			get_encoded();
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=cash_exp";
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

///***** CASH EXP FILES *********////
function get_cash_exp_files(){
	var params = "id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'cash_exp_files_list.php',
		data: params,
		success: function(data){
			$("#cash_exp_files_div").html(data);
		}
	});
}

function delete_cash_exp_files(id){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + id +
		"&table=cash_exp_files";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			get_cash_exp_files();
		}
	});
}