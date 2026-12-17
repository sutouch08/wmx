<?php $this->load->view('include/header'); ?>
<div class="row">
  <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 padding-5 padding-top-5">
    <h3 class="title"><?php echo $this->title; ?></h3>
  </div>
  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 padding-5 text-right">
    <button type="button" class="btn btn-white btn-success top-btn" onclick="doExport()"><i class="fa fa-file-excel-o"></i>&nbsp; Export CSV</button>
  </div>
</div>
<hr />
<form id="searchForm" method="post" action="<?php echo current_url(); ?>">
  <div class="row">
    <div class="col-lg-1-harf col-md-1-harf col-sm-1-harf col-xs-6 padding-5">
      <label>เลขที่เอกสาร</label>
      <input type="text" class="form-control input-sm text-center search-box" name="reference" id="reference" value="<?php echo $reference; ?>" />
    </div>
    <div class="col-lg-1-harf col-md-1-harf col-sm-1-harf col-xs-6 padding-5">
      <label>รหัสสินค้า</label>
      <input type="text" class="form-control input-sm text-center search-box" name="product_code" id="product-code" value="<?php echo $product_code; ?>" />
    </div>
    <div class="col-lg-3-harf col-md-1-harf col-sm-1-harf col-xs-6 padding-5">
      <label>รหัสคลัง</label>
      <select class="form-control input-sm filter" name="warehouse_code" id="warehouse-code">
        <option value="all">ทั้งหมด</option>
        <?php echo select_warehouse($warehouse_code); ?>
      </select>
    </div>
    <div class="col-lg-1-harf col-md-1-harf col-sm-1-harf col-xs-6 padding-5">
      <label>รหัสโซน</label>
      <input type="text" class="form-control input-sm text-center search-box" name="zone_code" id="zone-code" value="<?php echo $zone_code; ?>" />
    </div>
    <div class="col-lg-2 col-md-3 col-sm-3 col-xs-6 padding-5">
      <label>วันที่</label>
      <div class="input-daterange input-group">
        <input type="text" class="form-control input-sm width-50 text-center from-date" name="from_date" id="fromDate" value="<?php echo $from_date; ?>" readonly/>
        <input type="text" class="form-control input-sm width-50 text-center" name="to_date" id="toDate" value="<?php echo $to_date; ?>" readonly/>
      </div>
    </div>
    <div class="col-lg-1 col-md-1-harf col-sm-1-harf col-xs-3 padding-5">
      <label class="display-block not-show">search</label>
      <button type="button" class="btn btn-xs btn-primary btn-block" onclick="getSearch()">Search</button>
    </div>
    <div class="col-lg-1 col-md-1-harf col-sm-1-harf col-xs-3 padding-5">
      <label class="display-block not-show">reset</label>
      <button type="button" class="btn btn-xs btn-warning btn-block" onclick="clearFilter()">Reset</button>
    </div>
  </div>
  <input type="hidden" name="search" value="1" />
  <input type="hidden" name="form" value="1" />
</form>
<hr class="margin-top-15" />
<?php echo $this->pagination->create_links(); ?>
<div class="row">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 padding-5 table-responsive">
    <table class="table table-striped table-medium border-1" style="min-width:820px;">
      <thead>
        <tr>
          <th class="fix-width-40">#</th>
          <th class="fix-width-120">เลขที่เอกสาร</th>
          <th class="min-width-150">รหัสสินค้า</th>
          <th class="fix-width-80">รหัสคลัง</th>
          <th class="fix-width-150">รหัสโซน</th>
          <th class="fix-width-80 text-right">เข้า</th>
          <th class="fix-width-80 text-right">ออก</th>
          <th class="fix-width-150 text-center">วันที่</th>
        </tr>
      </thead>
      <tbody>
        <?php if (! empty($data)) : ?>
          <?php $no = intval($this->uri->segment($this->segment)) +1; ?>
          <?php foreach ($data as $rs) : ?>
            <tr>
              <td class="text-center no"><?php echo number($no); ?></td>
              <td><?php echo $rs->reference; ?></td>
              <td><?php echo $rs->product_code; ?></td>
              <td><?php echo $rs->warehouse_code; ?></td>
              <td><?php echo $rs->zone_code; ?></td>
              <td class="text-right"><?php echo ac_format($rs->move_in); ?></td>
              <td class="text-right"><?php echo ac_format($rs->move_out); ?></td>
              <td class="text-center"><?php echo thai_date($rs->date_upd, TRUE); ?></td>
            </tr>
            <?php $no++; ?>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="8" class="text-center"> -- ไม่พบข้อมูล --</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<form id="export-form" method="post" action="<?php echo $this->home; ?>/export_filter">
  <input type="hidden" name="token" id="token" value="" />
  <input type="hidden" name="filter" id="filter" value="" />
</form>

<script>
  $('#warehouse-code').select2();
</script>
<script src="<?php echo base_url(); ?>scripts/inventory/movement/movement.js?v=<?php echo date('Ymd'); ?>"></script>

<?php $this->load->view('include/footer'); ?>