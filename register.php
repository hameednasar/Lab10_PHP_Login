<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5 p-4 shadow rounded bg-white" style="max-width:450px;">
    <h3 class="text-center mb-4">User Registration</h3>

    <?php
    if(isset($_POST['register'])){
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if(!preg_match("/^[A-Za-z]+$/", $username)){
            echo "<div class='alert alert-danger'>Username must contain alphabets only.</div>";
        }
        else if(!preg_match("/^(?=.*[A-Za-z])(?=.*\d).+$/", $password)){
            echo "<div class='alert alert-danger'>Password must contain letters and numbers.</div>";
        }
        else {
            $file = "users.txt";
            if(!file_exists($file)) { file_put_contents($file, ""); }

            $users = file($file, FILE_IGNORE_NEW_LINES);
            foreach($users as $u){
                list($savedUser, $savedPass) = explode("|", $u);
                if($savedUser == $username){
                    echo "<div class='alert alert-danger'>Username already exists!</div>";
                    exit();
                }
            }

            $data = $username . "|" . $password . "\n";
            file_put_contents($file, $data, FILE_APPEND);

            echo "<div class='alert alert-success'>Registration successful! You may login now.</div>";
        }
    }
    ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" class="form-control mb-3" required>

        <label>Password</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <button class="btn btn-primary w-100 mb-3" name="register">Register</button>
    </form>

    <a href="login.php" class="btn btn-success w-100">Go to Login</a>
</div>

</body>
</html>
