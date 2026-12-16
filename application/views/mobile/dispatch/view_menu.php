<div class="pg-footer">
	<div class="pg-footer-inner">
		<div class="pg-footer-content text-right">
			<div class="footer-menu">
				<span class="pg-icon" onclick="goBack()">
					<i class="fa fa-arrow-left fa-2x"></i><span>กลับ</span>
				</span>
			</div>
			<div class="footer-menu">
				<span class="pg-icon" onclick="refresh()">
					<i class="fa fa-refresh fa-2x"></i><span>รีเฟรซ</span>
				</span>
			</div>			
			<?php if ($doc->status == 'P' or $doc->status == 'S') : ?>
				<div class="footer-menu">
					<span class="pg-icon" onclick="goEdit('<?php echo $doc->code; ?>')">
						<i class="fa fa-pencil fa-2x"></i><span>แก้ไข</span>
					</span>
				</div>
				<div class="footer-menu">
					<span class="pg-icon" onclick="cancelDispatch('<?php echo $doc->code; ?>')">
						<i class="fa fa-times fa-2x"></i><span>ยกเลิก</span>
					</span>
				</div>
			<?php endif; ?>

			<?php if ($doc->status == 'S') : ?>
				<div class="footer-menu">
					<span class="pg-icon" onclick="closeDispatch('<?php echo $doc->code; ?>')">
						<i class="fa fa-check fa-2x"></i><span>ปิดการจัดส่ง</span>
					</span>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>