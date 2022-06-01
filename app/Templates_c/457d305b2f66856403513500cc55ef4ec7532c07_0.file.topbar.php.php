<?php
/* Smarty version 4.1.1, created on 2022-06-01 04:30:21
  from 'C:\xampp\htdocs\tfg\app\Views\templates\topbar\topbar.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_629731adceaa39_72824295',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '457d305b2f66856403513500cc55ef4ec7532c07' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\topbar\\topbar.php',
      1 => 1654075819,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_629731adceaa39_72824295 (Smarty_Internal_Template $_smarty_tpl) {
?><nav class="navbar navbar-expand-lg navbar-light p-0 bg-light">
    <div class="container-fluid p-0">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 align-items-center justify-content-center">
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
home">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Home</span>
                    </li>
                </a>
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
dificultadJuegodos">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Pseudopalabras</span>
                    </li>
                </a>
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
dificultadJuegocuatro">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Elige la letra</span>
                    </li>
                </a>
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
dificultadJuegotres">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Rimas</span>
                    </li>
                </a>
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
dificultadJuegouno">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Retirada del fonema</span>
                    </li>
                </a>
                <?php if ($_smarty_tpl->tpl_vars['admin']->value == "admin") {?>
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
admin">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Panel de administrador</span>
                    </li>
                </a>
                <?php } else { ?>
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
profile">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 fs-lg-6 active">Tu perfil</span>
                    </li>
                </a>
                <?php }?>
                <?php if ($_smarty_tpl->tpl_vars['sesion']->value == '') {?>
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
login">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Iniciar sesión</span>
                    </li>
                </a>
                <?php } else { ?>
                <a aria-current="page" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
logout">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active" id="btn-logout">Salir</span>
                    </li>
                </a>
                <?php }?>
            </ul>
        </div>
    </div>
</nav><?php }
}
