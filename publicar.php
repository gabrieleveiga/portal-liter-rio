<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Publicar Livro</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="styles/publicar.css" />
</head>

<body>
  <?php include 'components/navbar.php'; ?>

  <main class="tela-full">
    <section class="container" aria-labelledby="form-title">
      <?php if (isset($_GET['sucesso'])): ?>
        <div id="toast" class="toast show">📚 Livro publicado com sucesso!</div>
      <?php endif; ?>

      <form class="form-livro" action="salvar_livro.php" method="POST" enctype="multipart/form-data" autocomplete="on" novalidate>
        <h2 id="form-title"><i class="bi bi-upload"></i> Publicar Livro</h2>

        <div class="linha-campos">
          <div class="campo">
            <label for="titulo"><i class="bi bi-book"></i> Título</label>
            <input type="text" id="titulo" name="titulo" required autocomplete="title" />
          </div>

          <div class="campo">
            <label for="autor"><i class="bi bi-person"></i> Autor</label>
            <input type="text" id="autor" name="autor" required autocomplete="name" />
          </div>
        </div>

        <div class="campo">
          <label for="genero"><i class="bi bi-tags"></i> Gênero</label>
          <select id="genero" name="genero" required>
            <option disabled selected>Selecione</option>
            <option value="romance">Romance</option>
            <option value="ficcao">Ficção</option>
            <option value="drama">Drama</option>
            <option value="comedia">Comédia</option>
            <option value="acao">Ação</option>
            <option value="infantil">Infantil</option>
          </select>
        </div>

        <div class="campo">
          <label for="sinopse"><i class="bi bi-card-text"></i> Sinopse</label>
          <textarea id="sinopse" name="sinopse" rows="4" required></textarea>
        </div>

        <div class="linha-campos">
          <div class="campo">
            <label><i class="bi bi-image"></i> Capa do Livro (JPG/PNG)</label>
            <input type="file" id="capa" name="capa" accept="image/png, image/jpeg" required hidden />
            <label for="capa" class="custom-file-label">
              <i class="bi bi-upload"></i> Selecionar Imagem
            </label>

            <div id="preview-container">
              <img id="preview" src="#" alt="Prévia da Capa" style="display:none;" />
            </div>
          </div>

          <div class="campo">
            <label><i class="bi bi-file-earmark-arrow-up"></i> Arquivo PDF</label>
            <input type="file" id="arquivo" name="arquivo" accept=".pdf" required hidden />
            <label for="arquivo" class="custom-file-label">
              <i class="bi bi-upload"></i> Enviar PDF
            </label>
          </div>

          <div class="campo">
            <label><i class="bi bi-volume-up"></i> Audiobook (MP3)</label>
            <input type="file" id="audiobook" name="audiobook" accept=".mp3" hidden />
            <label for="audiobook" class="custom-file-label">
              <i class="bi bi-upload"></i> Enviar Audiobook
            </label>
          </div>
        </div>

        <div class="botao-centralizado">
          <button type="submit"><i class="bi bi-check-circle"></i> Publicar</button>
        </div>
      </form>
    </section>
  </main>

  <script>
    const inputCapa = document.getElementById('capa');
    const preview = document.getElementById('preview');

    inputCapa.addEventListener('change', () => {
      const file = inputCapa.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = e => {
          preview.src = e.target.result;
          preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
      } else {
        preview.src = '#';
        preview.style.display = 'none';
      }
    });
  </script>
</body>
</html>
