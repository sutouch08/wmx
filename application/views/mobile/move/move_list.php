<?php $this->load->view('include/header_mobile'); ?>
<?php $this->load->view('mobile/move/filter'); ?>
<div id="navbar" class="navbar navbar-default">
  <div class="navbar-container" id="navbar-container">
    <div class="navbar-header" id="title"><?php echo $this->title; ?></div>
  </div>
</div>
<div class="row">
  <div class="page-wrap">
    <?php $no = 1; ?>
    <?php $whs = []; ?>
    <?php if (! empty($data)) : ?>
      <?php foreach ($data as $rs) : ?>
        <?php $whsName = empty($whs[$rs->warehouse_code]) ? $this->warehouse_model->get_name($rs->warehouse_code) : $whs[$rs->warehouse_code]; ?>
        <?php if (empty($whs[$rs->warehouse_code])) $whs[$rs->warehouse_code] = $whsName; ?>
        <?php $func = $rs->status == 'P' ? "goEdit('{$rs->code}')" : "viewDetail('{$rs->code}')"; ?>
        <div class="list-block <?php echo status_color($rs->status); ?>" onclick="<?php echo $func; ?>">
          <div class="list-link">
            <div class="list-link-inner width-100">
              <div class="margin-right-10 no"><?php echo $no; ?></div>
              <div class="width-100">
                <span class="display-flex"><?php echo $rs->code; ?> &nbsp;&nbsp; - &nbsp;&nbsp; <?php echo status_text($rs->status); ?></span>
                <span class="display-flex">
                  <span class="float-left width-50">วันที่ : <?php echo thai_date($rs->date_add, FALSE, '/'); ?></span>
                  <span class="float-left width-50">User : <?php echo $rs->user; ?></span>
                </span>
                <span class="display-flex">คลัง : <?php echo $whsName; ?></span>
              </div>
            </div>
          </div>
        </div>
        <?php $no++; ?>
      <?php endforeach; ?>
      <?php else : ?>
      <div class="list-block">
        <div class="list-link">
          <div class="list-link-inner width-100">
            <div class="width-100">
              <span class="display-block text-center">ไม่พบรายการ</span>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="paginater">
  <div class="paginater-toggle"><i class="fa fa-angle-up fa-lg"></i></div>
  <?php echo $this->pagination->create_links(); ?>
</div>

<?php $this->load->view('mobile/move/list_menu'); ?>

<script src="<?php echo base_url(); ?>scripts/mobile/move/move.js?v=<?php echo date('YmdH'); ?>"></script>

<?php $this->load->view('include/footer_mobile'); ?>