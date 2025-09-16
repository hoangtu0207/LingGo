<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    @vite('resources/css/app.css') <!-- dùng Tailwind -->
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-lg flex w-[800px] overflow-hidden">
        <!-- Logo bên trái -->
        <div class="w-1/2 bg-blue-600 flex items-center justify-center p-8">
            {{-- <h1 class="text-white text-3xl font-bold">LingGo</h1> --}}
        </div>

        <!-- Form bên phải -->
        <div class="w-1/2 p-8">
            <h2 class="text-2xl font-semibold text-gray-700 mb-6">Đăng nhập</h2>

            <form action="#" method="POST" class="space-y-4">
                @csrf
                <!-- Email -->
                <div>
                    <label for="email" class="block text-gray-600">Email</label>
                    <input type="email" id="email" name="email"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                           placeholder="Nhập email">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-gray-600">Mật khẩu</label>
                    <input type="password" id="password" name="password"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                           placeholder="Nhập mật khẩu">
                </div>

                <!-- Nút đăng nhập -->
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    Đăng nhập
                </button>
            </form>

            <!-- Link đăng ký -->
            <p class="text-sm text-gray-500 mt-4">
                Chưa có tài khoản?
                <a href="/dangky" class="text-blue-600 hover:underline">Đăng ký</a>
            </p>
        </div>
    </div>

</body>
</html>
