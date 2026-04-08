<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include 'koneksi.php';

/* =========================
AMBIL FOTO PROFIL USER
========================= */

$foto_profil = "https://ui-avatars.com/api/?name=" . urlencode($_SESSION['nama'] ?? 'User');

if (isset($_SESSION['id_users'])) {

$id_user = $_SESSION['id_users'];

$q = mysqli_query($koneksi,"SELECT foto_profil FROM users WHERE id_users='$id_user'");

if($q && mysqli_num_rows($q)>0){

$d = mysqli_fetch_assoc($q);

if(!empty($d['foto_profil']) && file_exists("uploads/profil/".$d['foto_profil'])){

$foto_profil = "uploads/profil/".$d['foto_profil'];

}

}

}

$current = basename($_SERVER['PHP_SELF']);

?>

<style>

.nav-wrapper{
position:fixed;
top:20px;
width:100%;
z-index:9999;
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
padding:8px 14px;
display:flex;
align-items:center;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
border:1px solid #eee;
pointer-events:auto;
}

/* =================
BRAND
================= */

.brand{
display:flex;
align-items:center;
gap:10px;
font-weight:700;
text-decoration:none;
color:#111;
}

.brand-icon{
width:30px;
height:30px;
border-radius:50%;
background:#111;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
}

/* =================
MENU
================= */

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
transition:0.25s;
}

.menu a:hover{
background:#f3f3f3;
color:#000;
}

.menu a.active{
background:#111;
color:#fff;
}

/* =================
PROFILE
================= */

.profile-dropdown{
position:relative;
cursor:pointer;
display:flex;
align-items:center;
gap:8px;
}

.profile-dropdown img{
width:34px;
height:34px;
border-radius:50%;
object-fit:cover;
}

/* =================
DROPDOWN CARD
================= */

.profile-card{

position:absolute;

right:0;

top:55px;

width:260px;

background:#fff;

border-radius:20px;

box-shadow:0 15px 40px rgba(0,0,0,0.12);

padding:18px;

display:none;

z-index:999;

}

.profile-card.show{

display:block;

}

.profile-header{

display:flex;

align-items:center;

gap:12px;

margin-bottom:12px;

}

.profile-header img{

width:42px;

height:42px;

border-radius:50%;

object-fit:cover;

}

.profile-name{

font-weight:700;

font-size:16px;

}

.profile-role{

font-size:12px;

color:#888;

}

.profile-menu a{

display:flex;

align-items:center;

gap:10px;

padding:10px 12px;

border-radius:12px;

text-decoration:none;

color:#444;

font-weight:500;

transition:0.2s;

}

.profile-menu a:hover{

background:#f5f5f5;

}

.profile-menu .logout{

color:#e63946;

}

.divider{

height:1px;

background:#eee;

margin:12px 0;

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

PS RENTAL

</a>

</div>


<!-- MENU -->

<div class="nav-pill menu d-none d-lg-flex">

<a href="index.php" class="<?=($current=='index.php')?'active':''?>">Beranda</a>

<a href="katalog.php" class="<?=($current=='katalog.php')?'active':''?>">Katalog</a>

<a href="paket.php" class="<?=($current=='paket.php')?'active':''?>">Paket</a>

<a href="syarat.php" class="<?=($current=='syarat.php')?'active':''?>">Syarat</a>

</div>


<!-- RIGHT -->

<div class="nav-pill px-3">


<?php if(isset($_SESSION['role']) && $_SESSION['role']=="user"){ ?>

<div class="profile-dropdown" onclick="toggleProfile()">

<img src="<?= $foto_profil ?>">

<span class="fw-bold d-none d-md-inline">

<?= explode(' ', $_SESSION['nama'])[0] ?>

</span>


<div class="profile-card" id="profileMenu">


<div class="profile-header">

<img src="<?= $foto_profil ?>">

<div>

<div class="profile-role">Login sebagai</div>

<div class="profile-name"><?= $_SESSION['nama'] ?></div>

</div>

</div>


<div class="divider"></div>


<div class="profile-menu">

<a href="profil.php">

<i class="bi bi-person-circle text-primary"></i>

Profil Saya

</a>


<a href="riwayat.php">

<i class="bi bi-bag-check text-success"></i>

Pesanan Saya

</a>

</div>


<div class="divider"></div>


<div class="profile-menu">

<a href="logout.php" class="logout" onclick="return confirm('Yakin ingin keluar?')">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>


</div>

</div>

<?php } else { ?>

<a href="login.php" class="btn btn-dark rounded-pill px-4">

Masuk

</a>

<?php } ?>


</div>


</div>

</div>


<script>

function toggleProfile(){

let menu = document.getElementById("profileMenu");

menu.classList.toggle("show");

}

window.onclick = function(e){

if(!e.target.closest('.profile-dropdown')){

let menu = document.getElementById("profileMenu");

if(menu){

menu.classList.remove("show");

}

}

}

</script>