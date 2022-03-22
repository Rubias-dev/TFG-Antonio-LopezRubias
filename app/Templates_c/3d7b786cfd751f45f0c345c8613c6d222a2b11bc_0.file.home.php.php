<?php
/* Smarty version 4.1.0, created on 2022-03-22 08:06:18
  from 'C:\xampp\htdocs\tfg\app\Views\home.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.0',
  'unifunc' => 'content_6239c9ca55fbd8_99056500',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3d7b786cfd751f45f0c345c8613c6d222a2b11bc' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\home.php',
      1 => 1647954377,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6239c9ca55fbd8_99056500 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
/assets/css/styles.css">

    <title><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</title>
  </head>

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

    <?php echo '<script'; ?>

      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
      integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
      crossorigin="anonymous"
    ><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>

      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
      integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
      crossorigin="anonymous"
    ><?php echo '</script'; ?>
>

    <?php echo '<script'; ?>
 type="module">
      // import kaboom lib
      import kaboom from "https://unpkg.com/kaboom/dist/kaboom.mjs";

      // initialize kaboom context
      kaboom();

      // add a piece of text at position (120, 80)
      add([text("hello"), pos(120, 80)]);
    <?php echo '</script'; ?>
>
  </body>
</html>
<?php }
}
