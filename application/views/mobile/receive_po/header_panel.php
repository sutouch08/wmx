<div class="filter-pad move-out" id="header-panel">
  <div class="nav-title nav-title-center">
  	<div class="text-center"><?php echo $doc->code; ?></div>
  	<span class="close-nav-btn" onclick="toggleHeader()"><i class="fa fa-times"></i></span>
  </div>
  <div class="page-wrap">
    <div class="row">
      <div class="col-xs-4 fi">
        <label>Document No.</label>
        <input type="text" class="form-control input-lg" id="code" value="<?php echo $doc->code; ?>" readonly />
      </div>
      <div class="col-xs-4 fi">
        <label>Document date</label>
        <input type="text" class="form-control input-lg text-center" value="<?php echo thai_date($doc->date_add); ?>" readonly />
      </div>
      <div class="col-xs-4 fi">
        <label>Posting date</label>
        <input type="text" class="form-control input-lg text-center" value="<?php echo empty($doc->shipped_date) ? NULL : thai_date($doc->shipped_date); ?>" readonly />
      </div>
      <div class="col-xs-12 fi">
        <label>Vender</label>
        <input type="text" class="form-control input-lg" value="<?php echo $doc->vender_code; ?> | <?php echo $doc->vender_name; ?>" readonly />
      </div>
      <div class="col-xs-6 fi">
        <label>Po No.</label>
        <input type="text" class="form-control input-lg" value="<?php echo $doc->po_code; ?>" readonly />
      </div>
      <div class="col-xs-6 fi">
        <label>ERP Ref.</label>
        <input type="text" class="form-control input-lg" value="<?php echo $doc->po_ref; ?>" readonly />
      </div>
      <div class="col-xs-6 fi">
        <label>Invoice</label>
        <input type="text" class="form-control input-lg" value="<?php echo $doc->invoice_code; ?>" readonly />
      </div>
      <div class="col-xs-6 fi">
        <label>Warehouse</label>
        <input type="text" class="form-control input-lg" value="<?php echo $doc->warehouse_code; ?>" readonly />
      </div>
      <div class="col-xs-12 fi">
        <label>Bin Location</label>
        <input type="text" class="form-control input-lg" value="<?php echo empty($zone) ? NULL : $zone->name; ?>" readonly />
      </div>
      <div class="col-xs-12 fi">
        <label>Remark</label>
        <textarea class="form-control input-lg" readonly><?php echo $doc->remark; ?></textarea>
      </div>
    </div>
  </div>
</div>
