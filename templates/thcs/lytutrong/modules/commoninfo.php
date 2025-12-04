							<div class="left_bg">
								<div class="left_text">Travel Tips</div>
							</div>
							
							<div class="left-side-bar-middle">
								<!-- THOI TIET -->
								<div class="div_weather">
									<img src="<?php echo BASE_URL;?>images/arrow.png" /><img class="weather_icon" src="<?php echo BASE_URL;?>images/weather.png" /> 
									<span id="divLocationWeather">Weather</span>
									<img class="left-line" src="<?php echo BASE_URL;?>images/left-line.jpg" />
									<br/>
									<div style="text-align:center; margin-top:8px;color:#4f4f4f;">
										<!--<div class="floatl" style="margin-top:30px;"><img src="<?php echo BASE_URL;?>images/arrow-left.png" /></div>-->

										<script type="text/javascript" language="JavaScript" src="http://www.vnexpress.net/Service/Weather_Content.js"></Script>
										<script language="javascript">


										document.write("<div class='clearfix' style=margin-top:6px;><div style='float:left; text-align:left;margin-top:3px; width:120px;'><b>"+vDaNang+"</b> : </div><div style='float:right; text-align:right; width:70px;'>" + dDaNang + " <sup>O</sup>C </div></div>");
										document.write("<div class='clearfix' style=margin-top:6px;><div style='float:left; text-align:left; margin-top:3px; width:120px;'><b>"+vHaiPhong+"</b> : </div><div style='float:right; text-align:right; width:70px;'>" + dHaiPhong + " <sup>O</sup>C </div></div>");										
										document.write("<div class='clearfix' style=margin-top:6px;><div style='float:left; text-align:left; margin-top:5px; width:120px;'><b>"+vHanoi+"</b> : </div><div style='float:right; text-align:right; width:70px;'>" + dHanoi + " <sup>O</sup>C </div></div>");
										document.write("<div class='clearfix' style=margin-top:6px;><div style='float:left; text-align:left; margin-top:5px; width:120px;'><b>"+vHoChiMinh+"</b> : </div><div style='float:right; text-align:right; width:70px;'>" + dHoChiMinh + " <sup>O</sup>C </div></div>");

										</script>

										<!--<div class="floatl" style="margin-top:30px;"><img src="<?php echo BASE_URL;?>images/arrow-right.png" /></div>-->
									</div>
									
								</div>
								
								
								<!-- VANG -->
								<div class="div_gold">
									<img src="<?php echo BASE_URL;?>images/arrow.png" /><img  class="weather_icon" src="<?php echo BASE_URL;?>images/gold.png" /> <span>Gold</span>
									<img class="left-line" src="<?php echo BASE_URL;?>images/left-line.jpg" />
									<br/>									
									<div style="width: 200px; height: 220px">										
										
										<div align="right" style="font-family:Arial; font-size: 10px; color: #3676ba">Unit: VND�</div>
										<table width="200" border="1" style="font-family:Arial; font-size:12px;" cellspacing="0" cellpadding="0" align="center">
										<tr>
										<td>Type</td>
										<td>Buy</td>
										<td>Sell</td>
										</tr>
										<script type="text/javascript" language="JavaScript" src="http://vnexpress.net/Service/Gold_Content.js"></script>
										<script type="text/javascript" language="JavaScript">
										document.write("<tr><td>SBJ</td><td>" + vGoldSbjBuy + "</td><td>" + vGoldSbjSell + "</td></tr>");
										document.write("<tr><td>SJC</td><td>" + vGoldSjcBuy + "</td><td>" + vGoldSjcSell + "</td></tr>");
										</script>
										</table>
										<div style="width:127px; float:right; margin-top:8px;"><label style="font:italic 10px arial; color:#919090;">(Source: <a href="http://www.sacombank-sbj.com" target="_blank"><img style="border:0px;vertical-align:middle;width:80px;height:9px" src="http://vnexpress.net/Images/logoSb.gif" alt="Sacombank" /></a>)</label></div>										
									</div>

									
								</div>
								
								<!-- Tỉ giá -->
								<div class="div_gold">
									<img src="<?php echo BASE_URL;?>images/arrow.png" /><img class="weather_icon" src="<?php echo BASE_URL;?>images/tygia.png" /> <span>Rate</span>
									<img class="left-line" src="<?php echo BASE_URL;?>images/left-line.jpg" />
									<br/>
									<br/>

									<div class="clearfix" style="color:#666;padding:0px 5px 0px 5px;">
									
										
										<script type="text/javascript" language="JavaScript" src="http://vnexpress.net/Service/Forex_Content.js"></script><script language="JavaScript">;
											document.write("<div class='clearfix'><div style='float:left; width:80px;'>1 <b>"+vForexs[0] + "</b> : </div><div style='float:right; text-align:right; width:80px;'>" + vCosts[0] + " <b>VND</b></div></div><br/>");
											document.write("<div class='clearfix'><div style='float:left; width:80px;'>1 <b>"+vForexs[2] + "</b> : </div><div style='float:right; text-align:right; width:80px;'>" + vCosts[2] + " <b>VND</b></div></div><br/>");										
											document.write("<div class='clearfix'><div style='float:left; width:80px;'>1 <b>"+vForexs[5] + "</b> : </div><div style='float:right; text-align:right; width:80px;'>" + vCosts[5] + " <b>VND</b></div></div><br/>");
											
										</script>									
									</div>

									
								</div>
							</div>							
							<div class="left-side-bar-bottom"></div>
							
							<br/>