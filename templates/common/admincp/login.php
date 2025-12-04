
<!DOCTYPE html>

<html lang="en">

<head>

	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

	<link href="<?php echo ADMINCP_URL;?>css/login.css" rel="stylesheet" type="text/css" />

	<link REL="SHORTCUT ICON" HREF="<?php echo ADMINCP_URL;?>images/favicon.ico">

	<title>Quản lý chiến lược marketing Online - TheGioiTruyenThong.vn</title>

	<script src="<?php echo ADMINCP_URL;?>js/jquery-1.3.2.min.js" language="javascript"></script>    

    <script src="<?php echo ADMINCP_URL;?>js/login.js" language="javascript"></script>


</head>

<body>    

	<center>

		<div class="box_bg" class="text">

			<div class="margin_box_bg">

				<div class="txt_login"></div>

			

			</div>

			<div class="box_small_bg">			

				<div style="height:40px; padding-top:13px;">

					<div style="font-size:13px;" class="txt_cp">Đăng nhập hệ thống <br /><font style="color : blue">Quản lý chiến lược marketing Online</font></div>
				
				</div>
				<?php if($page->hasParameter('message')):?>
				<div style="margin-top:5px; margin-bottom:-5px; color: red;" id="loading">
					<?php echo $page->getParameter('message');?>
					</div>
				<?php endif;?>

				<div style="height:140px; margin-top:10px;" class="clearfix">

					<div class="icon_lock"></div>

					<div runat="server" id="content" class="table_login">

						<form action="<?php echo ADMINCP_URL;?>login/" method="POST">

						<table id="table_login" cellpadding="2" cellspacing="2">

							<tr>

								<td class="table_td">Username:</td>

								<td>

									<input type="text" name="username" id="username" class="input" />

								</td>

							</tr>

							<tr>

								<td class="table_td">Password:</td>

								<td>

									<input type="password" name="password" id="password" class="input" />

								</td>

							</tr>							

							<tr>

								

								<td colspan="2" align="center">									

									    																			    									

									<div style="margin-top:10px;">

									    <input type="submit" style="cursor:pointer;" id="login" class="input button" value="Đăng nhập" />
									    <input type="hidden" name="pagelogintask" value="login" /> 

										<input type="button" style="cursor:pointer;" class="input button2" value="Quên mật khẩu" id="btnForgetPassword" onclick="forget('ForgetPassword.aspx')" />

                                    </div>			

                                    														

                                    

								</td>								

							</tr>

						</table>

						</form>

                        <br />

                        

                        

										

					</div>				

				</div>				

			</div>



            <br />

            <div style="font-weight:bold; color:#FFF; text-align:center; margin-left:30px;">

                

                <br/>

                © 2011 TheGioiTruyenThong.vn - Hệ thống quản trị chiến lược Marketing Online  

            </div>

		</div>



        

	</center>

</body>

</html>
