<?php
	include "header.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>JEMPUTAN</h1>
      <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
        <tr>
          <td>Nama Lengkap</td>
          <td><input name="nama" type="text" id="nama" /></td>
        </tr>
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Tambah" class="button" /></td>
        </tr>
      </table>      
      
      </form>
      <p>&nbsp;</p>
	<?php
		
		//if(isset($user,$password)){
	if (isset($_POST['Submit'])) {
			$nama=$_POST['nama'];

		$add_user="INSERT INTO mobil_jemputan(pemilik,status) VALUES ('$nama','aktif')";
		mysqli_query($koneksi, $add_user);
		echo "<h3>Data Jemputan Berhasil di Simpan</h3>";
	}
		print("<table width=780 border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >Nama Lengkap</th>
			<th >Status</th>
			<th >Aksi</th>
  		</tr>");
		
		$p      = new Paging;
		$batas  = 10;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_user="SELECT * FROM mobil_jemputan ORDER BY pemilik asc LIMIT $posisi,$batas";
		$hasil_user=mysqli_query($koneksi, $show_user);
		while($view_user=mysqli_fetch_row($hasil_user)){
			print("<tr>
				<td><center>$no</center></td>
    			<td>$view_user[1]</td>
    			<td><center>$view_user[2]</td>
				<td class=table-common-links>
					<a href=javascript:KonfirmasiHapus('deletejemputan.php?id','$view_user[0]')>Delete</a>
					<a href=editjemputan.php?id=$view_user[0]> Edit</a>
				</td>
  		</tr>");
			$no++;
		}
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM mobil_jemputan"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>
<?php
	include "menu.php";
?>