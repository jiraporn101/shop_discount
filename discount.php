<?php
$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST["amount"];
    $isMember = isset($_POST["member"]);


    if (!is_numeric($amount) || $amount < 0) {
        $error = "ยอดซื้อต้องเป็นตัวเลขและห้ามติดลบ";
    } else {
        $amount = floatval($amount);

        $discountRate = 0;
        $level = "ไม่ได้รับส่วนลด";
        $nextTarget = null;
        $nextRate = null;

      
        if ($amount >= 5000) {
            $discountRate = 0.20;
            $level = "Platinum";
        } elseif ($amount >= 3000) {
            $discountRate = 0.15;
            $level = "Gold";
            $nextTarget = 5000;
            $nextRate = "20%";
        } elseif ($amount >= 1000) {
            $discountRate = 0.10;
            $level = "Silver";
            $nextTarget = 3000;
            $nextRate = "15%";
        } elseif ($amount >= 500) {
            $discountRate = 0.05;
            $level = "Bronze";
            $nextTarget = 1000;
            $nextRate = "10%";
        } else {
            $nextTarget = 500;
            $nextRate = "5%";
        }

  
        $memberRate = 0;
        if ($isMember && $amount >= 500) {
            $memberRate = 0.05;
        }

        $totalRate = $discountRate + $memberRate;
        $discountMoney = $amount * $totalRate;
        $netPrice = $amount - $discountMoney;

       
        $result .= "<h3>ผลการคำนวณ</h3>";
        $result .= "ยอดซื้อ: " . number_format($amount, 2) . " บาท<br>";

        if ($discountRate > 0) {
            $result .= "ได้รับส่วนลดระดับ $level (" . ($discountRate * 100) . "%)<br>";
        } else {
            $result .= "ไม่ได้รับส่วนลด<br>";
        }

        if ($memberRate > 0) {
            $result .= "ได้รับส่วนลดพิเศษสมาชิก +5%<br>";
        }

        if ($totalRate > 0) {
            $result .= "ส่วนลดรวม " . ($totalRate * 100) . "%<br>";
            $result .= "ส่วนลดที่ได้รับ: " . number_format($discountMoney, 2) . " บาท<br>";
        }

        $result .= "ราคาที่ต้องจ่าย: " . number_format($netPrice, 2) . " บาท<br>";

     
        if ($nextTarget !== null && $amount < $nextTarget) {
            $need = $nextTarget - $amount;
            $result .= "<br><b>แนะนำ:</b> ซื้อเพิ่มอีก "
                . number_format($need, 2)
                . " บาท รับส่วนลด $nextRate";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>โปรแกรมคำนวณส่วนลดร้านค้า</title>
</head>
<body>
    <h2>โปรแกรมคำนวณส่วนลดร้านค้า</h2>

    <form method="post">
        <label>ยอดซื้อสินค้า (บาท):</label><br>
        <input type="number" name="amount" step="0.01" required><br><br>

        <input type="checkbox" name="member"> เป็นสมาชิก<br><br>

        <button type="submit">คำนวณส่วนลด</button>
    </form>

    <hr>

    <?php
    if ($error != "") {
        echo "<p style='color:red;'>$error</p>";
    }

    echo $result;
    ?>
</body>
</html>
