<HTML>
<HEAD>
    <TITLE>Масиви та тригонометрія</TITLE>
    <style>
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</HEAD>
<BODY>

    <H1>Аналіз масиву Y = sin(X + 2)</H1>

    <?php
    $pos_indices = [];
    $neg_indices = [];
    
    $index = 1;
    for ($x = -0.2; $x >= -3; $x -= 0.2) {
        $y = sin($x + 2);
        
        if ($y > 0) {
            $pos_indices[] = $index;
        } elseif ($y < 0) {
            $neg_indices[] = $index;
        }
        
        $index++;
    }

    $max_rows = max(count($pos_indices), count($neg_indices));

    echo "<table>";
    echo "<tr><th>Номери додатніх елементів</th><th>Номери від'ємних елементів</th></tr>";

    for ($i = 0; $i < $max_rows; $i++) {
        echo "<tr>";
        echo "<td>" . ($pos_indices[$i] ?? "") . "</td>";
        echo "<td>" . ($neg_indices[$i] ?? "") . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>

</BODY>
</HTML>