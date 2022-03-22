<?php
/* Smarty version 4.1.0, created on 2022-03-22 08:47:35
  from 'C:\xampp\htdocs\tfg\app\Views\templates\mainpage\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.0',
  'unifunc' => 'content_6239d377b5bd69_25148917',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '14b7de2a33371b9741dad665392a76497ecb0bfc' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\mainpage\\body.php',
      1 => 1647956854,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6239d377b5bd69_25148917 (Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."mainpage/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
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
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."mainpage/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
  </body>
  
</html>


   
<?php }
}
