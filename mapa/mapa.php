<?php

require_once "../class/lixeira/lixeiraDAO.php";

$LixeiraDAO = new LixeiraDAO();
$lixeiras = $LixeiraDAO->listar();

session_start();

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<!-- Cabeçalho -->
    <!-- Metas -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lixeiras Inteligentes | Mapa</title>
    <link rel="icon" type="image/x-icon" href="../assets/brasao_vetor.png"> 
    <link rel="stylesheet" href="style_mapa.css">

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
                <a href="../index.php">Página Inicial </a>|
                <a href="../dashboard/dashboard_func.php">Dashboard </a>|
                <a href="../404.html">Sobre </a>|
                <a href="../historico/historico.php">Histórico </a>|
                <a href="../mapa/mapa.php">Localizações</a>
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
        <section class="section-titulo">
            <div class="titulo">
                <h2>Mapa Lixeiras</h2>
                <p>Visualize a posição de cada lixeira.</p>
            </div>
            <div class="voltar">
                <?php
                        if ($_SESSION['tipo_acesso'] == "adm"){
                    ?>
                        <a href="../dashboard/dashboard_admin.php">Voltar</a>
                    <?php
                        } else {
                    ?>
                        <a href="../dashboard/dashboard_func.php">Voltar</a>
                    <?php
                        }
                    ?>
            </div>
        </section>
        <section class="caixa">
            <article class="mapa-container">
                <div id="mapa"></div>
            </article>
        </section>
        <script>
            const mapa = L.map('mapa').setView(
                [-21.0, -47.0],
                13
            );

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                {
                    attribution: '&copy; OpenStreetMap'
                }
            ).addTo(mapa);
        </script>

        <script>
            const lixeiras = <?= json_encode($lixeiras) ?>;

            lixeiras.forEach(lixeira => {

                L.marker([
                    parseFloat(lixeira.latitude),
                    parseFloat(lixeira.longitude)
                ])
                .addTo(mapa)
                .bindPopup("Lixeira: " + lixeira.id_lixeira);

            });
    </script>
    </main>
</body>
</html>