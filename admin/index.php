<?php
require('inc/dbconfig.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Panel</title>
    <?php require('inc/links.php');?>
    <style>
        .login-form{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            width: 400px;
        }

    </style>
</head>
<body class="bg-light text-center rounded bg-white shadow overflow-hidden">
    <div class="login-form text-white py-3">
        <form method="POST">
            <h4 class="bg-dark p-3">Admin Login Panel</h4>
            <div class="p-4 shadow rounded">
                <div class="mb-3">
                    <input name="admin_name" required type="text" class="form-control shadow-none text-center" placeholder="Admin Name" >
                </div>
                <div class="mb-4">
                    <input  name="admin_pass" required type="password" class="form-control text-center" placeholder="Password" >
                </div>
                <button name="login" type="submit" class="btn text-white custom-bg">LOGIN</button>

            </div>

            
            
        </form>

        
        
    </div>
    <?php require('inc/scripts.php');?>
</body>
</html>