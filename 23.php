<HTML>
<HEAD>
    <TITLE>Цикл do-while з перериванням</TITLE>
</HEAD>
<BODY>

    <H1>Використання оператора break у циклі do-while</H1>

    <?php
    $valute = 0;
    $i = 1;

    do {
        $valute += 2;

        // Перевіряємо, чи значення дорівнює 4
        if ($valute == 4) {
            echo "Кінець циклу<br />";
            break; // Вихід із циклу
        }

        echo "Число " . $valute . "<br />";
        
        $i++;
    } while ($i <= 10);
    ?>

</BODY>
</HTML>