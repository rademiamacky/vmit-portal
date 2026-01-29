
$(document).ready(function(){		
	on_new();		

	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);

    
    if($("#rad_reg_ot").click(function(){
        if(document.getElementById('rad_reg_ot').checked) {
            check_radio("rad_reg_ot");
        }
    }));
    if($("#rad_res_day").click(function(){
        if(document.getElementById('rad_res_day').checked) {
            check_radio("rad_res_ot");
        }
    }));
    if($("#rad_reg_hol").click(function(){
        if(document.getElementById('rad_reg_hol').checked) {
            check_radio("rad_reg_hol");
        }
    }));
    if($("#rad_spc_hol").click(function(){
        if(document.getElementById('rad_spc_hol').checked) {
            check_radio("rad_spc_hol");
        }
    }));
    if($("#rad_dbl_hol").click(function(){
        if(document.getElementById('rad_dbl_hol').checked) {
            check_radio("rad_dbl_hol");
        }
    }));
      
});

function check_radio(radio_type){
    if(radio_type == "rad_reg_ot"){
        $("#reg_ot").val("Y");
        $("#res_day").val("N");
        $("#reg_hol").val("N");
        $("#spc_hol").val("N");
        $("#dbl_hol").val("N");
    }else  if(radio_type == "rad_res_ot"){
        $("#reg_ot").val("N");
        $("#res_day").val("Y");
        $("#reg_hol").val("N");
        $("#spc_hol").val("N");
        $("#dbl_hol").val("N");
    }else  if(radio_type == "rad_reg_hol"){
        $("#reg_ot").val("N");
        $("#res_day").val("N");
        $("#reg_hol").val("Y");
        $("#spc_hol").val("N");
        $("#dbl_hol").val("N");
    }else  if(radio_type == "rad_spc_hol"){
        $("#reg_ot").val("N");
        $("#res_day").val("N");
        $("#reg_hol").val("N");
        $("#spc_hol").val("Y");
        $("#dbl_hol").val("N");
    }else  if(radio_type == "rad_dbl_hol"){
        $("#reg_ot").val("N");
        $("#res_day").val("N");
        $("#reg_hol").val("N");
        $("#spc_hol").val("N");
        $("#dbl_hol").val("Y");
    }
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adot_type 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#code_ot_type").val() == ""){
		alert("Code is required.");
		return false;
	}
	if($("#name_ot_type").val() == ""){
		alert("Name is required.");
		return false;
	}

	if($("#rate_ot").val() == "" || $("#rate_ot").val() == "0"){
		alert("Max Amount is required.");
		return false;
	}

    
	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'ot_type_add.php',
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
	if($("#code_ot_type").val() == ""){
		alert("Code is required.");
		return false;
	}
	if($("#name_ot_type").val() == ""){
		alert("Name is required.");
		return false;
	}

	if($("#rate_ot").val() == "" || $("#rate_ot").val() == "0"){
		alert("Max Amount is required.");
		return false;
	}
	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'ot_type_update.php',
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
	$("#code_ot_type").val("");
	$("#name_ot_type").val("");
	$("#rate_ot").val(0);
    $("#reg_ot").val("N");
    $("#reg_hol").val("N");
    $("#spc_hol").val("N");
    $("#dbl_hol").val("N");
    $("#res_day").val("N");
    $('input:radio[name=day_type]').each(function () { $(this).prop('checked', false); });
    $("#message").html("");
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'ot_type_search.php',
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
		"&table=ot_type";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adot_type 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#code_ot_type").val(data.code_ot_type);
			$("#name_ot_type").val(data.name_ot_type);
			$("#rate_ot").val(data.rate_ot);
            $("#reg_ot").val(data.reg_ot);
            $("#reg_hol").val(data.reg_hol);
            $("#spc_hol").val(data.spc_hol);
            $("#dbl_hol").val(data.dbl_hol);
            $("#res_day").val(data.res_day);
            if(data.reg_ot == "Y"){
                $("#rad_reg_ot").prop("checked", true);
                $("#rad_res_day").prop("checked", false);
                $("#rad_reg_hol").prop("checked", false);
                $("#rad_spc_hol").prop("checked", false);
                $("#rad_dbl_hol").prop("checked", false);
            }else if(data.res_day == "Y"){
                $("#rad_reg_ot").prop("checked", false);
                $("#rad_res_day").prop("checked", true);
                $("#rad_reg_hol").prop("checked", false);
                $("#rad_spc_hol").prop("checked", false);
                $("#rad_dbl_hol").prop("checked", false);
            }else if(data.reg_hol == "Y"){
                $("#rad_reg_ot").prop("checked", false);
                $("#rad_res_day").prop("checked", false);
                $("#rad_reg_hol").prop("checked", true);
                $("#rad_spc_hol").prop("checked", false);
                $("#rad_dbl_hol").prop("checked", false);
            }else if(data.spc_hol == "Y"){
                $("#rad_reg_ot").prop("checked", false);
                $("#rad_res_day").prop("checked", false);
                $("#rad_reg_hol").prop("checked", false);
                $("#rad_spc_hol").prop("checked", true);
                $("#rad_dbl_hol").prop("checked", false);
            }else if(data.dbl_hol == "Y"){
                $("#rad_reg_ot").prop("checked", false);
                $("#rad_res_day").prop("checked", false);
                $("#rad_reg_hol").prop("checked", false);
                $("#rad_spc_hol").prop("checked", false);
                $("#rad_dbl_hol").prop("checked", true);
            }
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=ot_type";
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