<?php $this->load->view('include/header_mobile'); ?>
<?php $this->load->view('mobile/dispatch/process_style'); ?>
<div class="nav-title nav-title-center move-in">
	<a onclick="goBack()"><i class="fa fa-angle-left fa-2x"></i></a>
	<div class="text-center"><?php echo $doc->code; ?><?php echo empty($doc->channels_code) ? '' : '&nbsp;|&nbsp;' . $doc->channels_code; ?></div>
	<span class="close-nav-btn"><a href="javascript:toggleHeader()"><i class="fa fa-info-circle white"></i></a></span>
</div>
<?php $this->load->view('mobile/dispatch/header_panel'); ?>
<?php $this->load->view('mobile/dispatch/dispatch_control'); ?>
<?php $this->load->view('mobile/dispatch/dispatch_details'); ?>
<?php $this->load->view('mobile/dispatch/process_menu'); ?>
<script src="<?php echo base_url(); ?>scripts/mobile/dispatch/dispatch.js?v=<?php echo date('YmdH'); ?>"></script>
<script src="<?php echo base_url(); ?>scripts/mobile/dispatch/dispatch_add.js?v=<?php echo date('YmdH'); ?>"></script>
<?php $this->load->view('include/footer_mobile'); ?>
