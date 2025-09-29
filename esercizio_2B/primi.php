<?php
$numero_utente = $_GET["numero"];
function stampaPrimiNNumeri($n) {
    if ($n <= 0) {
        echo "Il numero deve essere positivo!\n";
        return;
    }
    
    echo "I primi $n numeri primi sono: ";
    
    $count = 0;
    $num = 2;
    
    while ($count < $n) {
        $isPrimo = true;
        
        if ($num < 2) {
            $isPrimo = false;
        } elseif ($num == 2) {
            $isPrimo = true;
        } elseif ($num % 2 == 0) {
            $isPrimo = false;
        } else {
            for ($i = 3; $i <= sqrt($num); $i += 2) {
                if ($num % $i == 0) {
                    $isPrimo = false;
                    break;
                }
            }
        }
        
        if ($isPrimo) {
            echo $num . " ";
            $count++;
        }
        $num++;
    }
}
stampaPrimiNNumeri($numero_utente);
?>