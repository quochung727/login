<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Lại Mật Khẩu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f2f8f7] min-h-screen flex items-center justify-center">
    <div class="bg-white p-10 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-3xl font-bold text-center mb-8">Đặt Lại Mật Khẩu</h2>
        <form action="login.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" placeholder="Nhập email của bạn" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5c4cfc]" required>
            </div>
            <button type="submit" class="w-full bg-[#5c4cfc] text-white py-3 rounded-md font-medium hover:bg-blue-700 transition">Gửi Yêu Cầu</button>
        </form>
    </div>
</body>
</html>