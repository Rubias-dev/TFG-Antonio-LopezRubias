<?php
/* Smarty version 4.1.1, created on 2022-06-01 17:37:05
  from 'C:\xampp\htdocs\tfg\app\Views\templates\admin\body.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297ea11349594_35283526',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '66e89769923548719c39b84a3200b3b64e658c07' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\admin\\body.php',
      1 => 1654122974,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297ea11349594_35283526 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."admin/header.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<body>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."topbar/topbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
  <div class="row gx-0 justify-content-center align-items-center mb-5">
    <div class="col-3 m-0 mt-5  text-center">
      <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
registro">
        <button type="button" class="btn btn-login">
          <h4>Registrar usuario</h4>
        </button>
      </a>
    </div>
    <div class="col-3 m-0 mt-5  text-center">
      <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
eliminarUsuario">
        <button type="button" class="btn btn-login">
          <h4>Eliminar usuario</h4>
        </button>
      </a>
    </div>
    <div class="col-3 m-0 mt-5  text-center">
      <a href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
eliminarHistorial">
        <button type="button" class="btn btn-login">
          <h4>Eliminar historial</h4>
        </button>
      </a>
    </div>

    <div class="col-7 m-0 mt-5  text-center">
      <button id="buttonHistorial" class="btn btn-login" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHistorial" aria-expanded="false" aria-controls="collapseHistorial">
        <h4>Tabla de historial de usuarios</h4>
      </button>
    </div>

    <div class="collapse" id="collapseHistorial">
      <div class="row gx-0 justify-content-center align-items-center">
        <div class="col-10 text-end mt-5">
          <input class="m-0" type="text" id="searchBar" onkeyup="searchBar()" placeholder="Buscar por nombre...">
        </div>
        <div class="col-xxl-10">
          <table id="adminTable" class="table table-hover table-success table-bordered caption-top">
            <caption class="text-center text-black">
              <h2>Historial de usuarios</h2>
            </caption>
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
                <th>Hora</th>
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


    <div class="col-7 m-0 mt-5  text-center">
      <button id="buttonControl" class="btn btn-login" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUsuarios" aria-expanded="false" aria-controls="collapseUsuarios">
        <h4>Tabla de control de usuarios</h4>
      </button>
    </div>

    <div class="collapse" id="collapseUsuarios">
      <div class="row gx-0 justify-content-center align-items-center">
        <div class="col-10 text-end mt-5">
          <input class="m-0" type="text" id="searchBarUsuarios" onkeyup="searchBarUsuarios()" placeholder="Buscar por nombre...">
        </div>
        <div class="col-xxl-10">
          <table id="adminTableUsuarios" class="table table-hover table-success table-bordered caption-top">
            <caption class="text-center text-black">
              <h2>Control de usuarios</h2>
            </caption>
            <thead>
              <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Contraseña</th>
                <th>Tipo</th>
                <!-- <th>Activo</th> -->
              </tr>
            </thead>
            <tbody>

              <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['itemsUsuarios']->value, 'item', false, 'key');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?>
              <tr>
                <td><?php echo $_smarty_tpl->tpl_vars['item']->value['id'];?>
</td>
                <td><?php echo $_smarty_tpl->tpl_vars['item']->value['usuario'];?>
</td>
                <td><?php echo $_smarty_tpl->tpl_vars['item']->value['password'];?>
</td>
                <td><?php echo $_smarty_tpl->tpl_vars['item']->value['type'];?>
</td>
                <!-- <td>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="checkActive-<?php echo $_smarty_tpl->tpl_vars['item']->value['id'];?>
">
                    <label class="form-check-label" for="checkActive">
                    </label>
                  </div>
                </td> -->
              </tr>
              <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </tbody>
          </table>
        </div>
      </div>
    </div>


  </div>

  <div id="invisibleRow" class="row gx-0 py-5 my-5 d-block">
    <div class="col-12 my-5 py-3"></div>
  </div>


  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."admin/footer.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</body>

<footer>
  <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['viewurl']->value)."downbar/downbar.php", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</footer>

</html><?php }
}
