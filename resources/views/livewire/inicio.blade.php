<!--Coneccion del css y del js -->
<link rel="stylesheet" href="{{ asset('css/inicio.css') }}">
<script src="{{ asset('js/inicio.js') }}" defer></script>

<body>

<!--Header menu -->
<header class="header">
  
  <!-- Menú horizontal existente -->
  <div class="btmenu">
    <!-- tus botones actuales -->
  </div>

  <!-- ===== CUADRADOS VERTICALES ===== -->
  <div class="header-right-boxes">
    
    <!-- Cuadro 1 - Gaceta -->
    <a href="/gaceta" class="header-box">
      <span class="header-box-icon">📰</span>
      <span class="header-box-text">Gaceta</span>
    </a>

    <!-- Cuadro 2 - Trámites -->
    <a href="/tramites" class="header-box">
      <span class="header-box-icon">📋</span>
      <span class="header-box-text">Trámites</span>
    </a>

    <!-- Cuadro 3 - Contacto -->
    <a href="/contacto" class="header-box">
      <span class="header-box-icon">📞</span>
      <span class="header-box-text">Contacto</span>
    </a>

    <!-- Cuadro 4 - Encuesta -->
    <a href="/encuesta" class="header-box">
      <span class="header-box-icon">📊</span>
      <span class="header-box-text">Encuesta</span>
    </a>

  </div>

  <div class="btmenu">
    <!-- Dropdown: Ayuntamiento -->
    <div class="dropdown" data-dropdown>
      <button class="dropdown-trigger">Ayuntamiento</button>
      <div class="dropdown-menu">
        <div class="dropdown-title">Gobierno</div>

        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">🏛️</span>
          <span>Consulta publica</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">👥</span>
          <span>ordenamientos municipales</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">📊</span>
          <span>Encuestas de satisfaccion</span>
        </a>
        <div class="dropdown-divider"></div>
        <div class="dropdown-title">Dependencias</div>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">🏢</span>
          <span>Gestion documental</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">⚖️</span>
          <span>Organigrama</span>
        </a>


      </div>
    </div>

    <!-- Dropdown: Trámites y servicios -->
    <div class="dropdown" data-dropdown>
      <button class="dropdown-trigger">Trámites y servicios</button>
      <div class="dropdown-menu">
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">📄</span>
          <span>Licencias digitales</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">📋</span>
          <span>Registro Civil</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">🏠</span>
          <span>Catastro</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">🗑️</span>
          <span>Recolección</span>
        </a>
        <div class="dropdown-divider"></div>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">💰</span>
          <span>ISABI</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">💧</span>
          <span>Saneamiento</span>
        </a>
      </div>
    </div>

    <!-- Dropdown: Transparencia -->
    <div class="dropdown" data-dropdown>
      <button class="dropdown-trigger">Transparencia</button>
      <div class="dropdown-menu">
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">📜</span>
          <span>Gaceta municipal</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">📊</span>
          <span>Informes</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">🔍</span>
          <span>DECLARANET</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">💰</span>
          <span>Presupuesto</span>
        </a>
      </div>
    </div>

    <!-- Dropdown: Prensa (con subcategorías) -->
    <div class="dropdown" data-dropdown>
      <button class="dropdown-trigger">Prensa</button>
      <div class="dropdown-menu">
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon"></span>
          <span>Comunicados</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon"></span>
          <span>Galería</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon"></span>
          <span>Videos</span>
        </a>
        <a href="#" class="dropdown-item">
          <span class="dropdown-icon">
            
          </span>
          <span>Boletines</span>
        </a>
      </div>
    </div>

    <!-- Botón simple sin dropdown -->
    <a href="Cabildo"><button>Cabildo</button></a>
  </div>
</header>



<!-- Contenido / contenedores -->
<div class="contenedores">

  <a class="grid-item turismo"><h3></h3></a>
  <a class="grid-item planmu"></a>
  <a class="grid-item desarrollo" href="https://www.opb.gob.mx/portal/?page_id=20763" target="_blank" rel="noopener noreferrer">></a>    
  <a class="grid-item licencias"></a>
  <a class="grid-item registroc"></a>
  <a class="grid-item catastro"></a>
  <a class="grid-item recoleccion"></a>
  <a class="grid-item mejora"></a>
  <a class="grid-item isabi" href="https://isabi.opb.gob.mx/login" target="_blank" rel="noopener noreferrer"></a>
  <a class="grid-item saneamiento"></a>
  <a class="grid-item ingresos"></a>
  <a class="grid-item avisode"><h3></h3></a>

  <!-- Slider de programas -->
<a class="grid-item prog">
  <div class="slider">
    <div class="slides">
      <div class="slide" style="background-image:url('/img_inicio/prog1.png')"></div>
      <div class="slide" style="background-image:url('/img_inicio/prog2.jpeg')"></div>
      <div class="slide" style="background-image:url('/img_inicio/prog3.png')"></div>
    </div>
    <button type="button" class="nav prev">&#8249;</button>
    <button type="button" class="nav next">&#8250;</button>
    <div class="slider-dots"></div>  <!-- ← agregar esto -->
  </div>
</a>

<!-- Slider de convocatorias -->
<a class="grid-item convocatorias">
  <div class="slider">
    <div class="slides">
      <div class="slide" style="background-image:url('/img_inicio/conv1.jpg')"></div>
      <div class="slide" style="background-image:url('/img_inicio/conv2.jpg')"></div>
      <div class="slide" style="background-image:url('/img_inicio/conv3.jpg')"></div>
    </div>
    <button type="button" class="nav prev">&#8249;</button>
    <button type="button" class="nav next">&#8250;</button>
    <div class="slider-dots"></div>  <!-- ← agregar esto -->
  </div>
</a>
 

  <a class="grid-item gaceta"><h3>Gaceta municipal</h3></a>
  <a class="grid-item informes"><h3>Informes municipales</h3></a>
  <a class="grid-item sentre"><h3>SENTRE</h3></a>
  <a class="grid-item declaranet"><h3>DECLARANET</h3></a>




  <!-- Slider de noticias -->
<a class="grid-item noticias">
  <div class="slider">
    <div class="slides">
      <div class="slide" style="background-image:url('/img_inicio/Banner_cocodrilos-1161x694.jpg')"></div>
      <div class="slide" style="background-image:url('/img_inicio/peritos_2026.jpeg')"></div>
      <div class="slide" style="background-image:url('/img_inicio/Consultas.jpeg')"></div>
      <!-- Añade más slides aquí -->
    </div>
    <button type="button" class="nav prev">&#8249;</button>
    <button type="button" class="nav next">&#8250;</button>
    <div class="slider-dots"></div>
  </div>
</a>




  <a class="grid-item prosp"><h3></h3></a>
  <a class="grid-item bienestar"><h3></h3></a>
  <a class="grid-item ordenamiento"><h3></h3></a>
  <a class="grid-item gobierno"></a>
  <a class="grid-item accesibilidad"> </a>
  <a class="grid-item calen"><h3>Calendario</h3></a>
  <a class="grid-item yt"><h3>YouTube</h3></a>
  <a class="grid-item face"><h3>Facebook</h3></a>

</div>



<script src="script.js"></script>
</body>
</html>