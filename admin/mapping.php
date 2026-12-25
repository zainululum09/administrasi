<?php
include "connect.php";
include "header.php";
include "fungsi_indotgl.php";

$qJ = "SELECT * FROM kelas";
$resJ = mysqli_query($koneksi, $qJ);

$qTa = "SELECT * FROM tahun_ajaran";
$resTa = mysqli_query($koneksi, $qTa);

?>

<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>
	<h1>Mapping Kelas</h1>
	<div class="container">
    <div class="row">
        <div class="col-md-3">
            <p class="mb-0">Jenjang</p>
            <select class="form-control form-control-sm" id="jenjang">
                <option>== :::: ==</option>
                <?php
                while ($rowJ = mysqli_fetch_assoc($resJ)) {
                    echo "<option value='" . $rowJ['id_kelas'] . "'>" . $rowJ['kelas'] . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <p class="mb-0">Tahun Ajaran</p>
            <select class="form-control form-control-sm" id="ta">
                <option>== :::: ==</option>
                <?php
                $opt = '';
                while ($rowTa = mysqli_fetch_assoc($resTa)) {
                    $opt .="<option value='" . $rowTa['id_tahun'] . "'>" . $rowTa['tahun_ajaran'] . "</option>";
                }
                echo $opt;
                ?>
            </select>
        </div>
        <div class="col-md-3 d-none kelas">
            <p class="mb-0">Kelas</p>
            <select class="form-control form-control-sm" id="kelas">
                <option>== :::: ==</option>
            </select>
        </div>
    </div>
    <a class="btn btn-sm btn-success load_data mt-2" href="#">Load Data</a>
    <div class="row mt-2">
        <div class="col-md-10">
            <form action="mapping_save.php" method="POST">
                <table class="table table-bordered table-striped tbl-siswa d-none">
                    <thead class="text-center">
                        <tr>
                            <td colspan="5" class="py-1 text-left">
                                <span class="text-danger my-0">*Gunakan select all hanya jika tidak ada mapping kelas</span>
                            </td>    
                        </tr>
                        <tr>
                            <th><input type="checkbox" id="sel-all"></th>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas Asal</th>
                        </tr>
                    </thead>
                    <tbody>
    
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5">
                                <div class="row">
                                  <div class="col-md-2">
                                    <button type="reset" class="btn btn-sm btn-block btn-warning">Reset</button>
                                  </div>
                                  <div class="col-md-4">
                                    <select class="form-control form-control-sm" id="ta_new" name="ta_new">
                                        <option>= Tahun Ajaran =</option>
                                        <?php
                                        echo $opt;
                                        ?>
                                    </select>
                                  </div>
                                  <div class="col-md-4">
                                      <select class="form-control form-control-sm" id="kelas_new" name="kelas_new">
                                        <option>= Kelas =</option>
                                      </select>
                                  </div>
                                  <div class="col-md-2">
                                     <button type="submit" class="btn btn-sm btn-block btn-primary">Simpan</button>
                                  </div>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </form>
        </div>
    </div>
</div>
  </div>
 </div>
 <?php
	include "menu.php";
?>

<script>
    $('#ta').on('change', function(){
        var jenjang = $('#jenjang').val();
        var ta = $(this).val();
        
        $('.kelas').removeClass('d-none');
        $('#kelas').html('');
                    
        $.ajax({
            method: "POST",
            url: "get_kelas.php",
            data: {
                jenjang : jenjang,
                ta : ta
            },
            success: function(data){
                $('#kelas').append(data)
                $('#kelas_new').append(data)
            }
        });
    });
    
    $('.load_data').on('click', function(){
        $('.tbl-siswa').removeClass('d-none');
        $('.tbl-siswa tbody').html('');
        var ta = $('#ta').val();
        var kelas = $('#kelas').val();
        
        $.ajax({
            method: "POST",
            url: "get_siswa.php",
            data: {
                kelas : kelas,
                ta : ta
            },
            success: function(data){
                $('.tbl-siswa').append(data);
            }
        });
    })
    
    $('#sel-all').on('change', function(){
        $('.tbl-siswa input:checkbox').prop('checked', $(this).prop("checked"));
    })
</script>