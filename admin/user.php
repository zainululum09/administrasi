<?php
	include "header.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>PENGGUNA</h1>
      <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
        <tr>
          <td>User</td>
          <td><input name="user" type="text" id="user" /></td>
        </tr>
		<tr>
          <td>Nama Lengkap</td>
          <td><input name="nama_guru" type="text" id="nama_guru" /></td>
        </tr>
        <tr>
          <td>Password</td>
          <td><input name="password" type="password" id="password" /></td>
        </tr>
		<tr>
          <td>Status</td>
          <td>
		  <select name="status" id="status">
		  <option value="admin">Admin</option>
		  <option value="kepsek">Kepala Sekolah</option>
		  <option value="bendahara">Bendahara</option>
		  <option value="ttusaha">Tata Usaha</option>
		  <option value="siswa">Siswa</option>
		  </select>
		  </td>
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
			$user=$_POST['user'];
			$nama_guru=addslashes($_POST['nama_guru']);
			$password=$_POST['password'];
			$status=$_POST['status'];
			if((!$user)||(!$password)){
			print("Harap semua data diisi...!!<br>");
			print("<input type='button' value='Back' onclick='self.history.back();'>");
			exit();
			}	
		$cekdata="select user from login where user='$user'"; 
		$ada=mysqli_query($GLOBALS["___mysqli_ston"], $cekdata) or die(mysqli_error($GLOBALS["___mysqli_ston"])); 
		if(mysqli_num_rows($ada)>0){ 
		echo "<h3>Nama Telah Terdaftar! Silahkan diulangi.</h3>"; 
		}else{
		$add_user="INSERT INTO login(user,nama_guru,password,password_asli,status) VALUES ('$user','$nama_guru',md5('$password'),'$password','$status')";
		mysqli_query($koneksi, $add_user);
		echo "<h3>Data User Berhasil di Simpan</h3>";
		}
	}
		print("<table width=780 border=1 class=table-common>
  		<tr>
			<th >No.</th>
    		<th >User Name</th>
			<th >Nama Lengkap</th>
    		<th >Password</th>
			<th >Password Asli</th>
			<th >Status</th>
			<th >Aksi</th>
  		</tr>");
		
		$p      = new Paging;
		$batas  = 10;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_user="SELECT * FROM login where user !='superadmin' ORDER BY user asc LIMIT $posisi,$batas";
		$hasil_user=mysqli_query($koneksi, $show_user);
		while($view_user=mysqli_fetch_row($hasil_user)){
			print("<tr>
				<td><center>$no</center></td>
    			<td>$view_user[0]</td>
				<td>$view_user[1]</td>
    			<td>$view_user[2]</td>
				<td>*****</td>
				<td>$view_user[4]</td>
				<td class=table-common-links>
					<a href=javascript:KonfirmasiHapus('deleteuser.php?usr','$view_user[0]')>Delete</a>
					<a href=edituser.php?usr=$view_user[0]> Edit</a>
				</td>
  		</tr>");
			$no++;
		}
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM login"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>
<?php
	include "menu.php";
?>