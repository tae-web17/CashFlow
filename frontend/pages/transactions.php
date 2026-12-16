<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายรับ-รายจ่าย - CashFlow</title>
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
                <a href="dashboard.php" class="hover:text-emerald-600">ภาพรวม</a>
                <a href="transactions.php" class="text-emerald-600 font-semibold">รายรับ-รายจ่าย</a>
                <a href="categories.php" class="hover:text-emerald-600">หมวดหมู่</a>
                <a href="login.php" class="text-rose-600 hover:underline">ออกจากระบบ</a>
            </div>
        </div>
    </nav>

    <!-- เนื้อหาหลัก -->
    <main class="max-w-5xl mx-auto p-4 mt-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">บันทึกรายรับ-รายจ่าย</h1>
            <p class="text-sm text-slate-500">เพิ่มรายการใหม่และดูประวัติการใช้จ่ายของคุณ</p>
        </div>

        <!-- ฟอร์มบันทึกรายการ -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <form action="../../backend/api/transactions.php" method="POST"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label for="type" class="block text-sm font-medium text-slate-700 mb-1">ประเภท</label>
                    <select id="type" name="type"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white text-sm">
                        <option value="expense">รายจ่าย</option>
                        <option value="income">รายรับ</option>
                    </select>
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-slate-700 mb-1">จำนวนเงิน (บาท)</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" required placeholder="0.00"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">หมวดหมู่</label>
                    <select id="category_id" name="category_id"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white text-sm">
                        <option value="1">ค่าอาหารและเครื่องดื่ม</option>
                        <option value="2">ค่ากาแฟ</option>
                        <option value="3">เงินเดือน / ค่าแรง</option>
                    </select>
                </div>

                <div>
                    <label for="transaction_date" class="block text-sm font-medium text-slate-700 mb-1">วันที่</label>
                    <input type="date" id="transaction_date" name="transaction_date" required
                        value="<?= date('Y-m-d') ?>"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                </div>

                <div>
                    <button type="submit"
                        class="w-full py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition text-sm">
                        + บันทึกรายการ
                    </button>
                </div>

                <div class="sm:col-span-2 lg:col-span-5">
                    <label for="note" class="block text-sm font-medium text-slate-700 mb-1">หมายเหตุ (ไม่บังคับ)</label>
                    <input type="text" id="note" name="note" placeholder="เช่น ข้าวมันไก่ตอนเที่ยง, ค่ารถเมล์"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                </div>
            </form>
        </div>

        <!-- ตารางประวัติรายการ (ข้อมูลจำลองสำหรับเทส UI) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-sm text-slate-600">
                        <tr>
                            <th class="py-3 px-5">วันที่</th>
                            <th class="py-3 px-5">หมวดหมู่</th>
                            <th class="py-3 px-5">หมายเหตุ</th>
                            <th class="py-3 px-5">ประเภท</th>
                            <th class="py-3 px-5 text-right">จำนวนเงิน</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm tabular-nums">
                        <tr>
                            <td class="py-3.5 px-5 text-slate-500">16/12/2026</td>
                            <td class="py-3.5 px-5 font-medium">ค่าอาหารและเครื่องดื่ม</td>
                            <td class="py-3.5 px-5 text-slate-600">มื้อเที่ยง</td>
                            <td class="py-3.5 px-5">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700">รายจ่าย</span>
                            </td>
                            <td class="py-3.5 px-5 text-right font-semibold text-rose-600">-85.00 ฿</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-5 text-slate-500">15/12/2026</td>
                            <td class="py-3.5 px-5 font-medium">เงินเดือน / ค่าแรง</td>
                            <td class="py-3.5 px-5 text-slate-600">ค่าตอบแทนรายปักษ์</td>
                            <td class="py-3.5 px-5">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">รายรับ</span>
                            </td>
                            <td class="py-3.5 px-5 text-right font-semibold text-emerald-600">+4,500.00 ฿</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>

</html>