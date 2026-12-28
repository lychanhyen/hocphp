<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $loi1 = "";
    $loi2 = "";
    $loi3 = "";
    $thongbao = "";
    if(isset($_POST['submit'])){
        if($_POST['toan'] === ""){
            $loi1 = "chua nhap diem toan";
        }
        if($_POST['ly'] === ""){
            $loi2 = "chua nhap diem ly";
        }
        if($_POST['hoa'] === ""){
            $loi3 = "chua nhap diem hoa";
        }
        if($_POST['toan'] !== "" && $_POST['ly'] !== "" && $_POST['hoa'] !== ""){
            $toan = $_POST['toan'];
            $ly = $_POST['ly'];
            $hoa = $_POST['hoa'];
            $tong = $toan + $ly + $hoa;

            if($toan <= 1 || $ly <= 1 || $hoa <= 1){
                $thongbao = "rot vi diem liet";
            } else if($tong >= 15){
                $thongbao = "dau tot nghiep";
            } else {
                $thongbao = "rot tot nghiep";
            }
        }
    }
    ?>
    <p><?php echo $thongbao ?></p>
    <form action="" method="post">
        <input type="text" name="toan" placeholder="Diem toan">
        <p><?php echo $loi1 ?></p>
        <input type="text" name="ly" placeholder="Diem ly">
        <p><?php echo $loi2 ?></p>
        <input type="text" name="hoa" placeholder="Diem hoa">
        <p><?php echo $loi3 ?></p>
        <button type="submit" name="submit">Click</button>
    </form>
</body>
</html>