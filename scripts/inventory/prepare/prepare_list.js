
function clearProcessFilter() {
  $.get(`${HOME}clear_filter`, function(){ viewProcess(); });
}


$("#fromDate").datepicker({
  dateFormat: 'dd-mm-yy',
  onClose: function(sd){
    $("#toDate").datepicker("option", "minDate", sd);
  }
});


$("#toDate").datepicker({
  dateFormat: 'dd-mm-yy',
  onClose: function(sd){
    $("#fromDate").datepicker("option", "maxDate", sd);
  }
});

$("#fromDueDate").datepicker({
  dateFormat: 'dd-mm-yy',
  onClose: function(sd){
    $("#toDueDate").datepicker("option", "minDate", sd);
  }
});


$("#toDueDate").datepicker({
  dateFormat: 'dd-mm-yy',
  onClose: function(sd){
    $("#fromDueDate").datepicker("option", "maxDate", sd);
  }
});
