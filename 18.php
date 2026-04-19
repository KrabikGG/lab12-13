<HTML>
<HEAD>
    <TITLE>Використання оператора switch</TITLE>
</HEAD>
<BODY>

    <H1>Прогноз погоди</H1>

    <?php
    $temperature = 32;

    switch (true) {
        case ($temperature >= 23 && $temperature <= 26):
            echo "Приятная погода";
            break;

        case ($temperature >= 27 && $temperature <= 30):
            echo "Все еще приятная погода";
            break;

        case ($temperature >= 31 && $temperature <= 33):
            echo "Становится жарковато";
            break;

        default:
            echo "Температура поза вказаними діапазонами";
            break;
    }
    ?>

</BODY>
</HTML>