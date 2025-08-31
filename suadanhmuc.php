<?php
require_once 'config.php';
$conn = getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ma_dms = $_POST['ma_dms'];
    $ten_dms = $_POST['ten_dms'];

    $sql = "UPDATE danhmuc_sach SET ten_dms = ? WHERE ma_dms = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $ten_dms, $ma_dms);

    if ($stmt->execute()) {
        header("Location: danhmuc.php?success=Cập nhật danh mục thành công");
    } else {
        echo "Lỗi: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>