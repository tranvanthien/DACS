<script>
function send_res()
{
    frmContact = document.frmContact;
	txtName = frmContact.txtName.value;
	txtTel = frmContact.txtTel.value;
	txtEmail = frmContact.txtEmail.value;
	txtContent=frmContact.txtContent.value;
	txtSubject=frmContact.txtSubject.value;
	txtAddress=frmContact.txtAddress.value;
    
	if(!txtName)
	{
		jAlert("Vui lòng nhập họ tên !", "Thông báo");
		frmContact.txtName.focus();
		return false;
	}
	if(!txtEmail)
	{
		jAlert("Vui lòng nhập email !", "Thông báo");
		frmContact.txtEmail.focus();
		return false;
	}
	if(!txtTel)
	{
		jAlert("Vui lòng nhập số điện thoại !", "Thông báo");
		frmContact.txtTel.focus();
		return false;
	}
	if(!txtAddress)
	{
		jAlert("Vui lòng nhập địa chỉ !", "Thông báo");
		frmContact.txtAddress.focus();
		return false;
	}
	if(!txtSubject)
	{
		
		jAlert("Vui lòng nhập tiêu đề !", "Thông báo");
		frmContact.txtSubject.focus();
		return false;
	}

	
	email=txtEmail
	if (!email.match(/^([-\d\w][-.\d\w]*)?[-\d\w]@([-\w\d]+\.)+[a-zA-Z]{2,6}$/)){
		jAlert('Địa chỉ email không hợp lệ.', "Thông báo");
		frmContact.txtEmail.focus();
		return false;
		
	}
	else
	{
 
		$.ajax({
          url: BASE_URL+"lien-he/pagecontacttask-submit/",
          global: false,
          type: "POST",
          data: ({name : txtName, email : txtEmail, tel : txtTel, address : txtAddress, subject : txtSubject, content : txtContent}),
          dataType: "html",
          async:false,
          success: function(msg)
          {
             msg = $.trim(msg);
               
             if(msg == 0)
             {
                jAlert('Vui lòng nhập đầy đủ thông tin liên hệ!', 'Thông báo');
             }
             else if(msg == 1)
             {
                jAlert('Có lỗi với việc gửi thông tin hệ, bạn vui lòng thử lại sau!', 'Thông báo');
             }
             else if(msg == 2)
             {
                jAlert('Thông tin liên hệ của bạn đã được gửi đi, chúng tôi sẽ liên hệ với bạn ngay khi có thể?', 'Thông báo');
                location.href = BASE_URL;
             }
             else
             {
                jAlert('Có lỗi xảy ra!', 'Thông báo');
             }
          }
      });	
      
      return false;

	}
}

 $(document).ready(function(){
           Cufon.replace('.btn a', { fontFamily: 'Myriad', hover: true, fontSize: '15px'});
        
        });
</script>
<style>
.floatl{float:left;}
</style>
 		<div style="text-align: left;width:600px;float:left;margin-top:60px;">
			
            
            <div style="margin-left:0px;line-height:21px;">
            Chúng tôi luôn sẵn sàng đón nhận những ý kiến đóng góp cũng như hồi đáp các thắc mắc của Quý khách về dịch vụ của Công ty chúng tôi. Xin vui lòng liên hệ với chúng tôi nếu Quý khách có bất kỳ yêu cầu hoặc thắc mắc nào.
            </div>
          
            <br />    
				<!-- PRODUCT 1 -->
				<div style="height:auto;text-align: left; line-height: 20px;" class="clearfix">
					
						
					<div class="div_form"style="margin-left:0px;">
<script language="javascript">
function clear_form_elements(ele) {

	$(ele).find(':input').each(function() {
        switch(this.type) {
            case 'password':
			case 'select-multiple':
			case 'select-one':
            case 'text':
			case 'textarea':
                $(this).val('');
                break;
            case 'checkbox':
            case 'radio':
                this.checked = false;
        }
	});

}
</script>								
									<form name="frmContact" class="form_contact" method="post">
										<input type="hidden" name="func" value="send">
										<fieldset>
											<label>Họ và tên (*)</label>	
											<div style="background-image: url(<?php echo BASE_URL;?>images/small-input.png);"><input type="text" class="name" value="" name="txtName" /></div>                 
										</fieldset>                
										<fieldset>
											<label style="margin-left: 35px;">Email (*)</label>	
											<div style="margin-left: 35px;background-image: url(<?php echo BASE_URL;?>images/small-input.png);"><input type="text" class="email" value="" name="txtEmail" /></div>
										</fieldset>                 
										<div class="clear"></div>                 
										<fieldset>
											<label>Điện thoại (*)</label>	
											<div style="background-image: url(<?php echo BASE_URL;?>images/small-input.png);"><input type="text" class="phone" value="" name="txtTel" /></div>
										</fieldset>                
										<fieldset>
											<label style="margin-left: 35px;">Địa chỉ (*)</label>	
											<div style="margin-left: 35px;background-image: url(<?php echo BASE_URL;?>images/small-input.png);"><input type="text" class="address" value="" name="txtAddress" /></div>
										</fieldset>
										<div class="clear"></div>
										<fieldset>
											<label>Tiêu đề (*)</label>	
											<div style="background-repeat:no-repeat;background-image: url(<?php echo BASE_URL;?>images/lare-input.png);"><input type="text" style="width: 530px" class="subject" value="" name="txtSubject" /></div>
										</fieldset>
										<div class="clear"></div>                 
										<fieldset>
											<label>Nội dung (*)</label>	
											<div style="background-image: url(<?php echo BASE_URL;?>images/textarea-bg.png);"><textarea name="txtContent" style="width:556px;height:111px;"></textarea>
                                            <div class="clearfix"></div>
                                            </div>                 
										</fieldset>                 
										<div class="clear"></div>
										<div class="clearfix btn" style="padding-left: 250px;width: 300px;">
											<div style="background: url('<?php echo BASE_URL;?>images/btn-detail.png') no-repeat; width:116px; height:33px; text-align:center; padding-top:9px; font-size:16px; margin:10px 0px 0px 30px; " class="floatl box">
                							<a style="display:block;cursor:pointer;" onclick="javascript:send_res();">Gửi đi</a>
                							</div> 
                                            <div style="background: url('<?php echo BASE_URL;?>images/btn-detail.png') no-repeat; width:116px; height:33px; text-align:center; padding-top:9px; font-size:16px; margin:10px 0px 0px 30px; " class="floatl box">
                							<a style="display:block;cursor:pointer;" onclick="javascript:clear_form_elements('.form_contact');">Viết lại</a>
                							</div>     
										</div>             
										<div class="clearfix"></div>
										</form>
								</div>

				
				</div>
				
		</div>
        <div style="width: 340px;float:right;margin-top:65px;">
        <iframe width="340" height="435" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="http://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=vi&amp;geocode=&amp;q=da+nang+hoang+dieu&amp;aq=&amp;sll=16.052804,108.214195&amp;sspn=0.012352,0.01929&amp;ie=UTF8&amp;hq=&amp;hnear=Ho%C3%A0ng+Di%E1%BB%87u,+%C4%90%C3%A0+N%E1%BA%B5ng,+Vi%E1%BB%87t+Nam&amp;t=m&amp;z=14&amp;ll=16.065083,108.21766&amp;output=embed"></iframe>
        </div>
        <div class="clearfix"></div>