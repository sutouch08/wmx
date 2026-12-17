$('#fromDate').datepicker({
  dateFormat:'dd-mm-yy',
  onClose: (sd) => {
    $('#toDate').datepicker('option', 'minDate', sd);
  }
});

$('#toDate').datepicker({
  dateFormat:'dd-mm-yy',
  onClose: (sd) => {
    $('#fromDate').datepicker('option', 'maxDate', sd);
  }
});


function doExport() {
  let token = genUid();
  let filter = {
    'reference' : $('#reference').val().trim(),
    'product_code' : $('#product-code').val().trim(),
    'warehouse_code' : $('#warehouse-code').val(),
    'zone_code' : $('#zone-code').val().trim(),
    'from_date' : $('#fromDate').val().trim(),
    'to_date' : $('#toDate').val().trim()
  };

  $('#token').val(token);
  $('#filter').val(JSON.stringify(filter));
  get_download(token);
  $('#export-form').submit();
}
