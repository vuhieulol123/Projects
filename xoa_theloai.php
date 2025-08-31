<?php
require_once 'config.php';
$conn = getConnection();

if (isset($_GET['ma_tls'])) {
    $ma_tls = $_GET['ma_tls'];

    // Kiểm tra xem thể loại có sách nào không
    $sql_check = "SELECT COUNT(*) FROM sach WHERE ma_tls = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $ma_tls);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        header("Location: theloai.php?error=Không thể xóa vì thể loại đang có sách");
    } else {
        $sql = "DELETE FROM the_loai_sach WHERE ma_tls = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $ma_tls);

        if ($stmt->execute()) {
            header("Location: theloaisach.php?success=Xóa thể loại thành công");
        } else {
            echo "Lỗi: " . $conn->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>