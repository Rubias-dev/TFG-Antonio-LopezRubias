<?php
/* Smarty version 4.1.1, created on 2022-05-20 14:22:44
  from 'C:\xampp\htdocs\tfg\app\Views\templates\register\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6287ea8479b4b3_31737895',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4dafe789cf2b0fa9ac57f4c3aa8ea15ad3247c31' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\register\\footer.php',
      1 => 1653072881,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6287ea8479b4b3_31737895 (Smarty_Internal_Template $_smarty_tpl) {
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
  var base_url = "<?php echo $_smarty_tpl->tpl_vars['baseurl']->value;?>
";
<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 type="text/javascript">
  $(document).ready(function() {

    $("#btn-register").click(function() {
      validator();
    });

    var validator = function() {

      $("#form-register").validate({

        rules: {
          "usuario": {
            required: !0,
            minlength: 3,
            maxlength: 20,
          },
          "password": {
            required: !0,
            minlength: 8,
            maxlength: 20,
          },
          "password2": {
            required: !0,
            minlength: 8,
            maxlength: 20,
            equalTo: "#password",
          },
        },
        messages: {
          "usuario": {
            required: "<b style='color:#5A6268'>Por favor introduzca su nombre de usuario.</b>",
            maxlength: "<b style='color:#5A6268'>El nombre de usuario no puede contener más de 20 caracteres.</b>",
            minlength: "<b style='color:#5A6268'>El nombre de usuario no puede contener menos de 3 caracteres.</b>",
          },
          "password": {
            required: "<b style='color:#5A6268'>Por favor introduzca su contraseña.</b>",
            maxlength: "<b style='color:#5A6268'>La contraseña no puede contener más de 20 caracteres.</b>",
            minlength: "<b style='color:#5A6268'>La contraseña no puede contener menos de 8 caracteres.</b>",
          },
          "password2": {
            required: "<b style='color:#5A6268'>Por favor vuelva a introducir su contraseña.</b>",
            maxlength: "<b style='color:#5A6268'>La contraseña no puede contener más de 20 caracteres.</b>",
            minlength: "<b style='color:#5A6268'>La contraseña no puede contener menos de 8 caracteres.</b>",
            equalTo: "<b style='color:#5A6268'>Las contraseñas no coinciden.</b>",
          },
        },

        ignore: [],
        errorClass: "invalid-feedback animated fadeInUp",
        errorElement: "div",
        errorPlacement: function(e, a) {
          jQuery(a).parents(".mb-3").append(e);
        },
        highlight: function(e) {
          jQuery(e).closest(".mb-3").removeClass("is-invalid").addClass("is-invalid");
        },
        success: function(e) {
          jQuery(e).closest(".mb-3").removeClass("is-invalid"), jQuery(e).remove();
        },

        submitHandler: function(form, event) {
          event.preventDefault();

          var formData = new FormData($("#form-register")[0]);

          $.ajax({
              url: base_url + 'registro-de-usuarios',
              type: 'POST',
              data: formData,
              dataType: 'JSON',
              cache: false,
              contentType: false,
              processData: false,
              beforeSend: function(data){
                /* $('#page-loader').fadeIn('fast'); */
              },
              success: function(data){
              /*   $('#page-loader').fadeOut('fast'); */

                if(data.respuesta === 'si'){
                  $("#form-register")[0].reset();

                  $('#msg-toast-success').html(data.msg);
                  $('#toast-success').toast('show');
                  
                }else if(data.respuesta === 'no'){

                  $('#msg-toast-failed').html(data.msg);
                  $('#toast-failed').toast('show');
                }
              }   
          });
        }
      });

    }
  });
<?php echo '</script'; ?>
><?php }
}
