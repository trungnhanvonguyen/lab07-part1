<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>PHP Variables, Arrays and Operators</title>
</head>
<body>
    <h1>PHP Variables, Arrays and Operators</h1>
    <?php
        $days_en = array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");
        $days_fr = array("Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi");
        
        echo "<p>The days of the week in English are:<br>";
        echo "$days_en[0], $days_en[1], $days_en[2], $days_en[3], $days_en[4], $days_en[5], $days_en[6].</p>";
        
        echo "<p>The days of the week in French are:<br>";
        echo "$days_fr[0], $days_fr[1], $days_fr[2], $days_fr[3], $days_fr[4], $days_fr[5], $days_fr[6].</p>";
    ?>
</body>
</html>