<?php
/* Smarty version 4.1.1, created on 2022-06-01 13:42:50
  from 'C:\xampp\htdocs\tfg\app\Views\templates\eliminarUsuarios\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297b32abd03f8_44647493',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f43ef96c8093b39bbd765d3f89af64335786d715' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\eliminarUsuarios\\body.php',
      1 => 1654108964,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297b32abd03f8_44647493 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."eliminarUsuarios/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
  <div class="container-fluid m-0 vh-100 p-0 bgGradient">
    <div class="row gx-0 justify-content-center align-items-center">
    <div class="col-11 col-md-8 col-lg-7 col-xxl-7 text-center pt-5 mt-5 px-0">
        <h1 class="text-white fw-bold">Formulario de eliminación de usuarios</h1>
      </div>
      <div class="col-11 col-md-8 col-lg-7 col-xxl-7 text-center pt-5 mt-5">
        <div class="card text-white bgSecondary">
          <div class="card-header text-center">
            <h2 class="py-3">Introduzca el usuario a eliminar.</h2>
          </div>
          <div class="card-body fs-4">
            <form id="form-delete" method="post">

              <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="usuario" name="usuario" aria-describedby="Este es un input de usuario" required>
              </div>

              <div class="mb-3">
                <label for="usuario2" class="form-label">Repita el usuario</label>
                <input type="text" class="form-control" id="usuario2" name="usuario2" required>
              </div>

              <div class="row gx-0 justify-content-center align-items-center">
                <div class="col-12">
                  <button id="btn-delete" type="submit" class="btn btn-login">
                    <h4>Eliminar</h4>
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
                  <strong class="me-auto">Eliminado con éxito!</strong>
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


        <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."eliminarUsuarios/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

</html><?php }
}
