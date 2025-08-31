<?php
require_once 'config.php';
require_once 'admin_header.php';
$conn = getConnection();

// Lấy danh sách danh mục sách
$sql = "SELECT * FROM danhmuc_sach";
$result = $conn->query($sql);

// Xử lý hiển thị form sửa nếu có ID được chọn
$edit_mode = false;
$ma_dms = $ten_dms = '';
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $ma_dms = $_GET['edit'];
    $sql_edit = "SELECT * FROM danhmuc_sach WHERE ma_dms = ?";
    $stmt = $conn->prepare($sql_edit);
    $stmt->bind_param("i", $ma_dms);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    $row_edit = $result_edit->fetch_assoc();
    $ten_dms = $row_edit['ten_dms'];
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý danh mục sách</title>
    <link rel="stylesheet" href="assets/styles/danhmuc.css">
    <link rel="stylesheet" href="assets/styles/tieudead.css">
</head>
<body>
    <h1>Quản lý danh mục sách</h1>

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
        <form action="<?php echo $edit_mode ? 'suadanhmuc.php' : 'themdanhmuc.php'; ?>" method="POST">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="ma_dms" value="<?php echo $ma_dms; ?>">
                <h3>Sửa danh mục</h3>
            <?php else: ?>
                <h3>Thêm danh mục mới</h3>
            <?php endif; ?>
            <label>Tên danh mục:</label><br>
            <input type="text" name="ten_dms" value="<?php echo $ten_dms; ?>" required><br>
            <button type="submit"><?php echo $edit_mode ? 'Cập nhật' : 'Thêm'; ?></button>
            <?php if ($edit_mode): ?>
                <a href="danhmuc.php">Hủy sửa</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Danh sách danh mục -->
    <h3>Danh sách danh mục sách</h3>
    <table>
        <tr>
            <th>Mã DMS</th>
            <th>Tên danh mục</th>
            <th>Hành động</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['ma_dms']; ?></td>
                    <td><?php echo $row['ten_dms']; ?></td>
                    <td>
                        <a href="danhmuc.php?edit=<?php echo $row['ma_dms']; ?>">Sửa</a> |
                        <a href="xoadanhmuc.php?ma_dms=<?php echo $row['ma_dms']; ?>" 
                           onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">Chưa có danh mục nào.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>

<?php $conn->close(); ?>