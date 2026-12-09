<form id="searchForm" method="post" action="<?php echo current_url(); ?>">
	<div class="filter-pad move-out" id="filter-pad">
		<div class="nav-title nav-title-center">
			<div class="font-size-24 text-center">ตัวกรอง</div>
			<span onclick="closeFilter()" style="position: absolute; right: 15px; cursor: pointer;"><i class="fa fa-times fa-lg"></i></span>
		</div>

		<div class="page-wrap" style="height:calc(100vh - 120px);">
			<div class="col-xs-6 padding-5 fi">
				<label>เลขที่เอกสาร</label>
				<input type="text" class="form-control input-lg" name="code" value="<?php echo $code; ?>" />
			</div>

			<div class="col-xs-6 padding-5 fi">
				<label>MKP No.</label>
				<input type="text" class="form-control input-lg" name="reference" value="<?php echo $reference; ?>" />
			</div>

			<div class="col-xs-6 padding-5 fi">
				<label>SO No.</label>
				<input type="text" class="form-control input-lg" name="so_no" value="<?php echo $so_no; ?>" />
			</div>

			<div class="col-xs-6 padding-5 fi">
				<label>Fulfillment No.</label>
				<input type="text" class="form-control input-lg" name="fulfillment_code" value="<?php echo $fulfillment_code; ?>" />
			</div>

			<div class="col-xs-8 padding-5 fi">
				<label>ลูกค้า</label>
				<input type="text" class="form-control input-lg" name="customer" value="<?php echo $customer; ?>" />
			</div>

			<div class="col-xs-4 padding-5 fi">
				<label>Online</label>
				<select class="form-control input-lg" name="is_online">
					<option value="all">ทั้งหมด</option>
					<option value="1" <?php echo is_selected($is_online, '1'); ?>>Online</option>
					<option value="0" <?php echo is_selected($is_online, '0'); ?>>Offline</option>
				</select>
			</div>

			<div class="col-xs-12 padding-5 fi">
				<label>ช่องทางขาย</label>
				<select class="form-control input-lg" name="channels" id="channels">
					<option value="all">ทั้งหมด</option>
					<?php echo select_channels($channels); ?>
				</select>
			</div>

			<div class="col-xs-12 padding-5 fi">
				<label>คลัง</label>
				<select class="form-control input-lg" name="warehouse" id="warehouse">
					<option value="all">ทั้งหมด</option>
					<?php echo select_sell_warehouse($warehouse); ?>
				</select>
			</div>

			<div class="col-xs-6 padding-5 fi">
				<label>รูปแบบ</label>
				<select class="form-control input-lg" name="role" id="role">
					<option value="all">ทั้งหมด</option>
					<?php echo select_order_role($role); ?>
				</select>
			</div>

			<div class="col-xs-6 padding-5 fi">
				<label>วันที่</label>
				<div class="input-daterange input-group width-100">
					<input type="text" class="form-control input-lg width-50 text-center from-date" inputmode="none" name="from_date" id="fromDate" readonly value="<?php echo $from_date; ?>" />
					<input type="text" class="form-control input-lg width-50 text-center" inputmode="none" name="to_date" id="toDate" readonly value="<?php echo $to_date; ?>" />
				</div>
			</div>

			<div class="divider-hidden"></div>
			<div class="divider-hidden"></div>
			<div class="divider-hidden"></div>

			<div class="col-xs-12 padding-5 search-btn">
				<label class="not-show">Submit</label>
				<button type="submit" class="btn btn-lg btn-primary btn-block"><i class="fa fa-search"></i> Search</button>
			</div>
		</div>
	</div>
	<input type="hidden" name="search" value="1" />
</form>
<script>
	// $('#warehouse').select2();
	// $('#channels').select2();
</script>