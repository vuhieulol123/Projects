<?php
session_start();
include 'config.php';
$conn = getConnection();

// Lấy danh sách thể loại sách
$the_loai_query = "SELECT ma_tls, ten_tls FROM the_loai_sach";
$the_loai_result = $conn->query($the_loai_query);
$the_loai_list = $the_loai_result->fetch_all(MYSQLI_ASSOC);

// Lấy danh sách nhà xuất bản
$nxb_query = "SELECT ma_nxb, ten_nxb FROM nha_xuat_ban";
$nxb_result = $conn->query($nxb_query);
$nxb_list = $nxb_result->fetch_all(MYSQLI_ASSOC);

// Xử lý tìm kiếm
$search_sql = "SELECT * FROM sach WHERE 1=1";
$params = [];
$types = "";

if (!empty($_GET['ma_sach'])) {
    $search_sql .= " AND ma_sach = ?";
    $params[] = intval($_GET['ma_sach']);
    $types .= "i";
}
if (!empty($_GET['ten_sach'])) {
    $search_sql .= " AND ten_sach LIKE ?";
    $params[] = "%" . $_GET['ten_sach'] . "%";
    $types .= "s";
}
if (!empty($_GET['ma_tls'])) {
    $search_sql .= " AND ma_tls = ?";
    $params[] = intval($_GET['ma_tls']);
    $types .= "i";
}
if (!empty($_GET['ma_nxb'])) {
    $search_sql .= " AND ma_nxb = ?";
    $params[] = intval($_GET['ma_nxb']);
    $types .= "i";
}

$stmt = $conn->prepare($search_sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$books = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Tìm Kiếm Sách</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/styles/timkiemsach.css">
</head>

<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4">Tìm Kiếm Sách</h1>
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Mã Sách:</label>
                <input type="text" class="form-control" name="ma_sach"
                    value="<?php echo htmlspecialchars($_GET['ma_sach'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tên Sách:</label>
                <input type="text" class="form-control" name="ten_sach"
                    value="<?php echo htmlspecialchars($_GET['ten_sach'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Thể Loại:</label>
                <select name="ma_tls" class="form-select">
                    <option value="">-- Chọn Thể Loại --</option>
                    <?php foreach ($the_loai_list as $tl) { ?>
                    <option value="<?php echo $tl['ma_tls']; ?>"
                        <?php if (isset($_GET['ma_tls']) && $_GET['ma_tls'] == $tl['ma_tls']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($tl['ten_tls']); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nhà Xuất Bản:</label>
                <select name="ma_nxb" class="form-select">
                    <option value="">-- Chọn Nhà Xuất Bản --</option>
                    <?php foreach ($nxb_list as $nxb) { ?>
                    <option value="<?php echo $nxb['ma_nxb']; ?>"
                        <?php if (isset($_GET['ma_nxb']) && $_GET['ma_nxb'] == $nxb['ma_nxb']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($nxb['ten_nxb']); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary">Tìm Kiếm</button>
                <button type="reset" class="btn btn-secondary">Làm Mới</button>
            </div>
        </form>

        <h2 class="mt-4">Kết Quả</h2>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Mã Sách</th>
                    <th>Tên Sách</th>
                    <th>Giá</th>
                    <th>Số Lượng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($book['ma_sach']); ?></td>
                    <td><?php echo htmlspecialchars($book['ten_sach']); ?></td>
                    <td><?php echo number_format($book['gia'], 2); ?> VNĐ</td>
                    <td><?php echo htmlspecialchars($book['so_luong']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/timkiemsach.js"></script>
</body>

</html>