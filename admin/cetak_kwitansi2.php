<?php
	//error_reporting(0);
        session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	include "fungsi_indotgl.php";
	include "library.php";
	$tgls = tgl_indo($tgl_sekarang);
	$idn=$_GET['idn'];
?>

<html>
    <head>
        <title>Bukti Pembyaran</title>
        <script type="text/javascript">
        <!-- Begin    
        window.print();
        // --> End
        </script>
        <link href="rule_paper.css" rel="stylesheet" type="text/css"/>
    </head>

    <body OnLoad="printPage();" bgcolor="white" text="black" link="#1A5936" vlink="gray" alink="#857956">
        <div>
            <center>
                <img src="../image1/Logo.png" width="30px" height="auto" /> <br/>
                SATUAN PENDIDIKAN IBNU AQIL<br/>
                <span class="id_sekolah">
                    Jl. Raya Laladon No. 256<br/>
                    Ciomas - Bogor<br/>
                    Telp. 0251 - 8632041<br/>
                </span>
            <hr size="2" noshade >
            Bukti Pembayaran
            <hr size="2" noshade>
            </center>
        </div>
        
<?php
		$show_nilai="SELECT * FROM stor INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where id_bayar='$idn'";
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		$view_nilai=mysqli_fetch_array($hasil_nilai);
		//$bayar +=($view_nilai['bayar']);
		$thn="SELECT * from tahun_ajaran where id_tahun='$view_nilai[id_tahun]'";
		$hasil2=mysqli_query($koneksi, $thn);
		$datat=mysqli_fetch_array($hasil2);
		$jj="SELECT * from kelas where id_kelas='$view_nilai[id_kelas]'";
		$hasiljj=mysqli_query($koneksi, $jj);
		$datajen=mysqli_fetch_array($hasiljj);
		$tgl      = tgl_indo($view_nilai['tglupdate']);
		$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
		$hasil_user2 = mysqli_query($koneksi, $sql_user2);
		$pilih_user2=mysqli_fetch_array($hasil_user2);
		$jenisb = "select * from jenis_bayar where id='$view_nilai[jenis]'";
		$hasil_jenis = mysqli_query($koneksi, $jenisb);
		$pilih_jenis=mysqli_fetch_array($hasil_jenis);
		$jenist=$pilih_jenis['nama'];
		$klas="SELECT * from kelas_siswa where nis='$view_nilai[nis]' order by no desc";
		$hasilkls=mysqli_query($koneksi, $klas);
		$datakls=mysqli_fetch_array($hasilkls);
	?>
        <table class="table-id">
            <tr>
                <td width="70">NIS</td>
                <td width="110"><b>:</b><?php echo" $view_nilai[nis]";?></td>
                <td width="120" style="text-align: right"><?php echo"<b> ( $datakls[nama_kelas] )</b>";?></td>
            </tr>
            <tr valign="top">
                <td>Nama</td>
                <td colspan="2"><b>:</b><?php echo" $view_nilai[nama]";?></td>
            </tr>
            </table>
             <hr class="dash" noshade >
            <table class="table-id" width="300px">
            <tr valign="top">
                <td width="70">Jenis Bayar</td>
                <td colspan="2"><b>:</b><?php echo" $jenist";?></td>
            </tr>
            <tr valign="top">
                <td>Ket.</td>
                <td colspan="2"><b>:</b><?php echo" $view_nilai[keterangan]";?></td>
            </tr>
            <tr valign="top">
                <td>Nominal</td>
                <td colspan="2"><b>: Rp. <?php echo number_format ($view_nilai['bayar'],2,",",".")."</label>"; ?></b></td>
            </tr>
            <tr>
                <td colspan="3" valign="bottom"><hr class="dash" noshade></td>
            </tr>
        </table>
        <div class="ttd">
            <center>
                Petugas <br/><br/><br/><br/>
                
                <?php echo "$pilih_user2[nama_guru]"; ?>
            </center>
        </div>
        <label class="tgl"><?php echo"$tgl";?></label>
</html>