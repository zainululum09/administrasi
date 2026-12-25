<?php
	include "header.php";
	$aa="SELECT * FROM kelas order by id_kelas desc";
	$cek_id=mysqli_query($GLOBALS["___mysqli_ston"], $aa);
	$h1=mysqli_fetch_row($cek_id);
	$h2=mysqli_num_rows($cek_id);
	
	$nomor = substr($h1[0],1,3);
	$nomor++;
					
	if($h2 < 1)
	{
		$id_baru="	J01";
	}
	elseif($nomor < 10)
	{
		$id_baru="J0".$nomor;
	}
	elseif($nomor < 100 && $nomor > 9)
	{
		$id_baru="J".$nomor;
	}
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>JENJANG PENDIDIKAN</h1>
      <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
        <tr>
          <td>ID</td>
          <td><input name="id" value=<?=$id_baru?> type="text" readonly /></td>
        </tr>
		<tr>
          <td>Jenjang</td>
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
				
		$cekdata="select * from kelas where id_kelas='$id'"; 
		$ada=mysqli_query($GLOBALS["___mysqli_ston"], $cekdata) or die(mysqli_error($GLOBALS["___mysqli_ston"])); 
		if(mysqli_num_rows($ada)>0){ 
			echo "<h3>Jenjang Sudah Ada! ID tidak boleh sama, Silahkan diulangi.</h3>"; 
		}else{
			$add_user="INSERT INTO kelas(id_kelas,kelas) VALUES ('$id','$nama')";
			mysqli_query($koneksi, $add_user);
			//echo "<h3>Data Berhasil di Simpan</h3>";
			header("Location:./jenjang.php");
		}
	}
		print("<table width=400 border=1 class=table-common>
  		<tr>
			<th >No.</th>
    		<th >ID</th>
			<th >Jenjang</th>
    		<th >Aksi</th>
  		</tr>");
		
		$p      = new Paging;
		$batas  = 10;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_user="SELECT * FROM kelas ORDER BY id_kelas asc LIMIT $posisi,$batas";
		$hasil_user=mysqli_query($koneksi, $show_user);
		while($view_user=mysqli_fetch_row($hasil_user)){
			print("<tr>
				<td><center>$no</center></td>
    			<td>$view_user[0]</td>
				<td>$view_user[1]</td>
				<td class=table-common-links><a href=javascript:KonfirmasiHapus('deletejenjang.php?id','$view_user[0]')>Delete</a></td>
  		</tr>");
			$no++;
		}
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM kelas"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>
<?php
	include "menu.php";
?>