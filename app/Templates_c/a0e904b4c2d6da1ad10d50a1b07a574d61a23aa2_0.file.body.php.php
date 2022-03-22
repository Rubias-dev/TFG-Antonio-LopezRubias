<?php
/* Smarty version 4.1.0, created on 2022-03-22 08:54:06
  from 'C:\xampp\htdocs\tfg\app\Views\templates\juegouno\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.0',
  'unifunc' => 'content_6239d4feace9a7_33837534',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a0e904b4c2d6da1ad10d50a1b07a574d61a23aa2' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\juegouno\\body.php',
      1 => 1647957160,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6239d4feace9a7_33837534 (Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."juegouno/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
  <body>
    <div class="container-fluid h-100">
      <div class="row justify-content-center">
        <div class="col-12 m-0 text-center">
          <h1><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h1>
          <p><?php echo $_smarty_tpl->tpl_vars['subtitle']->value;?>
</p>
          
        </div>
      </div>
    </div>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."juegouno/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
  </body>
  
</html>


   
<?php }
}
