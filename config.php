<?php
    $conn = mysqli_connect("localhost","root","","english");
    if(!$conn){
        echo mysqli_error($conn);
    }
?>