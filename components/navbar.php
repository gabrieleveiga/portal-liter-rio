<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Responsiva</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
   <link rel="stylesheet" href="./styles/navbar.css">
</head>
<body>
    <header class="navbar">
        <div class="navbar-container">
            <button class="menu-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>
<a href="index.php" class="logo-link">
            <div class="navbar-logo">
                <span class="logo-icon">
                    <img src="./img/logo3.png" alt="Logotipo" />
                </span>
                </a>
                <a href="index.php" class="logo-link">
                    <span class="logo-text">
                        <img src="./img/escrita3.png" alt="Nome portal" />
                    </span>
                </a>
            </div>

            <div class="search-container">
                <input type="text" class="search-bar" placeholder="Buscar livros, autores...">
            </div>

            <nav class="nav-links" id="navLinks">
                <div class="dropdown">
                    <button class="dropdown-toggle">
                        <span>Gêneros</span> <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a href="#">Ação e Aventura</a>
                        <a href="#">Ciências Biológicas</a>
                        <a href="#">Ciências Exatas</a>
                        <a href="#">Ciências Humanas</a>
                        <a href="#">Cursos</a>
                        <a href="#">Didáticos</a>
                        <a href="#">Infantil</a>
                        <a href="#">Literatura Estrangeira</a>
                        <a href="#">Literatura Nacional</a>
                        <a href="#">Romance</a>
                    </div>
                </div>

                <div class="dropdown acessibilidade-dropdown">
                    <button class="dropdown-toggle" id="btn-acessibilidade">
                        <i class="bi bi-gear-fill"></i> <span>Acessibilidade</span>
                    </button>
                    <div class="dropdown-menu">
                        <button data-size="dark">Modo claro</button>
                        <button data-size="small">A- Diminuir texto</button>
                        <button data-size="normal">A Tamanho normal</button>
                        <button data-size="large">A+ Aumentar texto</button>
                    </div>
                </div>

                <a href="sobreNos.php">Sobre Nós</a>
                <a href="login.php" ><button class="btn-entrar" > Entrar </button></a>
            </nav>
        </div>
    </header>

    <script>
        // Menu mobile
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Dropdowns para mobile
        const dropdowns = document.querySelectorAll('.dropdown');
        
        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('.dropdown-toggle');
            
            toggle.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        });

        // Acessibilidade
        const acessibilidadeMenu = document.querySelector('.acessibilidade-dropdown .dropdown-menu');
        
        acessibilidadeMenu.addEventListener('click', (e) => {
            if (e.target.tagName === 'BUTTON') {
                const size = e.target.getAttribute('data-size');
                let fontSize;
                
                if (size === 'small') {
                    fontSize = '14px';
                } else if (size === 'normal') {
                    fontSize = '16px';
                } else if (size === 'large') {
                    fontSize = '18px';
                }
                
                document.documentElement.style.fontSize = fontSize;
            }
        });

        // Fechar menu ao clicar fora
        document.addEventListener('click', (e) => {
            if (!navLinks.contains(e.target) && e.target !== menuToggle) {
                navLinks.classList.remove('active');
                dropdowns.forEach(d => d.classList.remove('active'));
            }
        });
    </script>
</body>
</html>
