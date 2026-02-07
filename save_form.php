<?php
include "./Admin/db.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO join_requests 
            (name, phone, email, user_type, website, message) 
            VALUES 
            ('$name','$phone','$email','$type','$website','$message')";

    if(mysqli_query($conn, $sql)){
        header("Location: thankyou.html");
    }else{
        echo "Something went wrong";
    }
}
?>
