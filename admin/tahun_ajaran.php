<?php
	include "header.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>
	<h1>FORM TAHUN AJARAN</h1>
	<form name="form1" method="post" action="">
	  <table border="0" class="table-form">
        <tr>
          <td>ID Tahun Ajaran</td>
          <td><input name="id_kelas" type="text" id="id_kelas" /></td>
        </tr>
        <tr>
          <td>Tahun Ajaran</td>
          <td><input name="kelas" type="text" id="kelas" /></td>
        </tr>
		<td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Tambah" class="button" /></td>
		 </tr>
      </table>      
      
      </form>
	<?php
		//if(isset($id_kelas,$kelas)){
		if (isset($_POST['Submit'])) {
			$id_kelas=$_POST['id_kelas'];
			$kelas=addslashes($_POST['kelas']);
			if((!$id_kelas)||(!$kelas)){
				print "<script>alert ('Harap semua data diisi...!!');</script>";
				print"<script> self.history.back('Gagal Menyimpan');</script>";
				exit();
			}	
			$add_kelas="INSERT INTO tahun_ajaran(id_tahun,tahun_ajaran) VALUES ('$id_kelas','$kelas')";
			mysqli_query($koneksi, $add_kelas);
			$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Tambah Tahun Ajaran, ID : $id_kelas')";	
			mysqli_query($koneksi, $add_audit);
		}
		print("<table width=60% class=table-common>
  		<tr>
			<th >No.</th>
    		<th >Id_Tahun</th>
    		<th >Tahun Ajaran</th>");
			if($pilih_user['status']=='admin'){
			print("<th >Aksi</th>");
			}
		print("</tr>");
		
		$p      = new Paging;
		$batas  = 10;
		$posisi = $p->cariPosisi($batas);
		$show_kelas="SELECT * FROM tahun_ajaran ORDER BY tahun_ajaran ASC LIMIT $posisi,$batas";
		$hasil_kelas=mysqli_query($koneksi, $show_kelas);
		$no = $posisi+1;
		while($view_kelas=mysqli_fetch_row($hasil_kelas)){
			print("<tr>
						<td><center>$no</center></td>
						<td><center>$view_kelas[0]</center></td>
						<td><center>$view_kelas[1]</center></td>
				");
			if($pilih_user['status']=='admin'){
			print("
					<td class=table-common-links><a href=javascript:KonfirmasiHapus('deleteajaran.php?idk','$view_kelas[0]')>Delete</a></td>
				</tr>");
			}
			$no++;
		}
		print("</table>");
		
        $jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tahun_ajaran"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
	?>
	</div>
</div>
<?php
	include "menu.php";
?>
