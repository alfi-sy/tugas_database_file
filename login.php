<?php
/**
 * login.php
 * Halaman login sesuai tabel `login` (id_login, username, password_hash).
 * Akun awal: admin / admin123
 */
session_start();

/* ====== KONFIGURASI DATABASE (sesuaikan) ====== */
const DB_HOST = 'localhost';
const DB_NAME = 'nama_database';
const DB_USER = 'root';
const DB_PASS = '';
const REDIRECT_AFTER_LOGIN = 'dashboard.php';
/* ============================================== */

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}

// Sudah login → langsung ke dashboard
if (!empty($_SESSION['id_login'])) {
    header('Location: ' . REDIRECT_AFTER_LOGIN);
    exit;
}

// Token CSRF
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $token    = $_POST['csrf'] ?? '';

    if (!hash_equals($_SESSION['csrf'], $token)) {
        $error = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        try {
            $stmt = db()->prepare('SELECT id_login, username, password_hash FROM login WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['id_login'] = (int) $user['id_login'];
                $_SESSION['username'] = $user['username'];
                unset($_SESSION['csrf']);
                header('Location: ' . REDIRECT_AFTER_LOGIN);
                exit;
            }
            $error = 'Username atau password salah.';
        } catch (PDOException $e) {
            $error = 'Tidak dapat terhubung ke database. Periksa konfigurasi di login.php.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#12072b;
  --bg-2:#1d0d45;
  --panel:#1a0f3a;
  --field:#231650;
  --line:rgba(255,255,255,.12);
  --text:#fff;
  --muted:#b9aedb;
  --accent-1:#6a3fd6;
  --accent-2:#4f7fd8;
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%}
body{
  font-family:'Poppins',system-ui,sans-serif;
  background:radial-gradient(1200px 700px at 20% 0%,#3a1a7a 0%,var(--bg) 60%);
  color:var(--text);
  display:flex;align-items:center;justify-content:center;
  padding:24px;
}
.card{
  width:100%;max-width:1100px;min-height:600px;
  display:grid;grid-template-columns:1.15fr 1fr;
  border-radius:20px;overflow:hidden;
  background:var(--bg);
  box-shadow:0 30px 80px rgba(0,0,0,.55),0 0 0 1px var(--line);
}

/* ---------- Sisi kiri: luar angkasa ---------- */
.space{
  position:relative;overflow:hidden;
  background:linear-gradient(160deg,#1b0b45 0%,#0e0526 100%);
  min-height:260px;
}
.stars,.stars::before,.stars::after{
  content:"";position:absolute;inset:0;
  background-image:
    radial-gradient(1.5px 1.5px at 12% 18%,#fff 50%,transparent 51%),
    radial-gradient(1px 1px at 30% 70%,#fff 50%,transparent 51%),
    radial-gradient(1.5px 1.5px at 55% 30%,#fff 50%,transparent 51%),
    radial-gradient(1px 1px at 75% 80%,#fff 50%,transparent 51%),
    radial-gradient(1px 1px at 88% 22%,#fff 50%,transparent 51%),
    radial-gradient(1px 1px at 45% 90%,#fff 50%,transparent 51%),
    radial-gradient(1.5px 1.5px at 68% 55%,#cfc3ff 50%,transparent 51%),
    radial-gradient(1px 1px at 20% 45%,#cfc3ff 50%,transparent 51%);
  opacity:.8;
}
.stars::before{transform:scale(1.6) rotate(25deg);opacity:.45}
.stars::after{transform:scale(2.3) rotate(-15deg);opacity:.3}

.planet-big{
  position:absolute;top:-80px;left:-90px;width:380px;height:380px;border-radius:50%;
  background:
    radial-gradient(circle at 70% 75%,rgba(15,5,50,.85) 0 30%,transparent 55%),
    radial-gradient(circle at 35% 30%,#7fd4ff 0%,#3b8fe0 35%,#2a4bb8 65%,#1a1a6e 100%);
  box-shadow:0 0 90px rgba(80,160,255,.35);
}
.planet-big::after{ /* kawah */
  content:"";position:absolute;inset:0;border-radius:50%;
  background:
    radial-gradient(circle at 30% 55%,rgba(255,255,255,.12) 0 6%,transparent 7%),
    radial-gradient(circle at 50% 25%,rgba(255,255,255,.1) 0 4%,transparent 5%),
    radial-gradient(circle at 20% 35%,rgba(255,255,255,.1) 0 5%,transparent 6%);
}
.planet-small{
  position:absolute;top:44%;left:42%;width:96px;height:96px;border-radius:50%;
  background:radial-gradient(circle at 35% 30%,#f4e6ff 0%,#c9a7ff 40%,#8a55e0 80%);
  box-shadow:0 0 40px rgba(190,140,255,.5);
}
.planet-mini{
  position:absolute;top:30%;left:70%;width:34px;height:34px;border-radius:50%;
  background:radial-gradient(circle at 35% 30%,#ffe3f1,#c276e8 70%);
  box-shadow:0 0 20px rgba(220,140,255,.45);
}
.comet{
  position:absolute;top:22%;left:55%;width:120px;height:2px;
  background:linear-gradient(90deg,transparent,#fff);
  transform:rotate(35deg);opacity:.7;
}
.comet.two{top:58%;left:20%;width:80px;opacity:.5}

.brand{
  position:absolute;top:22px;left:24px;z-index:2;
  font-weight:700;font-size:15px;letter-spacing:.3px;
  display:flex;align-items:center;gap:8px;
}
.brand i{
  width:22px;height:22px;border-radius:6px;display:inline-block;
  background:linear-gradient(135deg,var(--accent-1),var(--accent-2));
}
.tagline{
  position:absolute;left:28px;bottom:30px;z-index:2;
  font-size:22px;font-weight:800;line-height:1.2;
}
.tagline span{color:#a98bff}

/* ---------- Sisi kanan: form ---------- */
.panel{
  background:linear-gradient(180deg,var(--panel),#150a30);
  padding:56px 52px;
  display:flex;flex-direction:column;justify-content:center;
}
.panel h1{font-size:40px;font-weight:800;letter-spacing:.5px;margin-bottom:6px}
.panel .sub{font-size:13px;font-weight:600;margin-bottom:18px}

.field{
  display:flex;align-items:center;gap:10px;
  background:var(--field);
  border:1px solid transparent;border-radius:8px;
  padding:0 14px;margin-bottom:12px;
  transition:border-color .2s,box-shadow .2s;
}
.field:focus-within{border-color:#8c6bff;box-shadow:0 0 0 3px rgba(140,107,255,.25)}
.field svg{flex:none;width:18px;height:18px;stroke:var(--muted);fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.field input{
  flex:1;min-width:0;background:none;border:0;outline:0;
  color:var(--text);font:500 14px 'Poppins',sans-serif;
  padding:14px 0;
}
.field input::placeholder{color:#8f84b8}
.toggle{
  background:none;border:0;cursor:pointer;color:var(--muted);
  font:500 12px 'Poppins',sans-serif;padding:6px 2px;
}
.toggle:hover{color:#fff}

.btn{
  width:100%;margin-top:6px;border:0;cursor:pointer;
  padding:14px;border-radius:8px;
  font:600 15px 'Poppins',sans-serif;color:#fff;
  background:linear-gradient(90deg,var(--accent-1),var(--accent-2));
  transition:transform .15s,box-shadow .2s,filter .2s;
}
.btn:hover{filter:brightness(1.1);box-shadow:0 8px 24px rgba(106,63,214,.45)}
.btn:active{transform:translateY(1px)}
.btn:focus-visible{outline:2px solid #fff;outline-offset:2px}

.alert{
  background:rgba(255,80,110,.12);
  border:1px solid rgba(255,100,125,.5);
  color:#ffc3cf;font-size:13px;
  padding:10px 14px;border-radius:8px;margin-bottom:14px;
}
.foot{margin-top:22px;padding-top:16px;border-top:1px solid var(--line);font-size:11px;color:var(--muted)}

@media (max-width:820px){
  body{padding:0;align-items:stretch}
  .card{grid-template-columns:1fr;border-radius:0;min-height:100vh;max-width:none}
  .space{min-height:230px}
  .planet-big{width:300px;height:300px;top:-90px;left:-70px}
  .planet-small,.planet-mini{display:none}
  .tagline{font-size:18px;bottom:20px}
  .panel{padding:36px 26px 44px}
  .panel h1{font-size:34px}
}
@media (prefers-reduced-motion:no-preference){
  .planet-small{animation:float 7s ease-in-out infinite}
  @keyframes float{50%{transform:translateY(-10px)}}
}
</style>
</head>
<body>
<main class="card">

  <section class="space" aria-hidden="true">
    <div class="stars"></div>
    <div class="planet-big"></div>
    <div class="planet-small"></div>
    <div class="planet-mini"></div>
    <div class="comet"></div>
    <div class="comet two"></div>
    <div class="brand"><i></i>Nama Aplikasi</div>
    <div class="tagline">SIGN IN TO YOUR<br><span>ADVENTURE!</span></div>
  </section>

  <section class="panel">
    <h1>SIGN IN</h1>
    <p class="sub">Masuk dengan akun Anda</p>

    <?php if ($error): ?>
      <div class="alert" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post" action="" autocomplete="on" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

      <label class="field">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
        <input type="text" name="username" placeholder="Username" maxlength="50"
               value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
               autocomplete="username" required autofocus>
      </label>

      <label class="field">
        <svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
        <input type="password" id="password" name="password" placeholder="Password"
               autocomplete="current-password" required>
        <button type="button" class="toggle" id="toggle" aria-label="Tampilkan password">Lihat</button>
      </label>

      <button type="submit" class="btn">Masuk</button>
    </form>

    <p class="foot">Masuk berarti Anda menyetujui syarat dan ketentuan yang berlaku.</p>
  </section>

</main>

<script>
  const pw = document.getElementById('password');
  const tg = document.getElementById('toggle');
  tg.addEventListener('click', () => {
    const show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    tg.textContent = show ? 'Sembunyikan' : 'Lihat';
    tg.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
  });
</script>
</body>
</html>
