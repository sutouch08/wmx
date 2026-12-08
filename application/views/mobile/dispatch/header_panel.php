<div class="filter-pad move-out" id="header-panel">
  <div class="nav-title nav-title-center">
    <div class="text-center"><?php echo $doc->code; ?></div>
    <span class="close-nav-btn hidden-lg" onclick="toggleHeader()"><i class="fa fa-times"></i></span>
  </div>
  <div class="page-wrap">
    <div class="col-xs-12 fi">
  		<label>เลขที่</label>
  		<input type="text" class="form-control input-lg text-center" id="code" value="<?php echo $doc->code; ?>" disabled/>
      <input type="hidden" id="id" value="<?php echo $doc->id; ?>" />
  	</div>

  	<div class="col-xs-12 fi">
  		<label>วันที่</label>
  		<input type="text" class="form-control input-lg text-center r e" id="date" value="<?php echo thai_date($doc->date_add); ?>" readonly disabled/>
  	</div>

    <div class="col-xs-12 fi">
  		<label>ช่องทางขาย</label>
      <select class="form-control input-lg r e" id="channels" disabled>
        <option value="" data-name="">ไม่ระบุ</option>
        <?php echo select_dispatch_channels($doc->channels_code); ?>
      </select>
  	</div>

    <div class="col-xs-12 fi">
      <label>ผู้จัดส่ง</label>
      <select class="form-control input-lg focus r e" id="sender" disabled>
        <option value="">เลือก</option>
        <?php echo select_sender($doc->sender_code); ?>
      </select>
    </div>

    <div class="col-xs-12 fi">
  		<label>ทะเบียนรถ</label>
  		<input type="text" class="form-control input-lg focus text-center r e" id="plate-no"  value="<?php echo $doc->plate_no; ?>" disabled/>
  	</div>

  	<div class="col-xs-12 fi">
  		<label>จังหวัด</label>
      <input type="text" class="form-control input-lg focus text-center r e" id="province" value="<?php echo $doc->plate_province; ?>" disabled/>
  	</div>

  	<div class="col-xs-12 fi">
  		<label>คนขับ</label>
  		<input type="text" class="form-control input-lg focus text-center r e" id="driver-name"  value="<?php echo $doc->driver_name; ?>" disabled/>
  	</div>

    <div class="col-xs-12 fi">
  		<label>User</label>
  		<input type="text" class="form-control input-lg focus text-center" id="user"  value="<?php echo $doc->user; ?>" disabled/>
  	</div>

  	<div class="col-xs-12 fi">
  		<label>หมายเหตุ</label>
      <textarea class="form-control input-lg focus e" id="remark" disabled><?php echo $doc->remark; ?></textarea>
  	</div>

    <?php if(($this->pm->can_add OR $this->pm->can_edit) && $doc->status == 'P') : ?>
      <div class="col-xs-12">
        <label class="not-show">edit</label>
        <button type="button" class="btn btn-xs btn-warning btn-block" id="btn-edit" onclick="getEdit()"><i class="fa fa-pencil"></i>&nbsp;&nbsp; แก้ไข</button>
        <button type="button" class="btn btn-xs btn-success btn-block hide" id="btn-update" onclick="update()"></i class="fa fa-save"></i>&nbsp;&nbsp; Update</button>
      </div>
    <?php endif; ?>
  </div>
</div>
