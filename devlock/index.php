<!-- <select id="filter_by" name="filter_by" value="tid_atm" style="max-width:300px;width:100%">
				<option value="tid_atm">TID ATM</option>
				<option value="lokasi_atm" >Lokasi ATM</option>
			</select>

<input type="hidden" id="txt_tid" name="txt_tid" style="width:150px;" value="520802
">
<input type="text" value="520802" id="txt_keyword" name="txt_keyword" style="max-width:300px; width:100%;">$('#panel-result-lokasi_atm').show();
					$('#tbody-panel-result-lokasi_atm').html(html);

<div id="panel-waiting" style="display: none;">aa</div>
<div class="panel-result" id="panel-result-tid_atm" style="width: 98%; max-width: 640px; border: none; margin-left: auto; margin-right: auto;"> -->

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard ATM & CRM</title>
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

.blink {
  animation: blink 0.8s infinite;
  font-weight: bold;
  font-size: 14px;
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
/* ===== BOX ===== */
.box2 {
    position: relative;
    background: #fff;
    border: 2px solid #ccc;

    padding: 8px;

    width: 93%;                      /* default 2 kolom */
    min-width: 320px;
    max-width: 100%;

    height: 220px;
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
.content2 {
    margin-top: 5px;
    background: #111;
    color: #fff;
    height: calc(100% - 60px);
    overflow-y: auto;
	width : 100%;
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

/* sdas */
.box2.minimized {
    height: 34px !important;
    min-height: 34px;
    padding: 2px 6px;               /* ⬅️ box putih kecil */
    resize: none;
}

.box2.minimized .content,
.box2.minimized .box-update-btn {
    display: none;
}

.box2.minimized .box-header {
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
     <div>
        LAST UPDATE: <span id="lastUpdate">00:00</span>
        ( <span id="nextUpdateCountdown">--:--</span> )
    </div>
    <div>TIME: <span id="time">00:00:00</span></div>
</div>

<!-- DASHBOARD -->
<div class="container">

	 <div class="box2">
        <div class="box-header">
            <span>PROBLEM REPORT</span>
            <button class="minimize-btn" onclick="toggleBoxx(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="allIn">
              	
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('allIn','all')">UPDATE ALL</button>
    </div>

    <!-- ATM -->
    <div class="box">
        <div class="box-header">
            <span>ATM</span>
            <button class="minimize-btn" onclick="toggleBox(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="atmContentList">
                ATM TID 802092<br>
                Lokasi: Polres Pinrang<br>
                Status: NORMAL<br><br>
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('atmContentList','ATM')">UPDATE</button>
    </div>

    <!-- CRM -->
    <div class="box">
        <div class="box-header">
            <span>CRM</span>
            <button class="minimize-btn" onclick="toggleBox(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="crmContentList">
                CRM TID 900112<br>
                Lokasi: Kantor Cabang<br>
                Status: WARNING<br><br>
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('crmContentList','CRM')">UPDATE</button>
    </div>

    <!-- CDM -->
    <div class="box">
        <div class="box-header">
            <span>DETAIL ATM</span>
            <button class="minimize-btn" onclick="toggleBox(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="atmContent">
                CDM TID 701223<br>
                Status: NORMAL<br><br>
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('atmContent','ATM')">UPDATE</button>
    </div>

    <!-- EDC -->
    <div class="box">
        <div class="box-header">
            <span>DETAIL CRM</span>
            <button class="minimize-btn" onclick="toggleBox(this)">−</button>
        </div>
        <div class="content">
            <div class="content-text" id="crmContent">
                
            </div>
        </div>
        <button class="box-update-btn" onclick="updateBox('crmContent','CRM')">UPDATE</button>
    </div>

</div>

<script>
/* ===== TIME ===== */
function updateBox(targetid, elemen){
    if(elemen == "all"){
        updateATM(); 
	    updateCRM();
    }
    if(elemen == "ATM"){
      
	    updateATM();
    }
    if(elemen == "CRM"){
      
	    updateCRM();
    }



}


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

function toggleBoxx(btn) {
    const box = btn.closest('.box2');
    box.classList.toggle('minimized');
    btn.innerText = box.classList.contains('minimized') ? '+' : '−';
}




function jamSekarang() {
    const now = new Date();
    const hh = String(now.getHours()).padStart(2,'0');
    const mm = String(now.getMinutes()).padStart(2,'0');
    const ss = String(now.getSeconds()).padStart(2,'0');

    return `${hh}:${mm}:${ss}`;

}



</script>





<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

    let lastSlotTime = null;

    function getSlotTime() {
        const now = new Date();
        const slot = new Date(now);

        slot.setMinutes(
            Math.floor(now.getMinutes() / 15) * 15,
            0,
            0
        );

        return slot.getTime(); // timestamp
    }

    function getNext15Minute() {
        const now = new Date();
        const next = new Date(now);

        next.setMinutes(
            Math.ceil(now.getMinutes() / 15) * 15,
            0,
            0
        );

        if (next <= now) {
            next.setMinutes(next.getMinutes() + 15);
        }

        return next;
    }

    setInterval(function () {
        const now = new Date();
        const slotTime = getSlotTime();

        // ✅ JALAN 1x PER SLOT (ANTI DOBEL)
        if (slotTime !== lastSlotTime) {
            lastSlotTime = slotTime;
            updateATM();
            updateCRM();
        }

        // Countdown
        const next = getNext15Minute();
        let diff = next - now;

        let m = Math.floor(diff / 60000);
        let s = Math.floor((diff % 60000) / 1000);

        $('#nextUpdateCountdown').text(
            m.toString().padStart(2,'0') + ':' +
            s.toString().padStart(2,'0')
        );

    }, 1000);
});


// $(document).ready(function () {
//     let nextReload;

//     function scheduleReload() {
//         const now = new Date();

//         // Hitung delay ke kelipatan 15 menit berikutnya
//         const delay =
//             (15 - (now.getMinutes() % 15)) * 60 * 1000
//             - now.getSeconds() * 1000
//             - now.getMilliseconds();

//         nextReload = new Date(now.getTime() + delay);

//         setTimeout(function () {
//             console.log("🔄 Update data...");
//             updateATM();
//             updateCRM();

//         }, delay);
//     }

//     // Set reload pertama
//     scheduleReload();

//     // Update countdown tiap detik
//     setInterval(function () {
//         let diff = nextReload - new Date();
//         if (diff < 0) diff = 0;

//         let minutes = Math.floor(diff / 60000);
//         let seconds = Math.floor((diff % 60000) / 1000);

//         $('#nextUpdateCountdown').text(
//             minutes.toString().padStart(2,'0') + ':' +
//             seconds.toString().padStart(2,'0')
//         );
//     }, 1000);
// });


// $(document).ready(function () {
//     // jQuery dijalankan di awal
   
// 	updateATM();
// 	 updateCRM();

// });

function getDateTime() {
    const now = new Date();
    return now.toLocaleString(); 

}

function updateATM(){
$('#atmContent')
    .empty()
    .append('Loading data ATM...<br>');
    $.get('datanya/atm.txt', function (data) {

        atmList = data
            .trim()
            .split('\n')        // pecah per baris
            .map(x => x.trim()) // bersihin spasi
            .filter(x => x);    // buang baris kosong

        

		atmList.forEach(function(item) {
			tarikdataATM(item);

			 if (!item.lastUpdate) {
    item.lastUpdate = getDateTime();
    console.log(item.lastUpdate); // sekarang akan tampil, misal: "19:45:12"
}
			});

    })
    .fail(function () {
        console.error('Gagal load atm.txt');
    });



}

function updateCRM(){
$('#crmContent')
    .empty()
    .append('Loading data CRM...<br>');
    $.get('datanya/crm.txt', function (data) {

        crmList = data
            .trim()
            .split('\n')        // pecah per baris
            .map(x => x.trim()) // bersihin spasi
            .filter(x => x);    // buang baris kosong

        

		crmList.forEach(function(item) {
			tarikdataCRM(item);

			 if (!item.lastUpdate) {
    item.lastUpdate = getDateTime();
    console.log(item.lastUpdate); // sekarang akan tampil, misal: "19:45:12"
}
			});

    })
    .fail(function () {
        console.error('Gagal load atm.txt');
    });



}







$('#btnUpdate').one('click', function () {
    alert('Tombol diklik sekali saja!');
	update_atm();
});


function getTime() {
    return new Date().toLocaleTimeString().slice(0,5);
}


function tarikdataATM(tid){
	var keyword = tid;
	var filter = "tid_atm";
	var stats = "UP_TUNAI";
	var notice = "white";
	var notice2 = "green";
	 $('#atmContentList')
    .empty()
	$('#atmContent')
    .empty()

	$.ajax({
		type: "POST",
		url: "proxy.php",
		dataType:'JSON',
		data: "hal=0&obj=cari_atm"+"&keyword="+keyword+"&filter="+filter,
		beforeSend:function()
		{
			$('#panel-waiting').show();
		},
		error:function()
		{
			$('#panel-waiting').hide();
			alert("Error\nSearch ATM Failed");
		}, 
		success:function(data)
		{
		// 	const now = new Date().toLocaleTimeString();
		
		// ;
			
			if(data['DF'] && data['DF'].trim() !== "OK"){
				stats = 'DF';
				notice = "red";
				notice2 = "red";
                
			}	
		
			if(data['COM'] && data['COM'].trim() !== "OK"){
				stats = 'COM FAIL';
				notice = "red";
				notice2 = "red";
			}	
			if(data['OOS'] && data['OOS'].trim() !== "OK"){
				stats = 'OSS FAIL';
				notice = "red";
				notice2 = "red";
			}	
			if(data['CCR'] && data['CCR'].trim() !== "OK"){
				stats = 'CCR FAIL';
				notice = "red";
				notice2 = "red";
			}	
			if(data['EPP'] && data['EPP'].trim() !== "OK"){
				stats = 'EPP FAIL';
				notice = "red";
				notice2 = "red";
			}	
			if(data['SPV'] && data['SPV'].trim() !== "OK"){
				stats = 'SPV ON';
				notice = "yellow";
				notice2 = "yellow";
			}	
			if(data['CL'] && data['CL'].trim() !== "OK"){
				stats = 'CASH LOW';
				notice = "red";
				notice2 = "red";
			}	
			if(data['CO'] && data['CO'].trim() !== "OK"){
				stats = 'CASH OUT';
				notice = "red";
				notice2 = "red";
			}		

            // if(stats != 'UP_TUNAI'){
            //     $('#allIn').append("<span style='color: "+notice+";'>"+'[ UPDATE '+jamSekarang()+" ]" +" "+data['TID']+" "+ data['LOKASI']+ " "+stats+" Last TRX "+waktuYangLalu(data['TRX_TUNAI'])+"</span><br>");
            // }
            var lastStatus = {};
            let tid = data['TID'];
            let prev = lastStatus[tid];   // status sebelumnya
            lastStatus[tid] = stats;      // simpan status sekarang
            let lastTrx = waktuYangLalu(data['TRX_TUNAI']);
            if (!stats.includes('UP') && prev !== stats) {

                $('#allIn').append(
                    "<span style='color:"+notice+";'>"+
                    "[ UPDATE "+jamSekarang()+" ] "+
                    tid+" "+
                    data['LOKASI']+" "+
                    stats+
                    " Last TRX "+lastTrx+
                    "</span><br>"
                );
         
                atmOffline(tid, stats, lastTrx);

            } else if (stats.includes('UP') && prev && !prev.includes('UP')) {

                atmUp(tid); // reset cache / status

            }

            let colorr = "red";
              if(selisihMenit(data['TRX_TUNAI']) > 120){
                      $('#allIn').append(
                    "<span style='color:"+colorr+";'>"+
                    "[ sukses "+jamSekarang()+" ] "+
                    tid+" "+
                    data['LOKASI']+" "+
                    stats+
                    " NOT TRX > "+waktuYangLalu(data['TRX_TUNAI'])+
                    "</span><br>"
                );
                }


			let statusClass = stats !== 'NORMAL1' ? 'blink' : '';

			$('#atmContent').append("<span style='color: Yellow;'>"+'[ '+data['UPDATE']+" ]" +" "+data['TID']+" "+ data['LOKASI']+ "</span><br>");


			$('#atmContentList').append("<span style='color: "+notice2+";'>"+'[ LAST TRX '+data['TRX_TUNAI']+" ]" +" "+data['TID']+" "+ data['LOKASI']+ " | "+stats+"</span><br>"+" ");
			
			$('#atmContent').append("Last TRX "+data['TRX_TUNAI']+" | "+ "<b  class='"+statusClass+"' style='color:"+notice+"';'>"+stats+"</br>");

			
				let kaset1 = (data['KASET_1'] || '').trim();
				let warnaKaset1 =
				kaset1 === 'FAIL' ? 'red' :
				kaset1 === 'LOW'  ? 'yellow' :
				'white';
				let warnaLembar1 = 
				data['LEMBAR_1'] == 0 ? 'red' :
				data['LEMBAR_1'] < 500 ? 'orange' :
				'white';
				$('#atmContent').append(
				"- Kaset 1 = <span style='color:"+warnaKaset1+"'>"+data['KASET_1']+"</span> " +
				"[ <span style='color:"+warnaLembar1+"'>"+data['LEMBAR_1']+"</span> ]<br>"
				);

				let kaset2 = (data['KASET_2'] || '').trim();
				let warnaKaset2 =
				kaset2 === 'FAIL' ? 'red' :
				kaset2 === 'LOW'  ? 'yellow' :
				'white';
				let warnaLembar2 = 
				data['LEMBAR_2'] == 0 ? 'red' :
				data['LEMBAR_2'] < 500 ? 'orange' :
				'white';
				$('#atmContent').append(
				"- Kaset 2 = <span style='color:"+warnaKaset2+"'>"+data['KASET_2']+"</span> " +
				"[ <span style='color:"+warnaLembar2+"'>"+data['LEMBAR_2']+"</span> ]<br>"
				);
				
				let kaset3 = (data['KASET_3'] || '').trim();
				let warnaKaset3 =
				kaset3 === 'FAIL' ? 'red' :
				kaset3 === 'LOW'  ? 'yellow' :
				'white';
				let warnaLembar3 = 
				data['LEMBAR_3'] == 0 ? 'red' :
				data['LEMBAR_3'] < 500 ? 'orange' :
				'white';
				$('#atmContent').append(
				"- Kaset 3 = <span style='color:"+warnaKaset3+"'>"+data['KASET_3']+"</span> " +
				"[ <span style='color:"+warnaLembar3+"'>"+data['LEMBAR_3']+"</span> ]<br>"
				);
				let kaset4 = (data['KASET_4'] || '').trim();
				let warnaKaset4 =
				kaset4 === 'FAIL' ? 'red' :
				kaset4 === 'LOW'  ? 'yellow' :
				'white';
				let warnaLembar4 = 
				data['LEMBAR_4'] == 0 ? 'red' :
				data['LEMBAR_4'] < 500 ? 'orange' :
				'white';
				$('#atmContent').append(
				"- Kaset 4 = <span style='color:"+warnaKaset4+"'>"+data['KASET_4']+"</span> " +
				"[ <span style='color:"+warnaLembar4+"'>"+data['LEMBAR_4']+"</span> ]<br>"
				);


			
			
			$('#atmContent').append('<br>')	
			$('#atmContent').append('--------------<br>')
			$('#atmContent').append('<br>')
		
				
			
				
			}
		
	});




}



function tarikdataCRM(tid){
	var keyword = tid;
	var filter = "tid_crm";
	notice2 = "white";
	notice = "white";
	 $('#crmContentList')
    .empty()
	$('#crmContent')
    .empty()

		let now = new Date();

		let waktuUpdate =
		now.getDate().toString().padStart(2, '0') + '-' +
		(now.getMonth() + 1).toString().padStart(2, '0') + '-' +
		now.getFullYear() + ' ' +
		now.getHours().toString().padStart(2, '0') + ':' +
		now.getMinutes().toString().padStart(2, '0') + ':' +
		now.getSeconds().toString().padStart(2, '0');

	$.ajax({
		type: "POST",
		url: "proxy.php",
		dataType:'JSON',
		data: "hal=0&obj=cari_crm&keyword="+keyword+"&filter="+filter,
		beforeSend:function()
		{
			$('#panel-waiting').show();
		},
		error:function()
		{
			$('#panel-waiting').hide();
			alert("Error\nSearch ATM Failed");
		}, 
		success:function(data)
		{
		// 	const now = new Date().toLocaleTimeString();
		
		// ;
			
			
            console.log("Notification permission:", Notification.permission);

			$('#crmContent').append("<span style='color: Yellow;'>"+'[ '+waktuUpdate+" ]" +" "+data['tid']+" "+ data['lokasi']+ "</span><br>");

			$('#crmContent').append("Last TRX | "+waktuYangLalu(data['sukses'])+" | "+ "<b  class='' style='color:"+notice2+"';'>"+data['tag']+"</br>");

			let allert = "green";
			var tagText = "";

			if (data && data['tag']) {
				var tmp = document.createElement("div");
				tmp.innerHTML = data['tag'];          // bisa HTML / teks
				tagText = tmp.textContent || "";      // ambil teksnya saja
				tagText = tagText.replace(/\s+/g, ' ').trim();
			}

            var lastStatus = {};
            let tid = data['tid'];
            let prev = lastStatus[tid];   // status sebelumnya
            lastStatus[tid] = tagText;      // simpan status sekarang

            var trxx = waktuYangLalu(data['sukses']);

		if (tagText != "UP + SETOR"){
                allert = 'red';
                $('#allIn').append(
                    "<span style='color:"+allert+";'>"+
                    "[ UPDATE "+jamSekarang()+" ] "+
                    tid+" "+
                    data['lokasi']+" "+
                    tagText+
                    " Last TRX "+trxx+
                    "</span><br>"
                );
                
                
                atmOffline(tid, tagText, trxx);

            } else if (tagText.includes('UP') && prev && !prev.includes('UP')) {

                atmUp(tid); // reset cache / status

            }
            

           



            
		
			$('#crmContentList').append("<span style='color: "+allert+";'>"+'[ LAST TRX '+data['sukses']+" ]" +" "+data['tid']+" "+ data['lokasi']+ " "+tagText+"</span><br>");
			
			// $('#crmContent').append("Last TRX "+data['TRX_TUNAI']+" | "+ "<b  class='"+statusClass+"' style='color:"+notice+"';'>"+stats+"</br>");

			

			
				const color1 = selisihMenit(data['sukses']) > 120 ? 'red' : 'white';

                if(selisihMenit(data['sukses']) > 120){
                      $('#allIn').append(
                    "<span style='color:"+color1+";'>"+
                    "[ UPDATE "+jamSekarang()+" ] "+
                    tid+" "+
                    data['lokasi']+" "+
                    tagText+
                    " NOT TRX > "+waktuYangLalu(data['sukses'])+
                    "</span><br>"
                );
                }
		
				
				$('#crmContent').append(
				"- Sukses Trx. Setor = <span style='color:"+color1+"'>"+data['sukses']+"</span> " +
				"[ <span style=''>"+waktuYangLalu(data['sukses'])+" </span> ]<br>"
				);

				const color2 = selisihMenit(data['infSaldo']) > 120 ? 'yellow' : 'white';
				
                

				$('#crmContent').append(
				"- Sukses Trx. Inq. Saldo = <span style='color:"+color2+"'>"+data['infSaldo']+"</span> " +
				"[ <span style=''>"+waktuYangLalu(data['infSaldo'])+"</span> ]<br>"
				);

				const color3 = selisihMenit(data['gagal']) < 120 ? 'yellow' : 'white';
				$('#crmContent').append(
				"- Trx. Gagal = <span style='color:"+color3+"'>"+data['gagal']+"</span> " +
				"[ <span style=''>"+waktuYangLalu(data['gagal'])+"</span> ]<br>"
				);
				
				
			
			
			$('#crmContent').append('<br>')	
			$('#crmContent').append('--------------<br>')
			$('#crmContent').append('<br>')
		
				
			
				
			}
		
	});


}

function waktuYangLalu(waktuStr) {

    if (!waktuStr) {
        return "baru saja";
    }

    var split = waktuStr.split('_');
    if (split.length < 2) {
        return "baru saja";
    }

    var tgl = split[0];
    var jam = split[1];

    var tglSplit = tgl.split('/');
    var jamSplit = jam.split(':');

    if (tglSplit.length < 3 || jamSplit.length < 2) {
        return "baru saja";
    }

    var dd = parseInt(tglSplit[0], 10);
    var mm = parseInt(tglSplit[1], 10);
    var yyyy = parseInt(tglSplit[2], 10);

    var hh = parseInt(jamSplit[0], 10);
    var min = parseInt(jamSplit[1], 10);

    // ⏱ WIB (UTC+7)
    var waktuInput = new Date(yyyy, mm - 1, dd, hh, min);

    // 🔥 KONVERSI KE WITA (+1 jam)
    waktuInput.setHours(waktuInput.getHours() + 1);

    var sekarang = new Date();

    var selisihMs = sekarang - waktuInput;
    if (selisihMs < 0) return "baru saja";

    var totalMenit = Math.floor(selisihMs / (1000 * 60));

    var hari = Math.floor(totalMenit / (60 * 24));
    totalMenit = totalMenit % (60 * 24);

    var jamSisa = Math.floor(totalMenit / 60);
    var menitSisa = totalMenit % 60;

    var hasil = [];
    if (hari > 0) hasil.push(hari + " hari");
    if (jamSisa > 0) hasil.push(jamSisa + " jam");
    if (menitSisa > 0) hasil.push(menitSisa + " menit");

    if (hasil.length === 0) return "baru saja";

    return hasil.join(' ') + " yang lalu";
}

function selisihMenit(waktuStr) {
    // format: DD/MM/YYYY_HH:mm

    if (!waktuStr) {
        return 0;
    }

    var split = waktuStr.split('_');
    if (split.length < 2) {
        return 0;
    }

    var tgl = split[0];
    var jam = split[1];

    var tglSplit = tgl.split('/');
    var jamSplit = jam.split(':');

    if (tglSplit.length < 3 || jamSplit.length < 2) {
        return 0;
    }

    var dd = tglSplit[0];
    var mm = tglSplit[1];
    var yyyy = tglSplit[2];

    var hh = jamSplit[0];
    var min = jamSplit[1];

    var waktuInput = new Date(
        yyyy,
        mm - 1,
        dd,
        hh,
        min
    );

    var sekarang = new Date();
    var selisihMs = sekarang - waktuInput;

    if (selisihMs < 0) {
        return 0;
    }

    return Math.floor(selisihMs / (1000 * 60));
}
</script>
<body onclick="initNotif()">
<script>
let asked = false;
function initNotif(){
    if(asked) return;
    asked = true;

    Notification.requestPermission().then(p=>{
        console.log("Permission:", p);
    });
}
</script>


<script>
/* ===============================
   1. Minta izin notifikasi
================================ */
function initNotif(){
    if (!("Notification" in window)) {
        alert("Browser tidak mendukung notifikasi");
        return;
    }

    if (Notification.permission === "default") {
        Notification.requestPermission().then(p => {
            if (p === "granted") {
                alert("Notifikasi diaktifkan");
            } else {
                alert("Notifikasi ditolak");
            }
        });
    } else if (Notification.permission === "granted") {
        alert("Notifikasi sudah aktif");
    }
}

/* ===============================
   2. Fungsi notifikasi sistem
================================ */
function notify(title, message, url = null){
    if (Notification.permission !== "granted") return;

    const notif = new Notification(title, {
        body: message,
        icon: "icon.png", // optional
        silent: false
    });

    if(url){
        notif.onclick = () => {
            window.open(url, "_blank");
        };
    }
}

/* ===============================
   3. Anti spam notif
================================ */
const notifCache = {};

/* ===============================
   4. Contoh trigger ATM OFFLINE
================================ */
function atmOffline(tid, problem, lasttrx){
    const key = tid + "_offline";

    if(!notifCache[key]){
        notify(
            "ATM OFFLINE",
            `TID - ${tid} problem [${problem}] Last TRX ${lasttrx}`
        );
        notifCache[key] = true;
    }
}
/* ===============================
   5. Simulasi
================================ */
function testOffline(tid, problem, lasttrx){
   atmOffline(
  `TID - ${tid} problem [${problem}] Last TRX ${lasttrx}`,
  tid
);

}

function atmUp(tid){
   const key = tid + "_offline";

    if(notifCache[key]){
        console.log("RESET NOTIF:", tid);
        delete notifCache[key];
    }
}


</script>


</body>
</html>
