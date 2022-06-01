<?php
/* Smarty version 4.1.1, created on 2022-06-01 17:36:49
  from 'C:\xampp\htdocs\tfg\app\Views\templates\profile\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297ea015bc5e1_54498554',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'be8e88413cfba8ec718ab0c7a847e1c3df4e8abc' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\profile\\body.php',
      1 => 1654122949,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297ea015bc5e1_54498554 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."profile/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."topbar/topbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
  <div class="row gx-0 justify-content-center align-items-center mb-5">
    <div class="col-12 col-md-11 col-xxl-10">
      <div class="table-responsive">
        <table id="profileTable" class="table table-hover table-success table-bordered caption-top colorPrimary">
          <caption class="text-center text-black">
            <h2 class="my-4 fw-bold colorPrimary">Tus partidas</h2>
          </caption>
          <thead>
            <tr>
              <th>Juego</th>
              <th>Dificultad</th>
              <th>Aciertos</th>
              <th>Fallos</th>
              <th>Puntuación</th>
              <th>Fecha</th>
              <th>Hora</th>
            </tr>
          </thead>
          <tbody>

            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['itemsUsuario']->value, 'item', false, 'key');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?>
            <tr>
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
              <td><?php echo $_smarty_tpl->tpl_vars['item']->value['hora'];?>
</td>
            </tr>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  
  <div id="invisibleRow" class="row gx-0 py-5 my-5 d-block">
    <div class="col-12 my-5 py-3"></div>
  </div>

  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."profile/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

<footer>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."downbar/downbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</footer>
</html><?php }
}
