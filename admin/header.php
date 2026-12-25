<?php
	//error_reporting(0);
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	include "library.php";
	include "class_paging.php";
	$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	$nomor=0;
?>
<html>
<head>
<title>APLIKASI PEMBAYARAN SEKOLAH</title>
	<link href="./admin.css" rel="stylesheet" type="text/css" title="Default" />
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<!--<link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel = "stylesheet">-->
 <!--   <script src = "https://code.jquery.com/jquery-1.10.2.js"></script>-->
 <!--   <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>-->
</head>

<script language="JavaScript" type="text/JavaScript">
	var newwindow;

	function KonfirmasiHapus(submodule,id) {
		var jawaban;
		jawaban=confirm("Anda Yakin record ini akan dihapus?");
		if(jawaban) 
		{
			location.href=""+submodule+"="+id;
		}
	}
</script>

<body>
<!--Header-->
	<div id="header" style="padding: 0px">

		
		<?php 
		$show_profil="SELECT * FROM profil WHERE id=1";
		$hasil_profil=mysqli_query($koneksi, $show_profil);
		$view_profil=mysqli_fetch_row($hasil_profil);
		if(!empty($view_profil[2])){ ?>
		<div id="header-image">
				<img src='../image/<?php print($view_profil[2]);?>' width=640 height=130>
		</div>
		<?php }else{ ?>
		<div id="header-image">
				<img src='../image/head.jpg' width=640 height=130>
		</div>
		<?php } ?>
	</div>
	
	<!--Navigation-->
	<div id="navigation" align="left">
		<div style="float: left">
		<ul>
			<li><a href="halutama.php">Halaman Depan</a> 			
		</ul>

		</div>
		<div class="navigation-infobar">Login sebagai : <?=$pilih_user['nama_guru']?>, <?=$pilih_user['status']?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<a href="logout.php"><strong>LogOut</strong></a>
		</div>

</div>