<?php
session_start();
include '../db/dbconnect.php';

$post = htmlspecialchars( $_POST['post-text'] );
$aid = htmlspecialchars($_SESSION['aid'] );

$sql = "INSERT INTO post VALUES(0, $aid, '$post', NOW(), NOW() )";

if( $con->query($sql) === TRUE) {
    echo "POST SUCCESSFUL!";
    header("location:../profile.php");
}
else {
    echo $con->error;
}