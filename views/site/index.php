<?php
/** @var yii\web\View $this */
$this->title = 'My Escuela';
?>
<style>
body {
    font-family: 'Poppins', sans-serif;
}
.hero {
    background: linear-gradient(to right, #007bff, #00bfff);
    color: white;
    text-align: center;
    padding: 130px 20px;
    border-bottom-left-radius: 80px;
    border-bottom-right-radius: 80px;
}
.hero h1 {
    font-size: 3.2rem;
    font-weight: 700;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
}
.hero p {
    font-size: 1.2rem;
    margin-top: 10px;
}
.hero .btn {
    margin-top: 25px;
    font-size: 1.1rem;
    padding: 12px 35px;
    border-radius: 30px;
}

.section-title {
    text-align: center;
    font-weight: 700;
    margin: 60px 0 40px;
    color: #004080;
}

.feature-card {
    background-color: white;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
    padding: 30px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.feature-card i {
    font-size: 3rem;
    color: #007bff;
    margin-bottom: 15px;
}

.testimonials {
    background-color: #f8f9fa;
    padding: 70px 0;
    border-top: 3px solid #00bfff;
    border-bottom: 3px solid #00bfff;
}
.testimonial {
    background-color: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin: 10px;
}
.testimonial p {
    font-style: italic;
    color: #555;
}
.testimonial h5 {
    margin-top: 15px;
    color: #007bff;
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

<!-- HERO -->
<div class="hero">
    <h1>Bienvenido a My_Escuela</h1>
    <p>Formando líderes del mañana con innovación, valores y excelencia educativa.</p>
    <a href="<?= \yii\helpers\Url::to(['site/about']) ?>" class="btn btn-light btn-lg">Conócenos más</a>
</div>

<!-- FEATURES -->
<div class="container mt-5">
    <h2 class="section-title">💡 ¿Por qué elegirnos?</h2>
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="feature-card">
                <i class="fas fa-graduation-cap"></i>
                <h4>Educación de Calidad</h4>
                <p>Nuestros docentes altamente capacitados garantizan un aprendizaje integral y actualizado.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="feature-card">
                <i class="fas fa-laptop-code"></i>
                <h4>Tecnología y Futuro</h4>
                <p>Incorporamos herramientas digitales modernas para preparar a los estudiantes del siglo XXI.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="feature-card">
                <i class="fas fa-globe-americas"></i>
                <h4>Visión Global</h4>
                <p>Fomentamos la educación con enfoque internacional, valores humanos y compromiso social.</p>
            </div>
        </div>
    </div>
</div>

<!-- TESTIMONIOS -->
<div class="testimonials">
    <div class="container">
        <h2 class="section-title">🌟 Opiniones de nuestra comunidad</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="testimonial">
                    <p>"My_Escuela cambió mi vida. Aprendí con pasión y encontré mi vocación profesional."</p>
                    <h5>- Ana Torres, Egresada</h5>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial">
                    <p>"La mejor institución, siempre innovando y acompañando el aprendizaje de nuestros hijos."</p>
                    <h5>- Carlos Jiménez, Padre de familia</h5>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial">
                    <p>"El ambiente educativo y los valores de esta escuela la hacen única."</p>
                    <h5>- María López, Docente</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>© <?= date('Y') ?> My_Escuela | Educación con propósito 💙</p>
</footer>

<!-- Font Awesome CDN -->
<script src="https://kit.fontawesome.com/a2d9c2f6f5.js" crossorigin="anonymous"></script>