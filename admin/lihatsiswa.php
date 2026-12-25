<?php
	include "header.php";
	include "fungsi_indotgl.php";
	$nis=$_GET['nis'];
	$show_siswa="SELECT * FROM siswa WHERE nis='$nis'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_row($hasil_siswa);
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>DATA SISWA</h1>
	<div class="subcontent-element2">
      <table border="0" class="table-form">
        <tr>
          <td>NIS</td>
          <td>: <?php print($view_siswa[0]);?></td>
        </tr>
		<tr>
          <td>NISN</td>
          <td>: <?php print($view_siswa[6]);?></td>
        </tr>
		<tr>
          <td>Nama</td>
          <td>: <?php print($view_siswa[1]);?></td>
        </tr>
		<tr>
          <td>Jenis Kelamin</td>
          <td>: <?php print($view_siswa[8]);?></td>
        </tr>
		<tr>
          <td>TTL</td>
          <td>: <?php print($view_siswa[7]);?></td>
        </tr>
		<tr>
          <td>Agama</td>
          <td>: <?php print($view_siswa[9]);?></td>
        </tr>
		<tr>
          <td>Status Keluarga</td>
          <td>: <?php print($view_siswa[10]);?></td>
        </tr>
		<tr>
          <td>Anak ke-</td>
          <td>: <?php print($view_siswa[11]);?></td>
        </tr>
		<tr>
          <td>Alamat Peserta Didik</td>
          <td>: <?php print($view_siswa[12]);?></td>
        </tr>
		<tr>
          <td>Telepon Peserta Didik</td>
          <td>: <?php print($view_siswa[13]);?></td>
        </tr>
		<tr>
          <td>Sekolah Asal</td>
          <td>: <?php print($view_siswa[14]);?></td>
        </tr>
		<tr>
          <td>Diterima di Sekolah Ini</td>
          <td>: <?php print($view_siswa[15]);?></td>
        </tr>
		<tr>
          <td>Di Kelas</td>
          <td>: <?php print($view_siswa[16]);?></td>
        </tr>
		<tr>
          <td>Pada Tanggal</td>
          <td>: <?php print(tgl_indo($view_siswa[17]));?></td>
        </tr>
      </table>  
	  
      </div>
	<div class="subcontent-element2">
	  <table border="0" width="100%" class="table-form">
        <tr>
          <td>Nama Ayah</td>
          <td>: <?php print($view_siswa[18]);?></td>
        </tr>
        <tr>
          <td>Nama Ibu</td>
          <td>: <?php print($view_siswa[19]);?></td>
        </tr>
		<tr>
          <td>Alamat Orang Tua</td>
          <td>: <?php print($view_siswa[20]);?></td>
        </tr>
		<tr>
          <td>Telepon Orang Tua</td>
          <td>: <?php print($view_siswa[21]);?></td>
        </tr>
		<tr>
          <td>Pekerjaan Ayah</td>
          <td>: <?php print($view_siswa[22]);?></td>
        </tr>
		<tr>
          <td>Pekerjaan Ibu</td>
          <td>: <?php print($view_siswa[23]);?></td>
        </tr>
		<tr>
          <td>Nama Wali</td>
          <td>: <?php print($view_siswa[24]);?></td>
        </tr>
		<tr>
          <td>Alamat Wali</td>
          <td>: <?php print($view_siswa[25]);?></td>
        </tr>
		<tr>
          <td>Telepon Wali</td>
          <td>: <?php print($view_siswa[26]);?></td>
        </tr><tr>
          <td>Pekerjaan Wali</td>
          <td>: <?php print($view_siswa[27]);?></td>
        </tr>
		<tr>
          <td>Jenjang</td>
          <td>: 
		  <?php	   $tampil=mysqli_query($koneksi, "SELECT * FROM kelas where id_kelas ='$view_siswa[2]'");
				   $w=mysqli_fetch_row($tampil);
				   echo "$w[1]";
			?>
		  </td>
		</tr>
		<tr>
          <td>SPP</td>
          <td>: Rp. <?php print(number_format ($view_siswa[3],2,",","."));?></td>
        </tr>
		<tr>
          <td>Angkatan</td>
          <td>: <?php print($view_siswa[5]);?></td>
        </tr>
		<tr>
          <td>Foto</td>
          <td>: 
				<?php
					if(empty($view_siswa[29]))
					{
						echo "Belum ada foto";
					}
					else
					{
						echo "<img src='../foto_siswa/$view_siswa[29]' width=150 height=180>";
					}
				?>
		  </td>
        </tr>
		<tr>
          <td>&nbsp;</td>
          <td><a href="datasiswa.php"><input type="submit" value="Kembali" class="button" /></a></td>
        </tr>
      </table>      
		</div>
		
	</div>
</div>
<?php
	include "menu.php";
?>