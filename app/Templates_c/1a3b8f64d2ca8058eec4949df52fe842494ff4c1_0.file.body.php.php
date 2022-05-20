<?php
/* Smarty version 4.1.1, created on 2022-05-20 12:00:40
  from 'C:\xampp\htdocs\tfg\app\Views\templates\login\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6287c938b57e98_44063919',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1a3b8f64d2ca8058eec4949df52fe842494ff4c1' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\login\\body.php',
      1 => 1653066039,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6287c938b57e98_44063919 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."login/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
<div class="container-fluid m-0 vh-100">
    <div class="row justify-content-center align-items-center">
      <div class="col-sm-12 col-md-8 col-lg-6 col-xxl-6 text-center pt-5 mt-5">

        <div class="card text-white bg-info">
          <div class="card-header text-center">
            <h2>Formulario de Login</h2>
          </div>
          <div class="card-body">
            <form id="form-signin" method="post">

              <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="usuario" name="usuario" aria-describedby="Este es un input de usuario" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" maxlength="20" minlength="8" class="form-control" id="password" name="password" required>
              </div>

              <button id="btn-signin" type="submit" class="btn btn-dark">Login</button>
              <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
registro" type="button" class="btn btn-link text-white">Ir a Registro</a>
            </form>

            <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 11">
              <div id="toast-success" class="toast bg-success" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                  <!-- <img src="..." class="rounded me-2" alt="..."> -->
                  <strong class="me-auto">Credenciales correctas</strong>
                  <small>Perfecto</small>
                  <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div id="msg-toast-success" class="toast-body">
                </div>
              </div>
            </div>

            <div class="toast-container position-fixed bottom-0 end-0 p-3"  style="z-index: 11">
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


  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."login/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body><?php }
}
