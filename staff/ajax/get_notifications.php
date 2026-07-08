<?php
include("../../config/database.php");


$notifications = mysqli_query($conn, "
    SELECT * FROM notifications
    ORDER BY created_at DESC
    LIMIT 10
");
?>

if(mysqli_num_rows($notifications) > 0){

    while($n = mysqli_fetch_assoc($notifications)){
        echo "<div class='notif-item'>
                {$n['message']}<br>
                <small>{$n['created_at']}</small>
              </div>";
    }

}else{
    echo "<p>No notifications yet</p>";
}
?>