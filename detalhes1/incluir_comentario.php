<?php
if (isset($_POST)){
    session_start();
    include "conexao.php";
    $nome = $_POST['txt_nome'];
    $data = $_POST['txt_data'];
    $comentario = $_POST['txt_conteudo'];
    $query = "INSERT INTO tb_comentarios VALUES (null, '$nome', '$data', '$comentario', 0)";
    $result = mysqli_query($con, $query);
    
    if ($result){
        $_SESSION['data'] = array('erro' => false, 'msg' => 'Comentário enviado com sucesso!', 'class' => 'alert-success');
    }else{
        $_SESSION['data'] = array('erro' => true, 'msg' => 'Erro ao enviar comentário!', 'class' => 'alert-danger');
    }
    header("Location: detalhes.php");
}
