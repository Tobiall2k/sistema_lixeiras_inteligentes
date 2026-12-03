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
    <title>Lixeiras Inteligentes | Dashboard ADMIN</title>
    <link rel="icon" type="image/x-icon" href="../assets/brasao_vetor.png"> 
    <link rel="stylesheet" href="style_dashboard_admin.css">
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

</head>
<body class="corpo-pagina">
<!-- Topo da página -->
    <header class="cabecalho">
        <!-- 1º menu -->
        <nav class="menu">
            <!-- Sessão com links -->
            <section class="sessao_links">
                <a href="../index.php">Página Inicial </a>|
                <a href="../dashboard/dashboard_admin.php">Dashboard </a>|
                <a href="../cadastro_lixeira/cadastro_lixeira.php">Cadastrar Lixeira </a>|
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
            <aside class="aside-mensagem">
                <h2>Painel Adiministrador</h2>
                <p class="mensagem">Olá, seja bem vindo <?=$_SESSION['nome']?>!</p>
                <section class="navegacao-dash">
                    <ul>
                        <li><a href="#">Dashboard</a></li>
                        <li><a href="../cadastro_lixeira/cadastro_lixeira.php">Cadastrar Lixeira</a></li>
                        <li><a href="../mapa/mapa.php">Mapa</a></li>
                        <li><a href="../historico/historico.php">Histórico</a></li>
                        <li><a href="../cadastro_usuario/cadastro_usuario.php">Usuários</a></li>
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
                    <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">+ Nova Medição</button>
                </div>
                <table class="table-lixeira">
                    <thead>
                        <tr>
                            <th>ID LIXEIRA</th>
                            <th>LOCALIZAÇÃO</th>
                            <th>LOTAÇÃO</th>
                            <th>ALERTA</th>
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
                                    <td><?=$medicao['alerta']?></td>
                                    <td><?=$medicao['data_hora']?></td>
                                </tr>
                            <?php
                                }
                            ?>
                    </tbody>
                </table>
            </section>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                 <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Registro Nova medição</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                     <div class="modal-body">
                        <form id="fo" action="../cadastro_medicao/processa_cadastro.php" method="POST">
                            <label for="">Lixeira</label>
                            <br>
                            <select name="id" id="ids">
                                <option value="#" selected disabled>Selecione</option>
                                <?php
                                    foreach ($dadosLixeira as $lixeira){
                                        
                                ?>
                                    <option value="<?=$lixeira['id']?>">#<?=$lixeira['id']?> | <?=$lixeira['endereco']?></option>
                                <?php
                                    }
                                ?>
                            </select>
                            <br>
                            <label for="nivel_lotacao">Medição (%)</label>
                            <br>
                            <input type="number" name="nivel_lotacao" id="nivel_lotacao">
                            <br>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Voltar</button>
                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <!-- Puglins -->
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>