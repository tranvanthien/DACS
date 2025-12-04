<!DOCTYPE html>
<html>
<head>
    <meta charset="utf8"/>

    <script src='https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js' type='text/javascript'></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"/>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <style>
        .file_drag_area {
            width: 100%;
            height: 400px;
            border: 2px dashed #ccc;
            line-height: 400px;
            text-align: center;
            font-size: 14px;
        }

        .file_drag_over {
            color: #000;
            border-color: #000;
        }
    </style>
</head>
<body>
<br/>
<div class="container" style="width:100%;" align="center">
    <h3 class="text-center">Up ảnh tin tức sự kiện hoặc Up File</h3><br/>
    <div class="file_drag_area">
        Kéo thả ảnh hoặc File vào đây
    </div>
    <div id="uploaded_file"></div>
</div>
<br/>
</body>
</html>
<script>
    $(document).ready(function () {
        $('.file_drag_area').on('dragover', function () {
            $(this).addClass('file_drag_over');
            return false;
        });
        $('.file_drag_area').on('dragleave', function () {
            $(this).removeClass('file_drag_over');
            return false;
        });
        $('.file_drag_area').on('drop', function (e) {
            e.preventDefault();
            $(this).removeClass('file_drag_over');
            var formData = new FormData();
            var files_list = e.originalEvent.dataTransfer.files;
            //console.log(files_list);
            for (var i = 0; i < files_list.length; i++) {
                formData.append('file[]', files_list[i]);
            }
            //console.log(formData);
            $.ajax({
                url: "upload.php",
                method: "POST",
                data: formData,
                contentType: false,
                cache: false,
                processData: false,
                success: function (data) {
                    $('#uploaded_file').html(data);
                }
            })
        });
    });
</script>