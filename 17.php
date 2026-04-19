<HTML>
<HEAD>
    <TITLE>Використання оператора if-else</TITLE>
</HEAD>
<BODY>

    <H1>Перевірка температури</H1>

    <?php
    $temp = 32; 

    if ($temp >= 25 && $temp <= 30) 
    {
        echo "Температура комфортная";
    } 
    else 
    {
        echo "Температура не комфортная";
    }
    ?>

</BODY>
</HTML>