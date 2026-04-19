<HTML>
<HEAD>
    <TITLE>Визначення повного віку</TITLE>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
    </style>
</HEAD>
<BODY>

    <H1>Розрахунок повного віку</H1>

    <?php
    function calculateFullAge($birthDate) {
        try {
            $today = new DateTime();
            $birth = new DateTime($birthDate);
            
            $diff = $today->diff($birth);
            
            return [
                'years'  => $diff->y,
                'months' => $diff->m,
                'days'   => $diff->d,
                'total_days' => $diff->days
            ];
        } catch (Exception $e) {
            return "Помилка: невірний формат дати.";
        }
    }

    $myBirthday = "2005-06-15"; 
    $age = calculateFullAge($myBirthday);

    if (is_array($age)) {
        echo "<div class='result-box'>";
        echo "Дата народження: <b>$myBirthday</b><br>";
        echo "Сьогоднішня дата: <b>" . date('Y-m-d') . "</b><hr>";
        echo "Ваш повний вік:<br>";
        echo "Сповнилося років: <b>{$age['years']}</b><br>";
        echo "Місяців: <b>{$age['months']}</b><br>";
        echo "Днів: <b>{$age['days']}</b><br>";
        echo "<small>Всього прожито днів: {$age['total_days']}</small>";
        echo "</div>";
    } else {
        echo $age;
    }
    ?>

</BODY>
</HTML>