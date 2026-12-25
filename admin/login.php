
<html>
    <head>
        <link href="../css/css/rules.css" rel="stylesheet" type="text/css"/>
        <link href="../css/css/bootstrap.css" rel="stylesheet" type="text/css"/>
        <link href="../css/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <script data-ad-client="ca-pub-5551413535405544" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
    </head>
    
    <body>
        <div class="top-div bg-primary">
            Administrator
            <a href="http://ibnuaqilbogor.sch.id" class="btn btn-info"><span class="glyphicon glyphicon-home"></span>  Profile Sekolah</a>
        </div>
        <div class="login">
            <div class="middle">
                <div class="login_bar">
                    
                    <div class="login_bar_nd bg-primary">
                        <div class="tag col-lg-12">  
                            <img class="img-circle" src="../image1/icon_login.png" height="60px" width="auto"> 
                            <label>Login To Dashboard</label>
                        </div>
                        <div class="col-lg-12 form-login">
                            <form action="cekpasswd.php" method="post" id="form-login">
                                <div class="input-group form_input">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                    <input type="text" id="username" name="username" class="form-control" placeholder="Username"/>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                                    <input type="password" id="password" name="password" class="form-control" placeholder="Password"/>
                                </div>
                                <br/>                    
                                <button type="submit" class="btn btn-warning btn-block"> Login </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="navbar navbar-fixed-bottom bg-primary footer">
                        <label>System Login</label>  IBNU AQIL
                    </div>
                </div>
            </div>
        </div>
        <?php
            //$msg=$_GET['msg'];
            if(!empty($msg)){
            //print("<b>$msg</b><br>");
            print("Klik <a href='../admin/login.php'><b>kembali</b></a> untuk melakukan login ulang");
            }
	?>
    </body>
</html>