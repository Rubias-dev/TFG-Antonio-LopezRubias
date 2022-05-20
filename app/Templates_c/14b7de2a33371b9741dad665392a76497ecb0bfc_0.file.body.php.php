<?php
/* Smarty version 4.1.1, created on 2022-05-20 15:11:25
  from 'C:\xampp\htdocs\tfg\app\Views\templates\mainpage\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6287f5ed4768e2_17594811',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '14b7de2a33371b9741dad665392a76497ecb0bfc' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\mainpage\\body.php',
      1 => 1653077476,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6287f5ed4768e2_17594811 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."mainpage/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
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



        <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."mainpage/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

</html><?php }
}
