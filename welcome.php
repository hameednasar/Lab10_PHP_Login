<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5 p-5 shadow rounded bg-white text-center" style="max-width:500px;">
    <h2 class="text-success">Welcome, <?php echo htmlspecialchars($_GET['user']); ?> </h2>
    <p class="mt-3">You have successfully logged in.</p>

    <a href="login.php" class="btn btn-primary mt-3">Logout</a>
</div>

</body>
</html>
