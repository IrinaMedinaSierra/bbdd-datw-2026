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


            <!-- Register Form -->
            <div class="col-md-6">
                <h2>Register</h2>
                <form action="register.php" method="post">
                    <div class="form-group">
                        <label for="new_username">Username:</label>
                        <input type="text" name="new_username" id="new_username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password">Password:</label>
                        <input type="password" name="new_password" id="new_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Register" class="btn btn-success">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>