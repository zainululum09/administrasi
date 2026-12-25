<?php
	include "header.php";
	include "fungsi_indotgl.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>FORM PENGELUARAN</h1>
	  <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
		<tr>
          <td>Jenis Pengeluaran</td>
          <td>
		  <select name="jenis" required>
		  <option value="">--Pilih--</option>
		  <?php
		  $show_bulan="SELECT * FROM jenis_keluar order by nama asc";
		  $hasil_bulan=mysqli_query($koneksi, $show_bulan);
		  while($bul=mysqli_fetch_row($hasil_bulan)){
		  ?>
		  <option value="<?php print($bul[0]);?>"
			<?php
			print(">$bul[1]</option>");
			}
			?>
          </select>
		  </td>
		</tr>
		<tr>
          <td>Nominal</td>
          <td><input name="keluar" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" id="keluar" /></td>
        </tr> 
		<tr>
          <td>Keterangan</td>
          <td>
			<textarea name="ket" rows="3" cols="22"></textarea>
		  </td>
        </tr>
        <tr>
		<td>Tanggal</td>
          <td><input name="tanggal" type="date" required value="<?php print($tgl_sekarang);?>"/></td>
          </td>
        </tr>
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Tambah" class="button" /></td>
        </tr>
		
      </table>      
      
      </form>
	  
	<?php
		//if(isset($keluar,$jenis)){
		if (isset($_POST['Submit'])) {
			$jenis=$_POST['jenis'];
			$keluar=$_POST['keluar'];
			$ket=$_POST['ket'];
			$tanggal=$_POST['tanggal'];
			
			$cekdata="select * from pengeluaran where jenis='$jenis'"; 
			$ada=mysqli_query($koneksi, $cekdata); 
			$to=mysqli_num_rows($ada);
			$tot = $to+1;
			
			$add="INSERT INTO pengeluaran (id_keluar,bayar,tglupdate,keterangan,jenis,id_guru) VALUES ('$jenis-$tot','$keluar','$tanggal','$ket','$jenis','$pilih_user[id_guru]')";
						
			mysqli_query($koneksi, $add);
			$show_s="SELECT * from jenis_keluar WHERE id='$jenis'";
			$hasil_s=mysqli_query($koneksi, $show_s);
			$view_s=mysqli_fetch_array($hasil_s);
			$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Tambah Pengeluaran $view_s[nama], Nominal : Rp. ".number_format ($keluar,2,",",".").", Ket : $ket')";	
			mysqli_query($koneksi, $add_audit);
			echo "<p/><h3>Berhasil di Simpan.</h3>"; 
		}	
		
		print("<table border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >Jenis Pengeluaran</th>
			<th >Nominal</th>
			<th >Tanggal keluar</th>
			<th >Keterangan</th>
			<th >Petugas</th>");
			print("<th >Aksi</th>");
			
		print("</tr>");
		
		$p      = new Paging;
		$batas  = 20;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_nilai="SELECT * FROM pengeluaran order by tglupdate desc LIMIT $posisi, $batas";
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		while($view_nilai=mysqli_fetch_array($hasil_nilai)){
			$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
			$hasil_user2 = mysqli_query($koneksi, $sql_user2);
			$pilih_user2=mysqli_fetch_array($hasil_user2);
			$petugas  = substr($pilih_user2['nama_guru'],0,10);
			
			$tgl = tgl_indo($view_nilai['tglupdate']);
			
			$jenisb = "select * from jenis_keluar where id='$view_nilai[jenis]'";
			$hasil_jenis = mysqli_query($koneksi, $jenisb);
			$pilih_jenis=mysqli_fetch_array($hasil_jenis);
			$jen=$pilih_jenis['nama'];
			
			$ket_baru = $view_nilai["keterangan"];
			
			print("<tr>
				<td><center>$no</center></td>
				<td align=center>$jen</td>
				<td>Rp. ".number_format ($view_nilai['bayar'],2,",",".")."</td>
				<td>$tgl</td>
				<td align=center>$ket_baru</td>
				<td>$petugas</td>");
				
					print("
						<td class=table-common-links><a href=editpengeluaran.php?id=$view_nilai[id_keluar]>Edit</a>
						<a href=javascript:KonfirmasiHapus('deletepengeluaran.php?idn=$view_nilai[id_keluar]&c=y')>Delete</a></td>
					</tr>");
				
				$no++;
		}
		print("</table>");		
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM pengeluaran"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>

<?php
	include "menu.php";
	
	
?>