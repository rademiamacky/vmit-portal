var ul = $('#upload ul');

function preview_photo(file_name){
	$("#filename").val(file_name);
	if($("#img_type").val() == "header1"){
		$("#header_logo1").val(file_name);
		$("#img_header_logo1").attr('src',"scanned_files/"+file_name);
		//alert("compman-erp/scanned_files/"+file_name);
	}else if($("#img_type").val() == "header2"){
		$("#header_logo2").val(file_name);
		$("#img_header_logo2").attr('src',"scanned_files/"+file_name);
		//alert("compman-erp/scanned_files/"+file_name);
	}else if($("#img_type").val() == "header3"){
		$("#header_logo3").val(file_name);
		$("#img_header_logo3").attr('src',"scanned_files/"+file_name);
		//alert("compman-erp/scanned_files/"+file_name);
	}else if($("#img_type").val() == "main_feature"){
		$("#main_feature").val(file_name);
		$("#img_main_feature").attr('src',"scanned_files/"+file_name);
		//alert("compman-erp/scanned_files/"+file_name);
	}else if($("#img_type").val() == "side_logo1"){
		$("#side_logo1").val(file_name);
		$("#img_side_logo1").attr('src',"scanned_files/"+file_name);
		//alert("compman-erp/scanned_files/"+file_name);
	}else if($("#img_type").val() == "side_logo2"){
		$("#side_logo2").val(file_name);
		$("#img_side_logo2").attr('src',"scanned_files/"+file_name);
		//alert("compman-erp/scanned_files/"+file_name);
	}
	
	//$('#photo_preview_modal').html("<img src='./student_photos/" +file_name+ "'  width='150px' height='150px'/>");
	//$('#photo_preview_div').html("<img src='./student_photos/" +file_name+ "'  width='150px' height='150px'/>");
	
}

$('#drop a').click(function(){
	// Simulate a click on the file input button
	// to show the file browser dialog
	$(this).parent().find('input').click();
});

// Initialize the jQuery File Upload plugin
$('#upload').fileupload({
	
	// This element will accept file drag/drop uploading
	dropZone: $('#drop'),

	// This function is called when a file is added to the queue;
	// either via the browse button, or via drag/drop:
	add: function (e, data) {

		var tpl = $('<div class="working"><p></p><span></span></div>');

		preview_photo(data.files[0].name);

		// Append the file name and file size
		//tpl.find('p').html("<img src='../photos/" + data.files[0].name + "' />");

		// Add the HTML to the UL element
		data.context = tpl.appendTo(ul);

		// Initialize the knob plugin
		tpl.find('input').knob();

		// Listen for clicks on the cancel icon
		tpl.find('span').click(function(){

			if(tpl.hasClass('working')){
				jqXHR.abort();
			}

			tpl.fadeOut(function(){
				tpl.remove();
			});

		});

		// Automatically upload the file once it is added to the queue
		var jqXHR = data.submit();
	},

	progress: function(e, data){

		// Calculate the completion percentage of the upload
		var progress = parseInt(data.loaded / data.total * 100, 10);

		// Update the hidden input field and trigger a change
		// so that the jQuery knob plugin knows to update the dial
		data.context.find('input').val(progress).change();

		if(progress == 100){
			data.context.removeClass('working');
		}
	},

	fail:function(e, data){
		// Something has gone wrong!
		data.context.addClass('error');
	}

});


// Prevent the default action when a file is dropped on the window
$(document).on('drop dragover', function (e) {
	e.preventDefault();
});

// Helper function that formats the file sizes
function formatFileSize(bytes) {
	if (typeof bytes !== 'number') {
		return '';
	}

	if (bytes >= 1000000000) {
		return (bytes / 1000000000).toFixed(2) + ' GB';
	}

	if (bytes >= 1000000) {
		return (bytes / 1000000).toFixed(2) + ' MB';
	}

	return (bytes / 1000).toFixed(2) + ' KB';
}
