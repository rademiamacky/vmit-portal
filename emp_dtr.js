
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
    $('#files').on('change', function(){
		$("#uploading").html("<img src='../assets/img/loading.gif' />");
		var file_data = $('#files').prop('files')[0];   
      	var form_data = new FormData();       
      	form_data.append('file', file_data);           
      	$.ajax({
          url: 'upload_to_dtr_pics.php', // point to server-side PHP script 
          dataType: 'text',  // what to expect back from the PHP script, if anything
          cache: false,
          contentType: false,
          processData: false,
          data: form_data,                         
          type: 'post',
          success: function(php_script_response){
          	  $("#filename").val(php_script_response);
              $("#uploading").html("Uploaded File<br/><a href='../emp-portal/dtr_pics/"+php_script_response+"' target='_blank'>"+php_script_response+"</a>");
              $("#delete").show();
          }
       }); 
	});

	$('#files2').on('change', function(){
		$("#uploading2").html("<img src='../assets/img/loading.gif' />");
		var file_data = $('#files2').prop('files')[0];   
      	var form_data = new FormData();       
      	form_data.append('file', file_data);           
      	$.ajax({
          url: 'upload_to_dtr_pics.php', // point to server-side PHP script 
          dataType: 'text',  // what to expect back from the PHP script, if anything
          cache: false,
          contentType: false,
          processData: false,
          data: form_data,                         
          type: 'post',
          success: function(php_script_response){
          	  $("#filename2").val(php_script_response);
              $("#uploading2").html("Uploaded File<br/><a href='../emp-portal/dtr_pics/"+php_script_response+"' target='_blank'>"+php_script_response+"</a>");
              $("#delete2").show();
          }
       }); 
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//ademp_dtr 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#emp_id").val() == ""){
		alert("Employee is required.");
		return false;
	}
	if($("#dtr_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#am_in").val() == ""){
		alert("Time In is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_dtr_add.php',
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
	if($("#dtr_date").val() == ""){
		alert("Date is required.");
		return false;
	}
	if($("#am_in").val() == ""){
		alert("Time In is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_dtr_update.php',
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
    $("#dtr_date").val("");
    $("#shift_id").val("");
	$("#am_in").val("");
    $("#pm_out").val("");
    $("#hrs_late").val("0");
	$("#hrs_ut").val("0");
	$("#ip_address").val("");
	$("#location_log").val("");
    $("#filename").val("");
	$("#filename2").val("");
    $("#emp_list").html("");
    $("#uploading").html("");
	$("#uploading2").html("");
    $("#message").html("");
    $("#delete").hide();
	$("#delete2").hide();

	var now = new Date();
    var month = (now.getMonth() + 1);               
    var day = now.getDate();
    if (month < 10) 
        month = "0" + month;
    if (day < 10) 
        day = "0" + day;
    var today = now.getFullYear() + '-' + month + '-' + day;
    $('#dtr_date').val(today);
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'emp_dtr_search.php',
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
		"&table=emp_dtr";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//ademp_dtr 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#emp_id").val(data.emp_id);
			$("#dtr_date").val(data.dtr_date);
			$("#am_in").val(data.am_in);
            $("#pm_out").val(data.pm_out);
			$("#hrs_late").val(data.hrs_late);
			$("#hrs_ut").val(data.hrs_ut);
			$("#ip_address").val(data.ip_address);
			$("#location_log").val(data.location_log);
            $("#filename").val(data.filename);
            if(data.filename != ""){
                $("#uploading").html("Uploaded File<br/><a href='../emp-portal/dtr_pics/"+data.filename+"' target='_blank'>"+data.filename+"</a>");
                $("#delete").show();
            }else{
                $("#uploading").html("");
                $("#delete").hide();
            }
			$("#filename2").val(data.filename2);
            if(data.filename != ""){
                $("#uploading2").html("Uploaded File<br/><a href='../emp-portal/dtr_pics/"+data.filename2+"' target='_blank'>"+data.filename2+"</a>");
                $("#delete2").show();
            }else{
                $("#uploading2").html("");
                $("#delete2").hide();
            }
            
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
		"&table=emp_dtr";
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

function delete_file2(){
	$("#uploading2").html("");
	$("#filename2").val("");
	$("#delete2").hide();
}