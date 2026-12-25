<?php
	include "header.php";
	include "fungsi_indotgl.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>AUDIT</h1>
		<form method="post" action="" >	
					<table width="300" border="0" align="center" cellpadding="0" class="table-form">
					
					<tr>
						<td>
							Tanggal Mulai
						</td>
						<td><input name="tgl_mulai" type="date" required/>
						</td>
					</tr>
					<tr>
						<td>
							Tanggal Akhir
						</td>
						<td><input name="tgl_akhir" type="date" required/>
						</td>
					</tr>
					<tr>
						<td>
							Nama User
						</td>
						<td>
							<select name="user" required>
							<option value="ALL">ALL</option>
							  <?php
							  $show_us="SELECT * FROM login where status!='superadmin' and status!='siswa' and status!='kepsek' order by nama_guru asc";
							  $hasil_us=mysqli_query($koneksi, $show_us);
							  while($usr=mysqli_fetch_row($hasil_us)){
							  ?>
							  <option value="<?php print($usr[5]);?>"
								<?php
								print(">$usr[1]</option>");
								}
								?>
							</select>
						</td>
					</tr>
					<!-- Form BUTTON SIMPAN-->
						<tr>
						<td><br/>
							<input name="Submit" type="submit" value="Enter" class="button" />
						</td>
						</tr>
					</table>
				</form><hr/><br/>
		<?php
		print("<table width=100% border=1 class=table-common>
  		<tr>
			<th >No.</th>
    		<th >Nama User</th>
			<th >Jabatan</th>
			<th >Waktu</th>
    		<th >Tanggal</th>
			<th >Aktifitas</th>
  		</tr>");
		
		$p      = new Paging;
		$batas  = 1000;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		if (isset($_POST['Submit'])) 
		{
			if($_POST['user']=="ALL")
			{
				$show_user="SELECT * FROM audit where tanggal between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."' ORDER BY no desc LIMIT $posisi,$batas";
				$user1="ALL";
			}
			else
			{
				$show_user="SELECT * FROM audit where tanggal between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."' and id_guru='$_POST[user]' ORDER BY no desc LIMIT $posisi,$batas";
				$show_namag="SELECT * FROM login where id_guru='$_POST[user]'";
				$hasil_namag=mysqli_query($koneksi, $show_namag);
				$view_namag=mysqli_fetch_array($hasil_namag);
				$user1=$view_namag['nama_guru'];
			}
			$tglm=tgl_indo($_POST['tgl_mulai']);
			$tgla=tgl_indo($_POST['tgl_akhir']);
			echo "$tglm - $tgla | $user1";
		}
		else
		{
			$show_user="SELECT * FROM audit ORDER BY no desc LIMIT $posisi,$batas";
		}
		
		$hasil_user=mysqli_query($koneksi, $show_user);
		while($view_user=mysqli_fetch_row($hasil_user)){
			$show_nama="SELECT * FROM login where id_guru='$view_user[1]'";
			$hasil_nama=mysqli_query($koneksi, $show_nama);
			$view_nama=mysqli_fetch_row($hasil_nama);
			$tgl      = tgl_indo($view_user[3]);
			print("<tr>
					<td><center>$no</center></td>
					<td>$view_nama[1]</td>
					<td>$view_nama[4]</td>
					<td>$view_user[2]</td>
					<td>$tgl</td>
					<td>$view_user[4]</td>
				</tr>");
			$no++;
		}
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM audit"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>
<?php
	include "menu.php";
?>