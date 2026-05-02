<?php
    include_once('header.php');
?>

 
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5">
            <div class="container py-5">
                <h1 class="display-2 text-white animated slideInDown mb-4">Login !</h1>
                <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb">
                        <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">About Us</li> -->
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header End -->

            
        <!-- Login Start -->
        <div class="container-xxl py-5 ">
            <div class="container">
                <div class="bg-light rounded">
                    <div class="row g-0 ">
                        <div class="col-lg-6 offset-md-3 wow fadeIn" data-wow-delay="0.1s">
                            <div class="h-100 d-flex flex-column justify-content-center p-5">
                                <h1 class="mb-4 text-center">Log in </h1>
                                <form method="post">
                                    <div class="row g-3">
                                    <?php
                                    if(isset($_REQUEST["msg"])){
                                        echo "<div class='alert alert-success'>".$_REQUEST["msg"]."</div>";
                                    }
                                ?>
                                      
                                        <div class="col-sm-12">
                                            <div class="form-floating">
                                                <input type="email" class="form-control border-0" id="gmail" placeholder="Gurdian Email" name="mail">
                                                <label for="gmail">Email</label>
                                            </div>
                                        </div>
                                       
                                        <div class="col-sm-12">
                                            <div class="form-floating">
                                                <input type="password" class="form-control border-0" id="cage" placeholder="Child Age" name="pass">
                                                <label for="cage">Password</label>
                                            </div>
                                        </div>
                                        
                                        </div>
                                        <div class="col-6 offset-md-3 mt-4">
                                            <button class="btn btn-primary w-100 py-3" type="submit" name="submit">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
        <!-- Login End -->

        <?php
    if(isset($_REQUEST['submit'])){
        $mail = $_REQUEST["mail"];
        $pass = $_REQUEST["pass"];
        $encypassword = md5($pass);
        // echo $categoryName;
        include('config.php');
        $query = "select * from `student` where `email`='$mail' and `password`='$encypassword'";
        $result = mysqli_query($conn,$query);
        if($data = mysqli_fetch_array($result)){
                // echo "login  successfully";
                $_SESSION["email"]=$data["email"];
                $_SESSION["id"]=$data["id"];
                echo "<script>window.location.assign('index.php?msg=Login successfully!!')</script>";
        }
        else{
                // echo "Try again";
                echo "<script>window.location.assign('login.php?msg=Try Again')</script>";
        }
    }
    
?>
<?php
    include_once('footer.php');
    ?>

    