<?php
$figure = $_GET["figura"];
$dimensione = $_GET["dimensione"];
if ($figure == "triangolo" ){
for ($i = 1; $i <= $dimensione; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}	
}else if($figure == "quadrato"){
	
for ($i = 0; $i < $dimensione; $i++) {
    for ($j = 0; $j < $dimensione; $j++) {
        echo "*";
    }
    echo "<br>";
}	
}else if ($figure == "cornice"){
	
for ($i = 0; $i < $dimensione; $i++) {
    for ($j = 0; $j < $dimensione; $j++) {
        if ($i == 0 || $i == $dimensione - 1 || $j == 0 || $j == $dimensione - 1) {
            echo "*";
        } else {
            echo "&nbsp;&nbsp;";
        }
    }
    echo "<br>";
}
}else if($figure == "triangoloopposto"){
for ($i = 1; $i <= $dimensione; $i++) {
    for ($j = 1; $j <= $dimensione; $j++) {
        if ($j <= $dimensione - $i) {
            echo "*";
        } else {
            echo "&nbsp;&nbsp;";
        }
    }
    echo "<br>";
}

	
}

echo '<a href= "Forme.html"> <button> Torna indietro </button></a>';










?>