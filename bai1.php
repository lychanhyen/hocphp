<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
 $sinhvien = 'LyChanhYen ';
 $_sinh_vien = ' a123 ';
 $sinh_vien90 = ' 123a ';
 echo $sinhvien;
 echo $_sinh_vien;
 define('sdt','0928442542 ');
 echo sdt;

 $_sinh_vien = (int)$_sinh_vien;
 echo $_sinh_vien;
 $sinh_vien90 = (int)$sinh_vien90;
 echo $sinh_vien90;

 $bool = 123;
 $bool = (bool)$bool;
 var_dump($bool);

 $sinhvien1 = array('nguyen van a','nguyen van b');
 echo "<pre>";
 var_dump($sinhvien1);

 $sinhvien2 = array(0=>'nguyen van a',1=>'nguyen van b');
 var_dump($sinhvien2);

 $sinhvien3 = array();
 $sinhvien3[]='nguyen van a';
 $sinhvien3[]='nguyen van b';
 var_dump($sinhvien3);

 $sinhvien4 = array();
 $sinhvien4[]='1';
 $sinhvien4[]='2';
 var_dump($sinhvien4);

 echo $sinhvien2[1];
 echo $sinhvien3[0];

?>
</body>
</html>