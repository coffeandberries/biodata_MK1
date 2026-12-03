<?php
session_start();

if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $_SESSION['biodata']=[
        "name"=> $_POST['name'],
        "registration"=> $_POST['registration'],
        "course"=> $_POST['course'],
        "class"=> $_POST['class'],
        "email"=> $_POST['email'],
        "phone"=> $_POST['phone'],
    ];

    header("Location: papar.php");
    exit();
}

?>