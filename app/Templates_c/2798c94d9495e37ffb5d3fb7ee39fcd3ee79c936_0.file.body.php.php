<?php
/* Smarty version 4.1.1, created on 2022-06-01 12:30:07
  from 'C:\xampp\htdocs\tfg\app\Views\templates\seleccionarDificultad\juegocuatro\dificultad\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297a21f606927_41858178',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2798c94d9495e37ffb5d3fb7ee39fcd3ee79c936' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\seleccionarDificultad\\juegocuatro\\dificultad\\body.php',
      1 => 1654104567,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297a21f606927_41858178 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegocuatro/dificultad/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."topbar/topbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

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
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegoCuatroNormal"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorNormal fw-bold">¡NORMAL!</h3>
          </div>
          <div class="col-7 col-md-4 col-lg-3 text-center mb-4">
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegoCuatroDificil"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorDificil fw-bold">¡DIFICIL!</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegocuatro/dificultad/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

<footer>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."downbar/downbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</footer>
</html><?php }
}
