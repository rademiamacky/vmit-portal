function BizObjectUI(bizobject, callback){
	this.bizobject = bizobject;
	this.form_id = "";
	if (callback) callback();
}

BizObjectUI.prototype.edit = function (callback){

	var bizobject = this.bizobject;
	for(var key in bizobject.data){
		if (this.form_id != ""){
			if (document.getElementById(key))
				$("#" + this.form_id + " " + "#" + key).val(bizobject.data[key]);
			if (document.getElementById("is_" + key))
				$("#" + this.form_id + " " + "#is_" + key).prop("checked", (bizobject.data[key] == "Y"));
		}else{
			if (document.getElementById(key))
				$("#" + key).val(bizobject.data[key]);
			if (document.getElementById("is_" + key))
				$("#is_" + key).prop("checked", (bizobject.data[key] == "Y"));
		}
	}

	if (callback)
		callback();
}

BizObjectUI.prototype.show = function (callback){
	
	var bizobject = this.bizobject;
	for(var key in bizobject.data){
		if (this.form_id != ""){
			if (document.getElementById(key))
				$("#" + this.form_id + " " + "#" + key).html(bizobject.data[key]);
			if (document.getElementById("is_" + key))
				$("#" + this.form_id + " " + "#is_" + key).prop("checked", (bizobject.data[key] == "Y"));
		}else{
			if (document.getElementById(key))
				$("#" + key).html(bizobject.data[key]);
			if (document.getElementById("is_" + key))
				$("#is_" + key).prop("checked", (bizobject.data[key] == "Y"));
		}
	}

	if (callback)
		callback();
	
}

BizObjectUI.prototype.form = function (container_id, callback){
	
	var bizobject = this.bizobject;
	for(var key in bizobject.data){
		if (key == 'id')
			$(container_id).append("<input type='hidden' id='" + key + "' name='" + key + "' class='" + key + "' /><br/>");
		else
			$(container_id).append("<label>" + key + "</label>" +
				"<input type='text' id='" + key + "' name='" + key + "' class='" + key + "' /><br/>");
	}

	if (callback)
		callback();
	
}

BizObjectUI.prototype.setFields = function (callback){

	var bizobject = this.bizobject;
	for(var key in bizobject.data){
		if (document.getElementById(key))
			bizobject.data[key] = $("#" + key).val();
	}
	
	if (callback) callback();
}
