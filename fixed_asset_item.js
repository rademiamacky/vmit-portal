$(document).ready(function(){		
	on_new();		
	$("#loading").hide();
	$("#loading2").hide();
	//setup_button_events("fixed_asset_item", fixed_asset_item, fixed_asset_itemUI);
	$("#btn_search").click(on_search);
	$("#btn_search").click();
	$("#btn_new_search").click(on_new_search);
	$("#btn_new").click(on_new);
	$("#btn_add").click(on_add);
	$("#btn_update").click(on_update);
	$("#btn_delete").click(on_delete);

	$('#files').on('change', function(){
		$("#loading").show();
		var files = $('#files').prop('files');
		var form_data = new FormData();
	
		for (var i = 0; i < files.length; i++) {
			form_data.append('files[]', files[i]);
		}
		var fixed_asset_item_id = $("#id").val();
    	form_data.append('fixed_asset_item_id', fixed_asset_item_id);
		$.ajax({
			url: 'fixed_asset_item_upload.php', // point to server-side PHP script 
			dataType: 'json',  // what to expect back from the PHP script, if anything
			cache: false,
			contentType: false,
			processData: false,
			data: form_data,                         
			type: 'post',
			success: function(data){
				data.forEach(function(item) {
					fixed_asset_item_images_add(item.filename, item.file_desc);
				});
			}
		}); 
	});

	$('#files2').on('change', function() {
		$("#loading2").show();
		var files = $('#files2').prop('files');
		var form_data = new FormData();
		
		// Define allowed file types and maximum file size
		var allowedExtensions = /(\.docx|\.doc|\.jpg|\.jpeg|\.png|\.xls|\.xlsx|\.pdf)$/i;
		var maxSizeMB = 5; // Maximum file size in MB
		var maxSizeBytes = maxSizeMB * 1024 * 1024; // Convert MB to bytes
		var invalidFiles = [];
		var oversizedFiles = [];
		
		// Validate file types and sizes
		for (var i = 0; i < files.length; i++) {
			var file = files[i];
			var fileName = file.name;
			var fileSize = file.size;
	
			// Check file extension
			if (!allowedExtensions.exec(fileName)) {
				invalidFiles.push(fileName);
				continue;
			}
	
			// Check file size
			if (fileSize > maxSizeBytes) {
				oversizedFiles.push(fileName);
				continue;
			}
			
			// Append valid files to FormData
			form_data.append('files[]', file);
		}
		
		// Display alerts if there are invalid or oversized files
		if (invalidFiles.length > 0) {
			alert('Invalid file types: ' + invalidFiles.join(', '));
			$("#loading2").hide();
			return; // Stop further execution
		}
	
		if (oversizedFiles.length > 0) {
			alert('Files exceeding the size limit of ' + maxSizeMB + 'MB: ' + oversizedFiles.join(', '));
			$("#loading2").hide();
			return; // Stop further execution
		}
		
		var fixed_asset_item_docs_id = $("#fixed_asset_item_docs_id2").val();
		form_data.append('fixed_asset_item_docs_id', fixed_asset_item_docs_id);
	
		$.ajax({
			url: 'fixed_asset_item_docs_files_upload.php', // Point to server-side PHP script
			dataType: 'json',  // Expect JSON response
			cache: false,
			contentType: false,
			processData: false,
			data: form_data,
			type: 'post',
			success: function(data) {
				if (Array.isArray(data)) {
					data.forEach(function(item) {
						// Process the response if needed
						fixed_asset_item_docs_file_add(item.filename, item.file_desc, fixed_asset_item_docs_id);
					});
					
				} else {
					alert('Unexpected response format.');
				}
			},
			error: function(jqXHR, textStatus, errorThrown) {
				alert('Upload failed: ' + textStatus + ' - ' + errorThrown);
			},
			complete: function() {
				$("#loading2").hide(); // Hide loading indicator when done
				alert("Files successfully uploaded!");
				$('#files2').val("");
			}
		});
	});
	
	
	


	// Get the modal
	var modal = document.getElementById("docsModal");
	var modal2 = document.getElementById("uploadModal");
	// Get the <span> element that closes the modal
	var span = document.getElementsByClassName("close")[0];
	var span2 = document.getElementsByClassName("close2")[0];
	// When the user clicks on <span> (x), close the modal
	span.onclick = function() {
	modal.style.display = "none";
	}
	span2.onclick = function() {
		modal2.style.display = "none";
		}
	var btn = document.getElementById("btn_open_docs");
	btn.onclick = function() {
		on_clear_fixed_item_asset_docs();
		modal.style.display = "block";

		
	}
	// When the user clicks anywhere outside of the modal, close it
	window.onclick = function(event) {
		if (event.target == modal) {
			modal.style.display = "none";
		}else if (event.target == modal2) {
			modal2.style.display = "none";
		}
	} 

	$("#btn_new_fixed_asset_item_docs").click(on_clear_fixed_item_asset_docs);
	$("#btn_add_fixed_asset_item_docs").click(on_add_fixed_item_asset_docs);
	$("#btn_update_fixed_asset_item_docs").click(on_update_fixed_item_asset_docs);
	
});

function uploadFiles(id){
	$("#loading2").hide();
	var modal2 = document.getElementById("uploadModal");
	var span2 = document.getElementsByClassName("close2")[0];
	$("#fixed_asset_item_docs_id2").val(id);
	modal2.style.display = "block";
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
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adfixed_asset_item 030316 for bootstrap tabs
		}
	});
}

function on_add(){
	if($("#asset_name").val() == ""){
		alert("Name is required.");
		return false;
	}
	if($("#fixed_asset_cat_id").val() == ""){
		alert("Asset Category is required.");
		return false;
	}

	if($("#brand").val() == ""){
		alert("Brand is required.");
		return false;
	}

	if($("#model").val() == ""){
		alert("Model is required.");
		return false;
	}

	if($("#subsidiary_id").val() == ""){
		alert("Business Unit is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_add.php',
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
	if($("#asset_name").val() == ""){
		alert("Name is required.");
		return false;
	}
	if($("#fixed_asset_cat_id").val() == ""){
		alert("Asset Category is required.");
		return false;
	}

	if($("#brand").val() == ""){
		alert("Brand is required.");
		return false;
	}

	if($("#model").val() == ""){
		alert("Model is required.");
		return false;
	}

	if($("#subsidiary_id").val() == ""){
		alert("Business Unit is required.");
		return false;
	}

	var params = $("#form_table").serialize();
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_update.php',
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
	$('#acquisition_date').val('');
	$('#purchase_cost').val('');
	$('#engine_cnt').val('');
	$('#useful_life_years').val('');
	$('#form_table' + ' input:text').val('');
	$('#form_table' + ' select').val('');
	$('#form_table' + ' textarea').val('');
	$('#form_table' + ' input').prop('checked',false);
	$('#form_table' + ' #message').html('');

	fixed_asset_item_images_list();
	fixed_asset_item_docs_list();
}


function on_search(){
	$("#div_result").html("<img src='../assets/img/loading.gif' style='width:15%' />");

	var params = $("#form_search").serialize();
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_search.php',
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
		"&table=fixed_asset_item";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			$('.nav-tabs a[href="#tab_2"]').tab('show');//adfixed_asset_item 030316 for bootstrap tabs
			data = JSON.parse(data);
			$("#id").val(data.id);
			$("#fixed_asset_cat_id").val(data.fixed_asset_cat_id);
			$("#asset_code").val(data.asset_code);
			$("#asset_name").val(data.asset_name);
			$("#serial_no").val(data.serial_no);
			$("#brand").val(data.brand);
			$("#model").val(data.model);
			$("#color").val(data.color);
			$("#acquisition_date").val(data.acquisition_date);
			$("#purchase_cost").val(data.purchase_cost);
			$("#useful_life_years").val(data.useful_life_years);
			$("#asset_location_id").val(data.asset_location_id);
			$("#employee_id").val(data.employee_id);
			$("#subsidiary_id").val(data.subsidiary_id);
			$("#account_to").val(data.account_to);
			$("#vendor_id").val(data.vendor_id);
			$("#plate_no").val(data.plate_no);
			$("#owner_name").val(data.owner_name);
			$("#orig_owner_name").val(data.orig_owner_name);
			$("#cr_address").val(data.cr_address);
			$("#series").val(data.series);
			$("#year_model").val(data.year_model);
			$("#engine_no").val(data.engine_no);
			$("#pass_insured_name").val(data.pass_insured_name);
			$("#pass_insured_from").val(data.pass_insured_from);
			$("#pass_insured_to").val(data.pass_insured_to);
			$("#pass_insured_cost").val(data.pass_insured_cost);
			$("#compre_insured_name").val(data.compre_insured_name);
			$("#compre_insured_from").val(data.compre_insured_from);
			$("#compre_insured_to").val(data.compre_insured_to);
			$("#compre_insured_cost").val(data.compre_insured_cost);
			$("#official_no_boat").val(data.official_no_boat);
			$("#owner_name_boat").val(data.owner_name_boat);
			$("#orig_owner_name_boat").val(data.orig_owner_name_boat);
			$("#address_boat").val(data.address_boat);
			$("#type_boat").val(data.type_boat);
			$("#hull_material").val(data.hull_material);
			$("#place_built").val(data.place_built);
			$("#year_built").val(data.year_built);
			$("#length_mtr").val(data.length_mtr);
			$("#breadth_mtr").val(data.breadth_mtr);
			$("#depth_mtr").val(data.depth_mtr);
			$("#engine_cnt").val(data.engine_cnt);
			$("#kw_cnt").val(data.kw_cnt);
			$("#remarks").val(data.remarks);
			$("#btn_add").hide();
			$("#btn_update").show();
			$("#btn_delete").show();
			fixed_asset_item_images_list();
			fixed_asset_item_docs_list();
		}
	});
}

function on_delete(){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + $("#id").val() +
		"&table=fixed_asset_item";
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

/***IMAGES***/
function fixed_asset_item_images_list(){
	var params = "fixed_asset_item_id=" + $("#id").val();
	$("#fixed_asset_item_images_div").html("<img src='images/ajax30x30.gif' />");
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_images_list.php',
		data: params,
		success: function(data){
			$("#fixed_asset_item_images_div").html(data);
		}
	});
}

function fixed_asset_item_images_add(filename, file_desc){
	var params = "filename=" + filename + "&file_desc=" + file_desc + "&fixed_asset_item_id=" + $("#id").val();
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_images_add.php',
		data: params,
		success: function(data){
			//data = JSON.parse(data);
			
			//$("#loading").hide("");
			//$("#files").val("");
			//fixed_asset_item_images_list();
		}
	});
}

function fixed_asset_item_images_delete(id){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + id +
		"&table=fixed_asset_item_images";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			fixed_asset_item_images_list();
		}
	});
}

/*** DOCS ***/
function on_clear_fixed_item_asset_docs(){
	$("#form_item_docs #fixed_asset_item_docs_id").val("");
	$("#form_item_docs #asset_docs_idx").val("");
	$("#form_item_docs #docs_as_of").val("");
	$("#form_item_docs #docs_expire").val("");
	$("#form_item_docs #renew_type").val("");
	$("#form_item_docs #filename").val("");
	$("#form_item_docs #file_desc").val("");
	$("#form_item_docs #result_docs").html("");
	$("#form_item_docs #btn_add_fixed_asset_item_docs").show();
	$("#form_item_docs #btn_update_fixed_asset_item_docs").hide();
	$("#form_item_docs #btn_delete_fixed_asset_item_docs").hide();
	$("#form_item_docs #files").val("");
	$("#loading2").hide();
}

function on_add_fixed_item_asset_docs(){
	if($("#asset_docs_idx").val() == ""){
		alert("Document Type is required.");
		return false;
	}
	var params = $("#form_item_docs").serialize();
	params +=  "&fixed_asset_item_id=" + $("#id").val();
	
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_docs_add.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			if(data.success){
				$("#result_docs").html("<div class='alert alert-success'>"+data.message+"</div>");
				$("#btn_add_fixed_asset_item_docs").hide();
				
			}else{
				$("#result_docs").html("<div class='alert alert-danger'>"+data.message+"</div>");
			}
			fixed_asset_item_docs_list();
		}
	});
}

function fixed_asset_item_docs_list(){
	var params = "fixed_asset_item_id=" + $("#id").val();
	$("#fixed_asset_item_docs_div").html("<img src='images/ajax30x30.gif' />");
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_docs_list.php',
		data: params,
		success: function(data){
			$("#fixed_asset_item_docs_div").html(data);
		}
	});
}

function fixed_asset_item_docs_select(id){
	// Get the modal
	var modal = document.getElementById("docsModal");
	// Get the <span> element that closes the modal
	var span = document.getElementsByClassName("close")[0];
	// When the user clicks on <span> (x), close the modal
	span.onclick = function() {
	modal.style.display = "none";
	}
	// When the user clicks anywhere outside of the modal, close it
	window.onclick = function(event) {
		if (event.target == modal) {
			modal.style.display = "none";
		}
	} 

	var params = "id=" + id +
		"&table=fixed_asset_item_docs";
	$.ajax({
		type: 'POST',
		url: 'php/select.php',
		data: params,
		success: function(data){
			data = JSON.parse(data);
			$("#fixed_asset_item_docs_id").val(data.id);
			$("#asset_docs_idx").val(data.asset_docs_id);
			$("#docs_as_of").val(data.docs_as_of);
			$("#docs_expire").val(data.docs_expire);
			$("#renew_type").val(data.renew_type);
			$("#filename").val(data.filename);
			$("#file_desc").val(data.file_desc);
			$("#loading2").hide();
			$("#btn_add_fixed_asset_item_docs").hide();
			$("#btn_update_fixed_asset_item_docs").show();
			modal.style.display = "block";
		}
	});
}

function fixed_asset_item_docs_delete(id){
	if (!confirm("Delete this record?")) return;
	var params = "id=" + id +
		"&table=fixed_asset_item_docs";
	$.ajax({
		type: 'POST',
		url: 'php/delete.php',
		data: params,
		success: function(data){
			fixed_asset_item_docs_list();
		}
	});
}

function on_update_fixed_item_asset_docs(){
	if($("#asset_docs_idx").val() == ""){
		alert("Document Type is required.");
		return false;
	}
	var params = $("#form_item_docs").serialize();
	params +=  "&fixed_asset_item_id=" + $("#id").val();
	params +=  "&year_built=" + $("#collapseTwo #year_built").val();
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_docs_update.php',
		data: params,
		success: function(data){
		
			data = JSON.parse(data);
			if(data.success){
				$("#result_docs").html("<div class='alert alert-success'>"+data.message+"</div>");
				$("#btn_add_fixed_asset_item_docs").hide();
				
			}else{
				$("#result_docs").html("<div class='alert alert-danger'>"+data.message+"</div>");
			}
			fixed_asset_item_docs_list();
		}
	});
}

function fixed_asset_item_docs_file_add(filename, file_desc, fixed_asset_item_docs_id){
	var params = "filename=" + filename + "&file_desc=" + file_desc + "&fixed_asset_item_docs_id=" + fixed_asset_item_docs_id;
	$.ajax({
		type: 'POST',
		url: 'fixed_asset_item_docs_files_add.php',
		data: params,
		success: function(data){
			
			//data = JSON.parse(data);
			
			//$("#loading").hide("");
			//$("#files").val("");
			//fixed_asset_item_images_list();
		}
	});
}