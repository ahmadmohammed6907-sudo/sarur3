<?php 
$title = "لوحة الإدارة - سرور";
include 'header.php'; 
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-bold mb-8 text-red-600">لوحة تحكم المسؤول</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border text-center">
            <p class="text-gray-500">إجمالي المستخدمين</p>
            <p class="text-3xl font-bold">0</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border text-center">
            <p class="text-gray-500">المشاريع المعلقة</p>
            <p class="text-3xl font-bold">0</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border text-center">
            <p class="text-gray-500">التقارير</p>
            <p class="text-3xl font-bold">0</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border text-center">
            <p class="text-gray-500">الأرباح</p>
            <p class="text-3xl font-bold">$0.00</p>
        </div>
    </div>

    <div class="mt-10 bg-white p-8 rounded-xl shadow-sm border">
        <h2 class="text-xl font-bold mb-4">إدارة المستخدمين</h2>
        <table class="w-full text-right">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3">الاسم</th>
                    <th class="p-3">البريد</th>
                    <th class="p-3">النوع</th>
                    <th class="p-3">الحالة</th>
                    <th class="p-3">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td colspan="5" class="p-10 text-center text-gray-500 italic">لا يوجد مستخدمون لعرضهم.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
