<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $soA= 15;
        $soB= 5;
        $pheptoan="+";

        echo"<h2> Máy tính PHP đơn giản </h2>";
        echo "<p>A = <strong>$soA</strong>; B = <strong>$soB</strong>;
        <strong> $pheptoan</strong></p>";

        if($pheptoan == "+"){
            $ketqua= $soA + $soB;
            echo "<p> Kết quả: $soA + $soB = <strong>$ketqua</strong></p>";
        }
        elseif( $pheptoan  == "-"){
            $ketqua= $soA- $soB;
            echo "<p> kết quả: $soA - $soB = <strong>$ketqua</strong></p>";

        }
        elseif($pheptoan == "*"){
            $ketqua= $soA * $soB;
            echo "<p> kết quả: $soA * $soB = <strong> $ketqua<strong></p>";
        }
        elseif($ketqua == "/"){
            if($soB ==0){
                echo "<p style='color: red'> lỗi: Không thể chia cho 0.</p> ";
            }
            else{
                $ketqua= $soA / $soB;
                echo"<p> kết quả: $soA / $soB = <strong>$ketqua</strong></p>";
            }
        }
        else{
            echo "<p> phép toán không hợp lệ.</p>";
        }
        ?>

</body>
</html>
