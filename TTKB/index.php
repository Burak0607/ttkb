<?php
include("baglan.php");
session_start();

$login_err = "";

// 1. YÖNETİCİ GİRİŞ İŞLEMİ
if (isset($_POST["giris"])) {
    // Hata buradaydı: Formdaki 'name' değeri ile PHP'deki anahtar aynı olmalı
    $username = $_POST["kullaniciadi"] ?? ""; // HTML'deki name="kullaniciadi" 
    $parola = $_POST["parola"] ?? "";

    if (!empty($username) && !empty($parola)) {
        $sorgu = $baglan->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = ? AND parola = ?");
        $sorgu->execute([$username, $parola]);
        $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

        if ($kullanici) {
            $_SESSION["kullanici_adi"] = $kullanici["kullanici_adi"];
            $_SESSION["daire_no"] = $kullanici["daire_no"]; 
            header("Location: ekle.php"); 
            exit;
        } else {
            $login_err = "Hatalı kullanıcı adı veya şifre!";
        }
    } else {
        $login_err = "Lütfen tüm alanları doldurun!";
    }
}

// 2. ARAMA VE REHBER LİSTELEME
$ara = isset($_GET['ara']) ? $_GET['ara'] : "";

if (!empty($ara)) {
    $sql = "SELECT * FROM rehber WHERE Ad LIKE ? OR Soyad LIKE ? ORDER BY Ad ASC";
    $sorgu_rehber = $baglan->prepare($sql);
    $sorgu_rehber->execute(["%$ara%", "%$ara%"]);
} else {
    $sql = "SELECT * FROM rehber ORDER BY Ad ASC";
    $sorgu_rehber = $baglan->prepare($sql);
    $sorgu_rehber->execute();
}

$toplam_kayit = $sorgu_rehber->rowCount();

function daireAdiGetir($id) {
    $daireler = [
        1 => "İDARİ VE MALİ İŞLER DAİRE BAŞKANLIĞI",
        2 => "EĞİTİM ARAŞTIRMALARI DAİRE BAŞKANLIĞI",
        3 => "İZLEME VE DEĞERLENDİRME DAİRE BAŞKANLIĞI",
        4 => "EĞİTİM POLİTİKALARI DAİRE BAŞKANLIĞI",
        5 => "ÖĞRETİM PROGRAMLARI DAİRE BAŞKANLIĞI",
        6 => "KURUL İŞLERİ DAİRE BAŞKANLIĞI",
        7 => "DERS KİTAPLARI VE ÖĞRETİM MATERYALLERİ DAİRE BAŞKANLIĞI",
        8 => "DESTEK HİZMETLERİ"
    ];
    return $daireler[$id] ?? "Genel / Diğer Birim";
}
?>

<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TTKB | Personel Rehberi</title>
    
    <!-- Bootstrap 5.3.3 Güncel ve Kararlı Sürüm -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">


    <style>
        :root { --ana-renk: #0d6efd; --koyu: #1a1d20; --tatli-pembe: #fce4ec; --koyu-pembe: #f06292; }
        body { background-color: var(--tatli-pembe); font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { background-color: var(--koyu) !important; border-bottom: 4px solid var(--koyu-pembe); padding: 10px 0; }
        .logo-img { height: 50px; margin-right: 15px; }
        .live-clock { color: #fff; background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 50px; font-size: 0.85rem; border: 1px solid rgba(255,255,255,0.2); }
        .rehber-container { background: white; border-radius: 20px; overflow: visible; box-shadow: 0 10px 30px rgba(240, 98, 146, 0.1); }
        .table thead { background-color: #fdf2f5; color: #ad1457; border-bottom: 2px solid #f8bbd0; }
        .table thead th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; padding: 20px; }
        .person-img { width: 60px; height: 60px; object-fit: cover; border-radius: 15px; border: 3px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); cursor: pointer; transition: 0.4s; }
        .person-wrapper { position: relative; display: inline-block; }
        .person-wrapper:hover .person-img { transform: scale(1.15); border-color: var(--koyu-pembe); }
        .hover-card { position: absolute; left: 85px; top: -100px; width: 340px; background: white; border-radius: 25px; box-shadow: 0 25px 60px rgba(0,0,0,0.2); display: none; z-index: 9999; padding: 30px; border: 1px solid #f8bbd0; animation: popIn 0.3s ease-out; }
        .person-wrapper:hover .hover-card { display: block; }
        @keyframes popIn { from { opacity: 0; transform: scale(0.9) translateX(-20px); } to { opacity: 1; transform: scale(1) translateX(0); } }
        .login-card { background: white; border-radius: 25px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.05); padding: 35px !important; border-top: 6px solid var(--koyu-pembe) !important; }
        .btn-giris { background: var(--koyu); color: white; font-weight: bold; border-radius: 12px; transition: 0.4s; border:none; width:100%; padding: 10px; }
        .btn-giris:hover { background: #000; transform: translateY(-3px); }
        .btn-search { border-radius: 0 50px 50px 0; background: var(--koyu-pembe); color: white; border: none; padding: 0 20px; }
        .btn-clear { border-radius: 50px 0 0 50px; background: #880e4f; color: white; padding: 0 15px; text-decoration: none; font-size: 0.75rem; font-weight: bold; display: flex; align-items: center; }
        .count-footer-badge { background: var(--koyu-pembe); color: white; padding: 6px 15px; border-radius: 8px; font-weight: bold; }
        footer { margin-top: auto; padding: 25px; background: #fff; border-top: 1px solid #f8bbd0; font-size: 0.85rem; }
        .table-responsive { overflow: visible !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark shadow-sm sticky-top">
        <div class="container-fluid px-5 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="img/ttkb2.jpeg" alt="Logo" class="logo-img">
                <div>
                    <span class="text-white fw-bold text-uppercase d-block" style="letter-spacing:1px; font-size: 1rem;">Talim ve Terbiye Kurulu Başkanlığı</span>
                    <span class="text-white-50 small">Personel Bilgi Rehberi</span>
                </div>
            </div>
            <div id="clockDisplay" class="live-clock">Yükleniyor...</div>
        </div>
    </nav>

    <div class="container-fluid px-5 mt-5 mb-5">
        <div class="row">
            <div class="col-lg-9 mb-4">
                <div class="rehber-container bg-white">
                    <div class="p-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark text-uppercase">Personel Listesi</h5>
                        <form action="" method="GET" class="d-flex w-50 shadow-sm" style="border-radius: 50px; overflow: hidden; border: 1px solid #f8bbd0;">
                            <?php if (!empty($ara)): ?>
                                <a href="index.php" class="btn-clear">TÜMÜ</a>
                            <?php endif; ?>
                            <input type="text" name="ara" class="form-control border-0 px-4" placeholder="İsim ile hızlı ara..." value="<?= htmlspecialchars($ara) ?>">
                            <button type="submit" class="btn-search text-uppercase fw-bold">Ara</button>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center">PROFiL</th>
                                    <th>AD SOYAD</th>
                                    <th>BİRİM / DAİRE</th>
                                    <th>UNVAN</th>
                                    <th class="text-center">ODA</th>
                                    <th class="text-center">TELEFON</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($toplam_kayit > 0): ?>
                                    <?php while ($satir = $sorgu_rehber->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td class="text-center">
                                                <div class="person-wrapper">
                                                    <img src="<?= !empty($satir['Foto']) ? $satir['Foto'] : 'img/no-avatar.png' ?>" class="person-img">
                                                    <div class="hover-card">
                                                        <div class="text-center mb-3">
                                                            <img src="<?= !empty($satir['Foto']) ? $satir['Foto'] : 'img/no-avatar.png' ?>" style="width: 140px; height: 140px; object-fit: cover; border-radius: 20px; border: 5px solid #fce4ec;">
                                                        </div>
                                                        <h4 class="fw-bold text-center text-dark text-uppercase"><?= htmlspecialchars($satir['Ad'] . " " . $satir['Soyad']) ?></h4>
                                                        <p class="text-center text-muted small"><?= daireAdiGetir($satir['daire_no']) ?></p>
                                                        <hr>
                                                        <div class="row text-center small">
                                                            <div class="col-6 border-end"><b>UNVAN</b><br><?= htmlspecialchars($satir['Unvan']) ?></div>
                                                            <div class="col-6"><b>ODA</b><br><?= htmlspecialchars($satir['OdaNo'] ?? '-') ?></div>
                                                        </div>
                                                        <div class="mt-3 text-center h4 fw-bold text-danger"><?= htmlspecialchars($satir['Telefon']) ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold text-uppercase"><?= htmlspecialchars($satir['Ad'] . " " . $satir['Soyad']) ?></td>
                                            <td style="font-size: 0.72rem; font-weight: 700; color: #666;"><?= daireAdiGetir($satir['daire_no']) ?></td>
                                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($satir['Unvan']) ?></span></td>
                                            <td class="text-center fw-bold"><?= htmlspecialchars($satir['OdaNo'] ?? '-') ?></td>
                                            <td class="text-center fw-bold text-primary"><?= htmlspecialchars($satir['Telefon']) ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center py-5">Kayıt bulunamadı.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card login-card sticky-top shadow-sm" style="top: 90px;">
                    <h6 class="fw-bold text-center mb-4 text-uppercase">Yönetici Erişimi</h6>
                    <?php if(!empty($login_err)): ?>
                        <div class="alert alert-danger py-1 small text-center"><?= $login_err ?></div>
                    <?php endif; ?>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <input type="text" name="kullaniciadi" class="form-control" placeholder="Kullanıcı Adı" required>
                        </div>
                        <div class="mb-4">
                            <input type="password" name="parola" class="form-control" placeholder="Şifre" required>
                        </div>
                        <button type="submit" name="giris" class="btn btn-giris">GİRİŞ YAP</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container-fluid px-5 d-flex justify-content-between align-items-center">
            <span class="text-muted small">Tasarım: <strong>Muhammed Burak KARAKAŞ</strong></span>
            <div class="count-footer-badge">Sistem Kayıtlı: <?= $toplam_kayit ?> Personel</div>
        </div>
    </footer>

    <script>
        function updateClock() {
            const now = new Date();
            const options = { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
            document.getElementById('clockDisplay').innerText = now.toLocaleDateString('tr-TR', options);
        }
        setInterval(updateClock, 1000);
        updateClock();
    
        <?php if (!empty($ara)): ?>
        setTimeout(function() { window.location.href = 'index.php'; }, 75000); 
        <?php endif; ?>
    </script>
</body>
</html>
