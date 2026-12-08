<div class="row">
  <div class="page-wrap" id="detail-table">
    <?php if (! empty($details)) : ?>
      <?php $channels = get_channels_array(); ?>
      <?php $no = 1; ?>
      <?php $totalQty = 0; ?>
      <?php $totalShipped = 0; ?>
      <?php foreach ($details as $rs) : ?>
        <?php $channels_name = empty($channels[$rs->channels_code]) ? NULL : $channels[$rs->channels_code]; ?>
        <div class="list-block dispatch-row" data-id="<?php echo $rs->id; ?>" id="dispatch-<?php echo $rs->id; ?>">
          <div class="list-link">
            <div class="list-link-inner width-100">
              <div class="display-inline-block width-100">
                <div class="float-left width-50"><input type="text" class="font-size-16 text-label padding-0" value="No. : <?php echo $rs->order_code; ?>" readonly /></div>
                <div class="float-left width-50"><input type="text" class="font-size-16 text-label padding-0" value="Ref : <?php echo $rs->reference; ?>" readonly /></div>
                <div class="float-left width-50"><input type="text" class="font-size-16 text-label padding-0" value="Channels : <?php echo $channels_name; ?>" readonly /></div>
                <div class="float-left width-50">Boxes :
                  <input type="number" class="font-size-16 text-label padding-0 fix-width-40 text-right" id="carton-qty-<?php echo $rs->id; ?>" data-id="<?php echo $rs->id; ?>" value="<?php echo $rs->carton_qty; ?>" readonly />
                  &nbsp;/&nbsp;
                  <input type="number" class="font-size-16 text-label padding-0 fix-width-40" id="carton-shipped-<?php echo $rs->id; ?>" data-id="<?php echo $rs->id; ?>" value="<?php echo $rs->carton_shipped; ?>" readonly />
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php $no++; ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>


<script id="row-template" type="text/x-handlebars-template">
  <div class="list-block dispatch-row" data-id="{{id}}" id="dispatch-{{id}}">
    <div class="list-link" >
      <div class="list-link-inner width-100">
        <div class="margin-right-10 no" id="no-{{id}}"></div>
        <div class="display-inline-block width-100">
          <div class="dispatch-row">
            <div class="float-left width-50"><input type="text" class="font-size-16 text-label padding-0" value="No. : {{order_code}}" readonly /></div>
            <div class="float-left width-50"><input type="text" class="font-size-16 text-label padding-0" value="Ref : {{reference}}" readonly /></div>
            <div class="float-left width-50"><input type="text" class="font-size-16 text-label padding-0" value="Channels : {{channels}}" readonly /></div>
            <div class="float-left width-50">Boxes :
              <input type="number" class="font-size-16 text-label padding-0 fix-width-40 text-right" id="carton-qty-{{id}}" value="{{carton_qty}}" readonly/>
              &nbsp;/&nbsp;
              <input type="number" class="font-size-16 text-label padding-0 fix-width-40" id="carton-shipped-{{id}}" value="{{carton_shipped}}" readonly/>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</script>