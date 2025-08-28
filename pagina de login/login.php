<?php
//VERIFICAR OS DADOS EMAIL, TELEFONE E SENHA ESTÃO SENDO ENVIADOS PELO FRONTEND
if (isset($_POST)) {
    //CONEXÃO COM O DB
    include "conexao.php";
    //SOLICITA PERMISSÃO DE USO DE SESSÃO DO NAVEGADOR, PARA ARMAZENAR VARIÁVEIS
    session_start();
    //RECEPCIONAR OS DADOS EMAIL E SENHA
    $email = $_POST['txt_email_login'];
    
    $senha = $_POST['txt_senha_login'];

    //VALIDAÇÕES DOS DADOS RECEPCIONADOS, OU SEJA, VALIDAR SE O EMAIL TEM FORMATO VÁLIDO
    //E SE O TELEFONE TEM FORMATO VÁLIDO.
    //E SE A SENHA TEM FORMATO VÁLIDO.
    if ($email == "" && $senha == "" ) {
        $_SESSION['msg_erro'] = array("cor" => "danger", "msg" => "Preencha corretamente os campos!");
        header('Location: index.php');
    }

    //LOGIN
    //QUERY DE BUSCA
    $query = "SELECT nome, email FROM tb_usuarios WHERE email = '$email' 
                AND senha = PASSWORD('$senha')";

    $resultado = mysqli_query($con, $query);

    //VERIFICA A QUATIDADE DE REGISTROS
    if (mysqli_num_rows($resultado) == 1) {
        //USUÁRIO VÁLIDO!!
        //RECUPERO OS DADOS QUE O BANCO DE DADOS RETORNOU
        $dados_usuario = mysqli_fetch_array($resultado);
        //UTILIZAR SESSÃO PARA ARMAZENAR E COMPARTILHAR OS DADOS DO USUÁRIOS
        //ENTRE PÁGINAS
        $_SESSION['usuario'] = $dados_usuario;
        //REDIRECIONAMENTO PARA A TELA PRINCIPAL
        header('Location: ../aba_inicial2/aba_inicial.php');
    } else {
        //E-mail ou senha incorreto
        $_SESSION['msg_erro'] = array("cor" => "danger", "msg" => "E-mail ou senha incorretos!");
        header('Location: index.php');
    }
}
