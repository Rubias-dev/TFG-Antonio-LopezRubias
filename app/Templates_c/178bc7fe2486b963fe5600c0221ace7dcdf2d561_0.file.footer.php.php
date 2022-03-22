<?php
/* Smarty version 4.1.0, created on 2022-03-22 08:46:04
  from 'C:\xampp\htdocs\tfg\app\Views\templates\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.0',
  'unifunc' => 'content_6239d31c1edb80_48427256',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '178bc7fe2486b963fe5600c0221ace7dcdf2d561' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\footer.php',
      1 => 1647956509,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6239d31c1edb80_48427256 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>

      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
      integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
      crossorigin="anonymous"
    >
<?php echo '</script'; ?>
>
    <?php echo '<script'; ?>

      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
      integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
      crossorigin="anonymous"
    >
<?php echo '</script'; ?>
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
><?php }
}
