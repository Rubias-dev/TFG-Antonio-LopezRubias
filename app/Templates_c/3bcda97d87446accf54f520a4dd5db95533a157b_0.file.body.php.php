<?php
/* Smarty version 4.1.1, created on 2022-06-01 12:30:03
  from 'C:\xampp\htdocs\tfg\app\Views\templates\seleccionarDificultad\juegodos\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297a21becc788_86932112',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3bcda97d87446accf54f520a4dd5db95533a157b' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\seleccionarDificultad\\juegodos\\body.php',
      1 => 1654104582,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297a21becc788_86932112 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegodos/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."topbar/topbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

  <div class="container-fluid m-0 p-0 vh100">

    <div class="row gx-0 justify-content-center align-content-center">
      <div class="col-12 text-center colorPrimary mt-5">
        <h1>¡PSEUDOPALABRAS!</h1>
      </div>
      <div class="col-10 col-lg-11 pt-5 colorPrimary text-center">
        <h1>¡Selecciona la dificultad a la que quieres jugar pulsando en una de estas burbujas!</h1>
      </div>
      <div class="col-12 mb-lg-5 pb-5 colorSecondary text-center">
        <h2>¡Aprendamos jugando!</h2>
      </div>
    </div>

    <div class="row gx-0 justify-content-center align-content-center">
      <div class="col-8 col-md-12">
        <div class="row gx-0 justify-content-center align-content-center">
          <div class="col-7 col-md-3 col-lg-2 text-center mb-4">
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegodosfacil"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorFacil fw-bold">¡FACIL!</h3>
          </div>
          <div class="col-7 col-md-3 col-lg-2 text-center mb-4">
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegodosnormal"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorNormal fw-bold">¡NORMAL!</h3>
          </div>
          <div class="col-7 col-md-3 col-lg-2 text-center mb-4">
            <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
juegodosdificil"><img class="img-respons" src="<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png" alt=""></a>
            <h3 class="mt-3 colorDificil fw-bold">¡DIFICIL!</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."seleccionarDificultad/juegodos/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

<footer>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."downbar/downbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</footer>
</html><?php }
}
