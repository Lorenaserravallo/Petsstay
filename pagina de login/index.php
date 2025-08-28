<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' 
    rel='stylesheet'>
    <link rel="stylesheet" href="style.css" />
    
    <title>Pet's Stay - login</title>
</head>


<body class="body1">
    <header class="header">
        <div class="btn1">
            <a class="logo" href="../aba_inicial1/aba_inicial1.html"><img src="logopetsemfundo.png"></imgsrc></a>
         </div>
         

        <nav class="menu">
        <a href="index.php" class="cabecalho">Hoteis</a>
        <a href="index.php" class="cabecalho">Cadastro/Login</a>
        <a href="../sobre_nos1/sobre_nos1.html" class="cabecalho">Sobre nósㅤㅤ</a>
    </nav>

    <img class="icon-user" src="icon-user.png">
    <h5 class="icon-texto">Nenhuma conta<br>conectada</span></h5>
    </header>
</body>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>




    <?php 
    session_start();
    if (isset($_SESSION['msg_erro'])){
        ?>
        <div class="alert alert-<?= $_SESSION['msg_erro']['cor'] ?>"><?= $_SESSION['msg_erro']['msg'] ?></div>
        <?php
        unset($_SESSION['msg_erro']);
    }
    ?>




    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="cadastro.php" method="POST">
                <h1>Criar Conta</h1>
                <br>
                <span>Use seu Email, Telefone e Senha para se Registrar</span>
                <input type="text" name="txt_nome" placeholder="Nome" required />
                <input type="email" name="txt_email" placeholder="Email" required />
                <input type="text" name="txt_telefone" placeholder="Telefone" required maxlength="11"/>
                <input type="password" name="txt_senha" placeholder="Senha" required />
                <button type="submit">Cadastrar</button>
            </form>
        </div>
        <div class="form-container sign-in">
            <form action="login.php" method="POST">
                <h1>Conectar-se</h1>
                <br>
                <span>Ou use seu Email e Senha</span>
                <input type="email" name="txt_email_login" placeholder="Email" required />
                <input type="password" name="txt_senha_login" placeholder="Senha" required />
                <button type="submit">Entrar</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Bem Vindo!</h1>
                    <p>Entre com sua conta para acessar suas Reservas!</p>
                    <button class="hidden" id="login">Entrar</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Bem Vindo!</h1>
                    <p>
                      Não tem uma conta ainda? Crie para poder fazer sua Reserva!
                    </p>
                    <button class="hidden" id="register">Cadastrar-se</button>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>

    <br><br><br>
<!--RODAPÉ-->

<footer class="rodape">
    <img src="../pagina de login/suporte.png" class="suporte">
    <div class="rodape-infos"><a href="../sobre_nos1/sobre_nos1.html" class="cor"> Sobre nós</a>
        <a href="../pagina de login/suporte.png" class="cor">Cadastro/login</a>
    </div>

    <div class="rodape-infos">
    <h4>Termos de uso</h4>
    <h4>©Pet's Stay 2024</h4>
</div>
   </footer>



   
</body>
</html>