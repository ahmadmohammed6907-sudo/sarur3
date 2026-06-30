<?php 
$title = htmlspecialchars($project['title']) . " - سرور";
include 'header.php'; 
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="mb-6">
        <a href="/projects" class="text-blue-600 hover:underline">← العودة للمشاريع</a>
    </nav>

    <div class="bg-white p-8 rounded-xl shadow-sm border mb-8">
        <div class="flex justify-between items-start mb-6">
            <h1 class="text-3xl font-bold"><?php echo htmlspecialchars($project['title']); ?></h1>
            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-bold">
                ميزانية: $<?php echo $project['budget_min']; ?> - $<?php echo $project['budget_max']; ?>
            </span>
        </div>

        <div class="prose max-w-none mb-8">
            <h2 class="text-xl font-bold mb-2">وصف المشروع</h2>
            <p class="text-gray-700 whitespace-pre-line"><?php echo htmlspecialchars($project['description']); ?></p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-6 border-t border-b">
            <div>
                <p class="text-gray-500 text-sm">صاحب المشروع</p>
                <p class="font-bold"><?php echo htmlspecialchars($project['client_name']); ?></p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">التصنيف</p>
                <p class="font-bold"><?php echo htmlspecialchars($project['category']); ?></p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">تاريخ النشر</p>
                <p class="font-bold"><?php echo date('Y-m-d', strtotime($project['created_at'])); ?></p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">الحالة</p>
                <p class="font-bold text-blue-600">مفتوح</p>
            </div>
        </div>

        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'freelancer'): ?>
            <div class="mt-8">
                <h3 class="text-xl font-bold mb-4">قدم عرضك الآن</h3>
                <form action="/proposals/submit" method="POST" class="space-y-4">
                    <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                    <div>
                        <label class="block text-gray-700 mb-2">قيمة العرض ($)</label>
                        <input type="number" name="bid_amount" class="w-full p-2 border rounded" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">رسالة العرض (Cover Letter)</label>
                        <textarea name="cover_letter" rows="5" class="w-full p-2 border rounded" required></textarea>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700">إرسال العرض</button>
                </form>
            </div>
        <?php elseif(!isset($_SESSION['user_id'])): ?>
            <div class="mt-8 p-6 bg-blue-50 rounded-lg text-center">
                <p>يجب عليك <a href="/login" class="text-blue-600 font-bold underline">تسجيل الدخول</a> كمستقل لتتمكن من تقديم عرض.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
