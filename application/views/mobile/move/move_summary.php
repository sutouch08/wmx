<div class="pg-summary pg-top">
  <div class="pg-summary-inner">
    <div class="pg-summary-content">
      <div class="summary-text width-100 display-flex">
        <span class="float-left font-size-24 width-50">รายการโอนย้าย</span>
        <span class="float-left font-size-24 width-20">Total</span>
        <input type="text"
        class="float-left text-label padding-0 width-30 text-center"
        style="font-size:24px; color:white !important;"
        id="move-total" value="<?php echo number($totalQty); ?>" readonly />
      </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="page-wrap" id="summary-list">
    <?php if( ! empty($details)) : ?>
      <?php $no = 1; ?>
      <?php foreach($details as $rs) : ?>
        <div class="list-block move-row" id="move-row-<?php echo $rs->id; ?>" onclick="toggleMoveChecked(<?php echo $rs->id; ?>)">
          <input type="checkbox" class="move-chk hide" id="move-chk-<?php echo $rs->id; ?>" data-id="<?php echo $rs->id; ?>" value="<?php echo $rs->id; ?>" />
          <div class="list-link" >
            <div class="list-link-inner width-100" style="display: flex; justify-content: space-between;">
              <div class="no fix-width-50"><?php echo $no; ?></div>
							<div class="padding-5 width-100">                
								<span class="display-block"><?php echo $rs->product_code; ?></span>
								<span class="display-block"><?php echo $rs->product_name; ?></span>
                <span class="display-block blue">From : <?php echo $rs->from_zone; ?></span>
								<span class="display-block green">To : <?php echo $rs->to_zone; ?></span>
							</div>
              <div class="text-center move-qty-box fix-width-80">                
                <input type="text" class="text-center text-label move-qty" id="move-qty-<?php echo $rs->id; ?>" value="<?php echo number($rs->qty); ?>" />
              </div>
            </div>
          </div>
        </div>
        <?php $no++; ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>


<div class="pg-footer">
	<div class="pg-footer-inner">
		<div class="pg-footer-content text-right">
			<div class="footer-menu">
				<span class="pg-icon" onclick="refresh()">
					<i class="fa fa-refresh fa-2x"></i><span>รีเฟรซ</span>
				</span>
			</div>

      <div class="footer-menu">
				<span class="pg-icon" onclick="showMoveTable('move_out')">
					<i class="fa fa-sign-out fa-2x"></i><span>ย้ายออก</span>
				</span>
			</div>

      <div class="footer-menu">
				<span class="pg-icon" onclick="showMoveTable('move_in')">
					<i class="fa fa-sign-in fa-2x"></i><span>ย้ายเข้า</span>
				</span>
			</div>

      <div class="footer-menu display-block">
    		<span class="pg-icon" onclick="findItem()">
    			<i class="fa fa-search fa-2x"></i><span>Items</span>
    		</span>
    	</div>

			<div class="footer-menu">
				<span class="pg-icon" onclick="toggleMoreMenu()">
					<i class="fa fa-bars fa-2x"></i><span>เพิ่มเติม</span>
				</span>
			</div>
		</div>
 </div>
</div>

<div class="more-menu run-out" id="more-menu">
  <div class="more-menu-close">
    <span class="more-menu-close-icon" onclick="closeMoreMenu()">
			<i class="fa fa-times fa-2x"></i>
		</span>
  </div>
	<div class="footer-menu display-block">
		<span class="pg-icon" onclick="confirmCancel()">
			<i class="fa fa-exclamation-triangle fa-2x"></i><span>ยกเลิก</span>
		</span>
	</div>
  <div class="footer-menu display-block">
		<span class="pg-icon" onclick="confirmSave()">
			<i class="fa fa-save fa-2x"></i><span>บันทึก</span>
		</span>
	</div>
  <div class="footer-menu">
    <span class="pg-icon" onclick="deleteMoveItems()">
      <i class="fa fa-trash fa-2x"></i><span>ลบ</span>
    </span>
  </div>
</div>
