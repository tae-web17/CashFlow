<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - CashFlow</title>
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
        .panel { padding: 56px 44px; align-self: center; }
        h1 { font-size: 28px; }
        .sub { color: var(--muted); margin: 4px 0 28px; }
        label { display: block; font-weight: 500; font-size: 14px; margin-bottom: 6px; }
        .field { position: relative; margin-bottom: 20px; }
        input {
            width: 100%; font: inherit; padding: 13px 16px; border-radius: 12px;
            border: 1.5px solid #cfdcd5; background: #fff; color: var(--ink);
        }
        input:focus { outline: none; border-color: var(--forest); box-shadow: 0 0 0 4px var(--mint); }
        #password { padding-right: 70px; }
        .toggle {
            position: absolute; right: 10px; bottom: 12px; border: 0; background: none;
            font: inherit; font-size: 13px; color: var(--muted); cursor: pointer;
        }
        .submit {
            width: 100%; font: inherit; font-weight: 600; padding: 14px; border: 0; border-radius: 12px;
            background: var(--forest); color: #fff; cursor: pointer; margin-top: 4px;
        }
        .submit:hover { background: #12594a; }
        button:focus-visible, a:focus-visible { outline: 3px solid var(--gold); outline-offset: 2px; }
        .error { background: #fff1f0; border: 1px solid #f5c2bd; color: #a8302a; padding: 12px 14px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; }
        .signup { text-align: center; margin-top: 24px; font-size: 14px; color: var(--muted); }
        .signup a { color: var(--forest); font-weight: 600; }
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
            <h1>เข้าสู่ระบบ</h1>
            <p class="sub">จัดการรายรับ-รายจ่ายส่วนตัวของคุณ</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="error" role="alert"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <form action="../../backend/api/login.php" method="POST">
                <div class="field">
                    <label for="email">อีเมล</label>
                    <input type="email" id="email" name="email" required placeholder="name@example.com">
                </div>
                <div class="field">
                    <label for="password">รหัสผ่าน</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                    <button type="button" class="toggle" id="toggle">แสดง</button>
                </div>
                <button type="submit" class="submit">เข้าสู่ระบบ</button>
            </form>

            <p class="signup">ยังไม่มีบัญชีใช่ไหม? <a href="register.php">สมัครสมาชิก</a></p>
        </section>
    </main>

    <script>
        const pw = document.getElementById('password');
        const toggle = document.getElementById('toggle');
        toggle.addEventListener('click', () => {
            const hidden = pw.type === 'password';
            pw.type = hidden ? 'text' : 'password';
            toggle.textContent = hidden ? 'ซ่อน' : 'แสดง';
        });
    </script>
</body>
</html>
