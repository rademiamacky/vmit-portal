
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//ademp_loan 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#trans_date").val() == ""){
		alert("Trans. Date is required.");
		return false;
	}
	if($("#emp_id").val() == ""){
		alert("Employee is required.");
		return false;
	}

	if($("#loan_type_id").val() == ""){
		alert("Loan Type is required.");
		return false;
	}

	if($("#effective_date_from").val() == ""){
		alert("Effectivity Date From is required.");
		return false;
	}

    if($("#effective_date_to").val() == ""){
		alert("Effectivity Date To is required.");
		return false;
	}

	if($("#ded_amount").val() == "" || $("#ded_amount").val() == "0" ){
		alert("CA/Loan Amount is required.");
		return false;
	}

    if($("#pay_terms").val() == ""){
		alert("Payment Terms is required.");
		return false;
	}

    if($("#freq").val() == ""){
		alert("Payment Frequency is required.");
		return false;
	}

	if($("#remarks").val() == ""){
		alert("Reason is required.");
		return false;
	}

	var remarks_ = $("#remarks").val();
	var remarks = remarks_.replace("&", "and");

	var reject_reason_ = $("#reject_reason").val();
	var reject_reason = reject_reason_.replace("&", "and");

	var params = $("#form_table").serialize();
	params += "&remarks=" + remarks;
	params += "&reject_reason=" + reject_reason;
	$.ajax({
		type: 'POST',
		url: 'emp_loan_add.php',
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
		alert("Trans. Date is required.");
		return false;
	}
	if($("#emp_id").val() == ""){
		alert("Employee is required.");
		return false;
	}

	if($("#loan_type_id").val() == ""){
		alert("Loan Type is required.");
		return false;
	}

	if($("#effective_date_from").val() == ""){
		alert("Effectivity Date From is required.");
		return false;
	}

    if($("#effective_date_to").val() == ""){
		alert("Effectivity Date To is required.");
		return false;
	}

	if($("#ded_amount").val() == "" || $("#ded_amount").val() == "0" ){
		alert("CA/Loan Amount is required.");
		return false;
	}

    if($("#pay_terms").val() == ""){
		alert("Payment Terms is required.");
		return false;
	}

    if($("#freq").val() == ""){
		alert("Payment Frequency is required.");
		return false;
	}

	if($("#remarks").val() == ""){
		alert("Reason is required.");
		return false;
	}

	var remarks_ = $("#remarks").val();
	var remarks = remarks_.replace("&", "and");

	var reject_reason_ = $("#reject_reason").val();
	var reject_reason = reject_reason_.replace("&", "and");
	
	var params = $("#form_table").serialize();
	params += "&remarks=" + remarks;
	params += "&reject_reason=" + reject_reason;

	$.ajax({
		type: 'POST',
		url: 'emp_loan_update.php',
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

function on_clear(){
	$("#id").val("");
	$("#emp_id").val("");
	$("#emp_lname").val("");
    
	$("#ref_no").val("");
    $("#trans_date").val("");
    $("#loan_type_id").val("");
	$("#effective_date_from").val("");
	$("#effective_date_to").val("");
	$("#ded_amount").val("0");
	$("#ded_amort").val("0");
	$("#pay_terms").val("");
	$("#freq").val("");

	$("#approved_by_id").val("");
	$("#approved_by_id2").val("");
	$("#date_app").val("");
	$("#date_app2").val("");

	$("#approved").val("");
	$("#approved2").val("");
	$("#reject").val("");
	$("#reject_by_id").val("");
	$("#reject_reason").val("");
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
		url: 'emp_loan_search.php',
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
	$("#emp_list").html("");
	var params = "id=" + id +
		"&table=emp_loan";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//ademp_loan 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#emp_id").val(data.emp_id);
			$("#loan_type_id").val(data.loan_type_id);
			$("#ref_no").val(data.ref_no);
            $("#trans_date").val(data.trans_date);
			$("#effective_date_from").val(data.effective_date_from);
			$("#effective_date_to").val(data.effective_date_to);
			$("#ded_amount").val(data.ded_amount);
			$("#ded_amort").val(data.ded_amort);
			$("#pay_terms").val(data.pay_terms);
			$("#freq").val(data.freq);

            $("#remarks").val(data.remarks);
            $("#approved_by_id").val(data.approved_by_id);
			$("#approved_by_id2").val(data.approved_by_id2);
			$("#date_app").val(data.date_app);
			$("#date_app2").val(data.date_app2);
			$("#approved").val(data.approved);
			$("#approved2").val(data.approved2);
			$("#reject").val(data.reject);
			$("#reject_by_id").val(data.reject_by_id);
			$("#reject_reason").val(data.reject_reason);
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
		"&table=emp_loan";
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
