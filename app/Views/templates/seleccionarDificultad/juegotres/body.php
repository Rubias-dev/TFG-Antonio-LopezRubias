{include file="{$viewurl}seleccionarDificultad/juegotres/header.php"}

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

  <div class="container-fluid m-0 p-0 vh100">

    <div class="row justify-content-center align-content-center">
      <div class="col-12 mt-5 pt-5 colorPrimary text-center">
        <h1>¡Selecciona la dificultad a la que quieres jugar pulsando en una de estas burbujas!</h1>
      </div>
      <div class="col-12 mb-5 pb-5 colorSecondary text-center">
        <h2>¡Aprendamos jugando!</h2>
      </div>
    </div>

    <div class="row justify-content-center align-content-center">
      <div class="col-2 text-center">
        <a href="{$baseurl}juegotresfacil"><img class="img-respons" src="{$spriteurl}juegodos/burbuja.png" alt=""></a>
        <h3 class="mt-3 colorFacil fw-bold">¡FACIL!</h3>
      </div>
      <div class="col-2 text-center">
      <a href="{$baseurl}juegotresnormal"><img class="img-respons" src="{$spriteurl}juegodos/burbuja.png" alt=""></a>
        <h3 class="mt-3 colorNormal fw-bold">¡NORMAL!</h3>
      </div>
      <div class="col-2 text-center">
      <a href="{$baseurl}juegotresdificil"><img class="img-respons" src="{$spriteurl}juegodos/burbuja.png" alt=""></a>
        <h3 class="mt-3 colorDificil fw-bold">¡DIFICIL!</h3>
      </div>
    </div>

  </div>




  {include file="{$viewurl}seleccionarDificultad/juegotres/footer.php"}
</body>

</html>