<?php
	session_start();
	include("connect.php");
	$username=$_POST['username'];
	$password=$_POST['password'];
	$sql_user = "select * from login where user='$username' and password=md5('$password') ";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$rowcount = mysqli_num_rows($hasil_user);
	if ($rowcount == 1) {
		$data = mysqli_fetch_array($hasil_user);
		$_SESSION['username'] = $username;
		$_SESSION['idguru']   = $data['id_guru'];
		header("Location: halutama.php");
	}
	else
	{
		header("Location:./login.php?msg=Username atau password yang anda masukkan salah");
	}
?>