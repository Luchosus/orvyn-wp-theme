<?php
/* Template Name: Calculadora de Sueldo */
get_header();
?>

<div class="container calc-page">
    <h1>Calculadora de Sueldo Líquido</h1>

    <input id="bruto" type="number" placeholder="Sueldo bruto">
    <button onclick="calcular()">Calcular</button>

    <p id="resultado"></p>
</div>

<?php get_footer(); ?>
