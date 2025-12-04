<script>
	$(function() {
		$( ".item" ).draggable()
                    .each(function() {
        var top = $(this).position().top;
        var left = $(this).position().left;
        $(this).data('orgTop', top);
        $(this).data('orgLeft', left);
    });
		$( ".item" ).droppable({
			drop: function( event, ui ) {
			     alert('test');
			},
            out: function(event, ui) {
            
                // doesn't work but something like this
                ui.draggable.mouseup(function () {
                var top = ui.draggable.data('orgTop');
                var left = ui.draggable.data('orgLeft');
                ui.position = { top: top, left: left };
            });
            }
		});
	});
	</script>
    <style>
    .item
    {
        width:200px;margin-left:10px;margin-right:10px;height:50px;
        border:1px solid #FCEFA1/*{borderColorHighlight}*/;
        float:left;margin-top:10px;margin-bottom:10px;
        background-color:#FBF9EE;cursor:pointer;
    }
    </style>
    
    <b>Hệ thống quản trị Trường TH Lý Tự Trọng</b>