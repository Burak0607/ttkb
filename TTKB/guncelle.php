<?php
include("baglan.php");
session_start();

// 1. GÜVENLİK VE OTURUM KONTROLÜ
if (!isset($_SESSION["kullanici_adi"]) || !isset($_SESSION["daire_no"])) {
    header("Location: index.php");
    exit;
}

$oturum_daire_id = (int)$_SESSION["daire_no"];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kisi = [];

// 2. KİŞİ BİLGİLERİNİ ÇEK
if ($id > 0) {
    $sorgu = $baglan->prepare("SELECT * FROM rehber WHERE Id = ? AND daire_no = ?");
    $sorgu->execute([$id, $oturum_daire_id]);
    $kisi = $sorgu->fetch(PDO::FETCH_ASSOC);

    if (!$kisi) { header("Location: ekle.php"); exit; }
} else { header("Location: ekle.php"); exit; }

// 3. GÜNCELLEME İŞLEMİ
if (isset($_POST["guncelle"])) {
    $form_id    = $_POST["id"];
    // PHP Tarafında Büyük Harf ve Filtreleme
    $ad         = mb_strtoupper($_POST["ad"], "UTF-8");
    $sad        = mb_strtoupper($_POST["sad"], "UTF-8");
    $unvan      = $_POST["unvan"];
    $odano      = mb_strtoupper($_POST["odano"], "UTF-8"); // Oda No büyük harf
    $telefon    = $_POST["telefon"]; // "413-XXXX" formatında kaydedilir
    $daire_no   = $oturum_daire_id; 

    $foto_yolu = $kisi['Foto'];

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $dizin = "img/"; 
        if (!file_exists($dizin)) { mkdir($dizin, 0777, true); }
        $dosya_adi = time() . "_" . $_FILES["foto"]["name"];
        $hedef_yol = $dizin . $dosya_adi;
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $hedef_yol)) {
            $foto_yolu = $hedef_yol;
        }
    }

    $sql = "UPDATE rehber SET Ad=?, Soyad=?, Unvan=?, OdaNo=?, Telefon=?, daire_no=?, Foto=? WHERE Id=? AND daire_no=?";
    $guncelle = $baglan->prepare($sql);
    $sonuc = $guncelle->execute([$ad, $sad, $unvan, $odano, $telefon, $daire_no, $foto_yolu, $form_id, $oturum_daire_id]);

    if ($sonuc) {
        header("Location: ekle.php?durum=guncellendi");
        exit;
    }
}
?>

<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personel Düzenle | TTKB</title>
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        body { background-color: #fce4ec; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .card-header { background-color: #f06292 !important; color: white; border-radius: 20px 20px 0 0 !important; }
        .preview-img { width: 120px; height: 120px; object-fit: cover; border-radius: 15px; border: 4px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .buyuk-harf { text-transform: uppercase; }
        .form-label { font-weight: 700; color: #ad1457; font-size: 0.75rem; letter-spacing: 0.5px; }
        .form-control:focus { border-color: #f06292; box-shadow: 0 0 0 0.25rem rgba(240, 98, 146, 0.25); }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header py-3 text-center">
                    <h5 class="mb-0 fw-bold">PERSONEL BİLGİLERİNİ GÜNCELLE</h5>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $kisi['Id'] ?>">

                        <div class="row mb-4 align-items-center bg-light p-3 rounded-3 border mx-0">
                            <div class="col-4 text-center">
                                <img id="resimOnizle" src="<?= !empty($kisi['Foto']) ? $kisi['Foto'] : 'img/no-avatar.png' ?>" class="preview-img">
                            </div>
                            <div class="col-8">
                                <label class="form-label text-uppercase">Profil Fotoğrafı</label>
                                <input type="file" name="foto" id="fotoInput" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-uppercase">AD</label>
                                <input type="text" class="form-control buyuk-harf" name="ad" id="inputAd" value="<?= htmlspecialchars($kisi['Ad']) ?>" required oninput="this.value = this.value.replace(/[^a-zA-ZğüşıöçĞÜŞİÖÇ\s]/g, '')">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-uppercase">SOYAD</label>
                                <input type="text" class="form-control buyuk-harf" name="sad" id="inputSoyad" value="<?= htmlspecialchars($kisi['Soyad']) ?>" required oninput="this.value = this.value.replace(/[^a-zA-ZğüşıöçĞÜŞİÖÇ\s]/g, '')">
                            </div>

                            <div class="col-12">
                                <label class="form-label text-uppercase">UNVAN</label>
                                <select class="form-select" name="unvan">
                                    <?php 
                                    $unvanlar = ["Daire Başkanı", "Şube Müdürü", "Uzman", "Memur", "Şef", "Sekreter", "Teknisyen", "Öğretmen"];
                                    foreach($unvanlar as $u): ?>
                                        <option value="<?= $u ?>" <?= ($kisi['Unvan'] == $u) ? 'selected' : '' ?>><?= $u ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-uppercase">ODA NO (HARF/SAYI)</label>
                                <input type="text" class="form-control buyuk-harf" name="odano" value="<?= htmlspecialchars($kisi['OdaNo']) ?>" oninput="this.value = this.value.replace(/[^a-zA-Z0-9-]/g, '')">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-uppercase">DAHİLİ TELEFON (413-)</label>
                                <input type="text" class="form-control fw-bold" name="telefon" id="inputTel" maxlength="8" value="<?= htmlspecialchars($kisi['Telefon']) ?>" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-5">
                            <a href="ekle.php" class="btn btn-outline-secondary px-4 rounded-pill fw-bold">İPTAL</a>
                            <button type="submit" name="guncelle" class="btn btn-primary px-5 fw-bold rounded-pill shadow" style="background-color: #f06292; border:none;">GÜNCELLE</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// 1. Resim Önizleme
document.getElementById('fotoInput').onchange = function (evt) {
    var tgt = evt.target || window.event.srcElement, files = tgt.files;
    if (FileReader && files && files.length) {
        var fr = new FileReader();
        fr.onload = function () { document.getElementById('resimOnizle').src = fr.result; }
        fr.readAsDataURL(files[0]);
    }
}

// 2. Dahili Telefon (413- Sabitleme)
const telInput = document.getElementById('inputTel');
telInput.addEventListener('input', function(e) {
    let val = e.target.value;
    const prefix = '413-';
    
    if (!val.startsWith(prefix)) {
        val = prefix;
    }
    
    // 413- kısmından sonrasını sadece sayıya zorla
    let body = val.substring(prefix.length).replace(/\D/g, '');
    e.target.value = prefix + body;
});

// Sayfa ilk yüklendiğinde formatı kontrol et
window.onload = function() {
    if(!telInput.value.startsWith('413-')) {
        telInput.value = '413-' + telInput.value.replace(/\D/g, '').substring(3);
    }
};
</script>
</body>
</html>
