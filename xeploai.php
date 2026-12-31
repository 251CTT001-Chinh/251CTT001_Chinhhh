<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
      $diemTB = 8.5 ;
      if( $diemTB >= 9 ){
        echo "xuất sắc";
      }
      elseif ($diemTB >= 8){
        echo "giỏi";
      }
        
      elseif ($diemTB >= 6.5 ){
        echo "khá";
      }
        
      elseif( $diemTB >= 5){
        echo " trung bình";
      }
        
      elseif($diemTB < 5){
        echo "Chưa đạt";
      }
        
      if($diemTB <0 AND $diemTB >10){
        echo "Không hợp lệ" ;
      }
        
    ?>
</body>
</html>