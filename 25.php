<HTML>
<HEAD>
    <TITLE>Лабораторна робота: Обчислення X</TITLE>
</HEAD>
<BODY>

    <H1>Розрахунок значення X за формулою</H1>

    <?php
    $a = 5;
    $b = 10;

    echo "Початкові дані: a = $a, b = $b <br><br>";

    if ($a < $b) 
    {
        $x = ($a / $b) + 1;
        echo "Виконано умову a < b <br>";
    } 
    elseif ($a == $b) 
    {
        $x = -1;
        echo "Виконано умову a = b <br>";
    } 
    else 
    {
        if ($a != 0) {
            $x = ($a * $b - 5) / $a;
            echo "Виконано умову a > b <br>";
        } else {
            $x = "Ділення на нуль";
        }
    }

    echo "<h2>Результат: X = $x</h2>";
    ?>

</BODY>
</HTML>