<?php
/* Smarty version 4.1.1, created on 2022-06-01 17:47:58
  from 'C:\xampp\htdocs\tfg\app\Views\templates\seleccionarDificultad\juegocuatro\dificil\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297ec9e58d948_66919069',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3ff467820329e556a94f65dbfa331c0a3007d2c8' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\seleccionarDificultad\\juegocuatro\\dificil\\body.php',
      1 => 1654104557,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297ec9e58d948_66919069 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegocuatro/dificil/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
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
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegocuatrodificiltres"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorNormal fw-bold">¡TRES LETRAS!</h3>
          </div>
          <div class="col-7 col-md-4 col-lg-3 text-center mb-4">
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegocuatrodificilcuatro"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorDificil fw-bold">¡CUATRO LETRAS!</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegocuatro/dificil/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

<footer>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."downbar/downbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</footer>

</html><?php }
}
