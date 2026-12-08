
<?php 

require "../models/User.php";

session_start();

$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $username = htmlspecialchars($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $_SESSION['oldUsername'] = $username;

    if (empty(trim($username))) {
        $_SESSION['usernameErrMsg'] = "Username is required";
    }

    if (empty($password)) {
        $_SESSION['passwordErrMsg'] = "Password is required";
    }

    if (!empty($_SESSION['usernameErrMsg']) || !empty($_SESSION['passwordErrMsg'])) {
        header("Location: ../views/login.php");
        exit();
    }
    else {
        $isValidUser = creadentialsMatch($username, $password);

        if ($isValidUser) {
            $_SESSION['username'] = $username;
            unset($_SESSION['oldUsername']);

            header("Location: ../views/dashboard.php");
            exit();
        }
        else {
            $_SESSION['globalErrMsg'] = "Username or password does not match";

            header("Location: ../views/login.php");
            exit();
        }
    }
}
else {
    $_SESSION['globalErrMsg'] = "Something went wrong";

    header("Location: ../views/login.php");
    exit();
}

?>
