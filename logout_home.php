<!DOCTYPE html>
<?php session_start();
    if(isset($_SESSION['userid'])){
        header("Location:home.php");
        exit;
    }
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIt</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="image/basslogo.png">
</head>
<body class="logout_home">
    <?php include "asset/outnav.php"; ?>
    <div class="container">
        <div class="content">
            <div class="fr">
                Find & <br/>Recover 
                <div class="we">With Ease</div>
            </div>
            <div class="desc">Experience effortless recovery with our dedicated lost and found service.</div>
        </div>
    </div>
    <?php include "asset/inFooter.php";?>
</body>
</html>