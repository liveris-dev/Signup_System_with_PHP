<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];

    try {

        require_once 'dbh.inc.php';
        require_once 'signup_model.inc.php';
        require_once 'signup_contr.inc.php';

        //ERROR HANDLERS (Error prevention happening inside our code)
        $errors = [];

        if (is_input_empty($username, $pwd, $email)) {                 
            $errors["empty_input"] = "Fill in all fields!";
        }
        if (is_email_ivalid($email)) {
            $errors["invalid_email"] = "Invalid email used!";
        }
         if (is_username_taken($pdo, $username)) {
            $errors["username_taken"] = "Username already taken!";
        }
        if (is_email_registered($pdo, $email)) {
            $errors["email_used"] = "Email already registered!";
        }
        
        require_once 'config_session.inc.php';

        if ($errors) {
            $_SESSION["errors_signup"] = $errors;
            //Get the data the user entered, so to auto fill the form in case an error occured(not the password though!)
            $signupData = [
                "username" => $username,
                "email" => $email
            ];
            //Send the data back by assigning them into a session variable
            $_SESSION["signup_data"] = $signupData;

            header("Location: ../index.php");
            die();
        }

        create_user($pdo, $pwd, $username, $email);
        header("Location: ../index.php?signup=success");
        $pdo = null;
        $stmt = null;
        die();

    }  catch (PDOException $e) {
        die("Query failed: " . $e->getMessage()) ;
    }

} else {
    header("Location: ../index.php");
    die();
}