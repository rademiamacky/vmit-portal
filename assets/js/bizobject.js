function BizObject(table, callback){
	this.table = table;
	this.data = new Object();
	this.saved = false;
	this.message = "";
	this.browse_html = "";
	this.browse_file = "";
	this.browse_filter = "";
	
	var bizobject = this;
	var params = "table=" + this.table;
	$.ajax({
		type: "POST",
		url: "./php/bizobject.php",
		data: params,
		success: function(data){
			var result = data.split("|");
			for (var i = 0; i < result.length; i++){
				bizobject.data[result[i]] = "";
			}
			
			if (callback) callback();
		}
	});
}

BizObject.prototype.next = function(offset){
	var params = "table=" + this.table + "&offset=" + offset;
	var bizobject = this;
	$.ajax({
		type: "POST",
		url: "./php/next.php",
		data: params,
		success: function(data){
			try{
				bizobject.data = JSON.parse(data);
				bizobject.after_next();
			}catch(exception){
				
			}
		}
	});
	
}

BizObject.prototype.after_next = function(){}

BizObject.prototype.new_id = function (){
	var bizobject = this;
	$.ajax({
		type: "POST",
		url: "./php/new_id.php",
		data: null,
		success: function(data){
			bizobject.data["id"] = data;
			bizobject.after_new();
		}
	});
}

BizObject.prototype.after_new = function(){}

BizObject.prototype.is_valid = function(){ return false; }

BizObject.prototype.add = function(add_file){
	if (!this.is_valid()){
		return;
	}
	
	var params = "";
	for(var key in this.data){
		params += key + "=" + this.data[key] + "&"; 
	}
	params += "table=" + this.table;
	if (add_file == '')
		add_file = "./php/add.php";
	
	var bizobject = this;	
	$.ajax({
		type: "POST",
		url: add_file,
		data: params,
		success: function(data){
			alert(data);
			data = JSON.parse(data);
			bizobject.saved = data.success;
			bizobject.message = data.message;
			bizobject.after_add();
		}
	});
}

BizObject.prototype.after_add = function(){ }

BizObject.prototype.update = function(update_file){
	if (!this.is_valid()){
		return;
	}
	var params = "";
	for(var key in this.data){
		params += key + "=" + this.data[key] + "&"; 
	}
	params += "table=" + this.table;
	if (update_file == '')
		update_file = "./php/update.php";
	
	var bizobject = this;	
	$.ajax({
		type: "POST",
		url: update_file,
		data: params,
		success: function(data){
		data = JSON.parse(data);
			bizobject.saved = data.success;
			bizobject.message = data.message;
			bizobject.after_update();
		}
	});
}

BizObject.prototype.after_update = function(){}

BizObject.prototype.delete = function(delete_file){
	var params = "id=" + this.data["id"] + "&table=" + this.table;
	if (delete_file == '')
		delete_file = "./php/delete.php";
	
	var bizobject = this;	
	$.ajax({
		type: "POST",
		url: "./php/delete.php",
		data: params,
		success: function(data){
			data = JSON.parse(data);
			bizobject.saved = data.success;
			bizobject.message = data.message;
			bizobject.after_delete();
		}
	});
}

BizObject.prototype.after_delete = function(){}

BizObject.prototype.select = function(){
	var params = "table=" + this.table + "&id=" + this.data["id"];
	var bizobject = this;
	$.ajax({
		type: "POST",
		url: "./php/select.php",
		data: params,
		success: function(data){
			try{
				bizobject.data = JSON.parse(data);
				bizobject.after_select();
			}catch(exception){
				
			}
		}
	});
}

BizObject.prototype.after_select = function(){}

BizObject.prototype.browse = function (output_div, fields, labels, after_browse, query_file){

	var bizobject = this;
	var table = this.table;
	var w_link = 'N';
	if (after_browse)
		w_link = 'Y';

	$(output_div).html("<img src='../images/ajax30x30.gif'/>");
	var params = "table=" + table + "&fields=" + fields + "&labels=" + labels +
		"&w_link=" + w_link + "&query_file=" + query_file;
	
	$.ajax({
		type: "POST",
		url: "./php/browse.php",
		data: params,
		success: function(data){
			$(output_div).html(data);
			
			after_browse();
		}
	});
}

BizObject.prototype.after_browse = function(){}