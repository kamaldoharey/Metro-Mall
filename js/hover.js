function dimImage(b) {
	document.getElementById("tab-" + b).style.opacity = 0.3;
}

function undimImage(b) {
	document.getElementById("tab-" + b).style.opacity = 1;
}

function highlightName(x) {
	document.getElementById("evof" + x).style.backgroundColor = "yellow";
}

function unhighlightName(kol) {
	
	document.getElementById("evof" + kol).style.backgroundColor = "white";
}

function showMore(){
	document.getElementById("more-text").style.display = "block";
	document.getElementById("read-more").style.display = "none";
}


