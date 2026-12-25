<?php
	include "header.php";
	include "connect.php";
	$id=$_GET['id'];
	$show_nilai="SELECT * FROM stor INNER JOIN siswa ON siswa.nis = stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.id_bayar='$id'";
	$hasil_nilai=mysqli_query($koneksi, $show_nilai);
	$view_nilai=mysqli_fetch_array($hasil_nilai);
	
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>FORM EDIT PEMBAYARAN SPP</h1>
      <form name="form1" method="post" action="updatenilai2.php" enctype="multipart/form-data">
	  <table border="0" class="table-form">
	  <input name="id" type="hidden" value="<?php print($view_nilai['id_bayar']);?>"/>
	  <input name="nis" type="hidden" value="<?php print($view_nilai['nis']);?>"/>
	  <input name="jenis_byr" type="hidden" value="<?php print($view_nilai['jenis']);?>"/>
        <tr>
          <td>Id Bayar</td>
          <td><?php print($id);?></td>
        </tr>
        <tr>
          <td>NIS</td>
          <td><?php print($view_nilai['nis']);?></td>
        </tr>
		<tr>
          <td>Nama</td>
          <td><?php print($view_nilai['nama']);?></td>
        </tr>
		<tr>
          <td>Jenjang</td>
          <td><?php print($view_nilai['kelas']);?></td>
        </tr>
		<tr>
          <td>Kelas</td>
          <td>
		    <?php echo "<select name='ket_kelas' id='kelas'>";
				   $tampil=mysqli_query($koneksi, "SELECT * FROM kelas_siswa where nis='$view_nilai[nis]' and nama_kelas not like '%alumni%' and nama_kelas not like '%mutasi%' order by nama_kelas asc");
				   while($w=mysqli_fetch_array($tampil)){
				    $show_tahunb="SELECT * FROM tahun_ajaran where id_tahun='$w[tahun_ajar]'";
					$hasil_tahunb=mysqli_query($koneksi, $show_tahunb);
					$tahunb=mysqli_fetch_array($hasil_tahunb);

				   if ($view_nilai['ket_kelas']==$w['nama_kelas']){
				   echo "<option value='$w[nama_kelas]' selected>$w[nama_kelas] ($tahunb[tahun_ajaran])</option>";}
				   else{
				   echo "<option value='$w[nama_kelas]'>$w[nama_kelas] ($tahunb[tahun_ajaran])</option></p> ";} }
				   echo "</select>";
			?>
		  </td>
		</tr>
		<tr>
			 <td>Jenis Pembayaran</td>
			 <td>
			<?php 
				$jenisba = "select * from jenis_bayar where id='$view_nilai[jenis]'";
				$hasil_jenis = mysqli_query($koneksi, $jenisba);
				$pilih_jenis=mysqli_fetch_array($hasil_jenis);
				$jenist=$pilih_jenis['nama'];
				print($jenist);
			?>
			<input name="jeniss" type="hidden"  value="<?php print($jenist);?>"/>
			 </td>
		</tr>
		<tr>
          <td>Nominal</td>
          <td><input name="nominal" type="text" id="nominal" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" value="<?php print($view_nilai['bayar']);?>" required/>
		  </td>
        </tr>	
		<tr>
          <td>Keterangan</td>
          <td>
			<textarea name="ket" rows="3" cols="22"><?php print($view_nilai['keterangan']);?></textarea>
		  </td>
        </tr>
		<tr>
          <td>Tanggal Bayar</td>
          <td><input name="tanggal" type="date" value="<?php print($view_nilai['tglupdate']);?>" required/>
		  </td>
        </tr>
		<tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Edit" class="button" /></td>
        </tr>
      </table>      
      
      </form>
	  <br/>
	  <a href="bayar2.php?nis=<?php print("$view_nilai[nis]");?>"><input type="submit" value="Batal" class="button" /></a>
      <p>&nbsp;</p>
	</div>
</div>
<?php
	include "menu.php"
?>