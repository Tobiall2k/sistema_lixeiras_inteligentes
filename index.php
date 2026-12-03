<!DOCTYPE html>
<html lang="pt-BR">
<head>
<!-- Cabeçalho -->
    <!-- Metas -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lixeiras Inteligentes</title>
    <link rel="icon" type="image/x-icon" href="assets/brasao_vetor.png"> <!-- Favicon Prefeitura-->
    <link rel="stylesheet" href="style_index.css">

    <!-- Puglins -->
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>

</head>
<body class="corpo-pagina">
<!-- Topo da página -->
    <header class="cabecalho">
        <!-- 1º menu -->
        <nav class="menu">
            <!-- Sessão com links -->
            <section class="sessao_links">
                <a href="index.php">Página Inicial </a>|
                <a href="login/login.php">Login </a>|
                <a href="login/login.php">Dashboard </a>|
                <a href="login/login.php">Cadastrar </a>|
                <a href="login/login.php">Sobre </a>|
                <a href="login/login.php">Histórico </a>|
                <a href="login/login.php">Localizações</a>
            </section>

            <!-- Sessão com redes sociais links -->
            <section class="sessao_redes">
                <a href="https://www.instagram.com/prefeitura.nova.esperanca/?hl=pt-br"><img src="assets/insta.png" alt="" width="25"></a>
                <a href="https://www.linkedin.com/in/mateus-dutra-545a3325a/"><img src="assets/linkedin.png" alt=""  width="25"></a>
                <a href="outros/email.php"><img src="assets/telefone.png" alt=""  width="25"></a>
                <a href="https://www.youtube.com/@PrefeituraNovaEsperança-g3t"><img src="assets/youtube.png" alt=""  width="25"></a>
                <a href="outros/telefone.php"><img src="assets/email.png" alt=""  width="25"></a>
            </section>

            <!-- Sessão com IA e jogo -->
            <section class="sessao_marca">
                <a href="404.html"><img src="assets/brasao.png" alt=""  width="40"></a>
                <a href="ecobot/ecobot.php"><img src="assets/ecobot.png" alt="" width="40"></a>
                <a href="nexus/nexus.php"><img src="assets/nexus_logo.png" alt="" width="40"></a>
            </section>

        </nav>

        <!-- Faixa principal do Menu -->
        <div class="faixa">
            <img src="assets/prefeitura.png" alt="">
            <a href=""></a>
        </div>

    </header>

    <!-- Corpo da página -->
    <main>
        <!-- Primeiro bloco -->
        <section class="primeiro-bloco">
            <section class="fundo1">
                <img src="assets/fundo_bloco1.png" alt="">
            </section>
            <section class="sobreposto1">
                <h1>LIXEIRAS INTELIGENTES</h1>
                <h3>COM COLETA SELETIVA NA INDUSTRIA 4.0</h3>
                <p>Projeto sobre lixeiras inteligentes monitoradas pela prefeitura, para coleta seletiva...</p>
                <img src="assets/lixeira_vetor3.png" alt="">
            </section>
        </section>

        <!-- Segundo bloco -->
        <section class="segundo-bloco">
            <p>A coleta seletiva é essencial para preservar o meio ambiente e reduzir a poluição. Com a ajuda da tecnologia, como lixeiras inteligentes, aplicativos e inteligência artificial, é possível facilitar a separação e a reciclagem do lixo. Essas ferramentas ajudam a diminuir o desperdício e tornam o processo mais eficiente. Portanto, unir tecnologia e coleta seletiva é fundamental para construir um futuro mais limpo e sustentável.</p>
            <img src="assets/logo_projeto_social.png" alt="">
        </section>
        
        <!-- Terceiro bloco -->
        <section class="terceiro-bloco">
            <img class="background" src="assets/fundo_bloco3.png" alt="">
            <h2>Modelo de lixeira inteligente M4K20</h2>
            <model-viewer
                class="modelo3d"
                src="molde_3d/lixeira.glb"
                camera-controls
                auto-rotate
                shadow-intensity="1">
            </model-viewer>
        </section>
        
        <!-- Link model-viewer molde3d -->
        <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.4.0/model-viewer.min.js"></script>

        <!-- Titulo -->
        <div class="titulo-quarto-bloco">
            <h2>DEMAIS MODELOS DE LIXEIRAS</h2>
        </div>

        <!-- Quarto bloco -->
        <section class="quarto-bloco">
            <div class="carrosel">
                <div class="grupo">
                    <div class="card"><img src="assets/Lixeira1.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira2.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira3.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira4.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira5.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira6.png" alt=""></div>
                </div>
                <div aria-hidden class="grupo">
                    <div class="card"><img src="assets/Lixeira1.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira2.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira3.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira4.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira5.png" alt=""></div>
                    <div class="card"><img src="assets/Lixeira6.png" alt=""></div>
                </div>
            </div>
        </section>

        <section class="quinto-bloco">
            <h1>VÍDEO DO PROJETO</h1>
            <div class="video">
                <iframe width="1000" height="515" src="https://www.youtube.com/embed/4h4PcJ8AIlU?si=7PvZyz0yHElZSgbI" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </section>

        <!-- Configuração do Chatling -->
        <script>
            window.chtlConfig = {
                chatbotId: "3839983569"
            };
        </script>

        <!-- Chatling: chatbot -->
        <script
            async
            data-id="3839983569"
            id="chtl-script"
            type="text/javascript"
            src="https://chatling.ai/js/embed.js">
        </script>
    </main>
    <footer class="footer">
        <p>&copy Prefeitura de Nova Esperança - 2026</p>
        <img src="assets/brasao.png" width="80px" alt="">
        <img src="assets/Logo_de_Lixeiras_Inteligentes_Conectadas.png" width="180px" alt="">
        <img src="assets/nexus.png" width="220px" alt="">
    </footer>
</body>
</html>