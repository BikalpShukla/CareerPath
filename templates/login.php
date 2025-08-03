<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $host = "localhost";
    $dbuserid = "root";
    $dbpassword = "";
    $dbname = "auth";

    $conn = new mysqli($host, $dbuserid, $dbpassword, $dbname);

    if($conn->connect_error){
        die("Connection failed: ". $conn->connect_error);
    }

    $query = "INSERT INTO  LOGIN (firstname, lastname, email,  password) VALUES ($firstname, $lastname, $email, $password)";
   $result = $conn->query($query);

    if ($result->num_rows==1) {
        header("Location: index.html");
        exit();
    } else {
        header("Location: Error.html");
        exit();
    }
    $stmt->close();
    $conn->close();
}



?>