<?php
include("baglan.php");

// 1. ADIM: Gelen ID'ye göre personeli çekiyoruz
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sorgu = $baglan->prepare("SELECT * FROM rehber WHERE Id = ?");
$sorgu->execute([$id]);
$kisi = $sorgu->fetch(PDO::FETCH_ASSOC);

// Kayıt yoksa listeye geri gönder
if (!$kisi) {
    header("Location: ekle.php");
    exit;
}
?>
<!doctype html>
<html lang="tr">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $kisi['Ad'] . " " . $kisi['Soyad'] ?> | Personel Detayı</title>
    <!-- Hızlı ve çalışan Bootstrap 5 -->
    
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .detail-card { border: none; border-radius: 25px; overflow: hidden; background: #fff; }
        .card-header-custom { 
            background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%); 
            padding: 40px 20px; 
            text-align: center;
            color: #fff;
        }
        .profile-img { 
            width: 150px; 
            height: 150px; 
            object-fit: cover; 
            border: 6px solid rgba(255,255,255,0.3); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.2); 
            transition: 0.3s;
        }
        .profile-img:hover { transform: scale(1.05); }
        .info-label { font-weight: 600; color: #6c757d; font-size: 0.9rem; text-transform: uppercase; }
        .info-value { font-weight: 500; color: #212529; font-size: 1.1rem; }
        .list-group-item { border: none; padding: 15px 25px; border-bottom: 1px solid #f1f1f1; }
        .list-group-item:last-child { border-bottom: none; }
        .designer-name { font-weight: 700; color: #0d6efd; }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card detail-card shadow-lg">
                <!-- ÜST KISIM (FOTO VE İSİM) -->
                <div class="card-header-custom">
                    <img src="<?= !empty($kisi['Foto']) ? $kisi['Foto'] : 'https://placeholder.com' ?>" class="rounded-circle profile-img mb-3">
                    <h2 class="fw-bold mb-1 text-uppercase letter-spacing-1"><?= htmlspecialchars($kisi['Ad'] . " " . $kisi['Soyad']) ?></h2>
                    <span class="badge bg-light text-primary px-3 py-2 rounded-pill fw-bold"><?= htmlspecialchars($kisi['Unvan']) ?></span>
                </div>

                <!-- BİLGİ LİSTESİ -->
                <div class="card-body p-0">
                    <ul class="list-group">
                        <li class="list-group-item d-flex flex-column">
                            <span class="info-label small mb-1">Bağlı Olduğu Daire</span>
                            <span class="info-value">İdari ve Mali İşler Daire Başkanlığı</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex flex-column">
                                <span class="info-label small mb-1">Oda Numarası</span>
                                <span class="info-value"><?= htmlspecialchars($kisi['OdaNo'] ?? 'Belirtilmemiş') ?></span>
                            </div>
                            <div class="d-flex flex-column text-end">
                                <span class="info-label small mb-1">Dahili Hat</span>
                                <span class="info-value text-primary fw-bold"><?= htmlspecialchars($kisi['Telefon']) ?></span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- ALT KISIM (BUTONLAR VE İMZA) -->
                <div class="card-footer bg-light p-4 border-0 text-center">
                    <a href="ekle.php" class="btn btn-primary px-5 rounded-pill fw-bold shadow">← Listeye Geri Dön</a>
                    <div class="mt-4 pt-3 border-top border-2 border-white">
                        <small class="text-muted small">Tasarım ve Kodlama</small><br>
                        <span class="designer-name">Muhammed Burak KARAKAŞ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


</body>
</html>
