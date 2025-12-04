<style>
    .header a {
        font-weight: bold;
        color: #474747;
    }

    .list-news {
        padding: 10px 10px 10px 10px;
    }

    .list-news .item {
        margin-bottom: 25px;
    }

    .list-news .title {
        margin-bottom: 10px;
    }

    .list-news .title a {
        color: #213090;
        font-weight: bold;
    }

    .latest-news .title a {
        color: #474747;
    }

    .latest-news .title a:hover {
        color: #F48A0C;
    }
</style>
<div class="ltt-detail-page" style="float:left;width:904px;">


    <div class="latest-news box"
         style="width:904px;margin-bottom:12px;height:auto;padding-bottom:10px;margin-left:0px;">
        <div class="header-bar"
             style="background: url(<?php echo BASE_URL; ?>images/header-icon-blue.jpg) no-repeat 5px 5px;border-bottom:2px solid #2a60b5;">

            <div class="title">
                Liên hệ
            </div>

        </div>
        <div style="margin: 0.5rem; width: -webkit-fill-available;" class="min-height">

            <div class="contact-content">

                <div class="logo" style="float:left;">
                    <img src="<?php echo BASE_URL; ?>images/logo.png" width="81" height="100"/>
                </div>
                <div style="float: left;margin-left:20px;margin-top:15px;line-height:20px;">
                    <div style="font-weight:bold;text-transform:uppercase ; color:#0e447c;font-size:17px;">Trường Trung
                        học cơ sở Lý Tự Trọng
                    </div>
                    <div style="font-size: 14px;color:#4c4c64;">
                        <div>Địa chỉ: 02 Nguyễn Phan Vinh, P. Thọ Quang, Q. Sơn Trà, TP. Đà Nẵng</div>
                        <div>Điện thoại: (0511) 3 921 109</div>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>

            <div style="margin-top:10px;margin-bottom:10px;border-bottom: dashed 1px #b6b4b4;width:100%;height:1px;"></div>


            <div class="row" style="justify-content: center; width: -webkit-fill-available;" >
                <div class="col-md-12" style="width: -webkit-fill-available;">
                    <form name="frmContact" class="form_contact" onsubmit="return send_res(this)" method="post">
                        <input type="hidden" name="func" value="send"/>
                        <div class="form-group">
                            <label for="name">Họ và tên <i>(bắt buộc)</i></label>
                            <input  style="    width:-webkit-fill-available;" class="form-control name" type="text" name="txtName" id="name" value=""/>
                        </div>
                        <div class="form-group">
                            <label for="address">Địa chỉ <i>(bắt buộc)</i></label>
                            <input  style="    width:-webkit-fill-available;" class="form-control address" type="text" name="txtAddress" id="address" value=""/>
                        </div>
                        <div class="form-group">
                            <label for="email">E-mail <i>(bắt buộc)</i></label>
                            <input  style="    width:-webkit-fill-available;" class="form-control email" type="text" name="txtEmail" id="email" value=""/>
                            <small style="font-style: italic;margin-top:5px;font-size:11px;">(Nhập chính xác địa chỉ email để nhận được sự trả lời từ trường)</small>
                        </div>
                        <div class="form-group">
                            <label for="phone">Điện thoại</label>
                            <input  style="    width:-webkit-fill-available;" class="form-control phone" type="text" name="txtTel" id="phone" value=""/>
                        </div>
                        <div class="form-group">
                            <label for="subject">Chủ đề <i>(bắt buộc)</i></label>
                            <input  style="    width:-webkit-fill-available;" class="form-control subject" type="text" name="txtSubject" id="subject" value=""/>
                        </div>
                        <div class="form-group">
                            <label for="content">Nội dung <i>(bắt buộc)</i></label>
                            <textarea  style="    width:-webkit-fill-available;" class="form-control"  type="text" name="txtContent" id="content"></textarea>
                        </div>
                        <div class="form-group p-2 d-flex justify-content-center">
                            <input type="reset" class="btn btn-secondary m-1" style="font-size: 11px;" value="Soạn lại"/>
                            <input type="submit" class="btn btn-primary m-1" style="font-size: 11px;" value="Gửi"/>
                        </div>
                    </form>
                </div>
                <div class="col-12">
                    <iframe style="width: 100%" height="282" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                            src="http://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=vi&amp;geocode=&amp;q=1+Nguy%E1%BB%85n+Phan+Vinh,+D%C3%A0+Nang,+%C4%90%C3%A0+N%E1%BA%B5ng,+Vi%E1%BB%87t+Nam&amp;aq=0&amp;oq=1+nguyen+phan+vinh&amp;sll=16.051571,108.214897&amp;sspn=0.098816,0.154324&amp;ie=UTF8&amp;hq=&amp;hnear=1+Nguy%E1%BB%85n+Phan+Vinh,+Quang+Th%E1%BB%8D,+S%C6%A1n+Tr%C3%A0,+%C4%90%C3%A0+N%E1%BA%B5ng,+Vi%E1%BB%87t+Nam&amp;t=m&amp;z=14&amp;ll=16.102036,108.247776&amp;output=embed"></iframe>
                </div>
            </div>

            <div class="clearfix"></div>
            <div style="margin-top:10px;margin-bottom:10px;border-top: dashed 1px #b6b4b4;width:100%;color:#a6a3a3;padding-top:10px;padding-bottom:30px;">

                Các bạn có thể liên hệ với chúng tôi bằng cách điền thông tin vào mẫu trên. Chúng tôi sẽ liên hệ với các
                bạn trong thời gian sớm nhất hoặc gọi điện thoại để được tư vấn.
            </div>
        </div>

    </div>


    <div style="text-align: left;">
        <?php echo $pageNav; ?>
    </div>
</div>        
        
        






