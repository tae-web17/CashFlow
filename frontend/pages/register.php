<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - CashFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'IBM Plex Sans Thai', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <!-- หัวข้อ -->
        <div class="text-center mb-7">
            <div
                class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-600 text-white font-bold text-xl mb-3">
                ฿
            </div>
            <h1 class="text-2xl font-bold text-slate-800">สร้างบัญชี CashFlow</h1>
            <p class="text-sm text-slate-500 mt-1">เริ่มต้นจดรายรับ-รายจ่ายอย่างเป็นระบบ</p>
        </div>

        <!-- กล่องแจ้งเตือน -->
        <?php if (isset($_GET['error'])): ?>
            <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-600 text-sm">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <!-- ฟอร์มสมัครสมาชิก -->
        <form action="../../backend/api/register.php" method="POST" class="space-y-4">
            <div>
                <label for="fullname" class="block text-sm font-medium text-slate-700 mb-1">ชื่อ-นามสกุล</label>
                <input type="text" id="fullname" name="fullname" required placeholder="เช่น ก้องภพ สุดหล่อ"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">อีเมล</label>
                <input type="email" id="email" name="email" required placeholder="name@example.com"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">รหัสผ่าน</label>
                <input type="password" id="password" name="password" required minlength="6"
                    placeholder="อย่างน้อย 6 ตัวอักษร"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800">
            </div>

            <div>
                <label for="confirm_password"
                    class="block text-sm font-medium text-slate-700 mb-1">ยืนยันรหัสผ่าน</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                    placeholder="กรอกรหัสผ่านอีกครั้ง"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800">
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition duration-150 shadow-sm mt-2">
                สมัครสมาชิก
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            มีบัญชีอยู่แล้วใช่ไหม?
            <a href="login.php" class="text-emerald-600 hover:underline font-medium">เข้าสู่ระบบ</a>
        </p>
    </div>

</body>

</html>