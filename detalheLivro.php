<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detalhes do Livro</title>

  <link rel="stylesheet" href="styles/detalheLivro.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

</head>
<body>

<?php include 'components/navbar.php'; ?>

  <main class="detalhes-container">
    <a href="index.php" class="voltar"><i class="bi bi-caret-left-fill"></i>Voltar ao catálogo</a>

    <div class="detalhes-content">
      <!-- CAPA -->
      <div class="livro-capa">
        <img src="img/domcasmurro.webp" alt="Capa do Livro" />
        <div class="avaliacao">
          ⭐ <strong>4.8</strong> (1247 avaliações)  
        <button class="btn-favoritar" aria-label="Favoritar livro">
  <i class="bi bi-heart"></i>
</button>

        </div>

     <a href="pdf/domCasmurro.pdf">  <button class="btn-pdf"><i class="bi bi-cloud-arrow-down"></i> Download PDF</button></a> 
        <button class="btn-audio"><i class="bi bi-volume-up"></i> Ouvir Audiobook</button>
       

      </div>

      <!-- INFORMAÇÕES -->
      <div class="livro-info">
        <span class="tag-genero">Literatura Nacional</span>
        <div class="titulo-favorito">
          <h1>Dom Casmurro</h1>
          
        </div>
        <p class="autor">por Machado de Assis</p>

        <div class="info-extra">
          <div><strong>Ano</strong><br>1899</div>
          <div><strong>Editora</strong><br>Garnier</div>
          <div><strong>Páginas</strong><br>256</div>
          <div><strong>Gênero</strong><br>Clássicos</div>
        </div>

        <h3>Sinopse</h3>

        <div class="container">
        <p>Dom Casmurro, de Machado de Assis, é a história de Bentinho, um homem que, ao relembrar sua juventude, 
            revive seu amor por Capitu, sua vizinha e amiga de infância. </p>
        <div class="conteudo-escondido" style="display: none;">
        <p>Ao longo do romance, Bentinho narra suas memórias, mas é tomado por dúvidas sobre a fidelidade de Capitu, suspeitando que ela o tenha traído com seu melhor amigo, Escobar.
        A obra explora temas como ciúmes, desconfiança e a complexidade das relações humanas, deixando em aberto o verdadeiro motivo da dor do narrador e convidando o leitor a
        interpretar os fatos de forma subjetiva.</p>
        </p>
  </div>
  

        <a href="#" class="ver-mais-link">Ver mais</a>

</div>


<form class="comentario-form" action="#" method="post">   

<label for="avaliacao">Sua avaliação</label>
  <div class="star-rating">
  <i class="bx bx-star" data-value="1"></i>
  <i class="bx bx-star" data-value="2"></i>
  <i class="bx bx-star" data-value="3"></i>
  <i class="bx bx-star" data-value="4"></i>
  <i class="bx bx-star" data-value="5"></i>
  <input type="hidden" name="avaliacao" id="avaliacao" value="0">
</div>
  <label for="comentario">Seu comentário</label>
  <textarea id="comentario" name="comentario" placeholder="Escreva sua opinião sobre o livro..." rows="4" required></textarea>

  <button type="submit" class="btn-comentar"><i class="bi bi-chat-dots"></i> Enviar comentário</button>
</form>


      </div>
    </div>

    <!-- FÓRUM -->
    <section class="forum">
      <h3> <i class="bi bi-chat-right-quote-fill"></i>  Fórum de Discussão</h3>

      <div class="comentario">
        <div class="user-icon">M</div>
        <div>
          <strong>Maria Silva</strong> ⭐⭐⭐⭐⭐
          <p>Uma obra-prima da literatura brasileira! A narrativa de Machado é simplesmente genial.</p>
          <small>09/02/2024, 21:00</small>
        </div>
      </div>

      <div class="comentario">
        <div class="user-icon">J</div>
        <div>
          <strong>João Santos</strong> ⭐⭐⭐⭐⭐
          <p>Capitu traiu ou não traiu? Essa é a questão que fica na mente do leitor.</p>
          <small>07/02/2024, 21:00</small>
        </div>
      </div>
    </section>
  </main>

  <?php include 'components/footer.php'; ?>

  <script>
  document.querySelector('.ver-mais-link').addEventListener('click', function(event) {
    event.preventDefault(); 
    const conteudoEscondido = document.querySelector('.conteudo-escondido');

    if (conteudoEscondido.style.display === 'none' || conteudoEscondido.style.display === '') {
      conteudoEscondido.style.display = 'block';
      this.textContent = 'Ver menos';
    } else {
      conteudoEscondido.style.display = 'none';
      this.textContent = 'Ver mais';
    }
  });
</script>

<script>
  const stars = document.querySelectorAll('.star-rating i');
  const ratingInput = document.getElementById('avaliacao');

  stars.forEach(star => {
    star.addEventListener('click', () => {
      const rating = parseInt(star.getAttribute('data-value'));
      ratingInput.value = rating;

      stars.forEach((s, index) => {
        s.classList.toggle('active', index < rating);
      });
    });
  });
</script>

<script>
  document.querySelectorAll('.btn-favoritar').forEach(btn => {
    btn.addEventListener('click', function () {
      this.classList.toggle('favorited');
      const icon = this.querySelector('i');
      if (this.classList.contains('favorited')) {
        icon.classList.remove('bx-heart');
        icon.classList.add('bxs-heart'); // coração preenchido
      } else {
        icon.classList.remove('bxs-heart');
        icon.classList.add('bx-heart'); // coração vazio
      }
    });
  });
</script>

</body>
</html>
