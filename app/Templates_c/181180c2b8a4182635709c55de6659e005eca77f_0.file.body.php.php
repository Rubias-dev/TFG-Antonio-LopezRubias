<?php
/* Smarty version 4.1.1, created on 2022-06-01 03:43:19
  from 'C:\xampp\htdocs\tfg\app\Views\templates\seleccionarDificultad\juegocuatro\normal\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_629726a7012e24_50597862',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '181180c2b8a4182635709c55de6659e005eca77f' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\seleccionarDificultad\\juegocuatro\\normal\\body.php',
      1 => 1654072996,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_629726a7012e24_50597862 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegocuatro/normal/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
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
        <h2>¡Recuerda que debes de encontrar las iniciales de las palabras que indican los dibujos y lanzarlas hacia su caldero!</h2>
        <h2>¡Cuando lo consigas, habrás formado una palabra y tendrás que encontrar el dibujo que corresponde a ella!</h2>
      </div>
    </div>

    <div class="row gx-0 justify-content-center align-content-center">
      <div class="col-6 col-md-8">
        <div class="row gx-0 justify-content-around align-content-center">
          <div class="col-7 col-md-4 col-lg-3 text-center mb-4">
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegocuatronormaltres"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorNormal fw-bold">¡TRES LETRAS!</h3>
          </div>
          <div class="col-7 col-md-4 col-lg-3 text-center mb-4">
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegocuatronormalcuatro"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorDificil fw-bold">¡CUATRO LETRAS!</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegocuatro/normal/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

</html><?php }
}
