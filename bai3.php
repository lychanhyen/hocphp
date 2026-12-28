<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $loi1="";
    $loi2="";
    if(isset($_POST['submit'])){
        if(empty($_POST['email'])){
            $loi1="chua nhap email"
        }
        if(empty($_POST['pass'])){
            $loi2="chua nhap pass";
        }
        if(!empty($_POST['email']) && !empty($_POST['pass'])){
            $thongbao="thanh ong";
        }
    }
    ?>
    <p><?php echo $thongbao ?></p>
    <form action="" method="post">
        <input type="text" name="email">
        <p><?php echo $loi1 ?></p>
        <input type="text" name="pass">
        <p><?php echo $loi2 ?></p>
        <button type="submit" name="submit">CLick</button>
    </form>
</body>
</html>