

        <script type="text/javascript">
            function deleteChoice(choice)
            {
                var cf = confirm("Bạn có chắc muốn xóa phương án này");
                
                if(choice.prev().html() == null)
                {
                    choice.next().find('.up').hide();
                }
                
                if(choice.next().html() == '')
                {
                    choice.prev().find('.down').hide();
                }
                
                if(cf)
                {
                    choice.remove();
                }
                
                return false;           
            }
            
        
            
            function upChoice(choice)
            {    
                var prevChoice = choice.prev();
                
                var tmp = choice.html();
                    choice.html(prevChoice.html());
                    prevChoice.html(tmp);
                
                if(prevChoice.prev().html() == null)
                {    
                    choice.find('.up').show();   
                    prevChoice.find('.up').hide();
                }
                else if($.trim(choice.next().html()) == '')
                {
                    choice.find('.down').hide();   
                    prevChoice.find('.down').show();
                }
                
            }
            
            function downChoice(choice)
            {    
                var nextChoice = choice.next();
                
                var tmp = choice.html();
                    choice.html(nextChoice.html());
                    nextChoice.html(tmp);
                
                if(nextChoice.next().html() == '')
                {    
                    choice.find('.down').show();   
                    nextChoice.find('.down').hide();
                }
                else if(choice.prev().html() == null)
                {
                    choice.find('.up').hide();   
                    nextChoice.find('.up').show();
                }
                
            }
            
            function addChoice()
            {
                var newChoice = $(document.createElement('div')).attr('class', 'choice').attr('style', 'width:500px;');
                
                newChoice.html('<input type="text" class="choiceContent" value="" size="50" style="float: left;width:295px;"><input type="text" class="choiceCount" value="0" style="float: left;width:20px;margin-left:5px;"><div style="float:left;margin-left:5px;" class="percent">(0%)</div><div style="float: right; margin-left:5px;" class="deletecontainer"><a title="Xóa phương án này" onclick="return deleteChoice($(this).parent().parent());"><img src="<?php echo ADMINCP_URL;?>images/delete.png"></a></div><div class="upcontainer" style="float: right; margin-left:5px;width:20px;height:20px;"><a class="up" title="Di chuyển lên" onclick="return upChoice($(this).parent().parent());"><img src="<?php echo ADMINCP_URL;?>images/up.png"></a></div><div class="downcontainer" style="float: right; margin-left:5px;width:20px;height:20px;"><a class="down" title="Di chuyển xuống" onclick="return downChoice($(this).parent().parent());"><img src="<?php echo ADMINCP_URL;?>images/down.png"></a></div><div class="clearfix"></div>');
                
                $(".choices").append(newChoice);
                                
                newChoice.prev().find('.down').show();
                newChoice.find('.down').hide();
                newChoice.find('.up').show();
                newChoice.find('.choiceContent').focus();
            }
            
            function validate()
            {
                if($.trim($("#Name").val()) == '')
                {
                    alert("Bạn phải nhập tên cuộc bầu chọn!");
                    return false;
                }
                
                if($.trim($("#Content").val()) == '')
                {
                    alert("Bạn phải nhập nội dung câu hỏi!");
                    return false;
                }
                
                if($(".choices").find('.choice').length < 2)
                {
                    alert("Số phương án phải từ 2 trở lên!");
                    return false;
                }
                
                var isValid = true;
                $(".choices").find('.choice').each(function(){
                   if($.trim($(this).find('.choiceContent').val()) == '')
                   {
                        alert("Bạn phải nhập đầy đủ nội dung các phương án!");
                        isValid = false;
                        return false;
                   } 
                });
                
                return isValid;
            }
            
            function resetPoll()
            {
                $(".choices").find('.choice').each(function(){
                    $(this).find('.choiceCount').val(0);
                });
            }
            
            function updatePoll()
            {
                
                if(!validate()) {
                    return false;
                }
                
                var choiceContent = '';
                
                $(".choices").find('.choice').each(function(){
                    
                    choiceContent += $.trim($(this).find('.choiceContent').val())+"||"+parseInt($.trim($(this).find('.choiceCount').val()))+"|||";
                });
                
                choiceContent = choiceContent.substring(0, choiceContent.length - 3);
                
                $("input[name=ChoiceContent]").val(choiceContent);
                
                document.getElementById('adminForm').submit();
                
                return true;
            }
            
        </script>
