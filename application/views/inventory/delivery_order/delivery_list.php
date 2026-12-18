<?php $this->load->view('include/header'); ?>
<div class="row">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 padding-5">
    <h3 class="title"><?php echo $this->title; ?></h3>
  </div>
</div>
<hr />
<form id="searchForm" method="post" action="<?php echo current_url(); ?>">
  <div class="row">
    <div class="col-lg-1-harf col-md-2 col-sm-3 col-xs-6 padding-5">
      <label>Order No.</label>
      <input type="text" class="form-control input-sm search-box" name="code" value="<?php echo $code; ?>" />
    </div>

    <div class="col-lg-1-harf col-md-2 col-sm-3 col-xs-6 padding-5">
      <label>SO No.</label>
      <input type="text" class="form-control input-sm search-box" name="so_no" value="<?php echo $so_no; ?>" />
    </div>

    <div class="col-lg-1-harf col-md-2 col-sm-3 col-xs-6 padding-5">
      <label>MKP No.</label>
      <input type="text" class="form-control input-sm search-box" name="reference" value="<?php echo $reference; ?>" />
    </div>

    <div class="col-lg-1-harf col-md-2 col-sm-3 col-xs-6 padding-5">
      <label>ลูกค้า</label>
      <input type="text" class="form-control input-sm search-box" name="customer" value="<?php echo $customer; ?>" />
    </div>

    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-6 padding-5">
      <label>Online</label>
      <select class="form-control input-sm filter" name="is_online">
        <option value="all">ทั้งหมด</option>
        <option value="1" <?php echo $is_online == '1' ? 'selected' : ''; ?>>Online</option>
        <option value="0" <?php echo $is_online == '0' ? 'selected' : ''; ?>>Offline</option>
      </select>
    </div>
    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 padding-5">
      <label>รูปแบบ</label>
      <select class="form-control input-sm filter" name="role" id="role">
        <option value="all">ทั้งหมด</option>
        <option value="S" <?php echo $role == 'S' ? 'selected' : ''; ?>>WO</option>
        <option value="P" <?php echo $role == 'P' ? 'selected' : ''; ?>>WS</option>
        <option value="U" <?php echo $role == 'U' ? 'selected' : ''; ?>>WU</option>
        <option value="L" <?php echo $role == 'L' ? 'selected' : ''; ?>>WL</option>
        <option value="N" <?php echo $role == 'N' ? 'selected' : ''; ?>>WT</option>
        <option value="C" <?php echo $role == 'C' ? 'selected' : ''; ?>>WC</option>
        <option value="T" <?php echo $role == 'T' ? 'selected' : ''; ?>>WQ</option>
        <option value="Q" <?php echo $role == 'Q' ? 'selected' : ''; ?>>WV</option>
        <option value="W" <?php echo $role == 'W' ? 'selected' : ''; ?>>WW</option>
      </select>
    </div>

    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6 padding-5">
      <label>Channels</label>
      <select class="form-control input-sm filter" name="channels" id="channels">
        <option value="all">ทั้งหมด</option>
        <?php echo select_channels($channels); ?>
      </select>
    </div>

    <div class="col-lg-2 col-md-3 col-sm-3 col-xs-6 padding-5">
      <label>Shop Name</label>
      <select class="form-control input-sm filter" name="shop_id" id="shop_id">
        <option value="all">ทั้งหมด</option>
        <?php echo select_shop_name($shop_id); ?>
      </select>
    </div>

    <div class="col-lg-3 col-md-2 col-sm-5 col-xs-6 padding-5">
      <label>คลังสินค้า</label>
      <select class="form-control input-sm filter" id="warehouse" name="warehouse">
        <option value="all">ทั้งหมด</option>
        <?php echo select_sell_warehouse($warehouse); ?>
      </select>
    </div>

    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-6 padding-5">
      <label>Hold</label>
      <select class="form-control input-sm filter" name="is_hold">
        <option value="all">ทั้งหมด</option>
        <option value="1" <?php echo is_selected($is_hold, '1'); ?>>Yes</option>
        <option value="0" <?php echo is_selected($is_hold, '0'); ?>>No</option>
      </select>
    </div>
    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-6 padding-5">
      <label>Canceled</label>
      <select class="form-control input-sm filter" name="is_cancled">
        <option value="all">ทั้งหมด</option>
        <option value="1" <?php echo is_selected($is_cancled, '1'); ?>>Yes</option>
        <option value="0" <?php echo is_selected($is_cancled, '0'); ?>>No</option>
      </select>
    </div>
    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-6 padding-5">
      <label>Dispatch</label>
      <select class="form-control input-sm filter" name="dispatch">
        <option value="all">ทั้งหมด</option>
        <option value="1" <?php echo is_selected($dispatch, '1'); ?>>Yes</option>
        <option value="0" <?php echo is_selected($dispatch, '0'); ?>>No</option>
      </select>
    </div>

    <div class="col-lg-2 col-md-2-harf col-sm-3 col-xs-6 padding-5">
      <label>วันที่</label>
      <div class="input-daterange input-group width-100">
        <input type="text" class="form-control input-sm width-50 text-center from-date" name="from_date" id="fromDate" value="<?php echo $from_date; ?>" />
        <input type="text" class="form-control input-sm width-50 text-center" name="to_date" id="toDate" value="<?php echo $to_date; ?>" />
      </div>
    </div>

    <div class="col-lg-2 col-md-2-harf col-sm-3 col-xs-6 padding-5">
      <label>วันที่จัดส่ง</label>
      <div class="input-daterange input-group width-100">
        <input type="text" class="form-control input-sm width-50 text-center from-date" name="ship_from_date" id="shipFromDate" value="<?php echo $ship_from_date; ?>" />
        <input type="text" class="form-control input-sm width-50 text-center" name="ship_to_date" id="shipToDate" value="<?php echo $ship_to_date; ?>" />
      </div>
    </div>

    <div class="col-lg-1 col-md-1-harf col-sm-1-harf col-xs-3 padding-5">
      <label class="display-block not-show">X</label>
      <button type="button" class="btn btn-xs btn-primary btn-block" onclick="getSearch()"><i class="fa fa-search"></i> Search</button>
    </div>

    <div class="col-lg-1 col-md-1-harf col-sm-1-harf col-xs-3 padding-5">
      <label class="display-block not-show">X</label>
      <button type="button" class="btn btn-xs btn-warning btn-block" onclick="clearFilter()"><i class="fa fa-retweet"></i> Reset</button>
    </div>
  </div>
  <input type="hidden" name="search" value="1" />
</form>
<hr class="margin-top-15">

<?php echo $this->pagination->create_links(); ?>
<div class="row">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 padding-5 table-responsive">
    <table class="table table-striped table-medium border-1" style="min-width:1150px;">
      <thead>
        <tr>
          <th class="fix-width-60"></th>
          <th class="fix-width-40 text-center">#</th>
          <th class="fix-width-70">วันที่</th>
          <th class="fix-width-70">วันที่จัดส่ง</th>
          <th class="fix-width-110">Order No.</th>
          <th class="fix-width-150">MKP No.</th>
          <th class="fix-width-150">SO No.</th>
          <th class="fix-width-150">ช่องทางขาย</th>
          <th class="min-width-200">ลูกค้า</th>
          <th class="fix-width-100 text-right">ยอดเงิน</th>
          <th class="fix-width-20"></th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($orders)) : ?>
          <?php $no = $this->uri->segment(4) + 1; ?>
          <?php $ch = get_channels_array(); ?>
          <?php foreach ($orders as $rs) : ?>
            <?php $bg = $rs->is_hold ? 'background-color:#fde4e4;' : ''; ?>
            <?php $code = $rs->is_cancled == 1 ? '<span title="ถูกยกเลิกบน platform">' . $rs->code . '<span class="font-size-10 margin-left-5 red">CN</span></span>' : $rs->code; ?>
            <tr id="row-<?php echo $rs->code; ?>" style="<?php echo $bg; ?>">
              <td class="middle">
                <button type="button" class="btn btn-minier btn-info" title="รายละเอียด" onclick="goDetail('<?php echo $rs->code; ?>')"><i class="fa fa-eye"></i></button>
                <?php if ($this->pm->can_add or $this->pm->can_edit) : ?>
                  <button type="button" class="btn btn-minier btn-primary" title="เปิดบิล" onclick="confirmBill('<?php echo $rs->code; ?>')"><i class="fa fa-file-text"></i></button>
                <?php endif; ?>
              </td>
              <td class="middle text-center"><?php echo $no; ?></td>
              <td class="middle"><?php echo thai_date($rs->date_add); ?></td>
              <td class="middle"><?php echo (empty($rs->shipped_date) ? "" : thai_date($rs->shipped_date, FALSE)); ?></td>
              <td class="middle"><a href="javascript:viewOrderDetail('<?php echo $rs->code; ?>')"><?php echo $code; ?></a></td>
              <td class="middle"><?php echo $rs->reference; ?></td>
              <td class="middle"><?php echo $rs->so_no; ?></td>
              <td class="middle" style="padding:0px !important;">
                <?php if (!empty($rs->channels_code) && isset($ch[$rs->channels_code ?? ''])) : ?>
                  <input type="text" class="form-control input-xs text-label" style="font-size:11px !important;" value="<?php echo $ch[$rs->channels_code]; ?>" readonly>
                <?php endif; ?>               
              </td>
              <td class="middle" style="padding:0px !important;">
                <input type="text" class="form-control input-xs text-label" style="font-size:11px !important;" value="<?php echo $rs->customer_code . " : " . $rs->customer_name; ?>" readonly>
              </td>
              <td class="middle text-right"><?php echo ($rs->doc_total <= 0 ? number($this->orders_model->get_order_total_amount($rs->code), 2) : number($rs->doc_total, 2)); ?></td>
              <td></td>
            </tr>
            <?php $no++; ?>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="11" class="text-center">--- ไม่พบรายการ ---</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  $('#user').select2();
  $('#role').select2();
  $('#channels').select2();
  $('#warehouse').select2();

  function confirmBill(order_code) {
    load_in();
    $.ajax({
      url: HOME + 'confirm_order',
      type: 'POST',
      cache: 'false',
      data: {
        'order_code': order_code
      },
      success: function(rs) {
        load_out();
        var rs = $.trim(rs);
        if (rs == 'success') {
          swal({
            title: 'Success',
            type: 'success',
            timer: 1000
          });

          $('#row-' + order_code).remove();

        } else {
          swal('Error!', rs, 'error');
        }
      }
    });
  }
</script>
<script src="<?php echo base_url(); ?>scripts/inventory/bill/bill.js?v=<?php echo date('Ymd'); ?>"></script>
<script src="<?php echo base_url(); ?>scripts/inventory/bill/bill_list.js?v=<?php echo date('Ymd'); ?>"></script>

<?php $this->load->view('include/footer'); ?>