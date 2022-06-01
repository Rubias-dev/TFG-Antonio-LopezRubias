{include file="{$viewurl}seleccionarDificultad/juegocuatro/dificil/header.php"}

<body>
  {include file="{$viewurl}topbar/topbar.php"}

  <div class="container-fluid m-0 p-0 vh100">

    <div class="row gx-0 justify-content-center align-content-center">
      <div class="col-12 text-center colorPrimary mt-5">
        <h1>¡ELIGE LA LETRA!</h1>
      </div>
      <div class="col-10 col-lg-11 pt-5 colorPrimary text-center">
        <h1>¡Selecciona la cantidad de letras que tendrán las palabras del juego pulsando en una de estas burbujas!</h1>
      </div>
      <div class="col-12 mb-lg-5 pb-5 colorSecondary text-center">
        <h2>¡Recuerda que debes de encontrar las iniciales de las palabras que  indican los dibujos y lanzarlas hacia su caldero!</h2>
        <h2>¡Cuando lo consigas, habrás formado una palabra y tendrás que encontrar el dibujo que corresponde a ella!</h2>
      </div>
    </div>

    <div class="row gx-0 justify-content-center align-content-center">
      <div class="col-6 col-md-8">
        <div class="row gx-0 justify-content-around align-content-center">
          <div class="col-7 col-md-4 col-lg-3 text-center mb-4">
            <a href="{$baseurl}juegocuatrodificiltres"><img class="img-respons" src="{$spriteurl}juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorNormal fw-bold">¡TRES LETRAS!</h3>
          </div>
          <div class="col-7 col-md-4 col-lg-3 text-center mb-4">
            <a href="{$baseurl}juegocuatrodificilcuatro"><img class="img-respons" src="{$spriteurl}juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorDificil fw-bold">¡CUATRO LETRAS!</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  {include file="{$viewurl}seleccionarDificultad/juegocuatro/dificil/footer.php"}
</body>

<footer>
  {include file="{$viewurl}downbar/downbar.php"}
</footer>

</html>