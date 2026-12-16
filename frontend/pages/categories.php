<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หมวดหมู่รายการ - CashFlow</title>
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
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2 font-bold text-lg text-emerald-600">
                <span
                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-600 text-white text-sm">฿</span>
                CashFlow
            </div>
            <div class="flex items-center gap-4 text-sm font-medium text-slate-600">
                <a href="dashboard.php" class="hover:text-emerald-600">ภาพรวม</a>
                <a href="transactions.php" class="hover:text-emerald-600">รายรับ-รายจ่าย</a>
                <a href="categories.php" class="text-emerald-600 font-semibold">หมวดหมู่</a>
                <a href="login.php" class="text-rose-600 hover:underline">ออกจากระบบ</a>
            </div>
        </div>
    </nav>

    <!-- เนื้อหาหลัก -->
    <main class="max-w-4xl mx-auto p-4 mt-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">จัดการหมวดหมู่</h1>
            <p class="text-sm text-slate-500">เพิ่มหรือจัดการหมวดหมู่สำหรับบันทึกรายรับและรายจ่าย</p>
        </div>

        <!-- ฟอร์มเพิ่มหมวดหมู่ -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <form action="../../backend/api/categories.php" method="POST"
                class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">ชื่อหมวดหมู่</label>
                    <input type="text" id="name" name="name" required placeholder="เช่น ค่ากาแฟ, โบนัส"
                        class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-slate-700 mb-1">ประเภท</label>
                    <select id="type" name="type"
                        class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="expense">รายจ่าย (Expense)</option>
                        <option value="income">รายรับ (Income)</option>
                    </select>
                </div>

                <button type="submit"
                    class="w-full py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition">
                    + เพิ่มหมวดหมู่
                </button>
            </form>
        </div>

        <!-- รายการหมวดหมู่ (ข้อมูลจำลองสำหรับเทส UI) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-sm text-slate-600">
                    <tr>
                        <th class="py-3 px-6">ชื่อหมวดหมู่</th>
                        <th class="py-3 px-6">ประเภท</th>
                        <th class="py-3 px-6 text-right">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <tr>
                        <td class="py-3.5 px-6 font-medium">เงินเดือน / ค่าแรง</td>
                        <td class="py-3.5 px-6">
                            <span
                                class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">รายรับ</span>
                        </td>
                        <td class="py-3.5 px-6 text-right text-slate-400">ค่าเริ่มต้น</td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-6 font-medium">ค่าอาหารและเครื่องดื่ม</td>
                        <td class="py-3.5 px-6">
                            <span
                                class="px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700">รายจ่าย</span>
                        </td>
                        <td class="py-3.5 px-6 text-right text-slate-400">ค่าเริ่มต้น</td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-6 font-medium">ค่ากาแฟ</td>
                        <td class="py-3.5 px-6">
                            <span
                                class="px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700">รายจ่าย</span>
                        </td>
                        <td class="py-3.5 px-6 text-right">
                            <button type="button" class="text-rose-600 hover:underline">ลบ</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>