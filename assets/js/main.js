var pickerOpts = {
	dateFormat: 'yy-mm-dd',
	changeMonth: true,
	changeYear: true,
	yearRange: "-100:+100"
};

function reset_fields(form_id){
	$('#' + form_id + ' #id').val('');
	$('#' + form_id + ' input:text').val('');
	$('#' + form_id + ' select').val('');
	$('#' + form_id + ' textarea').val('');
	$('#' + form_id + ' input').prop('checked',false);
	$('#' + form_id + ' #login_name').html('');
	$('#' + form_id + ' #last_update').html('');
}

function formatted_date(date){
	var formatted = '';
	
	formatted = date.substr(5, 2) + '/' +
		date.substr(8, 2) + '/' +
		date.substr(0, 4);
	return formatted;
}

function valid_login(user, password){
	if (user == '') {
		alert('Please enter log in name.');
		return false;
	}
	if (password == '') {
		alert('Please enter your password.');
		return false;
	}
	return true;
}

function remove_commas(number){
	number = number.replace(",", "");
	return number;
}

/************ CRUD FUNCTIONS *******************/

function setup_button_events(table, bizobject, bizobjectUI){
	$("#btn_new").click(
		function (){
			reset_fields("form_" + table);
			bizobject.new_id();
			$("#message").html("");
			$("#btn_add").show();
			$("#btn_update").hide();
			$("#btn_delete").hide();
		});
	$("#btn_new_" + table).click(
		function (){
			reset_fields("form_" + table);
			bizobject.new_id();
			$("#message").html("");
			$('.nav-tabs a[href="#details"]').tab('show');//added 030316 for bootstrap tabs

			$("#btn_add").show();
			$("#btn_update").hide();
			$("#btn_delete").hide();
		});

	$("#btn_add").click(
		function(){
			if (!bizobjectUI)
				bizobjectUI = new BizObjectUI(bizobject);

			bizobjectUI.setFields();
			bizobject.add(table + "_add.php");
		});	

	$("#btn_update").click(
		function(){
			if (!bizobjectUI)
				bizobjectUI = new BizObjectUI(bizobject);
			bizobjectUI.setFields();
			bizobject.update(table + "_update.php");
		});
		
	$("#btn_delete").click(
		function(){
			if (!confirm("Delete this record?")) return;
			bizobject.delete();
		});

	$("#btn_search").click(
		function (){
			return on_search(table, bizobject);
		});
	bizobject.new_id();	
	$("#btn_new").click();	
	$("#btn_update").hide();
	$("#btn_delete").hide();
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
function on_search(table, bizobject){
	$("#browse_div").html("<img src='./images/ajax30x30.gif'/>");
	var params = $("#form_" + table + "_search").serialize();
	$.ajax({
		type: "POST",
		url: table + "_search.php",
		data: params,
		success: function(data){
			$("#browse_div").html(data);

			set_edit_link_event(bizobject);
			$("#result_" + table).html("");
			$("#btn_next").click(browse_next);
			$("#btn_prev").click(browse_prev);
		}
	});
}
function set_edit_link_event(bizobject){
	$(".edit_link").click(function (){
		$("#id").val(this.id);
		bizobject.data["id"] = $("#id").val();
		bizobject.select();
		$("#btn_add").hide();

		$('.nav-tabs a[href="#details"]').tab('show');//added 030316 for bootstrap tabs
	});
}
function is_valid(form_id, fields, field_labels){
	for (var i = 0; i < fields.length; i++){
		if ($("#" + form_id + " #" + fields[i]).val() == ""){ 
			alert(field_labels[i] + " is required."); 
			return false; 
		}
	}
	return true;
}
function show_save_result(bizobject){
	if (bizobject.saved)
		$("#message").html("<div class='alert alert-success col-lg-12'>" + bizobject.message + "</div>");
	else
		$("#message").html("<div class='alert alert-danger col-lg-12'>" + bizobject.message + "</div>");
	$("#btn_search").click();
}

/************ END OF CRUD FUNCTIONS *******************/

/* from some punk in the net */
function format_number(pnumber,decimals){
    if (isNaN(pnumber)) { return 0};
    if (pnumber=='') { return 0};
    var snum = new String(pnumber);
    var sec = snum.split('.');
    var whole = parseFloat(sec[0]);
    var result = '';
    if(sec.length > 1){
        var dec = new String(sec[1]);
        dec = String(parseFloat(sec[1])/Math.pow(10,(dec.length - decimals)));
        dec = String(whole + Math.round(parseFloat(dec))/Math.pow(10,decimals));
        var dot = dec.indexOf('.');
        if(dot == -1){
            dec += '.';
            dot = dec.indexOf('.');
        }
        while(dec.length <= dot + decimals) { dec += '0'; }
        result = dec;
    } else{
        var dot;
        var dec = new String(whole);
        dec += '.';
        dot = dec.indexOf('.');
        while(dec.length <= dot + decimals) { dec += '0'; }
        result = dec;
    }
    return result;
}

function addCommas(nStr)
{
	  nStr += '';
	  x = nStr.split('.');
	  x1 = x[0];
	  x2 = x.length > 1 ? '.' + x[1] : '';
	  var rgx = /(\d+)(\d{3})/;
	  while (rgx.test(x1)) {
		x1 = x1.replace(rgx, '$1' + ',' + '$2');
	  }
	  return x1 + x2;
}

