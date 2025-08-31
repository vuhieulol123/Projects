<?php
include 'config.php';
include_once 'admin_header.php';
// Kiểm tra quyền admin (có thể bỏ comment nếu cần)
// if (!isset($_SESSION['la_quantri']) || $_SESSION['la_quantri'] != 1) {
//     header("Location: login.php");
//     exit();
// }

$conn = getConnection();
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Biến thông báo
$message = '';
$success = false;

// Lấy danh sách nhà xuất bản
$stmt = $conn->prepare("SELECT * FROM nha_xuat_ban");
$stmt->execute();
$nha_xuat_ban = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Xử lý thêm nhà xuất bản
if (isset($_POST['add_nxb'])) {
    $ten_nxb = trim($_POST['ten_nxb']);
    if (empty($ten_nxb)) {
        $message = "Lỗi: Vui lòng nhập tên nhà xuất bản!";
    } else {
        $stmt = $conn->prepare("INSERT INTO nha_xuat_ban (ten_nxb) VALUES (?)");
        $stmt->bind_param("s", $ten_nxb);
        if ($stmt->execute()) {
            $message = "Thêm nhà xuất bản thành công!";
            $success = true;
            header("Location: " . $_SERVER['PHP_SELF']); // Làm mới trang
            exit();
        } else {
            $message = "Lỗi: " . $conn->error;
        }
        $stmt->close();
    }
}

// Xử lý sửa nhà xuất bản
if (isset($_POST['edit_nxb'])) {
    $ma_nxb = intval($_POST['ma_nxb']);
    $ten_nxb = trim($_POST['ten_nxb']);
    if (empty($ten_nxb)) {
        $message = "Lỗi: Vui lòng nhập tên nhà xuất bản!";
    } else {
        $stmt = $conn->prepare("UPDATE nha_xuat_ban SET ten_nxb = ? WHERE ma_nxb = ?");
        $stmt->bind_param("si", $ten_nxb, $ma_nxb);
        if ($stmt->execute()) {
            $message = "Cập nhật nhà xuất bản thành công!";
            $success = true;
            header("Location: " . $_SERVER['PHP_SELF']); // Làm mới trang
            exit();
        } else {
            $message = "Lỗi: " . $conn->error;
        }
        $stmt->close();
    }
}

// Xử lý xóa nhà xuất bản
if (isset($_GET['delete'])) {
    $ma_nxb = intval($_GET['delete']);
    // Kiểm tra xem nhà xuất bản có đang được sử dụng trong bảng sach không
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM sach WHERE ma_nxb = ?");
    $stmt_check->bind_param("i", $ma_nxb);
    $stmt_check->execute();
    $count = $stmt_check->get_result()->fetch_row()[0];
    $stmt_check->close();

    if ($count > 0) {
        $message = "Lỗi: Không thể xóa nhà xuất bản vì đang được sử dụng trong sách!";
    } else {
        $stmt = $conn->prepare("DELETE FROM nha_xuat_ban WHERE ma_nxb = ?");
        $stmt->bind_param("i", $ma_nxb);
        if ($stmt->execute()) {
            $message = "Xóa nhà xuất bản thành công!";
            $success = true;
            header("Location: " . $_SERVER['PHP_SELF']); // Làm mới trang
            exit();
        } else {
            $message = "Lỗi: " . $conn->error;
        }
        $stmt->close();
    }
}

// Lấy thông tin nhà xuất bản để sửa (nếu có)
$edit_nxb = null;
if (isset($_GET['edit'])) {
    $ma_nxb = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM nha_xuat_ban WHERE ma_nxb = ?");
    $stmt->bind_param("i", $ma_nxb);
    $stmt->execute();
    $edit_nxb = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Quản Lý Nhà Xuất Bản</title>
    <link rel="stylesheet" href="assets/styles/quanlynxb.css">
    <link rel="stylesheet" href="assets/styles/tieudead.css">
</head>
<body>
    <div class="container">
        <h1>Quản Lý Nhà Xuất Bản</h1>

        <?php if ($message) { ?>
            <div class="message-box <?php echo $success ? 'success' : 'error'; ?>">
                <p><?php echo htmlspecialchars($message); ?></p>
                <a href="quanlysach.php" class="home-button">Quay lại trang chủ</a>
            </div>
        <?php } ?>

        <!-- Form thêm/sửa nhà xuất bản -->
        <h2><?php echo $edit_nxb ? 'Sửa Nhà Xuất Bản' : 'Thêm Nhà Xuất Bản Mới'; ?></h2>
        <form method="POST">
            <?php if ($edit_nxb) { ?>
                <input type="hidden" name="ma_nxb" value="<?php echo $edit_nxb['ma_nxb']; ?>">
            <?php } ?>
            <div class="form-group">
                <label for="ten_nxb">Tên nhà xuất bản:</label>
                <input type="text" id="ten_nxb" name="ten_nxb" value="<?php echo $edit_nxb ? htmlspecialchars($edit_nxb['ten_nxb']) : ''; ?>" required>
            </div>
            <button type="submit" name="<?php echo $edit_nxb ? 'edit_nxb' : 'add_nxb'; ?>">
                <?php echo $edit_nxb ? 'Cập Nhật' : 'Thêm'; ?>
            </button>
        </form>

        <!-- Danh sách nhà xuất bản -->
        <h2>Danh Sách Nhà Xuất Bản</h2>
        <table>
            <thead>
                <tr>
                    <th>Mã NXB</th>
                    <th>Tên NXB</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($nha_xuat_ban as $nxb) { ?>
                    <tr>
                        <td><?php echo $nxb['ma_nxb']; ?></td>
                        <td><?php echo htmlspecialchars($nxb['ten_nxb']); ?></td>
                        <td class="action-buttons">
                            <a href="?edit=<?php echo $nxb['ma_nxb']; ?>">Sửa</a>
                            <a href="?delete=<?php echo $nxb['ma_nxb']; ?>" onclick="return confirm('Bạn có chắc muốn xóa nhà xuất bản này?');">Xóa</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>