<?php
include_once('header.php');
?>


<?php


if ($_SESSION['id']) {
    $userId = $_SESSION['id'];
} else {
    echo "<script>window.location.assign('login.php?msg=Login First !')</script>";
}


?>

<!-- Appointment Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="bg-light rounded">
            <div class="row g-0">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="h-100 d-flex flex-column justify-content-center p-5">
                        <h1 class="mb-4">Make Appointment</h1>
                        <?php
                        if (isset($_REQUEST["msg"])) {
                            echo "<div class='alert alert-warning'>" . $_REQUEST["msg"] . "</div>";
                        }
                        ?>
                        <form method="post">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" required id="gname" placeholder="Gurdian Name" value="" name="gname">
                                        <label for="gname">Gurdian Name</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control border-0" required placeholder="Gurdian Email" value="" name="gmail">
                                        <label for="gmail">Gurdian Email</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" required id="cname" placeholder="Child Name" name="cname">
                                        <label for="cname">Child Name</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-floating">
                                        <input type="number" class="form-control border-0" required id="cage" placeholder="Child Age" name="cage">
                                        <label for="cage">Child Age</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control border-0" required placeholder="Leave a message here" id="message" style="height: 100px" name="mess"></textarea>
                                        <label for="message">Message</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit" name="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded" src="img/appointment.jpg" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Appointment End -->


<?php
include_once('footer.php');
?>
<?php
if (isset($_REQUEST['submit'])) {
    $gname = $_REQUEST["gname"];
    $gmail = $_REQUEST["gmail"];
    $cname = $_REQUEST["cname"];
    $cage = $_REQUEST["cage"];
    $mess = $_REQUEST["mess"];
    $user_id = $_SESSION["id"];
    include('config.php');


    if ($_REQUEST["name"]) {
        $course = $_REQUEST["name"];

        $query = "INSERT INTO `appointment`(`Gaurdian Name`, `Gaurdian Email`, `Child Name`, `Child Age`, `Message`, `course`,`user_id`) VALUES ('$gname','$gmail','$cname','$cage','$mess','$course','$user_id')";

        $result = mysqli_query($conn, $query);
        if ($result > 0) {

            echo "<script>window.location.assign('app.php?msg=Request Sent')</script>";
        } else {
            // echo "Try again";
            echo "<script>window.location.assign('app.php?msg=Try Again')</script>";
        }
    } else {
        echo "<script>window.location.assign('app.php?msg=Choose Course')</script>";
    }
}
?>