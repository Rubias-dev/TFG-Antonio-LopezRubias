<?php
/* Smarty version 4.1.1, created on 2022-05-24 14:45:51
  from 'C:\xampp\htdocs\tfg\app\Views\templates\seleccionarDificultad\juegotres\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_628d35ef63dc67_07607241',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '810665b185955d422b02077e79029ea1801e742f' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\seleccionarDificultad\\juegotres\\body.php',
      1 => 1653421551,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_628d35ef63dc67_07607241 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegotres/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><?php echo $_smarty_tpl->tpl_vars['sesion']->value;?>
</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
logout" id="btn-logout">Salir</a>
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
        <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegotresfacil"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
        <h3 class="mt-3 colorFacil fw-bold">¡FACIL!</h3>
      </div>
      <div class="col-2 text-center">
      <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegotresnormal"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
        <h3 class="mt-3 colorNormal fw-bold">¡NORMAL!</h3>
      </div>
      <div class="col-2 text-center">
      <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegotresdificil"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
        <h3 class="mt-3 colorDificil fw-bold">¡DIFICIL!</h3>
      </div>
    </div>

  </div>




  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegotres/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

</html><?php }
}
