<?php
/* Smarty version 4.1.0, created on 2022-05-17 05:29:41
  from 'C:\xampp\htdocs\tfg\app\Views\templates\mainpage\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.0',
  'unifunc' => 'content_62837915bd20b8_52866724',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '14b7de2a33371b9741dad665392a76497ecb0bfc' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\mainpage\\body.php',
      1 => 1652783380,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_62837915bd20b8_52866724 (Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."mainpage/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
  <body>
    <div class="container-fluid h-100">
      <div class="row justify-content-center">
        <div class="col-12 mt-5 text-center">
          <h1><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h1>
          <p><?php echo $_smarty_tpl->tpl_vars['subtitle']->value;?>
</p>
        </div>
      </div>
    </div>

    <div class="container-fluid h-100">
      <div class="row justify-content-center align-items-center">
        <div class="col-12 m-5 text-center">
          <a href="app\Views\templates\juegouno\body.php" rel="nofollow">
            <button type="button" class="btn btn-primary">Primary</button>
          </a>
        </div>
        <div class="col-12 m-5 text-center">
        <a href="<?php echo $_smarty_tpl->tpl_vars['viewurl']->value;?>
juegodos" rel="nofollow">
          <button type="button" class="btn btn-primary">Primary</button>
          </a>
        </div>
        <div class="col-12 m-5 text-center">
        <a href="<?php echo $_smarty_tpl->tpl_vars['viewurl']->value;?>
juegotres" rel="nofollow">
          <button type="button" class="btn btn-primary">Primary</button>
          </a>
        </div>
        <div class="col-12 m-5 text-center">
        <a href="<?php echo $_smarty_tpl->tpl_vars['viewurl']->value;?>
juegouno" rel="nofollow">
          <button type="button" class="btn btn-primary">Primary</button>
          </a>
        </div>
      </div>
    </div>











    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."mainpage/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
  </body>
  
</html>


   
<?php }
}
