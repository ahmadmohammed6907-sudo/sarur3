<?php 
$title = "سرور - منصة العمل الحر";
include 'header.php'; 
?>

<div class="relative bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-right">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">أنجز أعمالك مع</span>
                        <span class="block text-blue-600 xl:inline">أفضل المستقلين</span>
                    </h1>
                    <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto lg:mr-0">
                        منصة سرور تجمع بين أصحاب المشاريع ونخبة من المستقلين المبدعين في مجالات البرمجة، التصميم، التسويق، والعديد من المجالات الأخرى.
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="/register" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10">
                                ابدأ الآن
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:mr-3">
                            <a href="/projects" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 md:py-4 md:text-lg md:px-10">
                                تصفح المشاريع
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">التصنيفات</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                كل ما تحتاجه في مكان واحد
            </p>
        </div>

        <div class="mt-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php 
                $categories = [
                    ['name' => 'تطوير المواقع', 'icon' => '🌐'],
                    ['name' => 'التصميم الجرافيكي', 'icon' => '🎨'],
                    ['name' => 'كتابة وترجمة', 'icon' => '✍️'],
                    ['name' => 'تسويق إلكتروني', 'icon' => '📈'],
                ];
                foreach($categories as $cat): ?>
                <div class="bg-gray-50 p-6 rounded-xl text-center hover:shadow-md transition">
                    <div class="text-4xl mb-4"><?php echo $cat['icon']; ?></div>
                    <h3 class="font-bold"><?php echo $cat['name']; ?></h3>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
