let width = 800;
let height = 900;
let left = (window.innerWidth - width) / 2;
let prop = `width=${width}, height=${height}, left=${left}, scrollbars=yes`;


function printAddress(order_code) {
	let url = `${BASE_URL}masters/address/print_address_sheet/${order_code}`;
	window.open(url, "_blank", prop);
}

function printAddressEng(order_code) {
	let url = `${BASE_URL}masters/address/print_address_sheet/${order_code}/en`;
	window.open(url, "_blank", prop);
}


