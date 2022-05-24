{include file="{$viewurl}mainpage/header.php"}

<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">{$sesion}</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{$baseurl}logout" id="btn-logout">Salir</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container vh100">

    <div class="row justify-content-center align-content-center">
      <div class="col-12 mt-5 pt-5 colorPrimary text-center">
        <h1>¡Bienvenidos a la sección de juegos del Aprendiz!</h1>
      </div>
      <div class="col-12 mb-5 pb-5 colorSecondary text-center">
        <h2>¡Aprendamos jugando!</h2>
      </div>
    </div>


  <div class="container pb-5">
    <div class="row">
      <div class="col-3">
        <div class="card h-100">
          <div class="card-header pt-3 text-center">
            <h4 class="colorSecondary card-title">Pseudopalabras</h4>
          </div>
          <div class="card-body">
            <p class="card-text colorPrimary">En este juego deberás diferenciar la palabra que existe frente a la que no existe.</p>
            <p class="card-text colorPrimary">Escoge la dificultad a la que te quieres enfrentar tras pulsar el botón de jugar.</p>
            <p class="card-text colorPrimary">¿Serás el mejor en este juego consiguiendo la mayor puntuacion?</p>
          </div>
          <div class="card-footer text-muted text-center">
            <a href="{$baseurl}dificultadJuegodos" class="btn btn-jugar px-5 py-3">¡JUGAR!</a>
          </div>
        </div>
      </div>

      <div class="col-3">
        <div class="card h-100">
          <div class="card-header pt-3 text-center">
            <h4 class="colorSecondary card-title">Elige la letra</h4>
          </div>
          <div class="card-body">
            <p class="card-text colorPrimary">En este juego deberás de seleccionar las letras iniciales tras visualizar los dibujos que aparecerán. Tras esto deberás formar una palabra con las iniciales obtenidas anteriormente.</p>
            <p class="card-text colorPrimary">Escoge la dificultad a la que te quieres enfrentar tras pulsar el botón de jugar.</p>
            <p class="card-text colorPrimary">¿Serás el mejor en este juego consiguiendo la mayor puntuacion?</p>
          </div>
          <div class="card-footer text-muted text-center">
            <a href="#" class="btn btn-jugar px-5 py-3">¡JUGAR!</a>
          </div>
        </div>
      </div>

      <div class="col-3">
        <div class="card h-100">
        <div class="card-header pt-3 text-center">
            <h4 class="colorSecondary card-title">Rimas</h4>
          </div>
          <div class="card-body">
            <p class="card-text colorPrimary">En este juego deberás de diferenciar si las palabras o sonidos que se presentan riman o no.</p>
            <p class="card-text colorPrimary">Escoge la dificultad a la que te quieres enfrentar tras pulsar el botón de jugar.</p>
            <p class="card-text colorPrimary">¿Serás el mejor en este juego consiguiendo la mayor puntuacion?</p>
          </div>
          <div class="card-footer text-muted text-center">
            <a href="{$baseurl}dificultadJuegotres" class="btn btn-jugar px-5 py-3">¡JUGAR!</a>
          </div>
        </div>
      </div>

      <div class="col-3">
        <div class="card h-100">
        <div class="card-header pt-3 text-center">
            <h4 class="colorSecondary card-title">Retirada del fonema</h4>
          </div>
          <div class="card-body">
            <p class="card-text colorPrimary">En este juego deberás encontrar la palabra resultante al eliminar un fonema de la palabra principal.</p>
            <p class="card-text colorPrimary">Escoge la dificultad a la que te quieres enfrentar tras pulsar el botón de jugar.</p>
            <p class="card-text colorPrimary">¿Serás el mejor en este juego consiguiendo la mayor puntuacion?</p>
          </div>
          <div class="card-footer text-muted text-center">
            <a href="{$baseurl}dificultadJuegouno" class="btn btn-jugar px-5 py-3">¡JUGAR!</a>
          </div>
        </div>
      </div>

    </div>
  </div>



  {include file="{$viewurl}mainpage/footer.php"}
</body>

</html>