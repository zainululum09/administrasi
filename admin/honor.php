<?php
	include "header.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>HONOR</h1>
	<form name="form1" method="post" action="cetakhonor.php" target="_blank">
	  <table border="0" class="table-form">
       
		<tr>
          <td>Tahun Pelajaran</td>
          <td><input name="tahun_ajar" type="text" placeholder="ex : 2017/2018"/></td>
        </tr>
        <tr>
          <td>Bulan-Tahun</td>
          <td><input name="bul_tah" type="text" placeholder="ex : Agt-17"/></td>
        </tr>
        <tr>
          <td>Tanggal Cetak</td>
          <td><input name="tanggal" type="text" placeholder="ex : 1 Agustus 2017"/></td>
        </tr>
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Cetak" class="button" /></td>
        </tr>
      </table>      
      
      </form>
	  Ket => Layout : potrait, Paper Size : Legal, Margin : Default, Scale : 70<hr/>
	  <div class="subcontent-element3">
		<p><strong>CARI:</strong><br>
		<form name="form1" action="" method="post" name="pencarian" id="pencarian">
		  <input type="text" name="search2" id="search2">
		  <input type="submit" name="submit2" id="submit2" value="CARI">
		</form>

		<?php
		if ((isset($_POST['submit2'])) AND ($_POST['search2'] <> "")) {
		  $search2 = $_POST['search2'];
		  $sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM honor WHERE nama LIKE '%$search2%'") or die(mysqli_error($GLOBALS["___mysqli_ston"]));
		  //menampilkan jumlah hasil pencarian
		  $jumlah = mysqli_num_rows($sql); 
		  if ($jumlah > 0) {
			echo '<p>Ada '.$jumlah.' data yang sesuai.</p>';
		   
				while ($res=mysqli_fetch_array($sql)) {
				$nomor++; echo $nomor.'. ';
				echo "<a href=edithonor.php?id=$res[id]> $res[nama] Klik Jika ingin edit <br></a>";
			  }
		  }
		  else {
		   // menampilkan pesan zero data
			echo 'Maaf, hasil pencarian tidak ditemukan.';
		  }
		} 
		else { echo 'Masukkan Nama-nya';}
	echo '</div>';
		
		//if(isset($user,$password)){
	if (isset($_POST['Submit'])) {
			$nama=$_POST['nama'];
			$pangkat=$_POST['pangkat'];
			$niy=$_POST['niy'];
			$jabatan=$_POST['jabatan'];
			$golongan=$_POST['golongan'];
			$status=$_POST['status'];
			$gaji_pokok=$_POST['gaji_pokok'];
			$tunjangan_jabatan=$_POST['tunjangan_jabatan'];
			$tunjangan_masa_kerja=$_POST['tunjangan_masa_kerja'];
			$insentif_kehadiran=$_POST['insentif_kehadiran'];
			$lain_lain=$_POST['lain_lain'];
			$tunjangan_kesehatan=$_POST['tunjangan_kesehatan'];
			$potongan_kehadiran=$_POST['potongan_kehadiran'];
			$potongan_cicilan=$_POST['potongan_cicilan'];
			$potongan_asuransi=$_POST['potongan_asuransi'];

		$add_user="INSERT INTO honor(nama,pangkat,niy,jabatan,golongan,status,gaji_pokok,tunjangan_jabatan,tunjangan_masa_kerja,insentif_kehadiran,lain_lain,tunjangan_kesehatan,potongan_kehadiran,potongan_cicilan,potongan_asuransi) 
		VALUES ('$nama','$pangkat','$niy','$jabatan','$golongan','$status','$gaji_pokok','$tunjangan_jabatan','$tunjangan_masa_kerja','$insentif_kehadiran','$lain_lain','$tunjangan_kesehatan','$potongan_kehadiran','$potongan_cicilan','$potongan_asuransi')";
		mysqli_query($koneksi, $add_user);
		echo "<h3>Data Pegawai Berhasil di Simpan</h3>";
		
	}
		print("<table width=100% border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >Nama Lengkap</th>
    		<th >Pangkat</th>
			<th >NIY </th>
			<th >Jabatan</th>
			<th >Golongan</th>
			<th >Status</th>
			<th >GP</th>
			<th >TJ</th>
			<th >TMK</th>
			<th >IK</th>
			<th >LL</th>
			<th >TK</th>
			<th >PK</th>
			<th >PC</th>
			<th >PA</th>
			<th >Aksi</th>
  		</tr>");
		
		$p      = new Paging;
		$batas  = 20;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_user="SELECT * FROM honor order by status asc LIMIT $posisi,$batas";
		$hasil_user=mysqli_query($koneksi, $show_user);
		while($view_user=mysqli_fetch_row($hasil_user)){
			print("<tr>
				<td><center>$no</center></td>
				<td>$view_user[1]</td>
    			<td>$view_user[2]</td>
				<td>$view_user[3]</td>
				<td>$view_user[4]</td>
				<td>$view_user[5]</td>
				<td>$view_user[6]</td>
				<td>$view_user[7]</td>
				<td>$view_user[8]</td>
				<td>$view_user[9]</td>
				<td>$view_user[10]</td>
				<td>$view_user[11]</td>
				<td>$view_user[12]</td>
				<td>$view_user[13]</td>
				<td>$view_user[14]</td>
				<td>$view_user[15]</td>
				<td class=table-common-links>
					<a href=javascript:KonfirmasiHapus('deletehonor.php?id','$view_user[0]')>Delete</a>
					<a href=edithonor.php?id=$view_user[0]> Edit</a>
				</td>
  		</tr>");
			$no++;
		}
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM honor"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?><hr/>  <br/> 
	<h1>TAMBAH PEGAWAI</h1>
	</div>
	
	<div style="margin-bottom:-90">&nbsp;</div>
	
	<div class="subcontent-element2">
	
      <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
       
		<tr>
          <td>Nama Lengkap</td>
          <td><input name="nama" type="text" id="nama_guru" /></td>
        </tr>
        <tr>
          <td>Pangkat</td>
          <td><input name="pangkat" type="text" id="nama_guru" /></td>
        </tr>
        <tr>
          <td>NIY</td>
          <td><input name="niy" type="text" id="nama_guru" /></td>
        </tr>
        <tr>
          <td>Jabatan</td>
          <td><input name="jabatan" type="text" id="nama_guru" /></td>
        </tr>
        <tr>
          <td>Golongan</td>
          <td><input name="golongan" type="text" id="nama_guru" /></td>
        </tr>
        <tr>
          <td>Status</td>
          <td><input name="status" type="text" id="nama_guru" /></td>
        </tr>
        <tr>
          <td>Gaji Pokok</td>
          <td><input name="gaji_pokok" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Tunjangan Jabatan</td>
          <td><input name="tunjangan_jabatan" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
	</table>
	</div>
	<div class="subcontent-element2">
	<table border="0" width="110%" class="table-form">
        <tr>
          <td>Tunjangan Masa Kerja</td>
          <td><input name="tunjangan_masa_kerja" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Insentif Kehadiran</td>
          <td><input name="insentif_kehadiran" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Lain-lain / Tugas Tambah</td>
          <td><input name="lain_lain" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Tunjangan Kesehatan</td>
          <td><input name="tunjangan_kesehatan" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Potongan Insentif Kehadiran</td>
          <td><input name="potongan_kehadiran" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Potongan Cicilan Pinjaman</td>
          <td><input name="potongan_cicilan" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Potongan Asuransi</td>
          <td><input name="potongan_asuransi" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Tambah" class="button" /></td>
        </tr>
      </table>      
      
      </form>
    </div>
</div>
</div>
<?php
	include "menu.php";
?>