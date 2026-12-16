
function goDetail(code){
  window.location.href = HOME + 'view_detail/'+ code;
}

$("#fromDate").datepicker({
  dateFormat: 'dd-mm-yy',
  onClose: function (sd) {
    $("#toDate").datepicker("option", "minDate", sd);
  }
});


$("#toDate").datepicker({
  dateFormat: 'dd-mm-yy',
  onClose: function (sd) {
    $("#fromDate").datepicker("option", "maxDate", sd);
  }
});

$('#shipFromDate').datepicker({
  dateFormat: 'dd-mm-yy',
  onClose: function (sd) {
    $("#shipToDate").datepicker("option", "minDate", sd);
  }
});

$('#shipToDate').datepicker({
  dateFormat: 'dd-mm-yy',
  onClose: function (sd) {
    $("#shipFromDate").datepicker("option", "maxDate", sd);
  }
});

//--- ไปหน้ารายละเอียดออเดอร์
function goDetail(code) {
  let viewPort = window.innerWidth;
  let width = 1250;
  let height = 800;
  let center = (viewPort - width) / 2;
  let top = 100;
  let target = HOME + 'view_detail/' + code + '?nomenu';

  window.open(target, "_blank", `width=${width}, height=${height}, left=${center}, top=${top}, scrollbars=yes`);
}
