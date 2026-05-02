<?php
include_once('header.php');

?>
<!-- Page Header End -->
<div class="container-xxl py-5 page-header position-relative mb-5">
    <div class="container py-5">
        <h1 class="display-2 text-white animated slideInDown mb-4">Manage Courses</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <!-- <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Contact Us</li>
                    </ol> -->
        </nav>
    </div>
</div>
<!-- Page Header End -->


<div class="container py-3">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">
                <div class="table-responsive">

                    <table class="table table-primary table-striped">
                        <tr>
                            <th>Sr. No</th>
                            <th>Gaurdian Name</th>
                            <th>Gaurdian Email</th>
                            <th>Chid Name</th>
                            <th>Child Age</th>
                            <th>Message</th>
                            <th>Course</th>
                            <th>Status</th>

                        </tr>

                        <?php
                        $sno = 1;
                        include('config.php');
                        $id = $_SESSION['id'];
                        $query = "SELECT * FROM `appointment` WHERE user_id = $id ";
                        $result = mysqli_query($conn, $query);
                        while ($data = mysqli_fetch_array($result)) {
                        ?>
                            <tr class="align-middle">
                                <td><?php echo $sno; ?></td>
                                <td><?php echo $data['Gaurdian Name']; ?></td>
                                <td><?php echo $data['Gaurdian Email']; ?></td>
                                <td><?php echo $data['Child Name']; ?></td>
                                <td><?php echo $data['Child Age']; ?></td>
                                <td><?php echo $data['Message']; ?></td>
                                <td><?php echo $data['course']; ?></td>
                                <td><?php echo $data['status']; ?></td>
                            </tr>
                        <?php
                            $sno++;
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
include_once('footer.php');

?>