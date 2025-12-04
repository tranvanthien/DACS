$(document).ready(function()
{	
	$("#nav li").hover(function(){
		$(this).find('ul:first').css({visibility: "visible", display: "none"}).show(300); 
		},function(){ 
		$(this).find('ul:first').css({visibility: "hidden"}); 
	}); 
	
	/*
	$('#news-scroll').vTicker({ 
		pause: 3000,		
		animation: 'fade',					
		mousePause: true,
		showItems: 5
	});
	*/
	
	$('#food-scroll').vTicker({ 
		animation: 'fade',
		speed: 1000,
		pause: 5000,										
		mousePause: true,
		showItems: 3
	});
	
	
	
	//Cufon.replace('.menu #nav li ul li a', { fontFamily: 'Varison', hover: true, fontSize: '14px'});
	Cufon.replace('.menu #nav li a.main', { fontFamily: 'Varison', hover: true, fontSize:'18px', textShadow: '#333 1px 1px'  });
	Cufon.replace('.cu div', { fontFamily: 'Varison', hover: true, fontSize:'17px' });
	Cufon.replace('.navigation li, .cu_sub div, .news_home_title a	', { fontFamily: 'Myriad', hover: true, fontSize:'14px' });
	
	function mycarousel_initCallback(carousel)
	{								
		carousel.buttonNext.bind('click', function() {
			carousel.startAuto(0);
		});
	 
		carousel.buttonPrev.bind('click', function() {
			carousel.startAuto(0);
		});
									
		carousel.clip.hover(function() {
			carousel.stopAuto();
		}, function() {
			carousel.startAuto();
		});
	};
	
	jQuery('.slide_header').jcarousel({
		auto: 3,
		wrap: 'last'
	});

	//Cufon.replace('. li', { fontFamily: 'HP-Hai Au'});
});

function go_url(nat)
{		
	var val = nat.options[nat.selectedIndex].value;	
	if (val != 0)
	{
		window.open("http://"+val);
		nat.selectedIndex = 0;
	}
}


function send_res(frmContact)
{
	txtName = frmContact.txtName.value;
	txtTel = frmContact.txtTel.value;
	txtEmail = frmContact.txtEmail.value;
	txtContent=frmContact.txtContent.value;
	txtSubject=frmContact.txtSubject.value;
	txtAddress=frmContact.txtAddress.value;
    
	if(!txtName)
	{
		jAlert("Vui lòng nhập họ tên !", 'Thông báo');
		frmContact.txtName.focus();
		return false;
	}
	if(!txtEmail)
	{
		jAlert("Vui lòng nhập email !", 'Thông báo');
		frmContact.txtEmail.focus();
		return false;
	}
	if(!txtTel)
	{
		jAlert("Vui lòng nhập số điện thoại !", 'Thông báo');
		frmContact.txtTel.focus();
		return false;
	}
	if(!txtAddress)
	{
		jAlert("Vui lòng nhập địa chỉ !", 'Thông báo');
		frmContact.txtAddress.focus();
		return false;
	}
	if(!txtSubject)
	{
		
		jAlert("Vui lòng nhập tiêu đề !", 'Thông báo');
		frmContact.txtSubject.focus();
		return false;
	}

	
	email=txtEmail
	if (!email.match(/^([-\d\w][-.\d\w]*)?[-\d\w]@([-\w\d]+\.)+[a-zA-Z]{2,6}$/)){
		jAlert('Địa chỉ email không hợp lệ.', 'Thông báo');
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
                setTimeout(function(e){location.href = BASE_URL;}, 3000);
                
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
