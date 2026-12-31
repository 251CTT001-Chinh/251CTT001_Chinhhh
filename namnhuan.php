<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <?php
    $nam= 2007;
    $thang = 3;
    $nhuan= false;
    if($nam % 400 == 0 || $nam % 4==0 && $nam %100 !=0){
        echo "năm nhuận ";
        $nhuan= true;
    }
    else
        {
            echo "Không phải năm nhuận";
            $nhuan= false;
        }
    if($thang ==2)
        {
            if($nhuan){
                  echo "tháng có 29 ngày";
            }
          else{
            echo "không nhuận";
          }
        }
    else if ($thang == 4 || $thang == 6 || $thang == 9 || $thang == 11)
         {
    echo "Thang co 30 ngay";
    }
     else {
        echo "Thang co 31 ngay";
        }    

    ?>
</body>
</html>
