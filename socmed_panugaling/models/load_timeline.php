<?php
include 'db/dbconnect.php';

$sql = "SELECT 
            account.aid,
            account.firstname,
            account.lastname,
            post.aid,
            post.post_text,
            post.post_date,
            post.post_time
        FROM account
        INNER JOIN post 
            ON account.aid = post.aid";

$result = $con->query($sql);

while($row = mysqli_fetch_assoc($result)) {
    echo "<div class='post'>";
    
        echo "<div class='account-name'>";
            echo $row['firstname']." ".$row['lastname']; 
        echo "</div>";
        
        echo "<div class='post-text'>";
            echo $row['post_text'];
        echo "</div>";
        
    echo "</div>";
    
}

$con->close();