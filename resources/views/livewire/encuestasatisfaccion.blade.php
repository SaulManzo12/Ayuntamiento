<link rel="stylesheet" href="{{ asset('css/encuestas.css') }}">

<div class="navbar-glass" id="navbarGlass">
    <div class="container">
        <div class="navbar-glass-logo">✦ OPB</div>
        <div class="navbar-glass-menu">
            <a href="#">Inicio</a>
            <a href="#">Ayuntamiento</a>
            <a href="#">Trámites</a>
            <a href="#">Transparencia</a>
            <a href="#">Prensa</a>
            <a href="#">Cabildo</a>
        </div>
        <div class="navbar-glass-badge">Encuesta</div>
    </div>
</div>

<script>
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbarGlass');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>

