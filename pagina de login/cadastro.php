<?php
// CONEXÃO COM O DB
include "conexao.php";
//RECUPERAR OS VALORES DO FORMULÁRIO
if ($_POST) {
    session_start();

    $nome = $_POST['txt_nome'];
    $email = $_POST['txt_email'];
    $telefone = $_POST['txt_telefone'];
    $senha = $_POST['txt_senha'];
   //$confirmar_senha = $_POST['txt_confirmar_senha'];

    //VALIDAÇÃO DOS CAMPOS
    //EXEMPLO VALIDAÇÃO
    // if ($senha != $confirmar_senha) {
    //     $_SESSION['msg_erro'] = array("cor" => "danger", "msg" => "As senhas não são iguais!");
    //     header('Location: index.php');
    //     return;
    // }
    //QUERY INSERT NO DB
    $query = "INSERT INTO tb_usuarios (nome, email, telefone, senha) VALUES ('$nome', '$email', '$telefone', PASSWORD('$senha'))";
    //EXECUÇÃO DA QUERY
    $resultado = mysqli_query($con, $query);

    if ($resultado) {
        $_SESSION['msg_erro'] = array("cor" => "success", "msg" => "Usuário cadastrado com sucesso!");
        header('Location: index.php');
    } else {
        echo "Erro ao incluir o usuário!";
        $_SESSION['msg_erro'] = array("cor" => "danger", "msg" => "Erro ao incluir o usuário!");
        header('Location: index.php');
        return;
    }
}

