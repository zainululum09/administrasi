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
        <title>Bukti Pembyaran SPP</title>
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
            Bukti Pembayaran SPP
            <hr size="2" noshade>
            </center>
        </div>
        
        <?php
	$show_nilai="SELECT * FROM stor inner join bulan on bulan.id_bulan=stor.id_bulan 
									INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where id_bayar='$idn'";
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		$view_nilai=mysqli_fetch_array($hasil_nilai);

		//$bayar +=($view_nilai[bayar]);
		$thn="SELECT * from tahun_ajaran where id_tahun='$view_nilai[id_tahun]'";
		$hasil2=mysqli_query($koneksi, $thn);
		$datat=mysqli_fetch_array($hasil2);
		$tgl      = tgl_indo($view_nilai['tglupdate']);
		$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
		$hasil_user2 = mysqli_query($koneksi, $sql_user2);
		$pilih_user2=mysqli_fetch_array($hasil_user2);
		$klas="SELECT * from kelas_siswa where nis='$view_nilai[nis]' order by no desc";
		$hasilkls=mysqli_query($koneksi, $klas);
		$datakls=mysqli_fetch_array($hasilkls);
	?>
        <table class="table-id">
            <tr>
                <td width="50px">NIS</td>
                <td width="10px"><b>:</b></td>
                <td><?php echo"$view_nilai[nis]"; ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><b>:</b></td>
                <td><?php echo"$view_nilai[nama]"; ?></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><b>:</b></td>
                <td><?php echo"$view_nilai[keterangan] <label> ( $datakls[nama_kelas] )</label>"; ?></td>
            </tr>
        </table>
            <hr class="dash" noshade >
            <table class="table-id">
            </tr>
            <tr valign="top">
                <td width="60">Bulan</td>
                <td width="10"><b>:</b></td>
                <td width="110"><?php echo" $view_nilai[bulan]";?></td>
                <td width="120" style="text-align: center">Nominal</td>
            </tr>
            <tr valign="top">
                <td>TA.</td>
                <td><b>:</b></td>
                <td><?php echo" $datat[tahun_ajaran]";?></td>
                <td style="text-align: right"><b>Rp. <?php echo "<label>".number_format ($view_nilai['bayar'],2,",",".")."</label>"; ?></b></td>
            </tr>
            <tr>
                <td colspan="4" valign="bottom"><hr class="dash" noshade></td>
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