<?php
    include "connect.php";
	include "header.php";
?>
<!--COntent -->
<div id="content">
	<div id="subcontent-wide44">
      <div class="table-form">
	     <center>
	     <br>
	     <h2>
	     <p>Selamat datang <?php echo $pilih_user['nama_guru']?></p>
	     <p><strong>&quot;APLIKASI PEMBAYARAN SEKOLAH&quot;</strong></p>
       	 <p><?php echo $view_profil[1];?></p>
	     <p></p>
	     </h2>
	     </center>
	     <hr/>
	     <h3>Auto Search</h3>
	     <div>
    	     <table>
    	         <tr>
    	             <td>By NIS</td>
    	         </tr>
    	         <tr>
    	             <td><input type="text" name="nis1" id="nis1" autocomplete="off" onkeyup="spp()" placeholder="SPP"></td>
    	         </tr>
    	         <tr>
    	             <td><input type="text" name="nis2" id="nis2" autocomplete="off" onkeyup="lainnya()" placeholder="Lainnya"></td>
    	         </tr>
    	     </table>
        </div>
      </div>
	</div>
<?php
	include "menu.php";
?>

<script type="text/javascript">
    function spp()
    {
        var nis = document.getElementById("nis1").value;
        var base_url = "https://ibnuaqilbogor.sch.id/4pl1k4s1/1bnu4q1l/admin/";
        var fil = 1;
        if(nis.length >= 9)
        {
            $.ajax({
                url: base_url + 'scan.php',
                method: 'POST',
                data: {
                    fil: fil,
                    nis: nis
                },
                dataType: 'json',
                success: function(data){
                    // console.log(data);
                    window.location.href = base_url+"nilai.php?nis="+nis+"_"+data.spp;
                }
    	    })
        }
    }
    function lainnya()
    {
        var nis = document.getElementById("nis2").value;
        var base_url = "https://ibnuaqilbogor.sch.id/4pl1k4s1/1bnu4q1l/admin/";
        if(nis.length >= 9)
        {
            window.location.href = base_url+"bayar2.php?nis="+nis;
        }
    }

</script>