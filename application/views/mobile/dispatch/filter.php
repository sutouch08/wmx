<form id="searchForm" method="post" action="<?php echo current_url(); ?>">
	<div class="filter-pad move-out" id="filter-pad">
		<div class="nav-title nav-title-center">
			<div class="text-center">ตัวกรอง</div>
			<span class="close-nav-btn" onclick="closeFilter()"><i class="fa fa-times"></i></span>
		</div>

		<div class="page-wrap" style="height:calc(100vh - 120px);">
			<div class="col-xs-12 fi">
				<label>เลขที่เอกสาร</label>
				<input type="text" class="form-control input-lg" name="code" value="<?php echo $code; ?>" />
			</div>

			<div class="col-xs-12 fi">
				<label>สถานะ</label>
				<select class="form-control input-lg" name="status">
					<option value="all">ทั้งหมด</option>
					<option value="P" <?php echo is_selected('P', $status); ?>>Pending</option>
					<option value="S" <?php echo is_selected('S', $status); ?>>Shipped</option>
					<option value="C" <?php echo is_selected('C', $status); ?>>Closed</option>
					<option value="D" <?php echo is_selected('D', $status); ?>>Canceled</option>
				</select>
			</div>

			<div class="col-xs-12 fi">
				<label>ทะเบียนรถ</label>
				<input type="text" class="form-control input-lg" name="plate_no" value="<?php echo $plate_no; ?>" />
			</div>

			<div class="col-xs-12 fi">
				<label>วันที่</label>
				<div class="input-group width-100">
					<input type="text" class="form-control input-lg width-50 text-center from-date" inputmode="none" name="from_date" id="fromDate" value="<?php echo $from_date; ?>" />
					<input type="text" class="form-control input-lg width-50 text-center" inputmode="none" name="to_date" id="toDate" value="<?php echo $to_date; ?>" />
				</div>
			</div>

			<div class="col-xs-12 fi">
				<label>ช่องทางขาย</label>
				<select class="form-control input-lg" name="channels" id="channels">
					<option value="all">ทั้งหมด</option>
					<?php echo select_dispatch_channels($channels); ?>
				</select>
			</div>

			<div class="col-xs-12 fi">
				<label>ผู้จัดส่ง</label>
				<select class="form-control input-lg" name="sender" id="sender">
					<option value="all">ทั้งหมด</option>
					<?php echo select_sender($sender); ?>
				</select>
			</div>

			<div class="col-xs-12 fi">
				<label>พนักงาน</label>
				<select class="form-control input-lg" name="user" id="user">
					<option value="all">ทั้งหมด</option>
					<?php echo select_user($user); ?>
				</select>
			</div>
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
