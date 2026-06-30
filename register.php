<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - Sarur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-center">إنشاء حساب جديد</h2>
        <form action="/register" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo \App\Helpers\Csrf::generate(); ?>">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">الاسم الكامل</label>
                <input type="text" name="full_name" class="w-full p-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">البريد الإلكتروني</label>
                <input type="email" name="email" class="w-full p-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">كلمة المرور</label>
                <input type="password" name="password" class="w-full p-2 border rounded" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">نوع الحساب</label>
                <select name="user_type" class="w-full p-2 border rounded">
                    <option value="client">عميل</option>
                    <option value="freelancer">مستقل</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-green-600 text-white p-2 rounded hover:bg-green-700">تسجيل</button>
        </form>
        <p class="mt-4 text-center">لديك حساب بالفعل؟ <a href="/login" class="text-blue-600">سجل دخول</a></p>
    </div>
</body>
</html>
