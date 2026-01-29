
$(document).ready(function(){		
	on_new();		

	//setup_button_events("check_exp", check_exp, check_expUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);

	$("#is_cancel").click(function(){
		if($('#is_cancel').is(':checked')){
			$("#cancel").val("Y");
		}else{
			$("#cancel").val("N");
		}
	});

	$("#btn_new_check_exp_item").click(on_clear_check_exp_item);
	$("#btn_add_check_exp_item").click(on_add_check_exp_item);
	$("#btn_update_check_exp_item").click(on_update_check_exp_item);
	$("#btn_delete_check_exp_item").click(on_delete_check_exp_item);

	_('select_file').onchange = function(event){
        var form_data = new FormData();
        form_data.append("check_exp_id", $("#check_exp_id").val());
        form_data.append("table", "check_exp_files");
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
			        get_check_exp_files();
			    }
			}
            ajax_request.open("POST", "uploading.php");
            ajax_request.upload.addEventListener('progress', function(event){
                $("#uploaded_image").html("<img src='../assets/img/loading.gif' style='width:20%' />Uploading please wait....");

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
			get_check_exp_list();
			get_check_exp_files();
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adcheck_exp 030316 for bootstrap tabs
			get_check_exp_list();
			get_check_exp_files();
		}
	});
}

function on_add(){
	if($("#check_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#check_no").val() == ""){
		alert("Check No. is required.");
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
	if($("#check_amount").val() == "" && $("#check_amount").val() == 0 )  {
		alert("Check Amount is required.");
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

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'check_exp_add.php',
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
	if($("#check_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#check_no").val() == ""){
		alert("Check No. is required.");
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
	if($("#check_amount").val() == "" && $("#check_amount").val() == 0 )  {
		alert("Check Amount is required.");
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

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'check_exp_update.php',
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
	$('#check_date').val('');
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
		url: 'check_exp_search.php',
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
		"&table=check_exp";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adcheck_exp 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#ref_no").val(data.ref_no);
			$("#check_date").val(data.check_date);
			$("#supplier_id").val(data.supplier_id);
			$("#payee").val(data.payee);
			$("#check_no").val(data.check_no);
			$("#cost_center_id").val(data.cost_center_id);
			$("#subsidiary_id").val(data.subsidiary_id);
			$("#check_amount").val(data.check_amount);
			$("#cancel").val(data.cancel);
			if($("#cancel").val() == "Y"){
				$("#is_cancel").prop("checked", true);
			}else{
				$("#is_cancel").prop("checked", false);
			}
			$("#remarks").val(data.remarks);
			$("#received_by_id").val(data.received_by_id);
			$("#approved_by_id").val(data.approved_by_id);
			get_check_exp_list();
			get_check_exp_files();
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
		"&table=check_exp";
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
		"&table=check_exp";
	$.ajax({
		type: 'POST',
		url: 'get_encoded_by.php',
		data: params,
		success: function(data){
			$("#encoded_by").html(data);
		}
	});
}

/****CHECK EXP ITEM ****/
function on_clear_check_exp_item(){
	$("#check_exp_item_id").val("");
	$("#item_amount").val("0");
	$('#form_check_exp_item' + ' input:text').val('');
	$('#form_check_exp_item' + ' select').val('');
	$('#form_check_exp_item' + ' textarea').val('');
	$('#form_check_exp_item' + ' input').prop('checked',false);

	$("#btn_add_check_exp_item").show();
    $("#btn_update_check_exp_item").hide();
     $("#btn_delete_check_exp_item").hide();

}

function get_check_exp_list(){
	$("#check_exp_item_div").html("<img src='../assets/img/loading.gif' style='width:15%' />");
	var params = "check_exp_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'check_exp_item_list.php',
		data: params,
		success: function(data){
			$("#check_exp_item_div").html(data);
		}
	});
}

function on_add_check_exp_item(){
	if($("#description").val() == ""){
		alert("Particulars is required.");
		return false;
	}
	if($("#account_id").val() == ""){
		alert("Account Type is required.");
		return false;
	}
	if($("#item_amount").val() == "" &&  $("#item_amount").val() == 0){
		alert("Amount is required.");
		return false;
	}
	var params = $("#form_check_exp_item").serialize() + 
		"&check_exp_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'check_exp_item_add.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			alert(data.message);
			if(data.success){
				get_check_exp_list();
			}
		}
	});
}

function check_exp_item_details(id){
	var modal = document.getElementById("myModal");
	var params = "id=" + id +
		"&table=check_exp_item";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			$("#check_exp_item_id").val(data.id);
			$("#account_id").val(data.account_id);
			$("#description").val(data.description);
			$("#item_amount").val(data.item_amount);
			modal.style.display = "block";
			$("#btn_add_check_exp_item").hide();
			$("#btn_update_check_exp_item").show();
			$("#btn_delete_check_exp_item").show();
		}
	});
}

function on_update_check_exp_item(){
	var modal = document.getElementById("myModal");
	if($("#description").val() == ""){
		alert("Particulars is required.");
		return false;
	}
	if($("#account_id").val() == ""){
		alert("Account Type is required.");
		return false;
	}
	if($("#item_amount").val() == "" &&  $("#item_amount").val() == 0){
		alert("Amount is required.");
		return false;
	}
	var params = $("#form_check_exp_item").serialize();
	$.ajax({
		type: 'POST',
		url: 'check_exp_item_update.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			alert(data.message);
			if(data.success){
				modal.style.display = "none";
				get_check_exp_list();
			}
		}
	});
}

function on_delete_check_exp_item(){
	var modal = document.getElementById("myModal");
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#check_exp_item_id").val() +
		"&table=check_exp_item";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			modal.style.display = "none";
			get_check_exp_list();
		}
	});
}

//***** CHECK FILES *****/
function get_check_exp_files(){
	$("#check_exp_files_div").html("<img src='../assets/img/loading.gif' style='width:15%' />");
	var params = "check_exp_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'check_exp_files_list.php',
		data: params,
		success: function(data){
			$("#check_exp_files_div").html(data);
		}
	});
}

function check_exp_files_delete(id){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + id +
		"&table=check_exp_files";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			get_check_exp_files();
		}
	});
}