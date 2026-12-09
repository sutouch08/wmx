<form id="searchForm" method="post" action="<?php echo current_url(); ?>">
	<div class="filter-pad move-out" id="filter-pad">
		<div class="nav-title nav-title-center">
			<div class="text-center">ตัวกรอง</div>
			<span class="close-nav-btn" onclick="closeFilter()"><i class="fa fa-times"></i></span>
		</div>

		<div class="page-wrap" style="height:calc(100vh - 120px);">
			<div class="col-xs-6 fi">
				<label>เลขที่เอกสาร</label>
				<input type="text" class="form-control input-lg" name="code" value="<?php echo $code; ?>" />
			</div>

			<div class="col-xs-6 fi">
				<label>Invoice No.</label>
				<input type="text" class="form-control input-lg" name="invoice" value="<?php echo $invoice; ?>" />
			</div>

			<div class="col-xs-6 fi">
				<label>PO No.</label>
				<input type="text" class="form-control input-lg" name="po" value="<?php echo $po; ?>" />
			</div>

			<div class="col-xs-6 fi">
				<label>Vender</label>
				<input type="text" class="form-control input-lg" name="vender" value="<?php echo $vender; ?>" />
			</div>

			<?php $show = $tab == 'all' ? '' : 'hide'; ?>
			<div class="col-xs-12 fi <?php echo $show; ?>">
				<label>สถานะ</label>
				<select class="form-control input-lg" name="status">
					<option value="all">ทั้งหมด</option>
					<option value="P" <?php echo is_selected('P', $status); ?>>Draft</option>
					<option value="O" <?php echo is_selected('O', $status); ?>>Open</option>
					<option value="R" <?php echo is_selected('R', $status); ?>>On Process</option>
					<option value="C" <?php echo is_selected('C', $status); ?>>Closed</option>
					<option value="D" <?php echo is_selected('D', $status); ?>>Canceled</option>
				</select>
			</div>

			<div class="col-xs-12 fi">
				<label>คลัง</label>
				<select class="form-control input-lg" name="warehouse" id="warehouse">
					<option value="all">ทั้งหมด</option>
					<?php echo select_sell_warehouse($warehouse); ?>
				</select>
			</div>

			<div class="col-xs-12 fi">
				<label>User</label>
				<select class="form-control input-lg" name="user" id="user">
					<option value="all">ทั้งหมด</option>
					<?php echo select_user($user); ?>
				</select>
			</div>

			<div class="col-xs-12 fi">
				<label>วันที่</label>
				<div class="input-daterange input-group width-100">
					<input type="text" class="form-control input-lg width-50 text-center from-date" name="from_date" id="fromDate" readonly value="<?php echo $from_date; ?>" />
					<input type="text" class="form-control input-lg width-50 text-center" name="to_date" id="toDate" readonly value="<?php echo $to_date; ?>" />
				</div>
			</div>

			<div class="divider-hidden"></div>
			<div class="divider-hidden"></div>
			<div class="divider-hidden"></div>
			<div class="divider-hidden"></div>

			<div class="col-xs-12 fi search-btn">
				<label class="not-show">Submit</label>
				<button type="submit" class="btn btn-lg btn-primary btn-block"><i class="fa fa-search"></i> Search</button>
			</div>
		</div>
	</div>
	<input type="hidden" name="search" value="1" />
</form>