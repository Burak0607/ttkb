<?php
include("baglan.php");
session_start();

// 1. OTURUM KONTROLÜ
if (!isset($_SESSION["kullanici_adi"]) || !isset($_SESSION["daire_no"])) {
    header("Location: index.php");
    exit;
}

$oturum_daire_id = (int)$_SESSION["daire_no"];

// Güncel 8'li Daire Listesi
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
$aktif_daire_adi = $daireler[$oturum_daire_id] ?? "Tanımsız Birim";

// 2. KAYIT İŞLEMİ
if (isset($_POST["kaydet"])) {
    // PHP Tarafında Büyük Harf ve Harf Filtreleme (Güvenlik için)
    $ad      = mb_strtoupper(preg_replace('/[^a-zA-ZğüşıöçĞÜŞİÖÇ\s]/u', '', $_POST["ad"]), "UTF-8");
    $sad     = mb_strtoupper(preg_replace('/[^a-zA-ZğüşıöçĞÜŞİÖÇ\s]/u', '', $_POST["sad"]), "UTF-8");
    $unvan   = $_POST["unvan"];
    $odano   = mb_strtoupper($_POST["odano"], "UTF-8");
    $telefon = $_POST["telefon"]; // JS ile 413-XXXX formatında gelir
    $cepno   = $_POST["cepno"];
    $daire   = $oturum_daire_id; 

    // Fotoğraf yükleme
    $foto_yolu = ""; 
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $dizin = "img/";
        if (!file_exists($dizin)) { mkdir($dizin, 0777, true); }
        $dosya_adi = time() . "_" . $_FILES["foto"]["name"];
        $hedef = $dizin . $dosya_adi;
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $hedef)) {
            $foto_yolu = $hedef;
        }
    }

    $sql = "INSERT INTO rehber (Ad, Soyad, Unvan, OdaNo, Telefon, CepNo, daire_no, Foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $sorgu = $baglan->prepare($sql);
    $sonuc = $sorgu->execute([$ad, $sad, $unvan, $odano, $telefon, $cepno, $daire, $foto_yolu]);

    if ($sonuc) {
        header("Location: ekle.php?durum=eklendi");
        exit;
    }
}
?>

<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yeni Kayıt | TTKB</title>
              <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        :root { --tatli-pembe: #fce4ec; --koyu-pembe: #f06292; --koyu-renk: #212529; }
        body { background-color: var(--tatli-pembe); padding: 50px 0; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(240, 98, 146, 0.2); }
        .card-header { background-color: var(--koyu-pembe) !important; color: white; border-radius: 20px 20px 0 0 !important; font-weight: 800; }
        .form-control, .form-select { border-radius: 12px; border: 1px solid #f8bbd0; padding: 12px; }
        .form-control:focus { border-color: var(--koyu-pembe); box-shadow: 0 0 0 0.25rem rgba(240, 98, 146, 0.1); }
        .buyuk-harf { text-transform: uppercase; font-weight: bold; }
        .btn-kaydet { background-color: var(--koyu-pembe); border: none; font-weight: bold; padding: 12px 30px; transition: 0.3s; }
        .btn-kaydet:hover { background-color: #e91e63; transform: translateY(-2px); }
        label { font-weight: 700; color: #ad1457; font-size: 0.75rem; text-transform: uppercase; margin-bottom: 5px; margin-left: 5px; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header py-3 text-center">YENİ PERSONEL EKLE</div>
                <div class="card-body p-4">
                    
                    <div class="alert bg-light border-start border-4 border-primary mb-4">
                        <small class="text-muted d-block fw-bold">KAYIT YAPILAN BİRİM:</small>
                        <strong class="text-dark"><?= $aktif_daire_adi ?></strong>
                    </div>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row g-3">
                            <!-- AD ve SOYAD (Sadece Harf ve Otomatik Büyük) -->
                            <div class="col-md-6">
                                <label>AD</label>
                                <input type="text" name="ad" class="form-control buyuk-harf" required oninput="this.value = this.value.replace(/[^a-zA-ZğüşıöçĞÜŞİÖÇ\s]/g, '')">
                            </div>
                            <div class="col-md-6">
                                <label>SOYAD</label>
                                <input type="text" name="sad" class="form-control buyuk-harf" required oninput="this.value = this.value.replace(/[^a-zA-ZğüşıöçĞÜŞİÖÇ\s]/g, '')">
                            </div>

                            <div class="col-12">
                                <label>UNVAN</label>
                                <select name="unvan" class="form-select" required>
                                    <option value="" disabled selected>Seçiniz...</option>
                                    <option value="Daire Başkanı">Daire Başkanı</option>
                                    <option value="Şube Müdürü">Şube Müdürü</option>
                                    <option value="Uzman">Uzman</option>
                                    <option value="Memur">Memur</option>
                                    <option value="Şef">Şef</option>
                                    <option value="Sekreter">Sekreter</option>
                                    <option value="Teknisyen">Teknisyen</option>
                                    <option value="Öğretmen">Öğretmen</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label>ODA NO</label>
                                <input type="text" name="odano" class="form-control buyuk-harf" placeholder="Örn: Z-24">
                            </div>

                            <!-- DAHİLİ TELEFON (413- Sabit ve Rakam) -->
                            <div class="col-md-6">
                                <label>DAHİLİ TELEFON</label>
                                <input type="text" name="telefon" id="inputTel" class="form-control fw-bold text-primary" maxlength="8" required>
                            </div>

                            <div class="col-md-12">
                                <label>CEP TELEFONU</label>
                                <input type="text" name="cepno" class="form-control" placeholder="05xx xxx xx xx">
                            </div>

                            <div class="col-12 mb-3">
                                <label>PERSONEL FOTOĞRAFI</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="ekle.php" class="btn btn-outline-secondary px-4 rounded-pill fw-bold">VAZGEÇ</a>
                            <button type="submit" name="kaydet" class="btn btn-primary btn-kaydet rounded-pill">KAYDI TAMAMLA</button>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center mt-4 small text-muted">© 2024 Tasarım: <b>Muhammed Burak KARAKAŞ</b></p>
        </div>
    </div>
</div>

<script>
// Dahili Telefon Kontrolü (413- Sabitleme)
const telInput = document.getElementById('inputTel');

// İlk açılışta 413- yazısını ekle
telInput.value = "413-";

telInput.addEventListener('input', function(e) {
    let val = e.target.value;
    const prefix = '413-';
    
    // Prefix silinirse geri ekle
    if (!val.startsWith(prefix)) {
        val = prefix;
    }
    
    // Prefix'ten sonrasını sadece rakama zorla
    let body = val.substring(prefix.length).replace(/\D/g, '');
    e.target.value = prefix + body;
});
</script>
</body>
</html>
