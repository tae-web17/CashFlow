<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ภาพรวม - CashFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'IBM Plex Sans Thai', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 min-h-screen text-slate-800">

    <!-- แถบเมนูด้านบน -->
    <nav class="bg-white border-b border-slate-200 px-4 py-3">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2 font-bold text-lg text-emerald-600">
                <span
                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-600 text-white text-sm">฿</span>
                CashFlow
            </div>
            <div class="flex items-center gap-4 text-sm font-medium text-slate-600">
                <a href="dashboard.php" class="text-emerald-600 font-semibold">ภาพรวม</a>
                <a href="transactions.php" class="hover:text-emerald-600">รายรับ-รายจ่าย</a>
                <a href="categories.php" class="hover:text-emerald-600">หมวดหมู่</a>
                <a href="login.php" class="text-rose-600 hover:underline">ออกจากระบบ</a>
            </div>
        </div>
    </nav>

    <!-- เนื้อหาหลัก -->
    <main class="max-w-5xl mx-auto p-4 mt-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">ภาพรวมการเงิน</h1>
                <p class="text-sm text-slate-500">สรุปสถานะรายรับ รายจ่าย และยอดคงเหลือของคุณ</p>
            </div>
            <a href="transactions.php"
                class="inline-flex items-center justify-center py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
                + บันทึกรายการใหม่
            </a>
        </div>

        <!-- การ์ดสรุปยอด 3 ใบ (ข้อมูลจำลองสำหรับเทส UI) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 tabular-nums">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <p class="text-sm font-medium text-slate-500">รายรับทั้งหมด</p>
                <p class="text-2xl font-bold text-emerald-600 mt-2">+12,500.00 ฿</p>
                <p class="text-xs text-slate-400 mt-2">อัปเดตล่าสุดเดือนธันวาคม</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <p class="text-sm font-medium text-slate-500">รายจ่ายทั้งหมด</p>
                <p class="text-2xl font-bold text-rose-600 mt-2">-4,285.00 ฿</p>
                <p class="text-xs text-slate-400 mt-2">อัปเดตล่าสุดเดือนธันวาคม</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <p class="text-sm font-medium text-slate-500">ยอดคงเหลือ</p>
                <p class="text-2xl font-bold text-slate-800 mt-2">8,215.00 ฿</p>
                <p class="text-xs text-emerald-600 font-medium mt-2">รายรับมากกว่ารายจ่าย</p>
            </div>
        </div>

        <!-- รายการล่าสุด (ข้อมูลจำลองสำหรับเทส UI) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">รายการล่าสุด</h2>
                <a href="transactions.php" class="text-sm text-emerald-600 hover:underline font-medium">ดูทั้งหมด</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-sm text-slate-600">
                        <tr>
                            <th class="py-3 px-6">วันที่</th>
                            <th class="py-3 px-6">หมวดหมู่</th>
                            <th class="py-3 px-6">หมายเหตุ</th>
                            <th class="py-3 px-6 text-right">จำนวนเงิน</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm tabular-nums">
                        <tr>
                            <td class="py-3.5 px-6 text-slate-500">16/12/2026</td>
                            <td class="py-3.5 px-6 font-medium">ค่าอาหารและเครื่องดื่ม</td>
                            <td class="py-3.5 px-6 text-slate-600">มื้อเที่ยง</td>
                            <td class="py-3.5 px-6 text-right font-semibold text-rose-600">-85.00 ฿</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-6 text-slate-500">15/12/2026</td>
                            <td class="py-3.5 px-6 font-medium">เงินเดือน / ค่าแรง</td>
                            <td class="py-3.5 px-6 text-slate-600">ค่าตอบแทนรายปักษ์</td>
                            <td class="py-3.5 px-6 text-right font-semibold text-emerald-600">+4,500.00 ฿</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>

</html>