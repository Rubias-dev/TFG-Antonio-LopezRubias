{include file="{$viewurl}seleccionarDificultad/juegocuatro/dificultad/header.php"}

<body>
  {include file="{$viewurl}topbar/topbar.php"}

  <div class="container-fluid m-0 p-0 vh100">

    <div class="row gx-0 justify-content-center align-content-center">
      <div class="col-12 text-center colorPrimary mt-5">
        <h1>¡ELIGE LA LETRA!</h1>
      </div>
      <div class="col-10 col-lg-11 pt-5 colorPrimary text-center">
        <h1>¡Selecciona la dificultad a la que quieres jugar pulsando en una de estas burbujas!</h1>
      </div>
      <div class="col-12 mb-lg-5 pb-5 colorSecondary text-center">
        <h2>¡Aprendamos jugando!</h2>
      </div>
    </div>

    <div class="row gx-0 justify-content-center align-content-center">
      <div class="col-6 col-md-8">
        <div class="row gx-0 justify-content-around align-content-center">
          <div class="col-7 col-md-4 col-lg-3 text-center mb-4">
            <a href="{$baseurl}juegoCuatroNormal"><img class="img-respons" src="{$spriteurl}juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorNormal fw-bold">¡NORMAL!</h3>
          </div>
          <div class="col-7 col-md-4 col-lg-3 text-center mb-4">
            <a href="{$baseurl}juegoCuatroDificil"><img class="img-respons" src="{$spriteurl}juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorDificil fw-bold">¡DIFICIL!</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  {include file="{$viewurl}seleccionarDificultad/juegocuatro/dificultad/footer.php"}
</body>

<footer>
  {include file="{$viewurl}downbar/downbar.php"}
</footer>
</html>