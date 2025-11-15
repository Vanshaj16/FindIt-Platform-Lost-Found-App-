<?php session_start();
    if(isset($_SESSION['userid'])){
        header("Location:home.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="image/basslogo.png">
    <title>Login</title>
</head>
<body class="login">
    <?php include "asset/lognav.php";?>
    <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
        <div class="log-container">
            <div class="bgimg">
                <div class="wnote">
                    <h2>Welcome to Our Lost and Found Website!</h2><br/><p>We're excited to help you find and recover lost items. Easily report lost belongings, search for found items, and connect with others. Our user-friendly platform aims to reunite you with your lost possessions quickly and efficiently.</p><br/><p>Thank you for choosing our service. If you need assistance, feel free to contact us.</p><br/><p>Happy searching and best of luck!</p>
                </div>
            </div>
            <div class="login-form">
                <h2>Login</h2>
                <label for="loginN">Username or Email:</label>
                <input type="text" class="username" id="loginN" name="loginN">
                <label for="password">Password:</label>
                <input type="password" class="password" id="password" name="psw">
                <span class="btn">
                    <input type="submit" class="signin" name="signin" value="Sign In">
                    <button><a href="register.php">Sign Up</a></button>
                </span>
            </div>
        </div>
    </form>
    <?php
        if(isset($_POST['signin'])){
            include "config.php";
            $loginN = trim($_POST['loginN'] ?? '');
            $psw = $_POST['psw'] ?? '';
            if($loginN === '' || $psw === ''){
                echo "<script>alert('Please enter both username/email and password');</script>";
            } else {
                $psw_hash = hash('sha256',$psw);
                // Use prepared statement to avoid SQL injection
                $stmt = $con->prepare("SELECT id, username FROM userdata WHERE (username = ? OR email = ?) AND password = ? LIMIT 1");
                $stmt->bind_param('sss', $loginN, $loginN, $psw_hash);
                $stmt->execute();
                $result = $stmt->get_result();
                if($result && $result->num_rows === 1){
                    $row = $result->fetch_assoc();
                    $_SESSION['userid'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    header("Location:home.php");
                    exit;
                } else {
                    echo "<script>alert('Invalid username/email or password');</script>";
                }
                $stmt->close();
            }
        }
    ?>
    <?php include "asset/footer.php";?>
</body>
</html>