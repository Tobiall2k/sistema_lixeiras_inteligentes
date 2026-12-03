<!DOCTYPE html>
<html lang="pt-BR">
<head>
<!-- Cabeçalho -->
    <!-- Metas -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lixeiras Inteligentes</title>
    <link rel="icon" type="image/x-icon" href="../assets/brasao_vetor.png"> 
    <link rel="stylesheet" href="style_ecobot.css">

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
    <main>
        <div class="primeiro-bloco">
            <div class="titulo">
                <img src="../assets/tipografia_ecobo.png" alt="" width="60%">
            </div>
            <div class="imagens_paragrafo">
                <img src="../assets/ecobot_cartoon.png" alt="">
                <div>
                    <p> O Ecobô é o agente de Inteligência Artificial da Prefeitura de Nova Esperança, desenvolvido para aproximar a população das iniciativas de coleta seletiva e sustentabilidade. Por meio de orientações rápidas e acessíveis, auxilia os cidadãos no uso das lixeiras inteligentes, na separação correta dos resíduos e na conscientização ambiental.</p>
                    <p> Mais do que um assistente virtual, o Ecobô representa a união entre tecnologia, educação ambiental e cidadania, incentivando práticas sustentáveis e contribuindo para uma cidade mais limpa, inteligente e sustentável.</p>
                </div>
            </div>
        </div>
        <div class="segundo-bloco">
            <model-viewer
                class="modelo3d"
                src="../molde_3d/EcoBot.glb"
                camera-controls
                auto-rotate
                shadow-intensity="1">

            </model-viewer>
        <!-- Link model-viewer molde3d -->
        <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.4.0/model-viewer.min.js"></script>
        </div>
    </main>
    <footer class="footer">
        <p>&copy Prefeitura de Nova Esperança - 2026</p>
        <img src="../assets/brasao.png" width="80px" alt="">
        <img src="../assets/Logo_de_Lixeiras_Inteligentes_Conectadas.png" width="180px" alt="">
        <img src="../assets/nexus.png" width="220px" alt="">
    </footer>
</body>
</html>