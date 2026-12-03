<!DOCTYPE html>
<html lang="pt-BR">
<head>
<!-- Cabeçalho -->
    <!-- Metas -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lixeiras Inteligentes | Telefone</title>
    <link rel="icon" type="image/x-icon" href="../assets/brasao_vetor.png"> 
    <link rel="stylesheet" href="style_login.css">

    <!-- Configuração do Chatling -->
        <script>
         window.chtlConfig = 
         { chatbotId: "3839983569" } 
        </script>

        <!-- Chatling: chatbot -->
        <script
            async
            data-id="3839983569"
            id="chtl-script"
            type="text/javascript"
            src="https://chatling.ai/js/embed.js">
        </script>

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
                <a href="../login/login.php">Login </a>|
                <a href="../login/login.php">Dashboard </a>|
                <a href="../login/login.php">Cadastrar </a>|
                <a href="../login/login.php">Sobre </a>|
                <a href="../login/login.php">Histórico </a>|
                <a href="../login/login.php">Localizações</a>
            </section>

            <!-- Sessão com redes sociais links -->
            <section class="sessao_redes">
                <a href="https://www.instagram.com/prefeitura.nova.esperanca/?hl=pt-br"><img src="../assets/insta.png" alt="" width="25"></a>
                <a href="https://www.linkedin.com/in/mateus-dutra-545a3325a/"><img src="../assets/linkedin.png" alt=""  width="25"></a>
                <a href="../outros/telefone.php"><img src="../assets/telefone.png" alt=""  width="25"></a>
                <a href="https://www.youtube.com/@PrefeituraNovaEsperança-g3t"><img src="../assets/youtube.png" alt=""  width="25"></a>
                <a href="../outros/email.php"><img src="../assets/email.png" alt=""  width="25"></a>
            </section>

            <!-- Sessão com IA e jogo -->
            <section class="sessao_marca">
                <a href="../404.html"><img src="../assets/brasao.png" alt=""  width="40"></a>
                <a href="../ecobot/ecobot.php"><img src="../assets/ecobot.png" alt="" width="40"></a>
                <a href="../nexus/nexus.php"><img src="../assets/nexus_logo.png" alt="" width="40"></a>
            </section>

        </nav>

        <!-- Faixa principal do Menu -->
        <div class="faixa">
            <img src="../assets/prefeitura.png" alt="">
            <a href=""></a>
        </div>

    </header>
    <main class="principal">
        <div class="cartao">
            <aside class="aside-second">
                <h2>Bem-vindo de volta</h2>
                <p>Pequenos gestos, grandes mudanças: descarte com consciência.</p>
                <img src="../assets/logo_projeto_social.png" alt="">
            </aside>
            <section class="section-principal">
                    <h2>LOGIN</h2>
                    <form action="processa_login.php" method="POST" class="form">

                        <input type="text" name="email" id="email" class="user" placeholder="E-mail" required>
                        <br>
                        <br>

                        <input type="password" name="senha" id="senha" class="senha" placeholder=" Senha" required>
                        <br>
                        <br>


                        <button type="submit">Fazer Login</button>

                        <div class="divisao">
                            <span>ou</span>
                        </div>

                        <div class="google-login">
                            <img src="../assets/gugu.png" alt="">
                            <p>Continuar com  o Google</p>
                        </div>

                    </form>
            </section>
        </div>
    </main>
    <footer class="footer">
        <p>&copy Prefeitura de Nova Esperança - 2026</p>
    </footer>
</body>
</html>