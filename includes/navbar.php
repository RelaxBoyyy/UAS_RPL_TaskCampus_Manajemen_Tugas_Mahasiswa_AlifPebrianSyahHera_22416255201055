<?php

date_default_timezone_set("Asia/Jakarta");

$jam = date("H");

if($jam >=5 && $jam<11){

    $sapaan="Selamat Pagi ☀";

}elseif($jam>=11 && $jam<15){

    $sapaan="Selamat Siang 🌤";

}elseif($jam>=15 && $jam<18){

    $sapaan="Selamat Sore 🌇";

}else{

    $sapaan="Selamat Malam 🌙";

}

?>

<div class="navbar">

    <div class="navbar-left">

        <h2><?= $sapaan; ?></h2>

        <small>

            Halo,

            <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong>

            👋 Semoga harimu menyenangkan.

        </small>

    </div>

    <div class="navbar-right">

        <div class="admin-info">

            <div class="admin-text">

                <strong id="tanggal"></strong>

                <span id="jam"></span>

            </div>

            <div class="admin-avatar">

                <i class="fa-solid fa-user"></i>

            </div>

        </div>

    </div>

</div>

<script>

function updateClock(){

    const now = new Date();

    const hari = now.toLocaleDateString('id-ID',{
        weekday:'long',
        day:'2-digit',
        month:'long',
        year:'numeric'
    });

    const jam = now.toLocaleTimeString('id-ID');

    document.getElementById("tanggal").innerHTML = hari;

    document.getElementById("jam").innerHTML = jam + " WIB";

}

updateClock();

setInterval(updateClock,1000);

</script>