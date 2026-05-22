<?php
session_start();
include("includes/baglan.php");

$sorgu = $baglan->query("SELECT * FROM urunler ORDER BY id DESC");
$urunler = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tüm Ürünler | Flora Ayakkabı</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/kadin.css">

<style>
.urunler-ust{
    padding:35px 60px 10px;
}

.urunler-ust h1{
    font-size:34px;
    margin-bottom:10px;
}

.urunler-ust p{
    color:#666;
    font-size:16px;
}

.urunler-filtre{
    background:#f7f7f7;
    border-top:1px solid #eee;
    padding:28px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.filtre-toggle{
    border:none;
    background:transparent;
    display:flex;
    align-items:center;
    gap:12px;
    font-size:16px;
    cursor:pointer;
}

.sirala-form{
    display:flex;
    align-items:center;
    gap:15px;
}

.sirala-form select{
    height:46px;
    padding:0 15px;
    border:1px solid #ddd;
    border-radius:8px;
    background:white;
    cursor:pointer;
}

@media(max-width:768px){
    .urunler-ust{
        padding:25px 20px 10px;
    }

    .urunler-filtre{
        padding:20px;
        flex-direction:column;
        gap:15px;
    }
}
</style>
</head>

<body>

<?php include("header.php"); ?>

<section class="urunler-ust">
    <h1>Tüm Ürünler</h1>
    <p>Flora Ayakkabı'nın tüm ürün koleksiyonu</p>
</section>

<section class="urunler-filtre">
    <button type="button" class="filtre-toggle" id="filtreToggle">
        <span>☷</span>
        <span>Filtreleri Gizle</span>
    </button>

    <form method="GET" class="sirala-form">
        <label>Sırala:</label>
        <select name="sirala" onchange="this.form.submit()">
            <option value="yeni" selected>Yeni Ürünler</option>
            <option value="fiyat_artan">Fiyat Artan</option>
            <option value="fiyat_azalan">Fiyat Azalan</option>
        </select>
    </form>
</section>

<section class="kadin-urun-alani">

    <?php if(count($urunler) == 0){ ?>

        <div style="background:white;padding:50px;text-align:center;border-radius:14px;">
            <h2>Ürün bulunamadı</h2>
            <p>Şu anda satışta ürün bulunmamaktadır.</p>
        </div>

    <?php } else { ?>

    <div class="kadin-grid">

        <?php foreach($urunler as $urun){ 
            $resim1 = htmlspecialchars($urun['resim']);
            $resim2 = !empty($urun['resim2']) ? htmlspecialchars($urun['resim2']) : $resim1;
        ?>

        <div class="kadin-kart">

            <button 
                type="button"
                class="favori-btn ajax-favori"
                data-urun-id="<?php echo (int)$urun['id']; ?>">
                ♡
            </button>

            <a href="urun-detay.php?id=<?php echo (int)$urun['id']; ?>" class="urun-resim-link">

                <div class="kadin-resim hover-resim">

                    <img class="resim-1" 
                         src="gorseller/<?php echo $resim1; ?>" 
                         alt="<?php echo htmlspecialchars($urun['urun_adi']); ?>">

                    <img class="resim-2" 
                         src="gorseller/<?php echo $resim2; ?>" 
                         alt="<?php echo htmlspecialchars($urun['urun_adi']); ?>">

                </div>

            </a>

            <div class="kadin-bilgi">

                <h3><?php echo htmlspecialchars($urun['urun_adi']); ?></h3>

                <p><?php echo number_format($urun['fiyat'], 2, ',', '.'); ?> TL</p>

                <a href="urun-detay.php?id=<?php echo (int)$urun['id']; ?>">
                    İncele
                </a>

                <a href="sepete-ekle.php?urun_id=<?php echo (int)$urun['id']; ?>" class="sepete-ekle-btn">
                    Sepete Ekle
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

    <?php } ?>

</section>

<footer class="simple-footer">

    <div class="footer-box">
        <h3>Flora Ayakkabı</h3>
        <p>Şık, rahat ve kaliteli ayakkabı modelleri.</p>
    </div>

    <div class="footer-box">
        <h4>Menü</h4>
        <a href="kadin.php">Kadın</a>
        <a href="erkek.php">Erkek</a>
        <a href="cocuk.php">Çocuk</a>
        <a href="indirim.php">İndirim</a>
    </div>

    <div class="footer-box">
        <h4>Yardım</h4>
        <a href="#">Değişim bilgileri</a>
        <a href="#">Kargo bilgileri</a>
        <a href="#">İletişim</a>
    </div>

</footer>

</body>
</html>
