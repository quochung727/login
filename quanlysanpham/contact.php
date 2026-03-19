<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên Hệ</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f2f8f7] min-h-screen flex flex-col">
    <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Logo </h1>
        <nav class="space-x-6 text-gray-600">
            <a href="index.php" class="hover:text-black">Trang Chủ</a>
            <a href="products/index.php" class="hover:text-black">Sản phẩm</a>
            <a href="contact.php" class="text-black font-medium">Liên Hệ</a>
        </nav>
    </header>

    <main class="flex-grow flex items-center justify-center py-10">
        <div class="bg-white p-10 rounded-xl shadow-sm w-full max-w-lg">
            <h2 class="text-2xl font-bold text-center mb-6">Liên Hệ Với Chúng Tôi</h2>
            <form action="" method="POST" class="space-y-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Họ và Tên</label>
                    <input type="text" placeholder="Nhập họ tên" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" placeholder="Nhập email" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Chủ đề</label>
                    <input type="text" placeholder="Nhập chủ đề" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nội dung</label>
                    <textarea rows="4" placeholder="Nhập nội dung tin nhắn" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none"></textarea>
                </div>
                <button type="submit" class="w-full bg-[#5c4cfc] text-white py-3 rounded-md font-medium hover:bg-blue-700 transition">Gửi Tin Nhắn</button>
            </form>
        </div>
    </main>
</body>
</html>