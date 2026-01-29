
$(document).ready(function(){		
	on_new();		

	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);
	$("#btn_view").click(function(){
		window.location.href = "emp_leave_type_cred_view.php";
	});
    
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//ademp_leave_type_cred 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#emp_id").val() == ""){
		alert("Employee is required.");
		return false;
	}
	if($("#leave_type_id").val() == ""){
		alert("Leave Type is required.");
		return false;
	}

	if($("#leave_year").val() == ""){
		alert("Year is required.");
		return false;
	}

    if($("#leave_credits").val() == "" || $("#leave_credits").val() == "0" ){
		alert("Leave Credit is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_leave_type_cred_add.php',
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
	if($("#emp_id").val() == ""){
		alert("Employee is required.");
		return false;
	}
	if($("#leave_type_id").val() == ""){
		alert("Leave Type is required.");
		return false;
	}

	if($("#leave_year").val() == ""){
		alert("Year is required.");
		return false;
	}

    if($("#leave_credits").val() == "" || $("#leave_credits").val() == "0" ){
		alert("Leave Credit is required.");
		return false;
	}
	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_leave_type_cred_update.php',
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
    
	$("#leave_type_id").val("");
    $("#leave_year").val("");
    $("#leave_credits").val("0");
    $("#remarks").val("");
    $("#emp_list").html("");

    $("#message").html("");
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_leave_type_cred_search.php',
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
		"&table=emp_leave_type_cred";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//ademp_leave_type_cred 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#emp_id").val(data.emp_id);
			$("#leave_type_id").val(data.leave_type_id);
			$("#leave_year").val(data.leave_year);
            $("#leave_credits").val(data.leave_credits);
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
		"&table=emp_leave_type_cred";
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
