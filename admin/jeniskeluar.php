<?php
	include "header.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>JENIS PENGELUARAN</h1>
      <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
        <tr>
          <td>ID</td>
          <td><input name="id" type="text" /></td>
        </tr>
		<tr>
          <td>NAMA PENGELUARAN</td>
          <td><input name="nama" type="text" /></td>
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
			$id=$_POST['id'];
			$nama=$_POST['nama'];
				
		$cekdata="select * from jenis_keluar where id='$id'"; 
		$ada=mysqli_query($GLOBALS["___mysqli_ston"], $cekdata) or die(mysqli_error($GLOBALS["___mysqli_ston"])); 
		if(mysqli_num_rows($ada)>0){ 
		echo "<h3>ID Sudah Ada! ID tidak boleh sama, Silahkan diulangi.</h3>"; 
		}else{
		$add_user="INSERT INTO jenis_keluar(id,nama) VALUES ('$id','$nama')";
		mysqli_query($koneksi, $add_user);
		echo "<h3>Data Berhasil di Simpan</h3>";
		}
	}
		print("<table width=400 border=1 class=table-common>
  		<tr>
			<th >No.</th>
    		<th >ID</th>
			<th >Nama Pemkeluaran</th>
    		<th >Aksi</th>
  		</tr>");
		
		$p      = new Paging;
		$batas  = 20;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_user="SELECT * FROM jenis_keluar ORDER BY id asc LIMIT $posisi,$batas";
		$hasil_user=mysqli_query($koneksi, $show_user);
		while($view_user=mysqli_fetch_row($hasil_user)){
			print("<tr>
				<td><center>$no</center></td>
    			<td>$view_user[0]</td>
				<td>$view_user[1]</td>
				<td class=table-common-links><a href=javascript:KonfirmasiHapus('deletekeluar.php?id','$view_user[0]')>Delete</a></td>
  		</tr>");
			$no++;
		}
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM jenis_keluar"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>
<?php
	include "menu.php";
?>