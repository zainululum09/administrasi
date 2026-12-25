<?php
	include "header.php";
	include "fungsi_indotgl.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>FORM PEMASUKAN</h1>
	  <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
		<tr>
          <td>Jenis Pemasukan</td>
          <td>
		  <select name="jenis" required>
		  <option value="">--Pilih--</option>
		  <?php
		  $show_bulan="SELECT * FROM jenis_masuk order by nama asc";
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
          <td><input name="masuk" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" id="masuk" /></td>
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
		//if(isset($masuk,$jenis)){
		if (isset($_POST['Submit'])) {
			$jenis=$_POST['jenis'];
			$masuk=$_POST['masuk'];
			$ket=$_POST['ket'];
			$tanggal=$_POST['tanggal'];
			
			$add="INSERT INTO pemasukan (bayar,tglupdate,keterangan,jenis,id_guru) VALUES ('$masuk','$tanggal','$ket','$jenis','$pilih_user[id_guru]')";
						
			//mysqli_query($koneksi, $add);
			$show_s="SELECT * from jenis_masuk WHERE id='$jenis'";
			$hasil_s=mysqli_query($koneksi, $show_s);
			$view_s=mysqli_fetch_array($hasil_s);
			$hasil = mysqli_query($koneksi, $add);
			if(!$hasil)
			{
				echo "<p/><h3>Gagal</h3>"; 
			}
			else
			{
				
				echo "<p/><h3>Berhasil di Simpan.</h3>"; 
				$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Tambah Pemasukan $view_s[nama], Nominal : Rp. ".number_format ($masuk,2,",",".").", Ket : $ket')";	
				mysqli_query($koneksi, $add_audit);
			}
			
			
		}	
		
		print("<table border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >Jenis Pemasukan</th>
			<th >Nominal</th>
			<th >Tanggal masuk</th>
			<th >Keterangan</th>
			<th >Petugas</th>");
			print("<th >Aksi</th>");
			
		print("</tr>");
		
		$p      = new Paging;
		$batas  = 20;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_nilai="SELECT * FROM pemasukan order by tglupdate desc LIMIT $posisi, $batas";
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		while($view_nilai=mysqli_fetch_array($hasil_nilai)){
			$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
			$hasil_user2 = mysqli_query($koneksi, $sql_user2);
			$pilih_user2=mysqli_fetch_array($hasil_user2);
			$petugas  = substr($pilih_user2['nama_guru'],0,10);
			
			$tgl = tgl_indo($view_nilai['tglupdate']);
			
			$jenisb = "select * from jenis_masuk where id='$view_nilai[jenis]'";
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
						<td class=table-common-links><a href=editpemasukan.php?id=$view_nilai[id_masuk]>Edit</a>
						<a href=javascript:KonfirmasiHapus('deletepemasukan.php?idn=$view_nilai[id_masuk]&c=y')>Delete</a></td>
					</tr>");
				
				$no++;
		}
		print("</table>");		
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM pemasukan"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>

<?php
	include "menu.php";
	
	
?>