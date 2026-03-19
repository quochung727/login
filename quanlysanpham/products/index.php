<?php 
session_start(); 

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['user_email'])) {
    header("Location: ../login.php");
    exit;
}

// 2. Logic timeout 30 phút
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset(); session_destroy(); header("Location: ../login.php"); exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

// 3. Lấy danh sách sản phẩm từ Cookie
$products = isset($_COOKIE['products_db']) ? json_decode($_COOKIE['products_db'], true) : [];

// 4. Xử lý XÓA sản phẩm
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $products = array_filter($products, function($p) use ($id_to_delete) {
        return $p['id'] != $id_to_delete;
    });
    // Cập nhật lại Cookie
    setcookie('products_db', json_encode(array_values($products)), time() + (86400 * 30), "/");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sách Sản Phẩm</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f2f8f7] min-h-screen flex flex-col font-sans">
    <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Logo</h1>
        <nav class="space-x-6 text-gray-600">
            <a href="../index.php" class="hover:text-black">Trang Chủ</a>
            <a href="index.php" class="text-black font-medium">Sản phẩm</a>
            <a href="../contact.php" class="hover:text-black">Liên Hệ</a>
            <a href="../logout.php" class="text-red-500 font-medium">Đăng Xuất</a>
        </nav>
    </header>

    <main class="flex-grow flex flex-col items-center mt-10 px-4">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Danh Sách Sản Phẩm</h2>
        <div class="bg-white rounded-xl shadow-sm w-full max-w-4xl overflow-hidden mb-6 p-6">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-700 border-b">
                        <th class="py-4 px-6 font-medium">ID</th>
                        <th class="py-4 px-6 font-medium">Tên Sản Phẩm</th>
                        <th class="py-4 px-6 font-medium">Giá</th>
                        <th class="py-4 px-6 font-medium text-center">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="4" class="py-10 text-center text-gray-400">Chưa có sản phẩm nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-4 px-6 text-gray-600">#<?php echo htmlspecialchars($p['id']); ?></td>
                            <td class="py-4 px-6 font-medium"><?php echo htmlspecialchars($p['name']); ?></td>
                            <td class="py-4 px-6 text-gray-600"><?php echo number_format($p['price'], 0, ',', '.'); ?> VNĐ</td>
                            <td class="py-4 px-6 text-center space-x-2">
                                <a href="index.php?action=delete&id=<?php echo $p['id']; ?>" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa?')"
                                   class="bg-red-500 text-white px-4 py-1.5 rounded text-sm hover:bg-red-600 transition">Xóa</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="mt-8 text-center">
                <a href="create.php" class="bg-[#5c4cfc] text-white px-6 py-2.5 rounded-md font-medium hover:bg-blue-700 transition inline-block">Thêm Sản Phẩm Mới</a>
            </div>
        </div>
    </main>
</body>
</html>