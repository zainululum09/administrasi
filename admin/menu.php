<?php
include "connect.php";
$stat="select * from login where user='$username'";
$q=mysqli_query( $koneksi, $stat);
$t=mysqli_fetch_array($q);
?>
<!--sideleft -->
<div id="sidebar"> 
    <div id="sidebarContents"> 
      <!--Menu Aktif-->
      <div> 
	  <div class="cssvertical">
        <h2><center> Menu </center></h2>
		<ul id="cssvertical"></ul>
				<?php
				if($t['status']=='admin'){
				echo "<ul>";
				echo "<li><a href='siswa.php'>.: Input Data Siswa</a></li>";
				echo "<li><a href='kelassiswa.php'>.: Input Kelas Siswa</a></li>";
				echo "<li><a href='tahun_ajaran.php'>.: Input Tahun Ajaran</a></li>";
				echo "<li><a href='absensisiswa.php'>.: Input Absensi Siswa</a></li>";
				//echo "<li><a href='jemputansiswa.php'>.: Input Jemputan Siswa</a></li>";
				//echo "<li><a href='buku.php'>.: Input Jenis Buku</a></li>";
				echo "<li><a href='transaksi.php'>.: Pembayaran SPP</a></li>";
				echo "<li><a href='transaksi-lain.php'>.: Pembayaran Lain</a></li>";
				//echo "<li><a href='tabungan.php'>.: Tabungan</a></li>";
				//echo "<li><a href='tabunganpegawai.php'>.: Tabungan Pegawai</a></li>";
				echo "<li><a href='pemasukan.php'>.: Pemasukan</a></li>";
				echo "<li><a href='pengeluaran.php'>.: Pengeluaran</a></li>";
				echo "<li><a href='laporan-siswa.php'>.: Laporan Siswa</a></li>";
				echo "<li><a href='laporan-absensi.php'>.: Laporan Absensi</a></li>";
				echo "<li><a href='laporan.php'>.: Laporan SPP</a></li>";
				echo "<li><a href='laporan-lain.php'>.: Laporan Lain</a></li>";
				//echo "<li><a href='laporantday.php' target='_blank'>.: Laporan Hari Ini</a></li>";
				echo "<li><a href='laporan-all.php'>.: Laporan Keseluruhan</a></li>";
				echo "<li><a href='laporan-pengeluaran.php'>.: Lap. Keluar Masuk</a></li>";
				echo "<li><a href='audit.php'>.: Audit</a></li>";
				//echo "<li><a href='jemputan.php'>.: Jemputan</a></li>";
				echo "<li><a href='user.php'>.: User</a></li>";
				echo "<li><a href='password.php'>.: Ubah Password</a></li></ul>";
				}
				if($t['status']=='superadmin'){
				echo "<ul>";
				echo "<li><a href='profil.php'>.: Profil Sekolah</a></li>";
				echo "<li><a href='kop.php'>.: Kop Surat</a></li>";
				echo "<li><a href='jenjang.php'>.: Input Data Jenjang</a></li>";
				echo "<li><a href='jenisbayar.php'>.: Input Jenis Bayar</a></li>";
				echo "<li><a href='jeniskeluar.php'>.: Input Jenis Keluar</a></li>";
				echo "<li><a href='jenismasuk.php'>.: Input Jenis Masuk</a></li>";
				echo "<li><a href='password.php'>.: Ubah Password</a></li></ul>";
				}
				if($t['status']=='bendahara'){
				echo "<ul>";
				echo "<li><a href='datasiswa.php'>.: Data Siswa</a></li>";
				echo "<li><a href='transaksi.php'>.: Pembayaran SPP</a></li>";
				echo "<li><a href='transaksi-lain.php'>.: Pembayaran Lain</a></li>";
				//echo "<li><a href='tabungan.php'>.: Tabungan</a></li>";
				echo "<li><a href='laporan-all.php'>.: Laporan Keseluruhan</a></li>";
				echo "<li><a href='password.php'>.: Ubah Password</a></li></ul>";
				}
				if($t['status']=='kepsek'){
				echo "<ul><li><a href='datasiswa.php'>.: Data Siswa</a></li>";
				echo "<li><a href='laporan.php'>.: Laporan SPP</a></li>";
				echo "<li><a href='laporan-lain.php'>.: Laporan Lain</a></li>";
				echo "<li><a href='laporan-all.php'>.: Laporan Keseluruhan</a></li>";
				echo "<li><a href='audit.php'>.: Audit</a></li>";
				echo "<li><a href='password.php'>.: Ubah Password</a></li></ul>";
				}
				if ($t['status'] == 'ttusaha') {
					$menu =  "<ul>";
					$menu .= "<li><a href='siswa.php'>.: Input Data Siswa</a></li>
							<li><a href='kelassiswa.php'>.: Input Kelas Siswa</a></li>
							<li><a href='mapping.php'>.: Mapping Kelas</a> </li>
							<li><a href='tahun_ajaran.php'>.: Input Tahun Ajaran</a></li>
							<li><a href='password.php'>.: Ubah Password</a></li></ul>";
					$menu .= "</ul>";
					echo $menu;
				}
				if($t['status']=='siswa'){
				echo "<ul><li><a href='infospp.php'>.: Lihat Info SPP</a></li>";
				echo "<li><a href='infoabsensi.php'>.: Lihat Info Absensi</a></li></ul>";
				}
				echo "<ul><li><a href='logout.php'>.: Logout</a></li></ul>";
				?>
		</div>
      </div>
      <hr />
      <small>Aplikasi Pembayaran Sekolah &copy; 2017 </small> </div>

  </div>
  
    
 </div>
 <div style="height: 250px"></div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>
