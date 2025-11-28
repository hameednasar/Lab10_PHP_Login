<?php
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $file = "users.txt";
    $users = file($file, FILE_IGNORE_NEW_LINES);
    $found = false;

    foreach($users as $u){
        list($savedUser, $savedPass) = explode("|", $u);
        if($savedUser == $username && $savedPass == $password){
            $found = true;
            break;
        }
    }

    if($found){
        header("Location: welcome.php?user=" . urlencode($username));
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5 p-4 shadow rounded bg-white" style="max-width:450px;">
    <h3 class="text-center mb-4">User Login</h3>

    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" class="form-control mb-3" required>

        <label>Password</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <button class="btn btn-primary w-100 mb-3" name="login">Login</button>
    </form>

    <a href="register.php" class="btn btn-secondary w-100">Back to Registration</a>
</div>

</body>
</html>
