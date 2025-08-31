<?php
require_once 'config.php';
$conn = getConnection();

if (isset($_GET['ma_dms'])) {
    $ma_dms = $_GET['ma_dms'];

    // Kiểm tra xem danh mục có sách nào không
    $sql_check = "SELECT COUNT(*) FROM sach WHERE ma_dms = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $ma_dms);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        header("Location: danhmuc.php?error=Không thể xóa vì danh mục đang có sách");
    } else {
        $sql = "DELETE FROM danhmuc_sach WHERE ma_dms = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $ma_dms);

        if ($stmt->execute()) {
            header("Location: danhmuc.php?success=Xóa danh mục thành công");
        } else {
            echo "Lỗi: " . $conn->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>