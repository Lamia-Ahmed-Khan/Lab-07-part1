<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Days of the Week Array"/>
    <meta name="author" content="Lamia"/>
    <meta name="keywords" content="PHP, arrays, days"/>
    <title>Days of the Week</title>
</head>
<body>
    <h1>PHP Variables, Arrays and Operators</h1>

    <?php
        $days = array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday");
        echo "Days of the week in English are:<br>";
        $index = 0;
        while ($index < count($days)) {
            if ($index == count($days)-1)
                echo "<span>" . $days[$index] . ".</span>";
            else    
            echo "<span>" . $days[$index] . ", </span>";
            $index++;
        }
        echo "<br><br>";
        $days_in_french = array("Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi");
        echo "Days of the week in French are:<br>";
        $index = 0;
        while ($index < count($days_in_french)) {
            if ($index == count($days_in_french)-1)
                echo "<span>" . $days_in_french[$index] . ".</span>";
            else
            echo "<span>" . $days_in_french[$index] . ", </span>";
            $index++;
        }
    ?>

</body>
</html>
