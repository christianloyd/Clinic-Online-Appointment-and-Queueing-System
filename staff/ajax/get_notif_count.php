<?php
include("../../config/database.php");

$count = mysqli_num_rows(
    mysqli_query($conn,"
        SELECT * FROM notifications WHERE status='Unread'
    ")
);

echo $count;
?>