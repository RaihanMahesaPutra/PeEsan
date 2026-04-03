<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

$current = basename($_SERVER['PHP_SELF']);
?>

<style>

.nav-wrapper{
    position:fixed;
    top:20px;
    width:100%;
    z-index:999;
    pointer-events:none;
}

.nav-container{
    max-width:1200px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.nav-pill{
    background:#fff;
    border-radius:50px;
    padding:8px 12px;
    display:flex;
    align-items:center;
    box-shadow:0 8px 30px rgba(0,0,0,0.08);
    border:1px solid #eee;
    pointer-events:auto;
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:700;
    text-decoration:none;
    color:#111;
}

.brand-icon{
    width:32px;
    height:32px;
    border-radius:50%;
    background:#111;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
}

.menu{
    display:flex;
    gap:5px;
}

.menu a{
    padding:8px 18px;
    border-radius:50px;
    text-decoration:none;
    font-weight:600;
    color:#555;
    font-size:14px;
    transition:0.3s;
}

.menu a:hover{
    background:#f3f3f3;
    color:#000;
}

.menu a.active{
    background:#111;
    color:#fff;
}

.cta{
    background:#111;
    color:#fff;
    padding:8px 18px;
    border-radius:50px;
    font-weight:600;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.cta:hover{
    background:#333;
}

.profile{
    display:flex;
    align-items:center;
    gap:10px;
}

.profile img{
    width:32px;
    height:32px;
    border-radius:50%;
}

</style>


<div class="nav-wrapper">
<div class="nav-container">

<!-- BRAND -->
<div class="nav-pill px-4">
<a href="index.php" class="brand">
<div class="brand-icon">
<i class="bi bi-controller"></i>
</div>

<div>
PS RENTAL
</div>

</a>
</div>


<!-- MENU -->
<div class="nav-pill menu">

<a href="index.php" class="<?=($current=='index.php')?'active':''?>">Beranda</a>

<a href="katalog.php" class="<?=($current=='katalog.php')?'active':''?>">Katalog</a>

<a href="paket.php" class="<?=($current=='paket.php')?'active':''?>">Paket</a>

<a href="syarat.php" class="<?=($current=='syarat.php')?'active':''?>">Syarat</a>

</div>


<!-- RIGHT -->
<div class="nav-pill px-3">

<?php if(isset($_SESSION['role']) && $_SESSION['role']=="user"){ ?>

<div class="profile">

<img src="https://ui-avatars.com/api/?name=<?=urlencode($_SESSION['nama'])?>">

<span style="font-weight:600;font-size:14px;">
<?=explode(" ",$_SESSION['nama'])[0]?>
</span>

</div>

<?php } else { ?>

<a href="katalog.php" class="cta">
Sewa Sekarang
</a>

<?php } ?>

</div>

</div>
</div>