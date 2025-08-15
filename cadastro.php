<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cadastrar nova conta</title>
  <link rel="stylesheet" href="styles/login.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>

  <?php include 'components/navbar.php'; ?>

  <div class="tela-full">
    <div class="login-container">
      <div class="icon">📖</div>
      <h1>Cadastrar nova conta</h1>
      <p>Crie sua conta gratuita e aproveite nossa biblioteca</p>

      <form>

      <label for="profile-pic" class="custom-file-label">Foto de perfil</label>


<label for="profile-pic" class="image-upload-container">
  <input type="file" id="profile-pic" accept="image/*" onchange="previewImage(event)">
  <div id="image-preview" class="profile-pic-preview">
    <span class="placeholder-icon"><i class="bi bi-person-up"></i></span>
    <img id="preview" src="" alt="Prévia da imagem">
  </div>
</label>



        <label for="name">Nome completo</label>
<input type="text" id="name" placeholder="Digite seu nome" required>


        <label for="email">E-mail</label>
        <input type="email" id="email" placeholder="Digite seu e-mail" required>

        <label for="senha">Senha</label>
        <div class="password-container">
          <input type="password" id="senha" placeholder="Digite sua senha" required>
          <span class="toggle-visibility" onclick="togglePassword('senha', this)">
            <i class="bi bi-eye"></i>
          </span>
        </div>

        <label for="confirmar">Confirme a senha</label>
        <div class="password-container">
          <input type="password" id="confirmar" placeholder="Confirme sua senha" required>
          <span class="toggle-visibility" onclick="togglePassword('confirmar', this)">
            <i class="bi bi-eye"></i>
          </span>
        </div>

     <div class="checkbox-container">
  <input type="checkbox" id="autor" name="autor">
  <label for="autor">Sou autor e desejo publicar meus livros!</label>
</div>


     <div class="checkbox-termos">
  <input type="checkbox" id="termos" name="termos">
  <label for="termos">Eu aceito os   <a href="termos.php"> termos de uso </a> e reconheço que a plataforma não se responsabiliza por casos de plágio que possam ocorrer 
    dentro ou fora da plataforma.</label>
</div>


       <button type="submit" id="submitBtn" disabled class="disabled">Cadastrar</button>

      </form>

      <div class="register">
        Já tem uma conta? <a href="login.php">Entrar aqui</a>
      </div>

      <div class="footer-links">
        <a href="termos.php">Termos de Uso</a> • <a href="#">Política de Privacidade</a>
      </div>
    </div>
  </div>

 <script>
  function togglePassword(inputId, el) {
    const passwordInput = document.getElementById(inputId);
    const icon = el.querySelector("i");
    const isPassword = passwordInput.type === "password";
    passwordInput.type = isPassword ? "text" : "password";
    icon.classList.toggle("bi-eye");
    icon.classList.toggle("bi-eye-slash");
  }

  function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById("preview");
    const icon = document.querySelector(".placeholder-icon");

    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = "block";
        icon.style.display = "none";
      };
      reader.readAsDataURL(file);
    }
  }

 
  function validarCampos() {
    const nome = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const senha = document.getElementById("senha").value.trim();
    const confirmar = document.getElementById("confirmar").value.trim();
    const termos = document.getElementById("termos").checked;
    const botao = document.getElementById("submitBtn");

    const camposPreenchidos = nome && email && senha && confirmar;
    const senhasIguais = senha === confirmar;

    if (camposPreenchidos && senhasIguais && termos) {
      botao.disabled = false;
      botao.classList.remove("disabled");
    } else {
      botao.disabled = true;
      botao.classList.add("disabled");
    }
  }

 
  window.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("#name, #email, #senha, #confirmar").forEach((el) => {
      el.addEventListener("input", validarCampos);
    });
    document.getElementById("termos").addEventListener("change", validarCampos);
  });
</script>




</body>
</html>
