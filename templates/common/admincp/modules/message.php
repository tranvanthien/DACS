<?php if($message != null):?>
<div id="messageSession" style="text-align:center;">
<dl id="system-message">
<dt class="message"></dt>
	<dd class="<?php echo $message->Type;?> fade">
	<ul>
		<li><?php echo $message->Message;?></li>
	</ul>
	</dd>
	</dl>
</div>
<?php endif;?>