<?php

require_once '../class/usuario/UsuarioDAO.php';
$UsuarioDAO = new UsuarioDAO();

$dadosUser = $UsuarioDAO->listar();

session_start();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<!-- Cabeçalho -->
    <!-- Metas -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lixeiras Inteligentes | Cadastro Usuário</title>
    <link rel="icon" type="image/x-icon" href="../assets/brasao_vetor.png"> 
    <link rel="stylesheet" href="style_cadastro_usuario.css">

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
                    <h2>Cadastrar Usuário</h2>
                    <p>Informe os dados de identificação e localização.</p>
                    <form class="form" action="processa_cadastro.php" method="POST">
                        <label for="nome">Nome</label>
                        <br>
                        <input type="text" name="nome" id="nome" required>
                        <section class="duplo">
                            <article>
                                <label for="email" class="duplo-input">Email</label>
                                <br>
                                <input type="email" name="email" id="email" required>
                            </article>
                            <article>
                                <label for="senha" class="duplo-input">Senha</label>
                                <br>
                                <input type="text" name="senha" id="senha" required>
                            </article>
                        </section>
                        <select name="tipo_acesso" id="tipo_acesso">
                            <option value="#" selected disabled>Tipo de Acesso</option>
                            <option value="adm">Adiministrador</option>
                            <option value="func">Funcionário</option>
                        </select>
                        <br>
                        <button type="submit">Cadastrar</button>
                    </form>
                </section>
                <section class="section-table">
                        <h2>Usuário Cadastrados</h2>
                        <p>Veja todas as lixeiras cadastradas no sistema.</p>
                        <table class="table-lixeira">
                            <thead>
                                <tr>
                                    <th><i class="fa-solid fa-user"></th>
                                    <th>NOME</th>
                                    <th>EMAIL</th>
                                    <th>SENHA</th>
                                    <th>TIPO ACESSO</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    foreach($dadosUser as $informacoes){

                                ?>
                                    <tr>
                                        <td><i class="fa-solid fa-user"></i></td>
                                        <td><?=$informacoes['nome']?></td>
                                        <td><?=$informacoes['email']?></td>
                                        <td><?=$informacoes['senha']?></td>
                                        <td><?=ucfirst($informacoes['tipo_acesso'])?></td>
                                        <td>
                                            <div class="edit-delete">
                                                <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal<?=$informacoes['id']?>">Editar</button>
                                            <form action="../deletes/deletes.php" method="POST">
                                                <input type="hidden" value="<?=$informacoes['id']?>" name="id">
                                                <button type="submit">Excluir</button>
                                            </form>
                                            </div>
                                        </td>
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
    <?php
        foreach($dadosUser as $informacoes){
    ?>  
        <div class="modal fade" id="exampleModal<?=$informacoes['id']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                 <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Usuário</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                     <div class="modal-body">
                        <form id="fo" action="../updates/atualizar_user.php" method="POST">
                              <label for="">Nome</label>
                              <br>
                              <input type="text" value="<?=$informacoes['nome']?>" id="nome" name="nome">  
                              <br>
                              <br>

                              <label for="">Email</label>
                              <br>
                              <input type="text" value="<?=$informacoes['email']?>" id="email" name="email">  
                              <br>
                              <br>

                              <label for="">Senha</label>
                              <br>
                              <input type="text" value="<?=$informacoes['senha']?>" id="senha" name="senha">  
                              <br>
                              <br>

                              <label for="">Tipo Acesso</label>
                              <br>
                              <input type="text" value="<?=$informacoes['tipo_acesso']?>" id="tipo_acesso" name="tipo_acesso">  
                              <br>
                              <br>
                              
                              <input type="hidden" value="<?=$informacoes['id']?>" id="id" name="id">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Voltar</button>
                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <?php
        }
    ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>