<?php 
session_start(); 

if (!isset($_SESSION['user_email'])) {
    header("Location: ../login.php");
    exit;
}

// Xử lý Thêm Sản Phẩm
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    
    if (!empty($name) && $price > 0) {
        // Lấy danh sách cũ
        $products = isset($_COOKIE['products_db']) ? json_decode($_COOKIE['products_db'], true) : [];
        
        // Tạo sản phẩm mới
        $new_product = [
            'id' => time(), // Dùng timestamp làm ID đơn giản
            'name' => $name,
            'price' => (float)$price
        ];
        
        // Thêm vào mảng và lưu lại Cookie
        $products[] = $new_product;
        setcookie('products_db', json_encode($products), time() + (86400 * 30), "/");
        
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sản Phẩm</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f2f8f7] min-h-screen flex flex-col font-sans">
    <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Logo</h1>
        <nav class="space-x-6 text-gray-600">
            <a href="index.php" class="hover:text-black font-medium">Quay lại</a>
        </nav>
    </header>

    <main class="flex-grow flex items-center justify-center py-10">
        <div class="bg-white p-10 rounded-xl shadow-sm w-full max-w-lg">
            <h2 class="text-2xl font-bold text-center mb-6">Thêm Sản Phẩm Mới</h2>
            <form action="create.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Tên Sản Phẩm</label>
                    <input type="text" name="name" required placeholder="Nhập tên sản phẩm" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:ring-2 focus:ring-[#5c4cfc] outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Giá (VNĐ)</label>
                    <input type="number" name="price" required placeholder="Nhập giá sản phẩm" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:ring-2 focus:ring-[#5c4cfc] outline-none">
                </div>
                <button type="submit" class="w-full bg-[#5c4cfc] text-white py-3 rounded-md font-medium hover:bg-blue-700 transition">Lưu Sản Phẩm</button>
            </form>
        </div>
    </main>
</body>
</html>