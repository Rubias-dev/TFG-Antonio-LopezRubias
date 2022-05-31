<?php
/* Smarty version 4.1.1, created on 2022-05-28 12:12:31
  from 'C:\xampp\htdocs\tfg\app\Views\templates\admin\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_629257ff69a026_48292199',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '66e89769923548719c39b84a3200b3b64e658c07' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\admin\\body.php',
      1 => 1653757862,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_629257ff69a026_48292199 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."admin/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."topbar/topbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
  <div class="row justify-content-center">
    <div class="col-10 text-end mt-5">
      <input class="m-0" type="text" id="searchBar" onkeyup="searchBar()" placeholder="Buscar por nombre...">
    </div>
    <div class="col-xxl-10">
      <table id="adminTable" class="table table-hover table-success table-bordered caption-top">
        <caption class="text-center text-black"><h2>Tabla de Datos</h2></caption>
        <thead>
          <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Juego</th>
            <th>Dificultad</th>
            <th>Aciertos</th>
            <th>Fallos</th>
            <th>Puntuación</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>

          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['items']->value, 'item', false, 'key');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?>
          <tr>
            <td><?php echo $_smarty_tpl->tpl_vars['item']->value['id'];?>
</td>
            <td><?php echo $_smarty_tpl->tpl_vars['item']->value['usuario'];?>
</td>
            <td><?php echo $_smarty_tpl->tpl_vars['item']->value['juego'];?>
</td>
            <td><?php echo $_smarty_tpl->tpl_vars['item']->value['dificultad'];?>
</td>
            <td><?php echo $_smarty_tpl->tpl_vars['item']->value['aciertos'];?>
</td>
            <td><?php echo $_smarty_tpl->tpl_vars['item']->value['fallos'];?>
</td>
            <td><?php echo $_smarty_tpl->tpl_vars['item']->value['puntuacion'];?>
</td>
            <td><?php echo $_smarty_tpl->tpl_vars['item']->value['fecha'];?>
</td>
          </tr>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </tbody>
      </table>
    </div>
  </div>


  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."admin/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

</html><?php }
}
