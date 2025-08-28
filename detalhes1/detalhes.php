<?php
    session_start();
    ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Pet's Stay</title>
  <link rel="stylesheet" type="text/css" href="detalhes_hoteis.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<!--CABEÇALHO-->

<body class="body1">
  <header class="header">
    <div class="btn1">
      <a class="logo" href="../aba_inicial2/aba_inicial.php"><img src="logopetsemfundo.png"></a>
    </div>


    <nav class="menu">
      <a href="../hoteis1/hoteis.html" class="cabecalho">Hoteis</a>
      <a href="../pagina de login/index.php" class="cabecalho">Cadastro/Login</a>
      <a href="../sobre_nos/sobre_nos.html" class="cabecalho">Sobre nósㅤㅤ</a>
    </nav>




    <!--Bootstrap-->
    <div class="dropdown">
      <button style="box-shadow: none; border: none;" class="btn btn-secondary dropdown-toggle bg-transparent"
        type="button" id="dropdownMenu2" data-bs-toggle="dropdown" aria-expanded="false">
        <img class="icon-user" src="icon-user.png">
      </button>
      <ul class="dropdown-menu" aria-labelledby="dropdownMenu2">
        <li>
          <h1 class="dropdown-header" style="color: #785D4E;font-size: 17px;">Bem vindo(a) <span
              style="color: #B27359;"> Maria Eduarda</span></h1>
        </li>
        <li>
          <hr class="dropdown-divider">
        </li>
        <li><a href="../aba_inicial/aba_inicial1.html" class="dropdown-item" type="button"
            style="background-color: #ffffff; color:  #785D4E;">Sair da conta</a></li>
      </ul>
    </div>
  </header>
</body>
<br><br><br><br><br>


<!--CORPO-->

<body>

  <br>

  <h1 class="DogsVille"> Dogs Ville</h1>

  <div class="estrelas3">
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-star-fill"
      viewBox="0 0 16 16">
      <path
        d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-star-fill"
      viewBox="0 0 16 16">
      <path
        d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-star-fill"
      viewBox="0 0 16 16">
      <path
        d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-star-fill"
      viewBox="0 0 16 16">
      <path
        d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-star"
      viewBox="0 0 16 16">
      <path
        d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.522-3.356c.33-.314.16-.888-.282-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.56.56 0 0 0-.163-.505L1.71 6.745l4.052-.576a.53.53 0 0 0 .393-.288L8 2.223l1.847 3.658a.53.53 0 0 0 .393.288l4.052.575-2.906 2.77a.56.56 0 0 0-.163.506l.694 3.957-3.686-1.894a.5.5 0 0 0-.461 0z" />
    </svg>
  </div>

  <main class="principal">
    <section class="galeria">
      <figure class="itemgaleria item1">
        <img class="imggaleria" src="hotel1.jpg" alt="hotel1">
      </figure>

      <figure class="itemgaleria item2">
        <img class="imggaleria" src="dogsville2.jpeg" alt="hotel1">
      </figure>

      <figure class="itemgaleria item3">
        <img class="imggaleria" src="hotel3.jpg" alt="hotel1">
      </figure>

      <figure class="itemgaleria item4">
        <img class="imggaleria" src="dogsville.jpeg" alt="hotel1">
      </figure>


    </section>
  </main>

  <div class="geral">
    <div class="lado1">

      <h2 class="h2_local">Santo Amaro, São Paulo</h2>
      <br>
      <h2 class="h2_texto">Informações do local:</h2>
      <br>
      <h4 class="h4_texto">Espaço arejado com piscina para a diversão e relaxamento dos cães.<br> Nosso espaço é
        composto por camas individuais para cada cachorro,<br>seja na "toca" ou dentro de um cercadinho.</h4>
      <br>
      <h4 class="h4_texto">O monitoramento é realizado via WhatsApp, onde atualizamos em tempo real como está seu pet.
      </h4>
      <br>
      <h4 class="h4_texto">Aqui, seu cão recebe tratamentos de banho e tosa de acordo com o pedido do dono, sendo uma
        tarifa adicional ao valor da hospedagem.</h4>
      <br><br>
      <h2 class="h2_texto">Instruções:</h2>
      <br>
      <h4 class="h4_texto">Pedimos que os donos tragam:</h4>
      <h4 class="h4_texto">Caso necessário, trazer ração específica de seu pet;</h4>
      <h4 class="h4_texto">Remédios diários;</h4>
      <h4 class="h4_texto">Coleira;</h4>
      <h4 class="h4_texto">Carteira de vacinação ATUALIZADA.</h4>
    </div>



    <div class="lado2">
      <div class="espaço1">
        <h2 class="h2_nome">Dogs Ville</h2>
        <h3 class="diaria2">Preço e taxa</h3>
        <br>
        <h3 class="diaria">Diáriaㅤ    ㅤㅤㅤㅤR$20,00</h3>
        <br>
        <h3 class="diaria3">Taxa de      ㅤㅤ ㅤㅤㅤㅤㅤ </h3>
        <h3 class="diaria3">Cancelamento       R$0,00</h3>
        <br>
        <p> Confira a disponibilidade</p>
        <a class="botao1" href="../reserva_fim/aviso_reserva.html">Reservar Hotel</a>
      </div>
    </div>
  </div>

  <br><br>


  <div class="informaçoes">
    <img src="faixa.png" class="faixa">
  </div>

  <br><br>


  <h1 class="maisbuscados"><span>Relacionados</span> a este hotel:</h1>



  <div class="parte1">
    <div class="espaço espaço2">
      <img src="doce lar.jpg" alt="hotel2">
      <br><br>
      <h1>Doce Lar</h1>
      <div class="estrelas">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star"
          viewBox="0 0 16 16">
          <path
            d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.522-3.356c.33-.314.16-.888-.282-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.56.56 0 0 0-.163-.505L1.71 6.745l4.052-.576a.53.53 0 0 0 .393-.288L8 2.223l1.847 3.658a.53.53 0 0 0 .393.288l4.052.575-2.906 2.77a.56.56 0 0 0-.163.506l.694 3.957-3.686-1.894a.5.5 0 0 0-.461 0z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star"
          viewBox="0 0 16 16">
          <path
            d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.522-3.356c.33-.314.16-.888-.282-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.56.56 0 0 0-.163-.505L1.71 6.745l4.052-.576a.53.53 0 0 0 .393-.288L8 2.223l1.847 3.658a.53.53 0 0 0 .393.288l4.052.575-2.906 2.77a.56.56 0 0 0-.163.506l.694 3.957-3.686-1.894a.5.5 0 0 0-.461 0z" />
        </svg>
      </div>
      <p>Diáriaㅤㅤ    ㅤㅤㅤR$27,00<br>Cancelamentoㅤ   R$23,00</p>
      <a class="botao" href="#">Saiba mais</a>
    </div>



    <div class="espaço espaço2">
      <img src="hotel2.jpg" alt="hotel2">
      <br><br>
      <h1>Hotel Caramelo</h1>
      <div class="estrelas">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-half"
          viewBox="0 0 16 16">
          <path
            d="M5.354 5.119 7.538.792A.52.52 0 0 1 8 .5c.183 0 .366.097.465.292l2.184 4.327 4.898.696A.54.54 0 0 1 16 6.32a.55.55 0 0 1-.17.445l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256a.5.5 0 0 1-.146.05c-.342.06-.668-.254-.6-.642l.83-4.73L.173 6.765a.55.55 0 0 1-.172-.403.6.6 0 0 1 .085-.302.51.51 0 0 1 .37-.245zM8 12.027a.5.5 0 0 1 .232.056l3.686 1.894-.694-3.957a.56.56 0 0 1 .162-.505l2.907-2.77-4.052-.576a.53.53 0 0 1-.393-.288L8.001 2.223 8 2.226z" />
        </svg>
      </div>
      <p>Diáriaㅤㅤ    ㅤㅤㅤR$20,00<br>Cancelamentoㅤ   R$10,00</p>
      <a class="botao" href="#">Saiba mais</a>
    </div>


    <div class="espaço espaço3">
      <img src="Pata amiga.jpeg" alt="hotel4">
      <br><br>
      <h1>Pata Amiga</h1>
      <div class="estrelas">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill"
          viewBox="0 0 16 16">
          <path
            d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
        </svg>
      </div>
      <p>Diáriaㅤㅤ    ㅤㅤㅤR$20,00<br>Cancelamentoㅤ   R$12,00</p>
      <a class="botao" href="../detalhes_hoteis/detalhes_hoteis.html">Saiba mais</a>
    </div>
  </div>

  <br><br><br>


  <!--Avaliações-->

  <h1 class="maisbuscados"><span>Avaliações</span> da Dogs Ville:</h1>
  <br>

  <section id="testemunhos">

    <div class="container-box">
      <br><br>
      <!--BOX-1-->
      <?php
      include "conexao.php";
      $query = "SELECT * FROM tb_comentarios order by data DESC";

      $result = mysqli_query($con, $query);
      while ($row = mysqli_fetch_assoc($result)) {

        ?>
        <div class="testemunhos-box">

          <div class="box">

            <div class="perfil">

              <!--<div class="perfil-img">
                                        <img src="Carol Marques.jpeg" />
                                    </div>-->

              <div class="nome-usuario">
                <strong><?= $row['nome'] ?></strong>
                <div class="estrelas2">
                  <!-- <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                              <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                            </svg>-->

                </div>
              </div>
            </div>
          </div>

          <div class="comentario">
            <p><?= $row['conteudo'] ?></p>
          </div>
        </div>
        <?php
      }
      ?>
    </div>

  </section>

  <!--Bootstrap-->
  <div class="d-flex justify-content-center mt-5">
    <form class="rounde-2" action="incluir_comentario.php" method="POST">
      <?php
      if (isset($_SESSION['data'])){
        echo "<div class='alert " . $_SESSION['data']['class'] . "'>" . $_SESSION['data']['msg'] . "</div>";
        unset($_SESSION['data']);
      }

      ?>
      <h3 class="maisbuscados">Deixe sua <span>avaliação</span> sobre a <span>Dogs Ville</span></h3>

      <div class="mb-4">
        <label for="InputName" class="form-label" style="color:#5A3527; height: 2px">Nome:</label>
        <input type="text" name="txt_nome" class="form-control" id="InputName"
          style=" background-color: #eee; border: none; margin: 8px 0; padding: 10px 15px; font-size: 13px;  border-radius: 8px; width: 100%; outline: none;"
          placeholder="Coloque seu primeiro e segundo nome" required>
      </div>

      <div class="mb-4">
        <label for="InputDate" class="form-label" style="color:#5A3527; height: 2px">Data:</label>
        <input type="date" name="txt_data" class="form-control" id="InputDate"
          style=" background-color: #eee; border: none; margin: 8px 0; padding: 10px 15px; font-size: 13px;  border-radius: 8px; width: 100%; outline: none;"
          placeholder="00/00/0000" required>
      </div>

      <div class="mb-4">
        <label for="ImputText" class="form-label" style="color:#5A3527; height: 2px;">Conte sua experiencia com este
          hotel!</label>
        <textarea class="form-control" name="txt_conteudo" id="ImputText" rows="3"
          style=" height: 50px; background-color: #eee; border: none; margin: 8px 0; padding: 10px 15px; font-size: 13px;  border-radius: 8px; width: 100%; outline: none;"
          placeholder="Comente aqui"></textarea>
      </div>

      <div class="d-flex justify-content-center">
        <button type="submit" class="botao2">Comentar</button>
      </div>

    </form>
  </div>


  <br><br><br><br>


  <!--RODAPÉ-->
  <footer class="rodape">
    <img src="suporte.png" class="suporte">
    <div class="rodape-infos"><a href="../Sobre nos/Sobre nos.html" class="cor"> Sobre nós</a>
      <a href="../pagina de login/index.php" class="cor">Cadastro/login</a>
    </div>

    <div class="rodape-infos">
      <h4 class="rodape1">Termos de uso</h4>
      <h4 class="rodape1">©Pet's Stay 2024</h4>
    </div>
  </footer>


</body>

</html>