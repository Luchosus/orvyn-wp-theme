<?php
/* Template Name: Página de CV */
get_header();
?>

<div class="container cv-page">
    <h1>Generador de CV</h1>
    <p>Completa tus datos y descarga tu CV profesional.</p>

    <form class="cv-form">
        <input type="text" placeholder="Nombre completo">
        <input type="text" placeholder="Cargo">
        <textarea placeholder="Resumen profesional"></textarea>
        <button>Generar CV</button>
    </form>
</div>

<?php get_footer(); ?>
