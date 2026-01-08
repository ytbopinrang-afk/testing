<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Monitoring Channel</title>

<style>
body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f0f0f0;
}

/* ===== HEADER ===== */
.header {
    display: flex;
    justify-content: space-between;
    padding: 10px 20px;
    background: #fff;
    border-bottom: 2px solid #ccc;
    font-weight: bold;
}

/* ===== FLEX CONTAINER (AUTO TURUN) ===== */
.container {
    padding: 20px;
    display: flex;
    flex-wrap: wrap;                 /* ⬅️ KUNCI AUTO TURUN */
    gap: 20px;
    align-items: flex-start;
}

/* ===== BOX ===== */
.box {
    position: relative;
    background: #fff;
    border: 2px solid #ccc;

    padding: 8px;

    width: 45%;                      /* default 2 kolom */
    min-width: 320px;
    max-width: 100%;

    height: 420px;
    min-height: 200px;

    resize: both;                    /* ⬅️ bisa ke samping */
    overflow: hidden;

    transition: height 0.25s ease, padding 0.2s ease;
}

/* ===== HEADER BOX ===== */
.box-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 28px;
    font-weight: bold;
}

/* ===== MINIMIZE BUTTON ===== */
.minimize-btn {
    background: #ccc;
    border: none;
    width: 22px;
    height: 22px;
    font-size: 16px;
    border-radius: 3px;
    cursor: pointer;
}
.minimize-btn:hover {
    background: #999;
}

/* ===== CONTENT ===== */
.content {
    margin-top: 5px;
    background: #111;
    color: #fff;
    height: calc(100% - 60px);
    overflow-y: auto;
}

.content-text {
    padding: 10px;
    white-space: normal;
    word-wrap: break-word;
}

/* ===== UPDATE BUTTON ===== */
.box-update-btn {
    position: absolute;
    bottom: 8px;
    left: 8px;

    padding: 5px 10px;
    font-size: 11px;
    font-weight: bold;

    background: #28a745;
    color: #fff;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}
.box-update-btn:hover {
    background: #1e7e34;
}

/* ================================================= */
/* ===== MINIMIZED STATE (SUPER KECIL & RAPI) ===== */
/* ================================================= */
.box.minimized {
    height: 34px !important;
    min-height: 34px;
    padding: 2px 6px;               /* ⬅️ box putih kecil */
    resize: none;
}

.box.minimized .content,
.box.minimized .box-update-btn {
    display: none;
}

.box.minimized .box-header {
    height: 28px;
    margin: 0;
}

/* ===== SCROLLBAR ===== */
.content::-webkit-scrollbar {
    width: 8px;
}
.content::-webkit-scrollbar-thumb {
    background: #555;
    border-radius: 4px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div>LAST UPDATE: <span id="lastUpdate">00:00</span></div>
    <div>TIME: <span id="time">00:00:00</span></div>
</div>

<!-- DASHBOARD -->
<div class="container">

    <!-- ATM -->
    <div class="box">
        <div class="box-header">
            <span>ATM</span>
            <button class="minimize-btn" onclick="toggleBox(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="atmContent">
                ATM TID 802092<br>
                Lokasi: Polres Pinrang<br>
                Status: NORMAL<br><br>
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('atmContent','ATM')">UPDATE</button>
    </div>

    <!-- CRM -->
    <div class="box">
        <div class="box-header">
            <span>CRM</span>
            <button class="minimize-btn" onclick="toggleBox(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="crmContent">
                CRM TID 900112<br>
                Lokasi: Kantor Cabang<br>
                Status: WARNING<br><br>
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('crmContent','CRM')">UPDATE</button>
    </div>

    <!-- CDM -->
    <div class="box">
        <div class="box-header">
            <span>CDM</span>
            <button class="minimize-btn" onclick="toggleBox(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="cdmContent">
                CDM TID 701223<br>
                Status: NORMAL<br><br>
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('cdmContent','CDM')">UPDATE</button>
    </div>

    <!-- EDC -->
    <div class="box">
        <div class="box-header">
            <span>EDC</span>
            <button class="minimize-btn" onclick="toggleBox(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="edcContent">
                EDC MID 556677<br>
                Status: DOWN<br><br>
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('edcContent','EDC')">UPDATE</button>
    </div>

</div>

<script>
/* ===== TIME ===== */
function updateTime() {
    const n = new Date();
    document.getElementById('time').innerText = n.toLocaleTimeString();
    document.getElementById('lastUpdate').innerText =
        n.toLocaleTimeString().slice(0,5);
}
setInterval(updateTime, 1000);
updateTime();

/* ===== MINIMIZE / EXPAND ===== */
function toggleBox(btn) {
    const box = btn.closest('.box');
    box.classList.toggle('minimized');
    btn.innerText = box.classList.contains('minimized') ? '+' : '−';
}

/* ===== UPDATE ===== */
function updateBox(id, label) {
    const now = new Date().toLocaleTimeString();
    document.getElementById(id).innerHTML +=
        `[UPDATE ${now}] ${label} updated<br>`;
}
</script>

</body>
</html>
