<?php
/** @var yii\web\View $this */
$this->title = 'Sobre My_Escuela';
?>
<style>
.about-header {
    background: linear-gradient(to right, #00bfff, #007bff);
    color: white;
    text-align: center;
    padding: 120px 20px;
    border-bottom-left-radius: 100px;
    border-bottom-right-radius: 100px;
}
.about-header h1 {
    font-size: 3rem;
    font-weight: 700;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
}
.about-content {
    padding: 70px 20px;
    max-width: 1000px;
    margin: auto;
    text-align: justify;
    font-size: 1.1rem;
}
.about-content h3 {
    color: #004080;
    font-weight: bold;
    margin-top: 40px;
}
.mission {
    background-color: #f8f9fa;
    padding: 60px 0;
    text-align: center;
    margin-top: 50px;
}
.mission h2 {
    color: #007bff;
    font-weight: bold;
    margin-bottom: 25px;
}
.mission p {
    max-width: 900px;
    margin: 0 auto;
    font-size: 1.1rem;
}
footer {
    background-color: #001f3f;
    color: white;
    text-align: center;
    padding: 25px 0;
    margin-top: 50px;
    border-top-left-radius: 50px;
    border-top-right-radius: 50px;
}
</style>

<div class="about-header">
    <h1>Sobre My_Escuela</h1>
    <p>Innovando la educación con tecnología, valores y compromiso social</p>
</div>

<div class="about-content">
    <p><strong>My_Escuela</strong> es una institución educativa dedicada a formar estudiantes con pensamiento crítico, habilidades tecnológicas y valores humanos. Nuestra meta es ofrecer una educación moderna, centrada en el aprendizaje activo y el desarrollo personal de cada alumno.</p>

    <p>Desde nuestros inicios, hemos impulsado proyectos que integran la ciencia, el arte y la tecnología, fomentando el trabajo en equipo, la creatividad y la responsabilidad social.</p>

    <h3>📚 Nuestra Historia</h3>
    <p>Fundada en 2012, My_Escuela nació con la visión de revolucionar la forma de enseñar. Hoy contamos con sedes en varias ciudades y una comunidad digital que permite a los estudiantes acceder a recursos educativos de alta calidad desde cualquier lugar del mundo.</p>

    <h3>👨‍🏫 Nuestro Equipo</h3>
    <p>Contamos con docentes apasionados y profesionales innovadores que guían a los alumnos con compromiso, empatía y entusiasmo, creando un ambiente de aprendizaje inspirador y colaborativo.</p>
</div>

<div class="mission">
    <h2>🎯 Nuestra Misión</h2>
    <p>Formar ciudadanos responsables, creativos y preparados para afrontar los desafíos del futuro, mediante una educación integral, inclusiva y tecnológica.</p>
</div>

<footer>
    <p>© <?= date('Y') ?> My_Escuela. Inspirando mentes, transformando el futuro 🌟</p>
</footer>