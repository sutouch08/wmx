<div class="row">
  <div class="page-wrap move-out" id="complete-box">
    <div class="nav-title nav-title-center">
      <div class="font-size-18 text-center">รายการที่ครบแล้ว</div>
      <span onclick="toggleCompleteBox()" style="position: absolute; right: 15px; cursor: pointer;"><i class="fa fa-times fa-lg"></i></span>
    </div>
    <div id="complete-list">
      <?php if (! empty($complete)) : ?>
        <?php $no = 1; ?>
        <?php foreach ($complete as $rs) : ?>
          <div class="col-xs-12 complete-item" id="complete-<?php echo $rs->id; ?>">
            <div class="width-100" style="padding: 3px 3px 3px 10px;">
              <div class="margin-bottom-3 pre-wrap"><?php echo $rs->barcode; ?></div>
              <div class="margin-bottom-3 pre-wrap"><?php echo $rs->product_code; ?></div>
              <div class="margin-bottom-3 pre-wrap hide-text"><?php echo $rs->product_name; ?></div>
              <div class="display-inline-block width-100">
                <span class="float-left font-size-11 width-15">จำนวน : </span>
                <input type="text" class="float-left font-size-11 text-label padding-0 width-15 text-center" id="order-qty-<?php echo $rs->id; ?>" value="<?php echo number($rs->qty); ?>" readonly />
                <span class="float-left font-size-11 width-15">จัดแล้ว : </span>
                <input type="text" class="float-left font-size-11 text-label padding-0 width-15 text-center" id="prepared-qty-<?php echo $rs->id; ?>" value="<?php echo number($rs->prepared); ?>" readonly />
                <span class="float-left font-size-11 width-15">คงเหลือ : </span>
                <input type="text" class="float-left font-size-11 text-label padding-0 width-15 text-center" id="balance-qty-<?php echo $rs->id; ?>" value="0" readonly />
              </div>
              <div class="margin-bottom-3 pre-wrap" style="padding-bottom: 10px; padding-right:25px;">Location : <?php echo $rs->from_zone; ?></div>
            </div>
            <button type="button" class="btn btn-mini btn-danger"
              style="position:absolute; top:5px; right:5px; border-radius:4px !important;"
              onclick="removeBuffer('<?php echo $order->code; ?>', '<?php echo $rs->product_code; ?>', '<?php echo $rs->id; ?>')">
              <i class="fa fa-trash"></i>
            </button>
          </div>
          <?php $no++; ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script id="complete-template" type="text/x-handlebars-template">
  <div class="col-xs-12 complete-item" id="complete-{{id}}">
    <div class="width-100" style="padding: 3px 3px 3px 10px;">
      <div class="margin-bottom-3 pre-wrap">{{barcode}}</div>
      <div class="margin-bottom-3 pre-wrap">{{product_code}}</div>
      <div class="margin-bottom-3 pre-wrap hide-text">{{product_name}}</div>
      <div class="display-inline-block width-100">
        <span class="float-left font-size-11 width-15">จำนวน : </span>
        <input type="text" class="float-left font-size-11 text-label padding-0 width-15 text-center" id="order-qty-{{id}}" value="{{qty}}" readonly />
        <span class="float-left font-size-11 width-15">จัดแล้ว : </span>
        <input type="text" class="float-left font-size-11 text-label padding-0 width-15 text-center" id="prepared-qty-{{id}}" value="{{prepared}}" readonly />
        <span class="float-left font-size-11 width-15">คงเหลือ : </span>
        <input type="text" class="float-left font-size-11 text-label padding-0 width-15 text-center" id="balance-qty-{{id}}" value="{{balance}}" readonly />
      </div>   
      <div class="margin-bottom-3 pre-wrap" style="padding-bottom: 10px; padding-right:25px;">Location : {{{from_zone}}}</div>
    </div>
    <button type="button" class="btn btn-mini btn-danger"
      style="position:absolute; top:5px; right:5px; border-radius:4px !important;"
      onclick="removeBuffer('{{order_code}}', '{{product_code}}', '{{id}}')">
    <i class="fa fa-trash"></i>
  </button>
  </div>
</script>