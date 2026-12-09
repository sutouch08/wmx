<form id="searchForm" method="post" action="<?php echo current_url(); ?>">
	<div class="filter-pad move-out" id="filter-pad">
		<div class="nav-title nav-title-center">
			<div class="font-size-18 text-center">ตัวกรอง</div>
			<span onclick="closeFilter()" style="position: absolute; right: 15px;"><i class="fa fa-times fa-lg"></i></span>
		</div>

		<div class="page-wrap" style="height:calc(100vh - 120px);">
			<div class="col-xs-6 padding-5 fi">
				<label>เลขที่เอกสาร</label>
				<input type="text" class="form-control input-lg search" name="code" value="<?php echo $code; ?>" />
			</div>

			<div class="col-xs-6 padding-5 fi">
				<label>สถานะ</label>
				<select class="form-control input-lg" name="status">
					<option value="all">ทั้งหมด</option>
					<option value="R" <?php echo is_selected('R', $status); ?>>Release</option>
					<option value="Y" <?php echo is_selected('Y', $status); ?>>Picking</option>
				</select>
			</div>

			<div class="col-xs-12 padding-5 fi">
				<label>วันที่</label>
				<div class="input-group width-100">
					<input type="text" class="form-control input-lg width-50 text-center from-date" inputmode="none" name="from_date" id="fromDate" value="<?php echo $from_date; ?>" />
					<input type="text" class="form-control input-lg width-50 text-center" inputmode="none" name="from_date" id="toDate" value="<?php echo $to_date; ?>" />
				</div>
			</div>

			<div class="col-xs-12 padding-5 fi hide">
				<label>คลัง</label>
				<select class="form-control input-lg" name="warehouse" id="warehouse">
					<option value="all">ทั้งหมด</option>
					<?php echo select_common_warehouse($warehouse); ?>
				</select>
			</div>

			<div class="col-xs-12 padding-5 fi">
				<label>โซน</label>
				<select class="form-control input-lg" name="zone" id="zone">
					<option value="all">ทั้งหมด</option>
					<?php echo select_pickface_zone($zone); ?>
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
				<label>พนักงาน</label>
				<select class="form-control input-lg" name="user" id="user">
					<option value="all">ทั้งหมด</option>
					<?php echo select_user($user); ?>
				</select>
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
	// $('#zone').select2();
	// $('#channels').select2();
	// $('#user').select2();
</script>