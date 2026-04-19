<HTML>
<HEAD>
    <TITLE>Цикл do-while: Парні числа</TITLE>
</HEAD>
<BODY>

    <H1>Використання циклу DO-WHILE</H1>

    <?php
    $valute = 0;
    $i = 1;

    do {
        $valute += 2;
        echo "Число " . $valute . "<br />";
        
        $i++;
    } while ($i <= 10);
    ?>

</BODY>
</HTML>