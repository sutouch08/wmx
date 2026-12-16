<?php $this->load->view('include/header_mobile'); ?>
<div class="nav-title nav-title-center move-in">
	<div class="text-center">New Dispatch</div>
	<span class="close-nav-btn" onclick="goBack()"><i class="fa fa-times"></i></span>
</div>
<div class="row padding-top-20">
	<div class="col-xs-6 fi">
		<label>วันที่</label>
		<input type="text" class="form-control input-lg text-center r" inputmode="none" id="date" value="<?php echo date('d-m-Y'); ?>" readonly />
	</div>

	<div class="col-xs-6 fi">
		<label>ทะเบียนรถ</label>
		<input type="text" class="form-control input-lg text-center r" id="plate-no"  value="" />
	</div>

	<div class="col-xs-6 fi">
		<label>จังหวัด</label>
    <input type="text" class="form-control input-lg text-center r" id="province" value="" />
	</div>

	<div class="col-xs-6 fi">
		<label>คนขับ</label>
		<input type="text" class="form-control input-lg r" id="driver-name"  value="" />
	</div>

	<div class="col-xs-12 fi">
		<label>ช่องทางขาย</label>
		<select class="form-control input-lg" id="channels">
			<option value="">เลือก</option>
			<?php echo select_dispatch_channels(); ?>
		</select>
	</div>

	<div class="col-xs-12 fi">
		<label>ผู้จัดส่ง</label>
		<select class="form-control input-lg r" id="sender">
			<option value="">เลือก</option>
			<?php echo select_sender(); ?>
		</select>
	</div>

	<div class="col-xs-12 fi">
		<label>หมายเหตุ</label>
		<textarea class="form-control input-lg" id="remark"></textarea>
	</div>
	<div class="divider-hidden"></div>
	<div class="divider-hidden"></div>
	<div class="divider-hidden"></div>
	<div class="divider-hidden"></div>
	<div class="divider-hidden"></div>

	<div class="col-xs-12">
		<button type="button" class="btn btn-lg btn-primary btn-block" onclick="add()"><i class="fa fa-plus"></i>&nbsp; &nbsp; เพิ่ม</button>
	</div>
</div>
<script src="<?php echo base_url(); ?>scripts/mobile/dispatch/dispatch.js?v=<?php echo date('YmdH'); ?>"></script>
<script src="<?php echo base_url(); ?>scripts/mobile/dispatch/dispatch_add.js?v=<?php echo date('YmdH'); ?>"></script>
<?php $this->load->view('include/footer_mobile'); ?>
