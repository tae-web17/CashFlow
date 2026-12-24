<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - CashFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --forest:#0b3d33; --mint:#bfe8cf; --gold:#f2c14e; --paper:#fbfdfb; --ink:#12241f; --muted:#5b6f68; }
        * { box-sizing: border-box; margin: 0; }
        body {
            font-family: 'IBM Plex Sans Thai', sans-serif; color: var(--ink);
            min-height: 100vh; display: grid; place-items: center; padding: 24px;
            background: #dcebe2;
        }
        .book {
            width: 100%; max-width: 920px; display: grid; grid-template-columns: 1fr 1fr;
            background: var(--paper); border-radius: 28px; overflow: hidden;
            box-shadow: 0 30px 60px -25px rgba(11,61,51,.45);
        }
        .cover { background: var(--forest); color: #fff; padding: 44px; display: grid; place-items: center; }
        .brand { font-size: 32px; font-weight: 700; display: flex; flex-direction: column; align-items: center; gap: 16px; }
        .coin {
            width: 110px; height: 110px; border-radius: 50%; display: grid; place-items: center; font-size: 56px;
            background: var(--gold); color: var(--forest); box-shadow: inset 0 0 0 7px #d9a62f;
        }
        .panel { padding: 40px 44px; }
        h1 { font-size: 28px; }
        .sub { color: var(--muted); margin: 4px 0 22px; }
        label { display: block; font-weight: 500; font-size: 14px; margin-bottom: 6px; }
        input {
            width: 100%; font: inherit; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px;
            border: 1.5px solid #cfdcd5; background: #fff; color: var(--ink);
        }
        input:focus { outline: none; border-color: var(--forest); box-shadow: 0 0 0 4px var(--mint); }
        .show { display: flex; align-items: center; gap: 8px; color: var(--muted); font-weight: 400; margin-bottom: 18px; cursor: pointer; }
        .show input { width: auto; margin: 0; accent-color: var(--forest); }
        .submit {
            width: 100%; font: inherit; font-weight: 600; padding: 14px; border: 0; border-radius: 12px;
            background: var(--forest); color: #fff; cursor: pointer;
        }
        .submit:hover { background: #12594a; }
        button:focus-visible, a:focus-visible { outline: 3px solid var(--gold); outline-offset: 2px; }
        .error { background: #fff1f0; border: 1px solid #f5c2bd; color: #a8302a; padding: 12px 14px; border-radius: 12px; margin-bottom: 18px; font-size: 14px; }
        .login { text-align: center; margin-top: 20px; font-size: 14px; color: var(--muted); }
        .login a { color: var(--forest); font-weight: 600; }
        @media (max-width: 720px) {
            .book { grid-template-columns: 1fr; max-width: 440px; }
            .cover { padding: 24px 28px; }
            .panel { padding: 32px 28px; }
        }
    </style>
</head>
<body>
    <main class="book">
        <section class="cover">
            <div class="brand"><span class="coin">฿</span> CashFlow</div>
        </section>

        <section class="panel">
            <h1>สร้างบัญชี</h1>
            <p class="sub">เริ่มต้นจดรายรับ-รายจ่ายอย่างเป็นระบบ</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="error" role="alert"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <form action="../../backend/api/register.php" method="POST">
                <label for="fullname">ชื่อ-นามสกุล</label>
                <input type="text" id="fullname" name="fullname" required placeholder="เช่น ก้องภพ สุดหล่อ">

                <label for="email">อีเมล</label>
                <input type="email" id="email" name="email" required placeholder="name@example.com">

                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" required minlength="6" placeholder="อย่างน้อย 6 ตัวอักษร">

                <label for="confirm_password">ยืนยันรหัสผ่าน</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6" placeholder="กรอกรหัสผ่านอีกครั้ง">

                <label class="show"><input type="checkbox" id="show"> แสดงรหัสผ่าน</label>

                <button type="submit" class="submit">สมัครสมาชิก</button>
            </form>

            <p class="login">มีบัญชีอยู่แล้วใช่ไหม? <a href="login.php">เข้าสู่ระบบ</a></p>
        </section>
    </main>

    <script>
        const pw = document.getElementById('password');
        const confirmPw = document.getElementById('confirm_password');

        document.getElementById('show').addEventListener('change', (e) => {
            pw.type = confirmPw.type = e.target.checked ? 'text' : 'password';
        });

        // เตือนเมื่อรหัสผ่านสองช่องไม่ตรงกัน
        function checkMatch() {
            confirmPw.setCustomValidity(confirmPw.value === pw.value ? '' : 'รหัสผ่านไม่ตรงกัน');
        }
        pw.addEventListener('input', checkMatch);
        confirmPw.addEventListener('input', checkMatch);
    </script>
</body>
</html>
