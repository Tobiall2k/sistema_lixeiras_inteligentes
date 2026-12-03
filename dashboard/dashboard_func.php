<?php

require_once "../class/lixeira/LixeiraDAO.php";
require_once "../class/medida_lotacao/MedidaDAO.php";

session_start();
$LixeiraDAO = new LixeiraDAO();
$MedicaoDAO = new MedicaoDAO();

$dadosLixeira = $LixeiraDAO->listar();
$dadosMedicao = $MedicaoDAO->listar();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<!-- Cabeçalho -->
    <!-- Metas -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lixeiras Inteligentes | Dashboard FUNCIONÁRIO</title>
    <link rel="icon" type="image/x-icon" href="../assets/brasao_vetor.png"> 
    <link rel="stylesheet" href="style_dashboard_func.css">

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
                <a href="ecobot.php"><img src="../assets/ecobot.png" alt="" width="40"></a>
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
        <div class="div-principal">
            <aside class="aside-mensagem">
                <h2>Painel Funcionário</h2>
                <p class="mensagem">Olá, seja bem vindo <?=$_SESSION['nome']?>!</p>
                <section class="navegacao-dash">
                    <ul>
                        <li><a href="#">Dashboard</a></li>
                        <li><a href="../lixeiras/lixeiras.php">Lixeiras</a></li>
                        <li><a href="../mapa/mapa.php">Mapa</a></li>
                        <li><a href="../historico/historico.php">Histórico</a></li>
                    </ul>
                </section>
            </aside>
            <section class="section-prin">
                <h2>Visão Geral</h2>
                <p>Acompanhe a situação das lixeiras cadastradas.</p>
                <div class="div-cards">
                    <article>
                        <span>Lixeira Cadastradas</span>
                        <p><?=count($dadosLixeira)?></p>
                    </article>
                       
                    <article>
                        <span>Dispositivo(os) Online</span>
                        <p><?=count($dadosLixeira)?></p>
                    </article>

                    <article>
                        <span>Medição(ões) realizadas</span>
                        <p><?=count($dadosMedicao)?></p>
                    </article>
                </div>
                <div class="segundo-titulo">
                    <article>
                        <h3>Monitoramento Geral</h3>
                        <p>A lotação exibida corresponde à última medição registrada.</p>
                    </article>
                </div>
                <table class="table-lixeira">
                    <thead>
                        <tr>
                            <th>ID LIXEIRA</th>
                            <th>LOCALIZAÇÃO</th>
                            <th>LOTAÇÃO</th>
                            <th>ÚLTIMA MEDIÇÃO</th>
                        </tr>
                    </thead>
                    <tbody>
                            <?php
                                foreach($dadosMedicao as $medicao){
                            ?>
                                <tr>
                                    <td><?=$medicao['id']?></td>
                                    <td><?=$medicao['endereco']?></td>
                                    <td><?=$medicao['nivel_lotacao']?>%</td>
                                    <td><?=$medicao['data_hora']?></td>
                                </tr>
                            <?php
                                }
                            ?>
                    </tbody>
                </table>
            </section>
        </div>
    </main>
</body>
</html>