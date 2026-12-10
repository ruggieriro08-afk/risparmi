<?php

$obiettivo=340000;
$soldiavanzati=0;
$soldimancanti=0;
$spese=0;
$stipendio=0;

for($i=0;$i<=6;$i++){
    $soldiavanzati=$stipendio-$spese;
    $soldimancanti=$obiettivo-$soldiavanzati;
}
echo "i soldi avanati sono " . $soldiavanzati . ", " . "ti mancano" . $soldimancanti . "per raggiungere il tuo obiettivo";