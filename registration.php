<?php
include_once('header.php');
?>

<!-- Page Header End -->
<div class="container-xxl py-5 page-header position-relative mb-5">
    <div class="container py-5">
        <h1 class="display-2 text-white animated slideInDown mb-4">Resgister Now!</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">About Us</li> -->
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->


<!-- registration Start -->
<div class="container-xxl py-5 ">
    <div class="container">
        <div class="bg-light rounded">
            <div class="row g-0 ">
                <div class="col-lg-12 wow fadeIn" data-wow-delay="0.1s">
                    <div class="h-100 d-flex flex-column justify-content-center p-5">
                        <?php
                        if (isset($_REQUEST["msg"])) {
                            echo "<div class='alert alert-warning'>" . $_REQUEST["msg"] . "</div>";
                        }
                        ?>
                        <h1 class="mb-4 text-center">Join Us/sign up</h1>

                        <form method="post" onsubmit="return submitFun()">
                            <div class="row g-3">

                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="gmail" placeholder="Gurdian Email" name="name" required>
                                        <label for="gmail"> Name</label>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control border-0" onkeyup="checkContact(this.id)" id="cage" placeholder="Child Age" name="number" required>
                                        <label for="cage">Phone No</label>
                                        <small class="text-danger" id="contactMessage"></small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control border-0" onkeyup="checkEmail(this.id)" id="email" placeholder="Gurdian Email" name="mail" required>
                                        <label for="gmail">Email</label>
                                        <small class="text-danger" id="mailMessage"></small>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-floating">
                                    

                                    <input type="password" class="form-control border-0" id="cage" placeholder="Child Age" name="pass" required>
                                        <label for="cage">Password</label>
                                    </div>
                                </div>




                            </div>
                            <div class="col-6    offset-md-3 mt-4">
                                <button class="btn btn-primary w-100 py-3" type="submit" name="Submit">Submit</button>


                            </div>
                    </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</div>
<!-- registration End -->

<?php
if (isset($_REQUEST['Submit'])) {
    $name = $_REQUEST["name"];
    $number = $_REQUEST["number"];
    $mail = $_REQUEST["mail"];
    $pass = $_REQUEST["pass"];
    $encypassword = md5($pass);

    // echo $categoryName;
    include('config.php');
    $query = "INSERT INTO `student`(`name`, `phone no`, `email`, `password`) VALUES ('$name','$number','$mail','$encypassword')";
    $result = mysqli_query($conn, $query);
    if ($result > 0) {
        // echo "data inserted successfully";
        echo "<script>window.location.assign('registration.php?msg=data inserted ')</script>";
    } else {
        // echo "Try again";
        echo "<script>window.location.assign('registration.php?msg=Try Again')</script>";
    }
}
?>
<?php
include_once('footer.php');
?>