<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peace Of All Nation</title>
    <link rel="stylesheet" href="../style/login.css">
    <link rel="stylesheet" href="../font-awesome/css/font-awesome.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
</head>
<body>
    <div class="image">
        <img src="../image/dad logo.png" alt="" class="bounce">
    </div>

                    <!-- body/form -->

    <div class="content">
        <img src="../image/dad logo.png" alt="">

        <header>
            <h1>Welcome Back</h1>
            <p>Please log into your account.</p>
        </header>
        <form action="../dash/dashboard.php" method="post">
            <label for="">Username </label><br>
            <input type="text" name="email" id="email" placeholder="  Admin@gmail.com"><br>
            <label for="">Password </label><br>
            <input type="text" name="password" id="password" placeholder=" ****** "><br>
            <button>Log In </button>
            
        </form>
        <?php
                // Check for error message
                if(isset($_GET['error'])) {
                    $error_message = $_GET['error'];
                    echo '<span class="error-message">' . $error_message . '</span>';
                }
            ?>
        </div>
</body>
</html>