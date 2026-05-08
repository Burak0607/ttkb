<?php
include("baglan.php");
session_start(); 

// 1. GÜVENLİK KONTROLÜ
// Oturum yoksa veya daire bilgisi boşsa doğrudan ana sayfaya (index.php) atar.
if (!isset($_SESSION["kullanici_adi"]) || !isset($_SESSION["daire_no"])) {
    header("Location: index.php");
    exit;
}

$oturum_daire_id = (int)$_SESSION["daire_no"]; 

// 2. SİLME İŞLEMİ (GÜVENLİ)
if(isset($_GET['sil'])) {
    $sil_id = (int)$_GET['sil']; 
    // Sadece kendi dairesine ait personeli silebilir (Daire = ? kontrolü bu yüzden kritik)
    $sqlsil = "DELETE FROM rehber WHERE Id = ? AND daire_no= ?";
    $sorgusil = $baglan->prepare($sqlsil);
    $sorgusil->execute([$sil_id, $oturum_daire_id]);
    header('location:ekle.php');
    exit; 
}

// 3. VERİ LİSTELEME
// Sadece giriş yapan dairenin personelini çeker
$sql = "SELECT * FROM rehber WHERE daire_no = ? ORDER BY Id DESC";
$sorgu = $baglan->prepare($sql);
$sorgu->execute([$oturum_daire_id]);

// Daire İsimleri (Index.php ile aynı sırada olmalı)
$daireler = [
    1 => "İdari ve Mali İşler",
    2 => "Eğitim Politikaları",
    3 => "Program Geliştirme",
    4 => "Ders Kitapları",
    5 => "Elektronik Eğitim"
];
$aktif_daire_adi = $daireler[$oturum_daire_id] ?? "Tanımsız Birim";
?>

<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yönetim Paneli | <?= $aktif_daire_adi ?></title>
    
   
    <style>
        :root { --koyu-renk: #212529; }
        body { background-color: #f0f2f5; min-height: 100vh; display: flex; flex-direction: column; font-family: 'Segoe UI', sans-serif; }
        .ana-baslik { font-weight: 800 !important; color: var(--koyu-renk); text-transform: uppercase; font-size: 1.1rem; }
        .card { border-radius: 0; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table thead th { background-color: var(--koyu-renk); color: #fff; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; padding: 15px; border: none; }
        .table-img { width: 42px; height: 42px; object-fit: cover; border-radius: 50%; border: 2px solid #eee; }
        .filter-area { background: #fff; padding: 12px 0; border-bottom: 2px solid #dee2e6; margin-bottom: 25px; }
        .badge-unit { background: #f8f9fa; color: #333; padding: 8px 15px; font-weight: 700; border-left: 4px solid var(--koyu-renk); font-size: 0.85rem; }
        .btn-action { font-size: 0.7rem; font-weight: 700; border-radius: 0 !important; text-transform: uppercase; }
        footer { margin-top: auto; padding: 15px 0; background: var(--koyu-renk); color: #adb5bd; font-size: 0.8rem; }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<header class="bg-white shadow-sm sticky-top">
    <div class="filter-area">
        <div class="container-fluid px-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <span class="ana-baslik pe-3 border-end me-3">Yönetim Paneli</span>
                        <div class="badge-unit"><?= $aktif_daire_adi ?></div>
                    </div>
                </div>
                <div class="col-md-6 d-flex justify-content-end align-items-center gap-2">
                    <span class="small text-muted me-2">Hoş geldiniz, <strong><?= htmlspecialchars($_SESSION["kullanici_adi"]) ?></strong></span>
                    <a href="yeni_kayit.php" class="btn btn-primary btn-sm rounded-0 px-3 fw-bold">+ YENİ PERSONEL</a>
                    <a href="index.php" class="btn btn-outline-danger btn-sm rounded-0 px-3">ÇIKIŞ YAP</a>
                </div>
            </div>
        </div>
    </div>
</header>

<main class="container-fluid px-4 mb-5">
    <div class="card bg-white shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 80px;">FOTO</th>
                            <th>AD SOYAD</th>
                            <th>UNVAN</th>
                            <th>ODA NO</th>
                            <th>TELEFON</th>
                            <th>CEP NO</th>
                            <th class="text-center pe-4" style="width: 220px;">İŞLEMLER</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($satir = $sorgu->fetch(PDO::FETCH_ASSOC)) { ?>
                            <tr>
                                <td class="ps-4">
                                    <img src="<?= !empty($satir['Foto']) ? $satir['Foto'] : 'img/no-avatar.png' ?>" class="table-img" alt="Personel">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($satir['Ad'] . " " . $satir['Soyad']) ?></div>
                                    <small class="text-muted" style="font-size: 10px;">ID: #<?= $satir['Id'] ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border fw-normal"><?= htmlspecialchars($satir['Unvan']) ?></span></td>
                                <td><?= htmlspecialchars($satir['OdaNo'] ?? '—') ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($satir['Telefon']) ?></td>
                                <td class="fw-bold text-success"><?= htmlspecialchars($satir['CepNo'] ?? '—') ?></td>
                                <td class="text-center pe-4">
                                    <div class="btn-group shadow-sm">
                                        <a href="detay.php?id=<?= $satir['Id'] ?>" class="btn btn-info btn-sm text-white btn-action">Detay</a>
                                        <a href="guncelle.php?id=<?= $satir['Id'] ?>" class="btn btn-warning btn-sm text-dark btn-action">Düzenle</a>
                                        <a href="?sil=<?= $satir['Id'] ?>" class="btn btn-danger btn-sm text-white btn-action" onclick="return confirm('<?= htmlspecialchars($satir['Ad']) ?> isimli personeli silmek istediğinize emin misiniz?')">Sil</a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                        
                        <?php if($sorgu->rowCount() == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="mb-2">⚠️</div>
                                    <strong>Bu birime ait henüz bir personel kaydı bulunmuyor.</strong>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<footer>
    <div class="container-fluid px-4 text-center d-flex justify-content-between">
        <span>Talim ve Terbiye Kurulu Başkanlığı © 2024</span>
        <span>Tasarım: <span class="designer-name">Muhammed Burak KARAKAŞ</span></span>
    </div>
</footer>


</body>
</html>
