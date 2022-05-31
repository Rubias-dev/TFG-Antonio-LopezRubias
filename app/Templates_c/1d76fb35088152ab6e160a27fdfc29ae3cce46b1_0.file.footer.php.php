<?php
/* Smarty version 4.1.1, created on 2022-05-30 05:27:37
  from 'C:\xampp\htdocs\tfg\app\Views\templates\juegodos\normal\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_62949c195ebba6_88501430',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1d76fb35088152ab6e160a27fdfc29ae3cce46b1' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\juegodos\\normal\\footer.php',
      1 => 1653824386,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_62949c195ebba6_88501430 (Smarty_Internal_Template $_smarty_tpl) {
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
 type="module">

  // import kaboom lib
  import kaboom from "https://unpkg.com/kaboom/dist/kaboom.mjs";
  // start the game
  kaboom({
    background: [355, 355, 355]
  })

  // load a default sprite
  
  loadSprite("buttonnext", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buttonnext.png")
  loadSprite("buttonprev", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buttonprev.png")
  loadSprite("restart", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/restart.png")
  loadSprite("burbuja", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png")
  loadSprite("brujita", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/brujita.png")
  loadSprite("caldero", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/caldero.png")
  loadSprite("botonSalir", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/botonSalir.png")
  loadSound("aplausos", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/aplausos.mp3")
  loadSound("incorrecto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/incorrecto.mp3")
  loadSound("fanfarria", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/fanfarria.mp3")


   //Responsive

  var titleWidth = null;
  var titleSize = null;
  var posTitleX = null;
  var posTitleY = null;
  var posBurbuja_unoX = null;
  var posBurbuja_unoY = null;
  var posBurbuja_dosX = null;
  var posBurbuja_dosY = null;
  var scaleBurbuja = null;
  var sizePalabras = null;
  var widthPalabras = null;
  var posPalabra_unoX = null;
  var posPalabra_unoY = null;
  var posPalabra_dosX = null;
  var posPalabra_dosY = null;
  var scaleCaldero = null;
  var posCalderoX = null;
  var posCalderoY = null;
  var posTextAciertoX = null;
  var posTextAciertoY = null;
  var posTextFalloX = null;
  var posTextFalloY = null;
  var scaleButtonNext = null;
  var posButtonNextX = null;
  var posButtonNextY = null;
  var scaleButtonPrev = null;
  var posButtonPrevX = null;
  var posButtonPrevY = null;
  var scaleButtonRest = null;
  var posButtonRestX= null;
  var posButtonRestY = null;
  var sizeAcierto = null;
  var widthAcierto = null;
  var sizeFallo = null;
  var widthFallo = null;
  var posBrujitaX = null;
  var posBrujitaY = null;
  var scaleBrujita = null;
  var bgImage = null;
  var bgAcierto = null;
  var bgFallo = null;
  var bgFinal = null;
  var sizeFinal = null;
  var widthFinal = null;
  var posTextFinalX = null;
  var posTextFinalY = null;
  var posButtonSalirX = null;
  var posButtonSalirY = null;
  var scaleButtonSalir = null;
  var sizePuntuacion = null;
  var widthPuntuacion = null;
  var posTextPuntuacionX = null;
  var posTextPuntuacionY = null;

  if (window.innerWidth <= 375){
    //mobile
    titleWidth = window.innerWidth;
    titleSize = 20;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.09;
    sizePalabras = 25;
    widthPalabras = 200;
    posPalabra_unoX = window.innerWidth/6;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6;
    posPalabra_dosY = window.innerHeight/2;
    scaleCaldero = 0.2;
    posCalderoX = window.innerWidth/3.3;
    posCalderoY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/5;
    sizeAcierto = 40;
    widthAcierto = 300;
    posTextAciertoX = window.innerWidth/7;
    posTextAciertoY = window.innerHeight/7;
    sizeFallo = 35;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/7;
    scaleButtonNext = 0.15;
    scaleButtonPrev = 0.15;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/3.5;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.5;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.07;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 35;
    widthFinal = 400;
    posTextFinalX = window.innerWidth/20;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.4;
    sizePuntuacion = 35;
    widthPuntuacion = 350;
    posTextPuntuacionX = window.innerWidth/15;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  }else if (window.innerWidth > 375 && window.innerWidth <= 463){
    titleWidth = window.innerWidth;
    titleSize = 26;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.11;
    sizePalabras = 28;
    widthPalabras = 250;
    posPalabra_unoX = window.innerWidth/6;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6;
    posPalabra_dosY = window.innerHeight/2;
    scaleCaldero = 0.26;
    posCalderoX = window.innerWidth/3.6;
    posCalderoY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/5;
    sizeAcierto = 60;
    widthAcierto = 400;
    posTextAciertoX = window.innerWidth/15;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 45;
    widthFallo = 450;
    posTextFalloX = window.innerWidth/17;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.2;
    scaleButtonPrev = 0.2;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/3.5;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.7;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2.1;
    scaleButtonRest = 0.09
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5;
    posButtonRestY = window.innerHeight/50;
    sizeFinal = 50;
    widthFinal = 450;
    posTextFinalX = window.innerWidth/20;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.6;
    sizePuntuacion = 45;
    widthPuntuacion = 450;
    posTextPuntuacionX = window.innerWidth/15;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");


  }else if (window.innerWidth > 463 && window.innerWidth <= 576){
    titleWidth = window.innerWidth;
    titleSize = 30;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.13;
    sizePalabras = 35;
    widthPalabras = 250;
    posPalabra_unoX = window.innerWidth/8;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/8;
    posPalabra_dosY = window.innerHeight/2;
    scaleCaldero = 0.3;
    posCalderoX = window.innerWidth/3.3;
    posCalderoY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/5;
    sizeAcierto = 60;
    widthAcierto = 400;
    posTextAciertoX = window.innerWidth/7;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 55;
    widthFallo = 470;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.2;
    scaleButtonPrev = 0.2;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/3.5;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/4;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.8;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2.1;
    scaleButtonRest = 0.1;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/3.8;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 60;
    widthFinal = 560;
    posTextFinalX = window.innerWidth/20;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.7;
    sizePuntuacion = 50;
    widthPuntuacion = 560;
    posTextPuntuacionX = window.innerWidth/10;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  }else if (window.innerWidth > 576 && window.innerWidth <= 768){
    titleWidth = window.innerWidth;
    titleSize = 40;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.15;
    sizePalabras = 40;
    widthPalabras = 300;
    posPalabra_unoX = window.innerWidth/6;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6;
    posPalabra_dosY = window.innerHeight/2;
    scaleCaldero = 0.4;
    posCalderoX = window.innerWidth/3.5;
    posCalderoY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/6;
    sizeAcierto = 70;
    widthAcierto = 750;
    posTextAciertoX = window.innerWidth/7;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 70;
    widthFallo = 750;
    posTextFalloX = window.innerWidth/16;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/3.5;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/4;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.9;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2.1;
    scaleButtonRest = 0.1;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/3.5;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 70;
    widthFinal = 700;
    posTextFinalX = window.innerWidth/8;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.9;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/5.5;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  }else if (window.innerWidth > 768 && window.innerWidth <= 992){
    //tablet
    titleWidth = window.innerWidth;
    titleSize = 35;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.13;
    sizePalabras = 40;
    widthPalabras = 400;
    posPalabra_unoX = window.innerWidth/5.5;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/5.3;
    posPalabra_dosY = window.innerHeight/2;
    scaleCaldero = 0.3;
    posCalderoX = window.innerWidth/2.75;
    posCalderoY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/6;
    sizeAcierto = 90;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth/7;
    posTextAciertoY = window.innerHeight/20;
    sizeFallo = 90;
    widthFallo = 800;
    posTextFalloX = window.innerWidth/13;
    posTextFalloY = window.innerHeight/20;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth/3 + window.innerWidth/3.5;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/4.2;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.7;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest =0.12;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/3.6;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 65;
    widthFinal = 700;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.8;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.65;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/4;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");

  }else if (window.innerWidth > 992 && window.innerWidth <= 1200){
    titleWidth = window.innerWidth-45;
    titleSize = 45;
    posTitleX = window.innerWidth/18;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.13;
    sizePalabras = 40;
    widthPalabras = 500;
    posPalabra_unoX = window.innerWidth/4.85;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/5;
    posPalabra_dosY = window.innerHeight/2;
    scaleCaldero = 0.37;
    posCalderoX = window.innerWidth/2.7;
    posCalderoY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/7;
    sizeAcierto = 95;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth/4.5;
    posTextAciertoY = window.innerHeight/20;
    sizeFallo = 95;
    widthFallo = 800;
    posTextFalloX = window.innerWidth/7;
    posTextFalloY = window.innerHeight/20;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth/3 + window.innerWidth/3.2;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/4.2;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.8;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.13;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/3.5;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 75;
    widthFinal = 900;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.7;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.8;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/3.2;
    posTextPuntuacionY = window.innerHeight/1.26;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 1200 && window.innerWidth <= 1400){
    titleWidth = window.innerWidth-45;
    titleSize = 50;
    posTitleX = window.innerWidth/18;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.13;
    sizePalabras = 45;
    widthPalabras = 600;
    posPalabra_unoX = window.innerWidth/4.85;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/4.9;
    posPalabra_dosY = window.innerHeight/2;
    scaleCaldero = 0.37;
    posCalderoX = window.innerWidth/2.6;
    posCalderoY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/7;
    sizeAcierto = 100;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth/4.2;
    posTextAciertoY = window.innerHeight/20;
    sizeFallo = 100;
    widthFallo = 800;
    posTextFalloX = window.innerWidth/5.8;
    posTextFalloY = window.innerHeight/20;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth/3 + window.innerWidth/3;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/4.2;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.85;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.14;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/3.5;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 90;
    widthFinal = 1200;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.65;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.8;
    sizePuntuacion = 70;
    widthPuntuacion = 1000;
    posTextPuntuacionX = window.innerWidth/3.6;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 1400){
    titleWidth = window.innerWidth-100;
    titleSize = 60;
    posTitleX = window.innerWidth/18;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.2;
    sizePalabras = 50;
    widthPalabras = 700;
    posPalabra_unoX = window.innerWidth/5;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/5;
    posPalabra_dosY = window.innerHeight/2;
    scaleCaldero = 0.55;
    posCalderoX = window.innerWidth/2.6;
    posCalderoY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/9;
    sizeAcierto = 120;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth/3.45;
    posTextAciertoY = window.innerHeight/20;
    sizeFallo = 120;
    widthFallo = 1000;
    posTextFalloX = window.innerWidth/4.2;
    posTextFalloY = window.innerHeight/20;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth/3 + window.innerWidth/2.65;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/4.2;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 1.2;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.25;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 100;
    widthFinal = 1400;
    posTextFinalX = window.innerWidth/3.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.46;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 1;
    sizePuntuacion = 80;
    widthPuntuacion = 1400;
    posTextPuntuacionX = window.innerWidth/3;
    posTextPuntuacionY = window.innerHeight/1.25;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }



  var aciertos = 0;
  var fallos = 0;
  var juego = 'Pseudopalabras';
  var dificultad = 'normal';
  var puntuacion = 0;
  var racha = 1;

  //variables de aciertos
  var aux1 = 0;
  var aux2 = 0;
  var aux3 = 0;
  var aux4 = 0;
  var aux5 = 0;
  var aux6 = 0;
  var aux7 = 0;
  var aux8 = 0;
  var aux9 = 0;
  var aux10 = 0;

  //variables de fallos
  var auxFallo1 = 0;
  var auxFallo2 = 0;
  var auxFallo3 = 0;
  var auxFallo4 = 0;
  var auxFallo5 = 0;
  var auxFallo6 = 0;
  var auxFallo7 = 0;
  var auxFallo8 = 0;
  var auxFallo9 = 0;
  var auxFallo10 = 0;

  
  let pulsarBoton = 0;
  var reloj;

  function detenerse(){
    clearInterval(reloj);
  }

  function clock(){
    let totalTime = 0;

    reloj = setInterval(function(){
      if(totalTime == 3){
        totalTime = 0;
        pulsarBoton = 1;
        detenerse();
      }else{
        pulsarBoton = 0;
      }
      totalTime++;
    },1000);
  }

  //Funcion para numeros aleatorios
  function random(min, max) {
    return Math.floor((Math.random() * (max - min + 1)) + min);
  }

  let curDraggin = null

  // A custom component for handling drag & drop behavior
  function drag() {
    let aux = 0;
    // The displacement between object pos and mouse pos
    let offset = vec2(0)

    return {
      // Name of the component
      id: "drag",
      // This component requires the "pos" and "area" component to work
      require: ["pos", "area", ],
      // "add" is a lifecycle method gets called when the obj is added to scene
      add() {
        // TODO: these need to be checked in reverse order
        // "this" in all methods refer to the obj
        this.onClick(() => {
          if (curDraggin) {
            return
          }
          curDraggin = this
          offset = mousePos().sub(this.pos)
          // Remove the object and re-add it, so it'll be drawn on top
          // readd(this)
          window.addEventListener('mousedown', e => {
            aux = 0
          });
          window.addEventListener('mouseup', e => {
            aux = 1
          });
          while (aux = 0) {
            this.onUpdate(() => {
              this.pos = mousePos()
            })
          }
        })
      },
      // "update" is a lifecycle method gets called every frame the obj is in scene
      update() {
        if (curDraggin === this) {
          cursor("move")
          this.pos = mousePos().sub(offset)
        }
      },
    }

  }
  

  var array = <?php echo json_encode($_smarty_tpl->tpl_vars['array']->value);?>
;
  var arrayPalCorr = <?php echo json_encode($_smarty_tpl->tpl_vars['arrPalabrasCorrectas']->value);?>
;
  var arrayPalFalsas = <?php echo json_encode($_smarty_tpl->tpl_vars['arrPalabrasFalsas']->value);?>
;
  var cont = 1;


  var level1 = array[0];
  var level2 = array[1];
  var level3 = array[2];
  var level4 = array[3];
  var level5 = array[4];
  var level6 = array[5];
  var level7 = array[6];
  var level8 = array[7];
  var level9 = array[8];
  var level10 = array[9];
  var palabraCorrecta1 = arrayPalCorr[level1];
  var palabraCorrecta2 = arrayPalCorr[level2];
  var palabraCorrecta3 = arrayPalCorr[level3];
  var palabraCorrecta4 = arrayPalCorr[level4];
  var palabraCorrecta5 = arrayPalCorr[level5];
  var palabraCorrecta6 = arrayPalCorr[level6];
  var palabraCorrecta7 = arrayPalCorr[level7];
  var palabraCorrecta8 = arrayPalCorr[level8];
  var palabraCorrecta9 = arrayPalCorr[level9];
  var palabraCorrecta10 = arrayPalCorr[level10];
  var palabraFalsa1 = arrayPalFalsas[level1];
  var palabraFalsa2 = arrayPalFalsas[level2];
  var palabraFalsa3 = arrayPalFalsas[level3];
  var palabraFalsa4 = arrayPalFalsas[level4];
  var palabraFalsa5 = arrayPalFalsas[level5];
  var palabraFalsa6 = arrayPalFalsas[level6];
  var palabraFalsa7 = arrayPalFalsas[level7];
  var palabraFalsa8 = arrayPalFalsas[level8];
  var palabraFalsa9 = arrayPalFalsas[level9];
  var palabraFalsa10 = arrayPalFalsas[level10];


  scene(1, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux1 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux1 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux1 == 0 && auxFallo1 == 0){
          fallos++;
          aux1 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo1 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux1 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux1 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux1 == 0 && auxFallo1 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux1 = 1;
          auxFallo1 = 1;
        }
      });
    }

    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });


  scene(2, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux2 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux2 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux2 == 0 && auxFallo2 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux2 = 1;
          auxFallo2 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux2 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux2 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux2 == 0 && auxFallo2 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux2 = 1;
          auxFallo2 = 1;
        }
      });
    }


    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene(3, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux3 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux3 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux3 == 0 && auxFallo3 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux3 = 1;
          auxFallo3 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux3 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux3 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux3 == 0 && auxFallo3 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux3 = 1;
          auxFallo3 = 1;
        }
      });
    }

    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene(4, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux4 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux4 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux4 == 0 && auxFallo4 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux4 = 1;
          auxFallo4 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux4 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux4 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux4 == 0 && auxFallo4 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux4 = 1;
          auxFallo4 = 1;
        }
      });
    }

    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene(5, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux5 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux5 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux5 == 0 && auxFallo5 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux5 = 1;
          auxFallo5 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux5 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux5 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux5 == 0 && auxFallo5 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux5 = 1;
          auxFallo5 = 1;
        }
      });
    }

    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene(6, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux6 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux6 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux6 == 0 && auxFallo6 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux6 = 1;
          auxFallo6 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux6 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux6 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux6 == 0 && auxFallo6 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux6 = 1;
          auxFallo6 = 1;
        }
      });
    }

    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene(7, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux7 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux7 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux7 == 0 && auxFallo7 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux7 = 1;
          auxFallo7 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux7 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux7 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux7 == 0 && auxFallo7 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux7 = 1;
          auxFallo7 = 1;
        }
      });
    }

    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene(8, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux8 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux8 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux8 == 0 && auxFallo8 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux8 = 1;
          auxFallo8 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux8 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux8 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux8 == 0 && auxFallo8 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux8 = 1;
          auxFallo8 = 1;
        }
      });
    }

    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene(9, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux9 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux9 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux9 == 0 && auxFallo9 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux9 = 1;
          auxFallo9 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("correct")
        if (aux9 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux9 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect")
        if(aux9 == 0 && auxFallo9 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux9 = 1;
          auxFallo9 = 1;
        }
      });
    }


    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene(10, () => {

    let background = add([
      sprite("bg"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);

    if (aux == 1) {
      // add character to screen, from a list of components
      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraCorrecta10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])

      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("final")
        if (aux10 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux10 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("final")
        if(aux10 == 0 && auxFallo10 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux10 = 1;
          auxFallo10 = 1;
        }
      });
    } else {
      // add character to screen, from a list of components
      const incorrect = add([
        sprite("burbuja"),
        area(),
        'incorrect',
        pos(posBurbuja_unoX, posBurbuja_unoY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()

      ]);

      add([
        text(palabraFalsa10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_unoX, posPalabra_unoY),
      ])

      const correct = add([
        sprite("burbuja"),
        area(),
        'correct',
        pos(posBurbuja_dosX, posBurbuja_dosY),
        origin("center"), // has a collider
        scale(scaleBurbuja),
        solid(),
        drag()
      ]);

      add([
        text(palabraCorrecta10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra_dosX, posPalabra_dosY),
      ])


      const caldero = add([
        sprite("caldero"),
        area(),
        pos(posCalderoX, posCalderoY),
        "caldero",
        scale(scaleCaldero),
      ]);

      correct.onCollide("caldero", (caldero) => {
        go("final")
        if (aux10 == 0){
          aciertos++;
          racha++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux10 = 1;
        };
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("final")
        if(aux10 == 0 && auxFallo10 == 0){
          fallos++;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux10 = 1;
          auxFallo10 = 1;
        }
      });
    }

    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });



  scene("correct", () => {

    clock();
    play("aplausos")

    let background = add([
      sprite("bgAcierto"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("!CORRECTO!", {
        size: sizeAcierto,
        width: widthAcierto,
      }),
      pos(posTextAciertoX, posTextAciertoY)
    ]);

    const brujita = add([
        sprite("brujita"),
        area(),
        pos(posBrujitaX, posBrujitaY),
        origin("center"), // has a collider
        scale(scaleBrujita),
        solid()
      ]);
    if(cont != 10){
      add([
        'buttonnext',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextX, posButtonNextY),
        scale(scaleButtonNext)
      ]);
    }
   
    add([
      'buttonprev',
      sprite("buttonprev"),
      area(),
      pos(posButtonPrevX, posButtonPrevY),
      scale(scaleButtonPrev)
    ]);

    add([
      'buttonToInit',
      sprite("restart"),
      area(),
      pos(posButtonRestX, posButtonRestY),
      scale(scaleButtonRest)
    ]);

    onClick("buttonnext", () => {
      if(pulsarBoton == 1){
      cont++
      go(cont);
      }
    });
    
    onClick("buttonprev", () => {
      if(pulsarBoton == 1){
      go(cont);
      }
    });
   
    onClick("buttonToInit", () => {
      if(pulsarBoton == 1){
      cont = 1;
      go(cont);
      }
    });
  });


  scene("incorrect", () => {

    clock();
    play("incorrecto")
    let background = add([
      sprite("bgFallo"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("!HAS FALLADO!", {
        size: sizeFallo,
        width: widthFallo,
      }),
      pos(posTextFalloX, posTextFalloY)
    ]);

    const brujita = add([
        sprite("brujita"),
        area(),
        pos(posBrujitaX, posBrujitaY),
        origin("center"), // has a collider
        scale(scaleBrujita),
        solid()
      ]);
    if(cont != 10){
      add([
        'buttonnext',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextX, posButtonNextY),
        scale(scaleButtonNext)
      ]);
    }
    
    add([
      'buttonprev',
      sprite("buttonprev"),
      area(),
      pos(posButtonPrevX, posButtonPrevY),
      scale(scaleButtonPrev)
    ]);

    add([
      'buttonToInit',
      sprite("restart"),
      area(),
      pos(posButtonRestX, posButtonRestY),
      scale(scaleButtonRest)
    ]);

    onClick("buttonnext", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

    onClick("buttonprev", () => {
      if(pulsarBoton == 1){
      go(cont);
      }
    });
    onClick("buttonToInit", () => {
      if(pulsarBoton == 1){
      cont = 1;
      go(cont);
      }
    });
  });


  scene("final", () => {

    play("fanfarria")
    let background = add([
      sprite("bgFinal"),
      // Make the background centered on the screen
      pos(width() / 2, height() / 2),
      origin("center"),
      // Allow the background to be scaled
      scale(1),
      // Keep the background position fixed even when the camera moves
      fixed()
    ]);
    // Scale the background to cover the screen
    background.scaleTo(Math.max(
      width() / bgImage.tex.width,
      height() / bgImage.tex.height
    ));

    add([
      text("!HAS ACABADO!", {
        size: sizeFallo,
        width: widthFallo,
      }),
      pos(posTextFalloX, posTextFalloY)
    ]);

    add([
      text("PUNTUACION:" + puntuacion, {
        size: sizePuntuacion,
        width: widthPuntuacion,
      }),
      pos(posTextPuntuacionX, posTextPuntuacionY)
    ]);

    const brujita = add([
      sprite("brujita"),
      area(),
      pos(posBrujitaX, posBrujitaY),
      origin("center"), // has a collider
      scale(scaleBrujita),
      solid()
    ]);

    add([
      'botonSalir',
      sprite("botonSalir"),
      area(),
      pos(posButtonSalirX, posButtonSalirY),
      scale(scaleButtonSalir)
    ]);


    onClick("botonSalir", (obj) => {
      window.location.assign(base_url + 'home');
    });


    var $sendArray = {};

    $sendArray['aciertos'] = String(aciertos);
    $sendArray['fallos'] = String(fallos);
    $sendArray['juego'] = String(juego);
    $sendArray['dificultad'] = String(dificultad);
    $sendArray['puntuacion'] = String(puntuacion);

    var $sendArrayJSON = JSON.stringify($sendArray); 

    $.ajax({
        url: base_url + 'administracion-de-juegos',
        type: 'POST',
        data: $sendArrayJSON,
        dataType: 'JSON',
        cache: false,
        contentType: false,
        processData: false,
        success: function(data){
        
          if(data.respuesta === 'si'){
          
          }else if(data.respuesta === 'no'){
          
          }
        }   
    });

    });
  go(1);
<?php echo '</script'; ?>
><?php }
}
