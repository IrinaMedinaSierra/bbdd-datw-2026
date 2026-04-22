<?php
include_once "header.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login/Register</title>
    <!-- Añadir CSS de Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <div class="row">

            <!-- Login Form -->
            <div class="col-md-6">
                <h2>Login</h2>
                <form action="login.php" method="post">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Login" class="btn btn-primary">
                    </div>
                </form>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p>Si no tienes registro, crealo
                        <a href="registro.php" class="btn btn-outline-primary">Registro</a> </p>
                </div>

            </div>
         </div>
    </div>
</body>
</html>