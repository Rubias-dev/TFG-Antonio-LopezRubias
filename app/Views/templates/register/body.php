{include file="{$viewurl}register/header.php"}

<body>
  <div class="container-fluid m-0 vh-100 p-0 bgGradient">
    <div class="row gx-0 justify-content-center align-items-center">
    <div class="col-11 col-md-8 col-lg-7 col-xxl-7 text-center pt-5 mt-5 px-0">
        <h1 class="text-white fw-bold">¡BIENVENIDO A LOS JUEGOS DE LA BRUJITA LIZ!</h1>
      </div>
      <div class="col-11 col-md-8 col-lg-7 col-xxl-7 text-center pt-5 mt-5">
        <div class="card text-white bgSecondary">
          <div class="card-header text-center">
            <h2 class="py-3">Introduzca sus credenciales para registrarse.</h2>
          </div>
          <div class="card-body fs-4">
            <form id="form-register" method="post">

              <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="usuario" name="usuario" aria-describedby="Este es un input de usuario" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" maxlength="20" minlength="8" class="form-control" id="password" name="password" required>
              </div>

              <div class="mb-3">
                <label for="password2" class="form-label">Repita la contraseña</label>
                <input type="password" maxlength="20" minlength="8" class="form-control" id="password2" name="password2" required>
              </div>

              <div class="row gx-0 justify-content-center align-items-center">
                <div class="col-12">
                  <button id="btn-register" type="submit" class="btn btn-login">
                    <h4>Registrar</h4>
                  </button>
                </div>
                <div class="col-12 mt-3">
                  <a href="{$baseurl}" type="button" class="btn btn-login">
                    <h4>Ir a Login</h4>
                  </a>
                </div>
              </div>
            </form>

            <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 11">
              <div id="toast-success" class="toast bg-success" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                  <!-- <img src="..." class="rounded me-2" alt="..."> -->
                  <strong class="me-auto">Registrado con éxito!</strong>
                  <small>Perfecto</small>
                  <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div id="msg-toast-success" class="toast-body">
                </div>
              </div>
            </div>

            <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 11">
              <div id="toast-failed" class="toast bg-danger " role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                  <!-- <img src="..." class="rounded me-2" alt="..."> -->
                  <strong class="me-auto">Ha ocurrido un error</strong>
                  <small>Ups!</small>
                  <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div id="msg-toast-failed" class="toast-body">
                </div>
              </div>
            </div>

          </div>
        </div>


        {include file="{$viewurl}register/footer.php"}
</body>

</html>