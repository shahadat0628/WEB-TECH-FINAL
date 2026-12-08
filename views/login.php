
<?php 
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Form</title>
</head>
<body>

    <form action="../controllers/LoginController.php" method="post" novalidate>

        Username:
        <input type="text" name="username" value="<?php echo $_SESSION['oldUsername'] ?? ''; ?>">

        <?php
            echo $_SESSION['usernameErrMsg'] ?? '';
        ?>

        <br><br>

        Password:
        <input type="password" name="password">

        <?php
            echo $_SESSION['passwordErrMsg'] ?? '';
        ?>

        <br><br>

        <input type="submit" value="Login">

        <?php
            echo $_SESSION['globalErrMsg'] ?? '';
        ?>

    </form>

</body>
</html>

<?php

unset($_SESSION['usernameErrMsg']);
unset($_SESSION['passwordErrMsg']);
unset($_SESSION['globalErrMsg']);

?>
