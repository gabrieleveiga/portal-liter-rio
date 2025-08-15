<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Literário</title>
  <link rel="stylesheet" href="styles/style.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>
<body>
  
<?php include 'components/navbar.php'; ?>


  <section class="banner">
    <div class="banner-content">
      <h1>Descubra o Mundo da <br><strong>Literatura Livre</strong></h1>
      <p>Explore milhares de obras clássicas de domínio público, publique suas próprias criações e conecte-se com uma comunidade apaixonada por literatura.</p>
      <div class="banner-buttons">
        <button class="btn-destaque">Explorar Catálogo</button>
        <a href="publicar.php" > <button class="btn-secundario">Publicar Obra</button></a>
      </div>
      <div class="banner-estatisticas">
        <div>
          <span class="icon"><i class="bi bi-book-half"></i></span>
          <strong>5.000+</strong><br>Livros
        </div>
        <div>
          <span class="icon"><i class="bi bi-people"></i></span>
          <strong>10.000+</strong><br>Usuários
        </div>
        <div>
          <span class="icon"><i class="bi bi-cloud-arrow-down"></i></span>
          <strong>50.000+</strong><br>Downloads
        </div>
      </div>
    </div>

    <div class="banner-card">
     <div class="livro-capa">
  <img src="img/domCasmurro.webp" alt="Capa do livro Dom Casmurro" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
</div>

      <div class="livro-info">
        <h3>Dom Casmurro</h3>
        <p class="autor">Machado de Assis</p>
        <div class="avaliacao">⭐⭐⭐⭐⭐ 4.8</div>
        <p class="descricao">"Uma obra-prima da literatura brasileira que explora os ciúmes e a natureza humana através da 
            narrativa envolvente de Bentinho."</p>
      </div>
    </div>
  </section>

  <section class="catalog-container" id="catalogo" class="catalog-container">
  <div class="catalog-header">
  <div class="custom-select">
  <div class="custom-select-toggle"><i class="bi bi-funnel"></i> Ordenar por título</div>
  <ul class="custom-select-menu">
    <li data-value="titulo"><i class="bi bi-funnel"></i> Ordenar por título</li>
    <li data-value="autor"><i class="bi bi-funnel"></i> Ordenar por autor</li>
    <li data-value="avaliacao"><i class="bi bi-funnel"></i> Ordenar por avaliação</li>
  </ul>
</div>

<span class="count">8 livros encontrados</span>
 
</div>

    
  </div>

  <div class="book-grid">
  <a href="detalheLivro.php" class="book-card-link">
    <div class="book-card">
      <div class="book-image-wrapper">
        <img src="img/domCasmurro.webp" alt="Capa Dom Casmurro" />
        <span class="book-genre-label">Literatura Nacional</span>
      </div>
      <div class="book-info">
        <h3 class="book-title">Dom Casmurro </h3>
        <p class="book-author">por Machado de Assis</p>
        <div class="book-stats">
          <div class="book-rating">⭐ 4.7 <span>(2156)</span></div>
          <div>96 páginas</div>
        </div>
      </div>
    </div>
  </a>

  
    <div class="book-card">
      <div class="book-image-wrapper">
        <img src="img/divina.jpg" alt="Capa Alice" />
        <span class="book-genre-label">Literatura Estrangeira</span>
      </div>
      <div class="book-info">
        <h3 class="book-title">A Divina Comédia</h3>
        <p class="book-author">por Dante Alighieri</p>
        <div class="book-stats">
          <div class="book-rating">⭐ 4.4 <span>(2987)</span></div>
          <div>200 páginas</div>
        </div>
      </div>
    </div>

  

    <div class="book-card">
      <div class="book-image-wrapper">
        <img src="img/cortico.jpg" alt="Capa Alice" />
        <span class="book-genre-label">Literatura Nacional</span>
      </div>
      <div class="book-info">
        <h3 class="book-title">O Cortiço</h3>
        <p class="book-author">por Aluísio Azevedo</p>
        <div class="book-stats">
          <div class="book-rating">⭐ 4.4 <span>(2987)</span></div>
          <div>200 páginas</div>
        </div>
      </div>
    </div>

    <div class="book-card">
      <div class="book-image-wrapper">
        <img src="img/alicePais.webp" alt="Capa Alice" />
        <span class="book-genre-label">Infantil</span>
      </div>
      <div class="book-info">
        <h3 class="book-title">As Aventuras de Alice no País das Maravilhas</h3>
        <p class="book-author">por Lewis Carroll</p>
        <div class="book-stats">
          <div class="book-rating">⭐ 4.4 <span>(2987)</span></div>
          <div>200 páginas</div>
        </div>
      </div>
    </div>

    <div class="book-card">
      <div class="book-image-wrapper">
        <img src="img/metamorfose.jpg" alt="Capa Alice" />
        <span class="book-genre-label">Literatura Estrangeira</span>
      </div>
      <div class="book-info">
        <h3 class="book-title">A Metamorfose</h3>
        <p class="book-author">por Franz Kafka</p>
        <div class="book-stats">
          <div class="book-rating">⭐ 4.4 <span>(2987)</span></div>
          <div>200 páginas</div>
        </div>
      </div>
    </div>

    <div class="book-card">
      <div class="book-image-wrapper">
        <img src="img/sapo.jpg" alt="Capa Alice" />
        <span class="book-genre-label">Infantil</span>
      </div>
      <div class="book-info">
        <h3 class="book-title">Pula Pra Cá, Pula Pra Lá!</h3>
        <p class="book-author">por Jane Prado</p>
        <div class="book-stats">
          <div class="book-rating">⭐ 4.4 <span>(2987)</span></div>
          <div>200 páginas</div>
        </div>
      </div>
    </div>


    <div class="book-card">
      <div class="book-image-wrapper">
        <img src="img/1984.jpg" alt="Capa Alice" />
        <span class="book-genre-label">Ficção Científica</span>
      </div>
      <div class="book-info">
        <h3 class="book-title">1984</h3>
        <p class="book-author">por George Orwell</p>
        <div class="book-stats">
          <div class="book-rating">⭐ 4.4 <span>(2987)</span></div>
          <div>200 páginas</div>
        </div>
      </div>
    </div>


    <div class="book-card">
      <div class="book-image-wrapper">
        <img src="img/memorias.jpg" alt="Capa Alice" />
        <span class="book-genre-label">Literatura Nacional</span>
      </div>
      <div class="book-info">
        <h3 class="book-title">Memórias Póstumas de Brás Cubas</h3>
        <p class="book-author">por Machado de Assis</p>
        <div class="book-stats">
          <div class="book-rating">⭐ 4.4 <span>(2987)</span></div>
          <div>200 páginas</div>
        </div>
      </div>
    </div>



  </div>
</section>


    <script>
  document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.querySelector(".custom-select-toggle");
  const customSelect = document.querySelector(".custom-select");

  toggle.addEventListener("click", function (e) {
    e.stopPropagation();
    customSelect.classList.toggle("open");
  });

  window.addEventListener("click", function (e) {
    if (!customSelect.contains(e.target)) {
      customSelect.classList.remove("open");
    }
  });

  document.querySelectorAll(".custom-select-menu li").forEach(item => {
    item.addEventListener("click", function () {
      
      toggle.innerHTML = this.innerHTML;
      customSelect.classList.remove("open");
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
    const botao = document.querySelector(".btn-destaque");
    const secaoCatalogo = document.getElementById("catalogo");

    botao.addEventListener("click", function () {
      secaoCatalogo.scrollIntoView({ behavior: "smooth" });
    });
  });

</script>



  <?php include 'components/footer.php'; ?>

  
</body>
</html>
