<?php
require_once 'config.php';
require_once 'admin_header.php';
$conn = getConnection();

// Lấy danh sách thể loại sách
$sql = "SELECT * FROM the_loai_sach";
$result = $conn->query($sql);

// Xử lý hiển thị form sửa nếu có ID được chọn
$edit_mode = false;
$ma_tls = $ten_tls = $mo_ta = '';
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $ma_tls = $_GET['edit'];
    $sql_edit = "SELECT * FROM the_loai_sach WHERE ma_tls = ?";
    $stmt = $conn->prepare($sql_edit);
    $stmt->bind_param("i", $ma_tls);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    $row_edit = $result_edit->fetch_assoc();
    $ten_tls = $row_edit['ten_tls'];
    $mo_ta = $row_edit['mo_ta'];
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý thể loại sách</title>
    <link rel="stylesheet" href="assets/styles/danhmuc.css">
    <link rel="stylesheet" href="assets/styles/tieudead.css">
</head>
<body>
    <h1>Quản lý thể loại sách</h1>
    <!-- Thông báo thành công hoặc lỗi -->
    <?php
    if (isset($_GET['success'])) {
        echo "<p class='success'>" . $_GET['success'] . "</p>";
    }
    if (isset($_GET['error'])) {
        echo "<p class='error'>" . $_GET['error'] . "</p>";
    }
    ?>

    <!-- Form Thêm/Sửa -->
    <div class="form-container">
        <form action="<?php echo $edit_mode ? 'sua_theloai.php' : 'them_theloai.php'; ?>" method="POST">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="ma_tls" value="<?php echo $ma_tls; ?>">
                <h3>Sửa thể loại</h3>
            <?php else: ?>
                <h3>Thêm thể loại mới</h3>
            <?php endif; ?>
            <label>Tên thể loại:</label><br>
            <input type="text" name="ten_tls" value="<?php echo $ten_tls; ?>" required><br>
            <label>Mô tả:</label><br>
            <textarea name="mo_ta" rows="3" cols="30"><?php echo $mo_ta; ?></textarea><br>
            <button type="submit"><?php echo $edit_mode ? 'Cập nhật' : 'Thêm'; ?></button>
            <?php if ($edit_mode): ?>
                <a href="theloaisach.php">Hủy sửa</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Danh sách thể loại -->
    <h3>Danh sách thể loại sách</h3>
    <table>
        <tr>
            <th>Mã TLS</th>
            <th>Tên thể loại</th>
            <th>Mô tả</th>
            <th>Hành động</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['ma_tls']; ?></td>
                    <td><?php echo $row['ten_tls']; ?></td>
                    <td><?php echo $row['mo_ta']; ?></td>
                    <td>
                        <a href="theloaisach.php?edit=<?php echo $row['ma_tls']; ?>">Sửa</a> |
                        <a href="xoa_theloai.php?ma_tls=<?php echo $row['ma_tls']; ?>" 
                           onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">Chưa có thể loại nào.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>

<?php $conn->close(); ?>