<?php
	include "header.php";
	include "fungsi_indotgl.php";
	$nis=$_GET['nis'];
	$params=$_GET['nis'];
	$param=explode('_',$params);
	$nis=$param[0];
	$spp=$param[1];
	$nis2=$param[0];
	$show_siswa="SELECT * FROM siswa WHERE nis='$nis'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_array($hasil_siswa);
	
	$show_j="SELECT * FROM kelas WHERE id_kelas='$view_siswa[2]'";
	$hasil_j=mysqli_query($koneksi, $show_j);
	$view_j=mysqli_fetch_array($hasil_j);
	//echo($nis=$view_siswa[nis]);
	//echo ($view_siswa[semester]);
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>FORM PEMBAYARAN SPP</h1>
	  <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
        <tr>
		<td>NIS</td>
          <td><input name="nis" type="hidden" readonly id="nis" value="<?php echo "$view_siswa[0]";?>"/><?php echo "$view_siswa[0]";?></td>
          </td>
        </tr>
		<tr>
		<td>Nama Siswa</td>
          <td><input type="hidden" readonly value="<?php echo "$view_siswa[1]";?>"/><?php echo "$view_siswa[1]";?></td>
          </td>
        </tr>
		<tr>
		<td>Jenjang</td>
          <td><input type="hidden" name="jenj" readonly value="<?php echo "$view_j[1]";?>"/><?php echo "$view_j[1]";?></td>
          </td>
        </tr>
		<tr>
          <td>Kelas</td>
          <td>
		  <select name="ket_kelas" required>
		  <option value="">--Pilih--</option>
		  <?php
		  $show_bulan="SELECT * FROM kelas_siswa where nis='$view_siswa[0]' and nama_kelas not like '%alumni%' and nama_kelas not like '%mutasi%' order by nama_kelas asc";
		  $hasil_bulan=mysqli_query($koneksi, $show_bulan);
		  while($bul=mysqli_fetch_row($hasil_bulan)){
		  	$show_tahunb="SELECT * FROM tahun_ajaran where id_tahun='$bul[2]'";
			$hasil_tahunb=mysqli_query($koneksi, $show_tahunb);
			$tahunb=mysqli_fetch_array($hasil_tahunb);
		  ?>
		  <option value="<?php print($bul[3]);?>" selected
			<?php
			print(">$bul[3] ($tahunb[tahun_ajaran])</option>");
			}
			?>
          </select>
		  </td>
		</tr>
		<tr>
          <td>Bayar Bulan</td>
          <td>
		  <select name="bulan" id="bulan" required>
		  
		  <?php
		  $show_bulan="SELECT * FROM bulan order by id_bulan asc";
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
          <td><?php echo "Rp. ".number_format ($spp,2,",","."); ?><input name="bayar" type="hidden" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" id="bayar" value="<?php print($spp);?>"/></td>
        </tr> 
		<?php
		//<option value="">--Pilih--</option>
			if($view_j[1]=='RA' || $view_j[1]=='TK')
			{
				?>
				<tr>
				  <td>Semester</td>
				  <td><select name="semes" id="semes" required>
				  <option value="">--Pilih--</option>
				  <option value="Kelas 0 Kecil Sem.1_1">Kelas 0 Kecil Sem.1</option>
				  <option value="Kelas 0 Kecil Sem.2_2">Kelas 0 Kecil Sem.2</option>
				  <option value="Kelas 0 Besar Sem.1_3">Kelas 0 Besar Sem.1</option>
				  <option value="Kelas 0 Besar Sem.2_4">Kelas 0 Besar Sem.2</option>
				  </select>
				  </td>
				</tr>
				<?php
			}
				?>
		<tr>
		<td>Tanggal Bayar</td>
          <td><input name="tanggal" type="date" required value="<?php print($tgl_sekarang);?>"/></td>
          </td>
        </tr>
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Tambah" class="button" /></td>
        </tr>
		
      </table>      
      
      </form>
	  <a href="transaksi.php"><input type="submit" value="Batal" class="button" /></a>
	  <!-- <a href="cetaknilaitday.php?nis=<?php //echo $nis; ?>" target="_blank"><input type="submit" value="Cetak Bukti Pembayaran Hari Ini" class="button" /></a>  -->
          <a href="cetak_kwitansi_hari.php?nis=<?php echo $nis; ?>" target="_blank"><input type="submit" value="Cetak Bukti Pembayaran Hari Ini" class="button" /></a>
	  <a href="bayar2.php?nis=<?php echo $nis; ?>" ><input type="submit" value="Ke Pembayaran Lain" class="button" /></a>  
	  
	<?php
		//if(isset($nis,$bulan,$semes)){
		if (isset($_POST['Submit'])) {
			$show_tahunk="SELECT tahun_ajar FROM kelas_siswa where nis='$nis' and nama_kelas ='$_POST[ket_kelas]'";
			$hasil_tahunk=mysqli_query($koneksi, $show_tahunk);
			$tahunk=mysqli_fetch_array($hasil_tahunk);

			$nis=$_POST['nis'];
			$bulan=$_POST['bulan'];
			//$bulan='002B';
			$bayar=$_POST['bayar'];
			$tahun=$tahunk['tahun_ajar'];
			$tanggal=$_POST['tanggal'];
			//$tanggal='2017-07-03';
			//   SELECT sum(bayar) FROM `stor` where tglupdate='2017-07-04'
			$angkakel = intval($_POST['ket_kelas']); // hasilnya 12
			if($_POST['jenj']=='RA' || $_POST['jenj']=='TK')
			{
				$semes=$_POST['semes'];
				$param2=explode('_',$semes);
				$ket=$param2[0];
				$sem=$param2[1];
			}
			else
			{
				if($bulan == "001A" || $bulan == "002B" || $bulan == "003C" || $bulan == "004D" || $bulan == "005E" || $bulan == "006F")
				{
					$ket = "Kelas ".$angkakel." Sem.1";
					$sem = $angkakel * 2 - 1;
				}
				else
				{
					$ket = "Kelas ".$angkakel." Sem.2";
					$sem = $angkakel * 2;
				}
			}
				
			//data kelas
			$q_kls="SELECT id_kelas FROM siswa WHERE nis='$nis'";
			$hsl_kls=mysqli_query($koneksi, $q_kls);
			$data=mysqli_fetch_array($hsl_kls);
			$kelas=$data['id_kelas'];
			$tgl=date('Y-m-d');
			$n=1;		
		$cekdata="select id_bayar from stor where id_bayar='$nis-$bulan-$sem' and id_tahun='$tahun'"; 
		$ada=mysqli_query($GLOBALS["___mysqli_ston"], $cekdata) or die(mysqli_error($GLOBALS["___mysqli_ston"])); 
		if(mysqli_num_rows($ada)>0){ 
			echo "<p/><h3>Siswa telah Membayar Silahkan diulangi.</h3>"; 
		}
			
		else{
			$add="INSERT INTO stor (id_bayar,bayar,bln,semester,id_bulan,nis,id_kelas,tglupdate,id_tahun,keterangan,jenis,id_guru,ket_kelas) VALUES ('$nis-$bulan-$sem','$bayar','$n','$sem','$bulan','$nis','$kelas','$tanggal','$tahun','$ket','SPP','$pilih_user[id_guru]','$_POST[ket_kelas]')";
			mysqli_query($koneksi, $add) or die("Data sudah ada <br> <input type='button' value='Back' onclick='self.history.back();'>");
			$show_siswa="SELECT * from bulan WHERE id_bulan='$bulan'";
			$hasil_siswa=mysqli_query($koneksi, $show_siswa);
			$view_siswa=mysqli_fetch_array($hasil_siswa);
			$show_s="SELECT * from tahun_ajaran WHERE id_tahun='$tahun'";
			$hasil_s=mysqli_query($koneksi, $show_s);
			$view_s=mysqli_fetch_array($hasil_s);
			$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Tambah Pembayaran SPP, NIS : $nis, Ket : $_POST[ket_kelas], $view_siswa[bulan], $view_s[tahun_ajaran]')";	
			mysqli_query($koneksi, $add_audit);
			echo "<p/><h3>Berhasil di Simpan.</h3>"; 
		}
	}	
		
		print("<table border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >Bulan</th>
			<th >Bayar</th>
			<th >Semester</th>
			<th >Kelas</th>
			<th >Tahun Ajaran</th>
			<th >Tanggal Bayar</th>
			<th >Petugas</th>");
			print("<th >Aksi</th>");
			
		print("</tr>");
		
		$p      = new Paging2;
		$batas  = 20;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_nilai="SELECT * FROM stor 
		INNER JOIN siswa ON siswa.nis = stor.nis 
		INNER JOIN bulan ON bulan.id_bulan = stor.id_bulan 
		where stor.nis='$nis2' and stor.jenis='SPP' order by no desc LIMIT $posisi, $batas";
		
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		while($view_nilai=mysqli_fetch_array($hasil_nilai)){
			$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
			$hasil_user2 = mysqli_query($koneksi, $sql_user2);
			$pilih_user2=mysqli_fetch_array($hasil_user2);
			$petugas  = substr($pilih_user2['nama_guru'],0,10);
			$tgl      = tgl_indo($view_nilai['tglupdate']);
			$show_thn ="SELECT * FROM tahun_ajaran where id_tahun ='$view_nilai[id_tahun]'";
		    $hasil_thn=mysqli_query($koneksi, $show_thn);
		    $tahn=mysqli_fetch_array($hasil_thn);
			
			$show_kls="SELECT * FROM kelas where id_kelas ='$view_nilai[id_kelas]'";
		    $hasil_kls=mysqli_query($koneksi, $show_kls);
		    $kelas1=mysqli_fetch_array($hasil_kls);
			print("<tr>
				<td><center>$no</center></td>
				<td>$view_nilai[bulan]</td>
				<td align=center>Rp. ".number_format ($view_nilai['bayar'],2,",",".")."</td>
				<td align=center>$view_nilai[keterangan]</td>
				<td align=center>$view_nilai[ket_kelas]</td>
				<td align=center>$tahn[tahun_ajaran]</td>
				<td align=center>$tgl</td>
				<td align=center>$petugas</td>");
			print("<td class=table-common-links>
			    <a href=javascript:KonfirmasiHapus('deletenilai.php?idn=$view_nilai[id_bayar]&nis=$params&id=')>Delete</a>
				".//<a href=cetaknilai.php?idn=$view_nilai[id_bayar] target=_blank>Cetak</a></td>
                                "<a href=cetak_kwitansi.php?idn=$view_nilai[id_bayar] target=_blank>Cetak</a></td>
  		</tr>");
			
			$no++;
		}
		print("</table>");		
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM stor 
		INNER JOIN siswa ON siswa.nis = stor.nis 
		INNER JOIN bulan ON bulan.id_bulan = stor.id_bulan 
		where stor.nis='$nis2'"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>

<?php
	include "menu.php";
?>