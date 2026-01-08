

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<select id="sel_region" name="sel_region" style="max-width:300px;width:100%" value="P">
				<option value="P">--Pilih--</option>
				<option value="F">Bandung</option><option value="L">Banjarmasin</option><option value="M">Denpasar</option><option value="E">DKI</option><option value="E">DKI</option><option value="I">DKI2</option><option value="J">KANWIL BANDAR LAMPUNG</option><option value="Q">KANWIL JAKARTA 3</option><option value="O">KANWIL JAYAPURA</option><option value="R">KANWIL MALANG</option><option value="X">KANWIL PEKANBARU</option><option value="Y">KC LUAR NEGERI</option><option value="P">Makassar</option><option value="N">Manado</option><option value="B">Medan</option><option value="B">Medan</option><option value="C">Padang</option><option value="D">Palembang</option><option value="G">Semarang</option><option value="K">Surabaya</option><option value="H">Yogyakarta</option>			</select>




<select id="sel_kc" name="sel_kc" style="max-width:300px;width:100%" value="219"><option value="219">--Pilih--</option><option value="1">KC Ambon</option><option value="240">KC Bantaeng</option><option value="222">KC Barru</option><option value="326">KC Bau-Bau</option><option value="257">KC Benteng Selayar</option><option value="253">KC Bulukumba</option><option value="220">KC Enrekang</option><option value="252">KC Jeneponto</option><option value="646">KC Kendari By Pass</option><option value="192">KC Kendari Samratulangi</option><option value="216">KC Kolaka</option><option value="281">KC LANGGUR</option><option value="47">KC Majene</option><option value="50">KC Makassar Ahmad Yani</option><option value="343">KC MAKASSAR SUDIRMAN</option><option value="218">KC Mamuju</option><option value="224">KC Maros</option><option value="641">KC Masamba</option><option value="260">KC Masohi</option><option value="187">KC Palopo</option><option value="642">KC Panakkukang</option><option value="223">KC Pangkep</option><option value="64">KC Pare-Pare</option><option value="219">KC Pinrang</option><option value="259">KC Polewali</option><option value="1059">KC PULAU ARU</option><option value="217">KC Raha</option><option value="232">KC Rantepao</option><option value="643">KC Saumlaki</option><option value="195">KC Sengkang</option><option value="221">KC Sidrap</option><option value="258">KC Sinjai</option><option value="225">KC Sungguminasa</option><option value="250">KC Takalar</option><option value="403">KC Tamalanrea</option><option value="111">KC Watampone</option><option value="118">KC Watansopeng</option></select>                

<table id="tbl_show" width="98%" cellspacing="0" cellpadding="0" border="0" style="max-width:640px;font-size:10pt;color:black;border-collapse:collapse;">
		<tr>
			<td align="center">
				<img id="img_show" src="" width="250px"/><br/><br/>
				<!--label id="lbl_img_show" for="img_show"></label><br/><br/-->
				<input type="button" id="btn_download" rel="" value="Show Image" onClick="javascript:downloadImg();"/>
			</td>
		</tr>
	</table>
<div id="img_show"></div>
<div id="panel-waiting" style="display: none">tunggu</div>
<script>



// console.log($("#sel_region").val(),$("#sel_kc").val());
// alert($("#sel_region").val()+$("#sel_kc").val());
		var kc  = ($("#sel_region").val()|| '').trim();
		var kc2 = ($("#sel_kc").val()|| '').trim();
		$.ajax({
			type: "POST",
			url: "http://localhost/devlock/proxymonitor.php",
			data: "region="+$("#sel_region").val()+"&kc="+$("#sel_kc").val(),
			beforeSend:function(){
				$('#tbl_show').hide();
				$('#panel-waiting').show();
				
			},
			// error:function(){
			// 	alert("Error\nSearch CRM Failed");
			// 	$('#tbl_show').hide();
			// 	$('#panel-waiting').hide();
				
			// },
			success:function(data){
				console.log($("#sel_region").val(),$("#sel_kc").val());
                alert("ada");
				console.log(data);
				$("#img_show").attr('src', 'capture/'+data);
				// $("#lbl_img_show").html(data);
				$("#btn_download").attr('rel', 'capture/'+data);
				$('#tbl_show').show();
				$('#panel-waiting').hide();
			}

			
		});

	



</script>