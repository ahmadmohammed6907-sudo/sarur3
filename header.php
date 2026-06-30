<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Sarur Marketplace'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-900">
    <nav class="bg-white shadow-sm border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-blue-600">سرور</a>
                    <div class="hidden md:ml-10 md:flex space-x-8 space-x-reverse">
                        <a href="/projects" class="text-gray-600 hover:text-blue-600">المشاريع</a>
                        <a href="/services" class="text-gray-600 hover:text-blue-600">الخدمات</a>
                        <a href="/freelancers" class="text-gray-600 hover:text-blue-600">المستقلين</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4 space-x-reverse">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="/dashboard" class="text-gray-600">لوحة التحكم</a>
                        <a href="/logout" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg">خروج</a>
                    <?php else: ?>
                        <a href="/login" class="text-gray-600">دخول</a>
                        <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">ابدأ الآن</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <main>
