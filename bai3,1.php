<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $loi = "";
    $thongbao = "";
    if(isset($_POST['submit'])){
        if($_POST['number'] === ""){
            $loi = "chua nhap so";
        } else {
            $number = $_POST['number'];
            if($number % 7 == 0){
                $thongbao = "So $number chia het cho 7";
            } else {
                $thongbao = "So $number khong chia het cho 7";
            }
        }
    }
    ?>
    <p><?php echo $thongbao ?></p>
    <form action="" method="post">
        <input type="text" name="number" placeholder="Nhap so">
        <p><?php echo $loi ?></p>
        <button type="submit" name="submit">Click</button>
    </form>
</body>
</html>