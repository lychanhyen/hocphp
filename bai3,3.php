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
    $loi4 = "";
    $loi5 = "";
    $loi6 = "";
    $thongbao = "";
    if(isset($_POST['submit'])){
        $toan = $_POST['toan'];
        $ly = $_POST['ly'];
        $hoa = $_POST['hoa'];
        $anh = $_POST['anh'];
        $van = $_POST['van'];
        $su = $_POST['su'];
        if($toan === ""){
            $loi1 = "chua nhap diem toan";
        } else if(!is_numeric($toan) || $toan < 0 || $toan > 10){
            $loi1 = "diem toan phai tu 0 den 10";
        }
        if($ly === ""){
            $loi2 = "chua nhap diem ly";
        } else if(!is_numeric($ly) || $ly < 0 || $ly > 10){
            $loi2 = "diem ly phai tu 0 den 10";
        }
        if($hoa === ""){
            $loi3 = "chua nhap diem hoa";
        } else if(!is_numeric($hoa) || $hoa < 0 || $hoa > 10){
            $loi3 = "diem hoa phai tu 0 den 10";
        }
        if($anh === ""){
            $loi4 = "chua nhap diem tieng anh";
        } else if(!is_numeric($anh) || $anh < 0 || $anh > 10){
            $loi4 = "diem tieng anh phai tu 0 den 10";
        }
        if($van === ""){
            $loi5 = "chua nhap diem van";
        } else if(!is_numeric($van) || $van < 0 || $van > 10){
            $loi5 = "diem van phai tu 0 den 10";
        }
        if($su === ""){
            $loi6 = "chua nhap diem lich su";
        } else if(!is_numeric($su) || $su < 0 || $su > 10){
            $loi6 = "diem lich su phai tu 0 den 10";
        }
        if($loi1 == "" && $loi2 == "" && $loi3 == "" && $loi4 == "" && $loi5 == "" && $loi6 == ""){
            $dtb = ($toan + $ly + $hoa + $anh + $van + $su) / 6;
            if($toan < 4 || $ly < 4 || $hoa < 4 || $anh < 4 || $van < 4 || $su < 4){
                $thongbao = "Diem TB: $dtb - Xep loai: Yeu (co mon duoi 4 diem)";
            } else if($dtb < 5){
                $thongbao = "Diem TB: $dtb - Xep loai: Yeu";
            } else if($dtb <= 6.4){
                $thongbao = "Diem TB: $dtb - Xep loai: Trung binh";
            } else if($dtb <= 7.9){
                $thongbao = "Diem TB: $dtb - Xep loai: Kha";
            } else {
                $thongbao = "Diem TB: $dtb - Xep loai: Gioi";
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
        <input type="text" name="anh" placeholder="Diem tieng anh">
        <p><?php echo $loi4 ?></p>
        <input type="text" name="van" placeholder="Diem van">
        <p><?php echo $loi5 ?></p>
        <input type="text" name="su" placeholder="Diem lich su">
        <p><?php echo $loi6 ?></p>
        <button type="submit" name="submit">Click</button>
    </form>
</body>
</html>