# Hướng dẫn sử dụng chức năng Xuất Excel

## Tính năng mới đã thêm

### 1. Xuất Excel
- Vào trang danh sách tin tức
- Nhấn vào biểu tượng 3 chấm (⋮) ở góc trên bên phải
- Chọn "Xuất Excel"
- File Excel sẽ được tải xuống với tên: `danh_sach_tin_tuc_YYYY-MM-DD_HH-mm-ss.xls`

**Nội dung file Excel bao gồm:**
- Mã số tin
- Tiêu đề
- Nội dung tóm tắt
- Lượt xem
- Ngày tạo
- Ngày cập nhật

### 2. In danh sách
- Vào trang danh sách tin tức
- Nhấn vào biểu tượng 3 chấm (⋮) ở góc trên bên phải
- Chọn "In danh sách"
- Cửa sổ in của trình duyệt sẽ hiển thị
- Các phần không cần thiết (sidebar, nút bấm) sẽ tự động ẩn khi in

## Kỹ thuật

### File đã chỉnh sửa:
1. `admincp/pages/common/news/controllers/NewsController.php` - Thêm method `exportExcel()`
2. `admincp/templates/common/admincp/pages/listnews.php` - Cập nhật link xuất Excel
3. `admincp/templates/common/admincp/index.php` - Thêm print stylesheet
4. `admincp/css/print.css` - CSS cho chức năng in

### Định dạng Excel:
- Sử dụng HTML table với header Excel XML
- Hỗ trợ tiếng Việt với UTF-8 BOM
- Tương thích với Microsoft Excel và LibreOffice Calc

## Lưu ý
- File xuất ra có định dạng `.xls` (Excel 97-2003)
- Hỗ trợ đầy đủ tiếng Việt có dấu
- Xuất toàn bộ tin tức (không giới hạn phân trang)
