<?php
/* Smarty version 4.1.1, created on 2022-06-01 17:37:05
  from 'C:\xampp\htdocs\tfg\app\Views\templates\admin\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297ea113d7710_75703807',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6907410fa54923b40092b3cad3ec00f5e74b516e' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\admin\\footer.php',
      1 => 1654122142,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297ea113d7710_75703807 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"><?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"><?php echo '</script'; ?>
>



<?php echo '<script'; ?>
 type="text/javascript">
    function searchBar() {
        // Declare variables
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchBar");
        filter = input.value.toUpperCase();
        table = document.getElementById("adminTable");
        tr = table.getElementsByTagName("tr");

        // Loop through all table rows, and hide those who don't match the search query
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[1];
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    function searchBarUsuarios() {
        // Declare variables
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchBarUsuarios");
        filter = input.value.toUpperCase();
        table = document.getElementById("adminTableUsuarios");
        tr = table.getElementsByTagName("tr");

        // Loop through all table rows, and hide those who don't match the search query
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[1];
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 type="text/javascript">
    $(document).ready(function() {

        var cont = 1;
        var cont2 = 1;

        $("#buttonHistorial").click(function() {
            cont++;
            if(cont%2 == 0){
                $("#invisibleRow").removeClass('d-block');
                $("#invisibleRow").addClass('d-none');
            }else{
                $("#invisibleRow").removeClass('d-none');
                $("#invisibleRow").addClass('d-block');
            }
        });

        $("#buttonControl").click(function() {
            cont2++;
            if(cont2%2 == 0){
                $("#invisibleRow").removeClass('d-block');
                $("#invisibleRow").addClass('d-none');
            }else{
                $("#invisibleRow").removeClass('d-none');
                $("#invisibleRow").addClass('d-block');
            }
        });
    });
<?php echo '</script'; ?>
>
<?php }
}
