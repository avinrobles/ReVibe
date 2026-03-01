<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $pwd = $_POST["pwd"];

    try {
        require_once 'dbh.inc.php';
        require_once 'login_model.inc.php';
        require_once 'login_contr.inc.php';

        // ERROR HANDLERS

        $errors = [];
        if (is_empty_input($username, $pwd)) {
            $errors["empty_input"] = "Empty Inputs!";
        }

        $result = get_user($pdo, $username);

        if (is_username_wrong($result)) {
            $errors["login_incorrect"] = "Incorrect Login Info!";
        }

        if (!is_username_wrong($result) && is_password_wrong($pwd, $result['pwd'])) {
            $errors["login_incorrect"] = "Incorrect Login Info!";
        }

        require_once 'config_session.inc.php';

        if ($errors) {
            $_SESSION["errors_login"] = $errors;

            header("location: ../index.php");
            die();
        }

        $newSessionId = session_create_id();
        $sessionId = $newSessionId . "_" . $result["id"];
        session_id($sessionId);

        //user session is created
        $_SESSION["user_id"] = $result["id"];
        //sanitizing user input
        $_SESSION["user_username"] = htmlspecialchars($result["username"]);
        $_SESSION["last_regeneration"] = time();
        $_SESSION["birthdate"] = $result["created_at"];
        $_SESSION["user_status"] = $result["user_type"];

        header("Location: ../home.php");
        $pdo = null;
        $stmt = null;

        die();

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
} else {
    header("location: ../index.php");
    die();
}