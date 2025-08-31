<?php
require_once 'config.php';
$conn = getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_dms = $_POST['ten_dms'];

    $sql = "INSERT INTO danhmuc_sach (ten_dms) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $ten_dms);

    if ($stmt->execute()) {
        header("Location: danhmuc.php?success=Thêm danh mục thành công");
    } else {
        echo "Lỗi: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>