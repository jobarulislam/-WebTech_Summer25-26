<?php
session_start();
$name = "";
$email = "";
$gender = "";
$nameError = "";
$emailError = "";
$genderError = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $valid = true;

    $name = trim($_POST["name"] ?? "");
    if($name === ""){
        $nameError = "*";
        $valid = false;
    }
    
    $email = trim($_POST["email"] ?? "");
    if($email === ""){
        $emailError = "*";
        $valid = false;
    }

    $gender = $_POST["gender"] ?? "";
    if($gender === ""){
        $genderError = "*";
        $valid = false;
    }
    if(!$valid){
        $error = "requierd field";
    }
    else{
        $_SESSION["name"] = $name;
        $_SESSION["email"] = $email;
        $_SESSION["gender"] = $gender;

        setcookie("username", $name, time() + 3600, "/" );
        echo "Name :".$name ."<br>";
        echo "Email :".$email ."<br>";
        echo "Gender :".$gender ."<br>";

        echo "Session created.<br>";
        echo "cookie created";
    

        $jsonfile = "../model/user.json";
        $users = [];
        if(file_exists($jsonfile)){
            $jsonData = file_get_contents($jsonfile);
            $users = json_decode($jsonData, true) ?? [];

            $users [] =[
                'username' => $name,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'timestamp' => time()
            ];
            file_put_contents($jsonfile, json_encode($users, JSON_PRETTY_PRINT));
        }
    }
}
?>