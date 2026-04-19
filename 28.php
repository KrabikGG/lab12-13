<HTML>
<HEAD>
    <TITLE>Успішність студентів</TITLE>
    <style>
        table { border-collapse: collapse; width: 300px; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 10px; text-align: left; }
        th { background-color: #eee; }
        .result { font-weight: bold; }
    </style>
</HEAD>
<BODY>

    <H1>Статистика успішності групи</H1>

    <?php
    $students = [
        "Городецький" => 100,
        "Коник" => 96.2,
        "Дужак" => 95.5,
        "Завгородня" => 82.3,
        "Лобанов" => 60
    ];

    function printStudentsTable($data) {
        echo "<table>";
        echo "<tr><th>Прізвище</th><th>Середній бал</th></tr>";
        
        foreach ($data as $name => $score) {
            echo "<tr>";
            echo "<td>$name</td>";
            echo "<td>$score</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }


    function calculateGroupAverage($data) {
        if (count($data) == 0) return 0;
        
        $totalSum = array_sum($data);
        $average = $totalSum / count($data);
        
        return round($average, 2);
    }

    printStudentsTable($students);

    $groupAverage = calculateGroupAverage($students);
    echo "<p class='result'>Середній бал групи: " . $groupAverage . "</p>";
    ?>

</BODY>
</HTML>