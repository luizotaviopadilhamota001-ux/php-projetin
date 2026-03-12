<?php

$capital = $_POST['CapitalName'];
$periodo = $_POST['PeriodoName'];
$taxa = $_POST['TaxaName'];

echo $juros = $capital * ($taxa / 100) * $periodo;

echo "<br>";

echo $montante = $capital + $juros;




?>