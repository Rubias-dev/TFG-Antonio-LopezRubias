{include file="{$viewurl}mainpage/header.php"}

<body>
{include file="{$viewurl}topbar/topbar.php"}
  <div class="container-fluid p-0 vh100">

    <div class="row justify-content-center align-content-center">
      <div class="col-12 mt-3 pt-3 mt-lg-5 pt-lg-5 colorPrimary text-center">
        <h1>¡Bienvenidos a la sección de juegos de el Aprendiz!</h1>
      </div>
      <div class="col-12 mb-3 pb-3 mb-lg-5 pb-lg-5 colorSecondary text-center">
        <h2>¡Aprendamos jugando!</h2>
      </div>
    </div>


    <div class="container pb-5">
      <div class="row justify-content-center align-content-center">
        <div class="col-sm-10 col-md-5 col-lg-3 my-3">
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

        <div class="col-sm-10 col-md-5 col-lg-3 my-3">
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
              <a href="{$baseurl}dificultadJuegocuatro" class="btn btn-jugar px-5 py-3">¡JUGAR!</a>
            </div>
          </div>
        </div>

        <div class="col-sm-10 col-md-5 col-lg-3 my-3">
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

        <div class="col-sm-10 col-md-5 col-lg-3 my-3">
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

  <footer>
    {include file="{$viewurl}downbar/downbar.php"}
  </footer>
</html>