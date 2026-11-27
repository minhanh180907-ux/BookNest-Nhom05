<?php
require_once '_common.php'; admin_require();
$total = count($BOOKS);
$categories = count(array_unique(array_column(array_values($BOOKS), 'category')));
$inventory = array_sum(array_map(static fn($b) => (int)($b['stock'] ?? 0), $BOOKS));
admin_header('Tổng quan quản trị');
?>
<div class="stats">
<div class="stat">Số đầu sách<b><?= $total ?></b></div>
<div class="stat">Số danh mục<b><?= $categories ?></b></div>
<div class="stat">Số sách tồn kho (trong Admin)<b><?= $inventory ?></b></div>
</div>
<div class="panel"><h2>Các chức năng quản trị</h2><p><a class="btn" href="books.php">Quản lý sách, giá, tồn kho</a> <a class="btn secondary" href="book_form.php">+ Thêm sách</a> <a class="btn secondary" href="preview.php">Xem trước giá trong Admin</a></p><p>Nhóm chức năng khách hàng và đơn hàng hiển thị thông tin từ nguồn gốc khi có quyền truy cập; không nhận là đã kết nối thanh toán vào database.</p></div>
<div class="panel"><h2>Phạm vi thay đổi</h2><p>Toàn bộ file website gốc được giữ nguyên từng byte, kể cả <code>data.php</code>, <code>detail.php</code>, <code>header.php</code> và <code>style.css</code>. Dữ liệu sửa trên Admin được lưu riêng và không tự đổi Site Public.</p></div>
<?php admin_footer(); ?>
