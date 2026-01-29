
$(document).ready(function(){		
	on_new();		

	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);
    
    $("#emp_lname").autocomplete ({
		source : function (request, callback){
			var data = { term : request.term };
			
			$.ajax ({
				url : "emp_lookup.php",
				data : data,
				complete : function (xhr, result){
					if (result != "success") return;
					var response = xhr.responseText;
					$("#emp_list").html(response);
				}
			});
		}
	});

});

function emp_select(id, emp_name){
    $("#emp_id").val(id);
    $("#emp_lname").val(emp_name);
    $("#emp_list").html("");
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//ademp_income_type 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#trans_date").val() == ""){
		alert("Transaction Date is required.");
		return false;
	}
	if($("#emp_id").val() == ""){
		alert("Employee is required.");
		return false;
	}
	if($("#income_type_id").val() == ""){
		alert("Income Type is required.");
		return false;
	}

	if($("#effective_date_from").val() == ""){
		alert("Effective Date From is required.");
		return false;
	}

    if($("#effective_date_to").val() == ""){
		alert("Effective Date To is required.");
		return false;
	}

    if($("#income_amount").val() == "" || $("#income_amount").val() == "0" ){
		alert("Amount is required.");
		return false;
	}

    if($("#freq").val() == ""){
		alert("Frequency of Income is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_income_type_add.php',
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
	if($("#emp_id").val() == ""){
		alert("Employee is required.");
		return false;
	}
	if($("#income_type_id").val() == ""){
		alert("Income Type is required.");
		return false;
	}

	if($("#effective_date_from").val() == ""){
		alert("Effective Date From is required.");
		return false;
	}

    if($("#effective_date_to").val() == ""){
		alert("Effective Date To is required.");
		return false;
	}

    if($("#income_amount").val() == "" || $("#income_amount").val() == "0" ){
		alert("Amount is required.");
		return false;
	}

    if($("#freq").val() == ""){
		alert("Frequency of Income is required.");
		return false;
	}
	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_income_type_update.php',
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
	$("#emp_id").val("");
	$("#emp_lname").val("");
    $("#ref_no").val("");
	$("#income_type_id").val("");
    $("#trans_date").val("");
    $("#effective_date_from").val("");
	$("#effective_date_to").val("");
	$("#income_amount").val("0");
	$("#freq").val("0");
    $("#remarks").val("");
    $("#emp_list").html("");

    $("#message").html("");

	var now = new Date();
    var month = (now.getMonth() + 1);               
    var day = now.getDate();
    if (month < 10) 
        month = "0" + month;
    if (day < 10) 
        day = "0" + day;
    var today = now.getFullYear() + '-' + month + '-' + day;
    $('#trans_date').val(today);
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_income_type_search.php',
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
		"&table=emp_income_type";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//ademp_income_type 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#emp_id").val(data.emp_id);
			$("#income_type_id").val(data.income_type_id);
			$("#ref_no").val(data.ref_no);
            $("#trans_date").val(data.trans_date);
			$("#effective_date_from").val(data.effective_date_from);
			$("#effective_date_to").val(data.effective_date_to);
			$("#income_amount").val(data.income_amount);
			$("#freq").val(data.freq);

            $("#remarks").val(data.remarks);
            emp_after_select(data.emp_id);
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
		}
	});
}

function emp_after_select(id){
    
    var params = "id=" + id +
		"&table=emp";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
            $("#emp_lname").val(data.lname + ", " + data.fname);
		}
	});
}
function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=emp_income_type";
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
