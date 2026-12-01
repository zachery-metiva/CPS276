"use strict";

let names = {};

names.init = function(){
	document.getElementById('addName').addEventListener('click', names.addName);
	document.getElementById('clearNames').addEventListener('click', names.clearNames);
	names.displayNames();
};

names.parseJson = async function(response){
	const raw = await response.text();
	console.log("PHP response:", raw);
	return JSON.parse(raw);
};

names.clearNames = async function(){
	document.getElementById('msg').innerHTML = "";
	try {
		const response = await fetch('php/clearNames.php');
		const json = await names.parseJson(response);
		if(json.masterstatus === 'error'){
			document.getElementById('msg').innerHTML = json.msg;
			names.displayNames();
		} else {
			document.getElementById('msg').innerHTML = json.msg;
			document.getElementById('flname').value = "";
			names.displayNames();
		}
	} catch (error) {
		console.error('Error:', error);
	}
};

names.addName = async function(){
	let data = {};
	document.getElementById('displayNames').innerHTML = "";
	document.getElementById('msg').innerHTML = "";
	if(document.getElementById('flname').value === ""){
		document.getElementById('msg').innerHTML = "You must enter a name";
		return;
	}

	data.name = document.getElementById('flname').value;
	data = JSON.stringify(data);

	try {
		const response = await fetch('php/addName.php', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json'
			},
			body: data
		});
		const json = await names.parseJson(response);
		if(json.masterstatus === 'error'){
			document.getElementById('msg').innerHTML = json.msg;
			names.displayNames();
		} else {
			document.getElementById('msg').innerHTML = json.msg;
			document.getElementById('flname').value = "";
			names.displayNames();
		}
	} catch (error) {
		console.error('Error:', error);
	}
};

names.displayNames = async function(){
	document.getElementById('msg').innerHTML = "";
	try {
		const response = await fetch('php/displayNames.php');
		const json = await names.parseJson(response);
		if(json.masterstatus === 'error'){
			document.getElementById('msg').innerHTML = json.msg;
		} else {
			document.getElementById('displayNames').innerHTML = json.names;
			document.getElementById('flname').value = "";
		}
	} catch (error) {
		console.error('Error:', error);
	}
};

names.init();
