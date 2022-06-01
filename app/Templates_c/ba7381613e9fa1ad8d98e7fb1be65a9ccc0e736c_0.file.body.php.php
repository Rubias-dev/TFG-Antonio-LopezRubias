<?php
/* Smarty version 4.1.1, created on 2022-06-01 13:02:05
  from 'C:\xampp\htdocs\tfg\app\Views\templates\register\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297a99d7bb9f0_16642541',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ba7381613e9fa1ad8d98e7fb1be65a9ccc0e736c' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\register\\body.php',
      1 => 1654106524,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297a99d7bb9f0_16642541 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."register/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
  <div class="container-fluid m-0 vh-100 p-0 bgGradient">
    <div class="row gx-0 justify-content-center align-items-center">
    <div class="col-11 col-md-8 col-lg-7 col-xxl-7 text-center pt-5 mt-5 px-0">
        <h1 class="text-white fw-bold">Formulario de registro de usuarios</h1>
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
              <!--   <div class="col-12 mt-3">
                  <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
" type="button" class="btn btn-login">
                    <h4>Ir a Login</h4>
                  </a>
                </div> -->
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


        <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."register/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

</html><?php }
}
