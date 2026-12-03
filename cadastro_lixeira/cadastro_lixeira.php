<?php

require_once '../class/lixeira/LixeiraDAO.php';
$lixeiraDao = new LixeiraDAO();

$dadosLixeira = $lixeiraDao->listar();

session_start();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<!-- Cabeçalho -->
    <!-- Metas -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lixeiras Inteligentes | Cadastro Lixeira</title>
    <link rel="icon" type="image/x-icon" href="../assets/brasao_vetor.png"> 
    <link rel="stylesheet" href="style_cadastro_lixeira.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

</head>
<body class="corpo-pagina">
<!-- Topo da página -->
    <header class="cabecalho">
        <!-- 1º menu -->
        <nav class="menu">
            <!-- Sessão com links -->
            <section class="sessao_links">
                <a href="../index.php">Página Inicial </a>|
                <a href="../login/login.php">Login </a>|
                <a href="../dashboard/dashboard_admin.php">Dashboard </a>|
                <a href="../cadastro_lixeira/cadastro_lixeira.php">Cadastrar Lixeira</a>|
                <a href="../cadastro_usuario/cadastro_usuario.php">Cadastrar Usuário </a>|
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
        <div class="div-principal">
            <section class='section-principal'>
                <section class="section-form">
                    <h2>Cadastrar Lixeira</h2>
                    <p>Informe os dados de identificação e localização.</p>
                    <form class="form" action="processa_cadastro.php" method="POST">
                        <label for="endereco">Endereço</label>
                        <br>
                        <input type="text" name="endereco" id="endereco" required>
                        <section class="duplo">
                            <article>
                                <label for="longitude" class="duplo-input">Longitude</label>
                                <br>
                                <input type="text" name="longitude" id="longitude" required>
                            </article>
                            <article>
                                <label for="latitude" class="duplo-input">Latitude</label>
                                <br>
                                <input type="text" name="latitude" id="latitude" required>
                            </article>
                        </section>
                        <label for="modeloSensor">Modelo do Sensor</label>
                        <br>
                        <input type="text" name="modeloSensor" id="modeloSensor" required>
                        <button type="submit">Cadastrar</button>
                    </form>
                </section>
                <section class="section-table">
                        <h2>Lixeiras Cadastradas</h2>
                        <p>Veja todas as lixeiras cadastradas no sistema.</p>
                        <table class="table-lixeira">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>ENDEREÇO</th>
                                    <th>LONGITUDE</th>
                                    <th>LATITUDE</th>
                                    <th>MODELO SENSOR</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    foreach($dadosLixeira as $informacoes){

                                ?>
                                    <tr>
                                        <td><?=$informacoes['id']?></td>
                                        <td><?=$informacoes['endereco']?></td>
                                        <td><?=$informacoes['longitude']?></td>
                                        <td><?=$informacoes['latitude']?></td>
                                        <td><?=$informacoes['modelo_sensor']?></td>
                                    </tr>
                                <?php
                                    }

                                ?>
                            </tbody>
                        </table>
                </section>
                <section class="section-voltar">
                    <?php
                        if($_SESSION['tipo_acesso'] == "adm"){
                    ?>
                        <a href="../dashboard/dashboard_admin.php">Voltar</a>
                    <?php
                        } else{
                    ?>
                        <a href="../dashboard/dashboard_func.php">Voltar</a>
                    <?php
                        }
                    ?>
                </section>
            </section>
        </div>
    </main>