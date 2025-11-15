<?php
$name = $_POST['name'] ?? '';
$gender = $_POST['gender'] ?? '';
$email = $_POST['email'] ?? '';
$pno = $_POST['pno'] ?? '';
$username = $_POST['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="image/basslogo.png">
    <title>Register</title>
</head>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const password = document.getElementById('password');
        const cpassword = document.getElementById('cpassword');
        const msg = document.getElementById('password-match-msg');
        function checkPasswordMatch(){
            if(cpassword.value.length > 0){
                if(password.value !== cpassword.value){
                    msg.textContent = "Password do not match";
                }else{
                    msg.textContent = "";
                }
            }else{
                msg.textContent = "";
            }
        }
        password.addEventListener('input', checkPasswordMatch);
        cpassword.addEventListener('input', checkPasswordMatch);
    });
</script>
<body class="register">
    <?php include "asset/lognav.php";?>
    <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
    <div class="container">
        <div class="bgimg">
            <div class="wnote">
                <h2>Welcome to Our Lost and Found Website!</h2><br/><p>We're excited to help you find and recover lost items. Easily report lost belongings, search for found items, and connect with others. Our user-friendly platform aims to reunite you with your lost possessions quickly and efficiently.</p><br/><p>Thank you for choosing our service. If you need assistance, feel free to contact us.</p><br/><p>Happy searching and best of luck!</p>
            </div>
        </div>
        <div class="register-form">
            <h2>Register</h2>
            <label for="name">Name:</label>
            <input type="text" class="name" id="name" name="name" autocomplete="given-name" required value="<?php echo htmlspecialchars($name); ?>">
            <label for="gender">Gender:</label>
            <select class="gender" id="gender" name="gender" required>
                <option value="male" <?php if($gender=='male') echo 'selected'; ?>>Male</option>
                <option value="female" <?php if($gender=='female') echo 'selected'; ?>>Female</option>
                <option value="other" <?php if($gender=='other') echo 'selected'; ?>>Other</option>
            </select>
            <label for="email">Email:</label>
            <input type="text" class="email" id="email" name="email" autocomplete="off" required value="<?php echo htmlspecialchars($email); ?>">
            <label for="pno">Phone Number:</label>
            <input type="number" class="pno" id="pno" name="pno" required value="<?php echo htmlspecialchars($pno); ?>">
            <label for="username">Username:</label>
            <input type="text" class="username" id="username" name="username" autocomplete="username" required value="<?php echo htmlspecialchars($username); ?>">
            <label for="password">Password:</label>
            <input type="password" class="password" id="password" name="psw" required>
            <label for="cpassword">Confirm Password:</label>
            <input type="password" class="cpassword" id="cpassword" name="cpsw" required>
            <span id="password-match-msg" style="color:red; font-size:14px;"></span>
            <input type="submit" class="submit" name="submit" value="Submit">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
    </form>
    <?php
        if(isset($_POST['submit'])){
            include "config.php";
            $psw = $_POST['psw'] ?? '';
            $cpsw = $_POST['cpsw'] ?? '';

            if($psw !== $cpsw){
                echo "<script>alert('Passwords do not match!');</script>";
            } else {
                // Basic validation
                if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                    echo "<script>alert('Invalid email address');</script>";
                } else {
                    // Check duplicates (username OR email)
                    $checkStmt = $con->prepare("SELECT id FROM userdata WHERE username = ? OR email = ? LIMIT 1");
                    $checkStmt->bind_param('ss', $username, $email);
                    $checkStmt->execute();
                    $checkRes = $checkStmt->get_result();
                    if($checkRes && $checkRes->num_rows > 0){
                        echo "<script>alert('Username or Email already registered');</script>";
                    } else {
                        $pswHashed = hash('sha256', $psw);
                        $stmt = $con->prepare("INSERT INTO userdata(name, gender, email, pno, username, password) VALUES (?,?,?,?,?,?)");
                        $stmt->bind_param('ssssss', $name, $gender, $email, $pno, $username, $pswHashed);
                        if($stmt->execute()){
                            echo "<script>alert('Registration successful!');</script>";
                            header("Location: login.php");
                            exit;
                        } else {
                            error_log('Registration insert error: ' . $stmt->error);
                            echo "<script>alert('Registration failed. Please try again later.');</script>";
                        }
                        $stmt->close();
                    }
                    $checkStmt->close();
                }
            }
            mysqli_close($con);
        }
    ?>
    <?php include "asset/footer.php";?>
</body>
</html>