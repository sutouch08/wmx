$("#fromDate").datepicker({
  dateFormat:'dd-mm-yy',
  onClose:function(sd){
    $("#toDate").datepicker('option', 'minDate', sd);
  }
});


$("#toDate").datepicker({
  dateFormat:'dd-mm-yy',
  onClose:function(sd){
    $("#fromDate").datepicker('option', 'maxDate', sd);
  }
});

$("#shipFromDate").datepicker({
  dateFormat:'dd-mm-yy',
  onClose:function(sd){
    $("#shipToDate").datepicker('option', 'minDate', sd);
  }
});


$("#shipToDate").datepicker({
  dateFormat:'dd-mm-yy',
  onClose:function(sd){
    $("#shipFromDate").datepicker('option', 'maxDate', sd);
  }
});
