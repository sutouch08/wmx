//--- พิมพ์ packing list แบบไม่มีบาร์โค้ด
function printOrder() {
  let code = $('#order_code').val();
  let url = `${BASE_URL}inventory/invoice/print_order/${code}`;
  let width = 800;
  let height = 900;
  let left = (window.innerWidth - width) / 2;
  window.open(url, '_blank', `width=${width}, height=${height}, left=${left}, scrollbars=yes`);
}

//--- พิมพ์ packing list แบบมีบาร์โค้ด
function printOrderBarcode() {
  let code = $('#order_code').val();
  let url = `${BASE_URL}inventory/invoice/print_order/${code}/barcode`;
  let width = 800;
  let height = 900;
  let left = (window.innerWidth - width) / 2;
  window.open(url, '_blank', `width=${width}, height=${height}, left=${left}, scrollbars=yes`);
}

function printOrderSheet() {
  let code = $('#order_code').val();
  let url = `${BASE_URL}orders/orders/print_order_sheet/${code}`;
  let width = 800;
  let height = 900;
  let left = (window.innerWidth - width) / 2;
  window.open(url, '_blank', `width=${width}, height=${height}, left=${left}, scrollbars=yes`);
}

function printOrderSheetBarcode(){
  let code = $('#order_code').val();
  let url = `${BASE_URL}orders/orders/print_order_sheet/${code}/barcode`;
  let width = 800;
  let height = 900;
  let left = (window.innerWidth - width) / 2;
  window.open(url, '_blank', `width=${width}, height=${height}, left=${left}, scrollbars=yes`);
}
