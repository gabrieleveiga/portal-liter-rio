<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Entrar na sua conta</title>
    <link rel="stylesheet" href="styles/login.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
 
<body>

  <?php include 'components/navbar.php'; ?>

  <div class="tela-full">
 
  <div class="login-container">
    <div class="icon">📖</div>
    <h1>Entrar na sua conta</h1>
    <p>Acesse sua biblioteca pessoal</p>

    <form>
      <label for="email">E-mail</label>
      <input type="email" id="email" placeholder="Digite seu E-mail" required>

      <label for="password">Senha</label>
      <div class="password-container">
        <input type="password" id="password" placeholder="Digite sua senha" required>
        <span class="toggle-visibility" onclick="togglePassword()"><i class="bi bi-eye"></i></span>
      </div>

      <button type="submit">Entrar</button>
    </form>

    <div class="register">
      Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a>
    </div>

    <div class="footer-links">
      <a href="termos.php">Termos de Uso</a> • <a href="#">Política de Privacidade</a>
    </div>
  </div>

  <script>

    function togglePassword() {
    const passwordInput = document.getElementById("password");
    const icon = document.querySelector(".toggle-visibility i");

    const isPassword = passwordInput.type === "password";
    passwordInput.type = isPassword ? "text" : "password";

    icon.classList.toggle("bi-eye");
    icon.classList.toggle("bi-eye-slash");
  }
  </script>

  

</div>


</body>
</html>
