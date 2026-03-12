<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>calculadora de juros</title>

<script src="../javascript/script.js"></script>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<form method="post">

<h1>Calculadora de Juros</h1>

<h3>Capital Inicial</h3>
<input type="number" id="CapitalInicialID" name="CapitalName">

<h3>Período de tempo</h3>
<input type="number" id="PeriodoTempoID" name="PeriodoName">

<select id="periodotempoID" name="tempo_tipo">
<option value="meses">meses</option>
<option value="anos">anos</option>
</select>

<h3>Taxa de juros (em %)</h3>
<input type="number" id="TaxaJurosID" name="TaxaName">

<select id="taxajuros" name="taxa_tipo">
<option value="mensal">mensal</option>
<option value="anual">anual</option>
</select>

<br><br>

<button onclick="calcular()" type="submit">Calcular</button>

</form>

</body>
</html>

<?php

if(isset($_POST['CapitalName'])){

$capital = $_POST['CapitalName'];
$periodo = $_POST['PeriodoName'];
$taxa = $_POST['TaxaName'];

$juros = $capital * ($taxa / 100) * $periodo;
$montante = $capital + $juros;

?>

<div class="resultado">
    <p><strong>Capital Inicial:</strong> <span class="resultado-valor">R$ <?php echo number_format($capital, 2, ',', '.'); ?></span></p>
    <p><strong>Juros Calculados:</strong> <span class="resultado-valor">R$ <?php echo number_format($juros, 2, ',', '.'); ?></span></p>
    <p><strong>Montante Total:</strong> <span class="resultado-valor">R$ <?php echo number_format($montante, 2, ',', '.'); ?></span></p>
</div>

<?php

}

?>

