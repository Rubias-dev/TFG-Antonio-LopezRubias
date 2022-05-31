<?php
/* Smarty version 4.1.1, created on 2022-05-31 11:11:51
  from 'C:\xampp\htdocs\tfg\app\Views\templates\juegocuatro\normal\cuatroLetras\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_62963e47de8477_48432276',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '19dd5d455e9c947769f5a4b0a0b561f13f0720b8' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\juegocuatro\\normal\\cuatroLetras\\footer.php',
      1 => 1654013500,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_62963e47de8477_48432276 (Smarty_Internal_Template $_smarty_tpl) {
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
  loadSprite("brujita", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/brujita.png")
  loadSprite("botonSalir", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/botonSalir.png")


  loadSprite("aro", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/aro.png")
  loadSprite("bata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/bata.png")
  loadSprite("boca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/boca.png")
  loadSprite("bocadillo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/bocadillo.png")
  loadSprite("bote", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/bote.png")
  loadSprite("botella", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/botella.png")
  loadSprite("callar", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/callar.png")
  loadSprite("cama", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/cama.png")
  loadSprite("camara", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/camara.png")
  loadSprite("camilla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/camilla.png")
  loadSprite("camisa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/camisa.png")
  loadSprite("candado", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/candado.png")
  loadSprite("cara", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/cara.png")
  loadSprite("caracol", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/caracol.png")
  loadSprite("caro", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/caro.png")
  loadSprite("carpeta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/carpeta.png")
  loadSprite("carta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/carta.png")
  loadSprite("casa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/casa.png")
  loadSprite("cola", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/cola.png")
  loadSprite("comer", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/comer.png")
  loadSprite("cometa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/cometa.png")
  loadSprite("corbata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/corbata.png")
  loadSprite("dado", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/dado.png")
  loadSprite("foca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/foca.png")
  loadSprite("galleta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/galleta.png")
  loadSprite("gato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/gato.png")
  loadSprite("kimono", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/kimono.png")
  loadSprite("lago", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/lago.png")
  loadSprite("leche", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/leche.png")
  loadSprite("libro", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/libro.png")
  loadSprite("luna", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/luna.png")
  loadSprite("mapa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/mapa.png")
  loadSprite("mapache", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/mapache.png")
  loadSprite("medusa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/medusa.png")
  loadSprite("mesa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/mesa.png")
  loadSprite("mesilla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/mesilla.png")
  loadSprite("misa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/misa.png")
  loadSprite("molino", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/molino.png")
  loadSprite("mono", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/mono.png")
  loadSprite("oca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/oca.png")
  loadSprite("ola", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/ola.png")
  loadSprite("palo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/palo.png")
  loadSprite("paloma", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/paloma.png")
  loadSprite("pantalon", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pantalon.png")
  loadSprite("pato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pato.png")
  loadSprite("pecera", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pecera.png")
  loadSprite("pelo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pelo.png")
  loadSprite("pelota", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pelota.png")
  loadSprite("pera", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pera.png")
  loadSprite("pie", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pie.png")
  loadSprite("piedra", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/piedra.png")
  loadSprite("pino", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pino.png")
  loadSprite("pinocho", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pinocho.png")
  loadSprite("pirata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/pirata.png")
  loadSprite("plata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/plata.png")
  loadSprite("platano", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/platano.png")
  loadSprite("rata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/rata.png")
  loadSprite("silla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/silla.png")
  loadSprite("talon", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/talon.png")
  loadSprite("vela", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/vela.png")
  loadSprite("zapato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/zapato.png")
  loadSprite("brujita", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegouno/brujita.png")
  loadSprite("buttonnext", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buttonnext.png")
  loadSprite("buttonprev", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buttonprev.png")
  loadSprite("restart", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/restart.png")
  loadSprite("caldero", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/caldero.png")
  loadSprite("botonSalir", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/botonSalir.png")
  loadSprite("botonSonido", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/botonSonido.png")


  loadSound("aplausos", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/aplausos.mp3")
  loadSound("fanfarria", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/fanfarria.mp3")
  loadSound("correctoJuego", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegocuatro/correctoJuego4.mp3")
  




   //Responsive

  var scaleCaldero = null;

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

  var posImgUnoX = null;
  var posImgUnoY = null;
  var posImgDosX = null;
  var posImgDosY = null;
  var posImgTresX = null;
  var posImgTresY = null;
  var posImgCuatroX = null;
  var posImgCuatroY = null;
  var scaleImg = null;
  var posCalderoUnoX = null;
  var posCalderoUnoY = null;
  var posCalderoDosX = null;
  var posCalderoDosY = null;
  var posCalderoTresX = null;
  var posCalderoTresY = null;
  var posCalderoCuatroX = null;
  var posCalderoCuatroY = null;
  var letrasSize = null;
  var posLetra1X = null;
  var posLetra1Y = null;
  var posLetra2X = null;
  var posLetra2Y = null;
  var posLetra3X = null;
  var posLetra3Y = null;
  var posLetra4X = null;
  var posLetra4Y = null;
  var posLetra5X = null;
  var posLetra5Y = null;
  var posLetra6X = null;
  var posLetra6Y = null;
  var posLetra7X = null;
  var posLetra7Y = null;
  var posLetra8X = null;
  var posLetra8Y = null;
  var posLetra9X = null;
  var posLetra9Y = null;
  var posLetra10X = null;
  var posLetra10Y = null;
  var posButtonNextGameX = null;
  var posButtonNextGameY = null;
  var scaleButtonNextGame = null;
  var posImgFinal1X = null;
  var posImgFinal1Y = null;
  var posImgFinal2X = null;
  var posImgFinal2Y = null;
  var posImgFinal3X = null;
  var posImgFinal3Y = null;
  var posImgFinal4X = null;
  var posImgFinal4Y = null;
  var posImgFinal5X = null;
  var posImgFinal5Y = null;
  var posImgFinal6X = null;
  var posImgFinal6Y = null;
  var scaleImgFinal = null;








  if (window.innerWidth <= 375){
    //mobile
   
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
    

    scaleCaldero = 0.05;
    posImgUnoX = window.innerWidth/8;
    posImgUnoY = window.innerHeight/5;
    posImgDosX = window.innerWidth/8 + window.innerWidth/4;
    posImgDosY = window.innerHeight/5;
    posImgTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posImgTresY = window.innerHeight/5;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posImgCuatroY = window.innerHeight/5;
    scaleImg = 0.15;
    posCalderoUnoX = window.innerWidth/8;
    posCalderoUnoY = window.innerHeight/2.5;
    posCalderoDosX = window.innerWidth/8 + window.innerWidth/4;
    posCalderoDosY = window.innerHeight/2.5;
    posCalderoTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoTresY = window.innerHeight/2.5;
    posCalderoCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoCuatroY = window.innerHeight/2.5;
    letrasSize = 60;
    posLetra1X = window.innerWidth/4;
    posLetra1Y = window.innerHeight/1.8;
    posLetra2X = window.innerWidth/4 + window.innerWidth/8;
    posLetra2Y = window.innerHeight/1.8;
    posLetra3X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra3Y = window.innerHeight/1.8;
    posLetra4X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra4Y = window.innerHeight/1.8;
    posLetra5X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra5Y = window.innerHeight/1.8;
    posLetra6X = window.innerWidth/4;
    posLetra6Y = window.innerHeight/1.4;
    posLetra7X = window.innerWidth/4 + window.innerWidth/8;
    posLetra7Y = window.innerHeight/1.4;
    posLetra8X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra8Y = window.innerHeight/1.4;
    posLetra9X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra9Y = window.innerHeight/1.4;
    posLetra10X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.4;
    posButtonNextGameX = window.innerWidth/2.5;
    posButtonNextGameY = window.innerHeight/1.8;
    scaleButtonNextGame = 0.2;

    posImgFinal1X = window.innerWidth/10;
    posImgFinal1Y = window.innerHeight/14;
    posImgFinal2X = window.innerWidth/10 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal2Y = window.innerHeight/14;
    posImgFinal3X = window.innerWidth/10;
    posImgFinal3Y = window.innerHeight/3;
    posImgFinal4X = window.innerWidth/10 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal4Y = window.innerHeight/3;
    posImgFinal5X = window.innerWidth/10;
    posImgFinal5Y = window.innerHeight/1.6;
    posImgFinal6X = window.innerWidth/10 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal6Y = window.innerHeight/1.6;
    scaleImgFinal = 0.28;

    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  }else if (window.innerWidth > 375 && window.innerWidth <= 463){
   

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


    scaleCaldero = 0.05;
    posImgUnoX = window.innerWidth/8;
    posImgUnoY = window.innerHeight/5;
    posImgDosX = window.innerWidth/8 + window.innerWidth/4;
    posImgDosY = window.innerHeight/5;
    posImgTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posImgTresY = window.innerHeight/5;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posImgCuatroY = window.innerHeight/5;
    scaleImg = 0.2;
    posCalderoUnoX = window.innerWidth/8;
    posCalderoUnoY = window.innerHeight/2.5;
    posCalderoDosX = window.innerWidth/8 + window.innerWidth/4;
    posCalderoDosY = window.innerHeight/2.5;
    posCalderoTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoTresY = window.innerHeight/2.5;
    posCalderoCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoCuatroY = window.innerHeight/2.5;
    letrasSize = 60;
    posLetra1X = window.innerWidth/4;
    posLetra1Y = window.innerHeight/1.5;
    posLetra2X = window.innerWidth/4 + window.innerWidth/8;
    posLetra2Y = window.innerHeight/1.5;
    posLetra3X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra3Y = window.innerHeight/1.5;
    posLetra4X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra4Y = window.innerHeight/1.5;
    posLetra5X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra5Y = window.innerHeight/1.5;
    posLetra6X = window.innerWidth/4;
    posLetra6Y = window.innerHeight/1.23;
    posLetra7X = window.innerWidth/4 + window.innerWidth/8;
    posLetra7Y = window.innerHeight/1.23;
    posLetra8X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra8Y = window.innerHeight/1.23;
    posLetra9X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra9Y = window.innerHeight/1.23;
    posLetra10X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.23;
    posButtonNextGameX = window.innerWidth/2.5;
    posButtonNextGameY = window.innerHeight/1.6;
    scaleButtonNextGame = 0.2;

    posImgFinal1X = window.innerWidth/8;
    posImgFinal1Y = window.innerHeight/14;
    posImgFinal2X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal2Y = window.innerHeight/14;
    posImgFinal3X = window.innerWidth/8;
    posImgFinal3Y = window.innerHeight/3;
    posImgFinal4X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal4Y = window.innerHeight/3;
    posImgFinal5X = window.innerWidth/8;
    posImgFinal5Y = window.innerHeight/1.6;
    posImgFinal6X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal6Y = window.innerHeight/1.6;
    scaleImgFinal = 0.33;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");


  }else if (window.innerWidth > 463 && window.innerWidth <= 576){
    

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


    
    scaleCaldero = 0.07;
    posImgUnoX = window.innerWidth/8;
    posImgUnoY = window.innerHeight/5;
    posImgDosX = window.innerWidth/8 + window.innerWidth/4;
    posImgDosY = window.innerHeight/5;
    posImgTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posImgTresY = window.innerHeight/5;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posImgCuatroY = window.innerHeight/5;
    scaleImg = 0.21;
    posCalderoUnoX = window.innerWidth/8;
    posCalderoUnoY = window.innerHeight/2.5;
    posCalderoDosX = window.innerWidth/8 + window.innerWidth/4;
    posCalderoDosY = window.innerHeight/2.5;
    posCalderoTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoTresY = window.innerHeight/2.5;
    posCalderoCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoCuatroY = window.innerHeight/2.5;
    letrasSize = 70;
    posLetra1X = window.innerWidth/4;
    posLetra1Y = window.innerHeight/1.5;
    posLetra2X = window.innerWidth/4 + window.innerWidth/8;
    posLetra2Y = window.innerHeight/1.5;
    posLetra3X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra3Y = window.innerHeight/1.5;
    posLetra4X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra4Y = window.innerHeight/1.5;
    posLetra5X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra5Y = window.innerHeight/1.5;
    posLetra6X = window.innerWidth/4;
    posLetra6Y = window.innerHeight/1.23;
    posLetra7X = window.innerWidth/4 + window.innerWidth/8;
    posLetra7Y = window.innerHeight/1.23;
    posLetra8X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra8Y = window.innerHeight/1.23;
    posLetra9X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra9Y = window.innerHeight/1.23;
    posLetra10X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.23;
    posButtonNextGameX = window.innerWidth/2.7;
    posButtonNextGameY = window.innerHeight/1.6;
    scaleButtonNextGame = 0.3;

    posImgFinal1X = window.innerWidth/8;
    posImgFinal1Y = window.innerHeight/14;
    posImgFinal2X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal2Y = window.innerHeight/14;
    posImgFinal3X = window.innerWidth/8;
    posImgFinal3Y = window.innerHeight/3;
    posImgFinal4X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal4Y = window.innerHeight/3;
    posImgFinal5X = window.innerWidth/8;
    posImgFinal5Y = window.innerHeight/1.6;
    posImgFinal6X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal6Y = window.innerHeight/1.6;
    scaleImgFinal = 0.4;



    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  }else if (window.innerWidth > 576 && window.innerWidth <= 768){
   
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

    

    
    scaleCaldero = 0.08;
    posImgUnoX = window.innerWidth/8;
    posImgUnoY = window.innerHeight/5;
    posImgDosX = window.innerWidth/8 + window.innerWidth/4;
    posImgDosY = window.innerHeight/5;
    posImgTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posImgTresY = window.innerHeight/5;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posImgCuatroY = window.innerHeight/5;
    scaleImg = 0.27;
    posCalderoUnoX = window.innerWidth/8;
    posCalderoUnoY = window.innerHeight/2.5;
    posCalderoDosX = window.innerWidth/8 + window.innerWidth/4;
    posCalderoDosY = window.innerHeight/2.5;
    posCalderoTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoTresY = window.innerHeight/2.5;
    posCalderoCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoCuatroY = window.innerHeight/2.5;
    letrasSize = 100;
    posLetra1X = window.innerWidth/4;
    posLetra1Y = window.innerHeight/1.5;
    posLetra2X = window.innerWidth/4 + window.innerWidth/8;
    posLetra2Y = window.innerHeight/1.5;
    posLetra3X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra3Y = window.innerHeight/1.5;
    posLetra4X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra4Y = window.innerHeight/1.5;
    posLetra5X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra5Y = window.innerHeight/1.5;
    posLetra6X = window.innerWidth/4;
    posLetra6Y = window.innerHeight/1.23;
    posLetra7X = window.innerWidth/4 + window.innerWidth/8;
    posLetra7Y = window.innerHeight/1.23;
    posLetra8X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra8Y = window.innerHeight/1.23;
    posLetra9X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra9Y = window.innerHeight/1.23;
    posLetra10X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.23;
    posButtonNextGameX = window.innerWidth/2.7;
    posButtonNextGameY = window.innerHeight/1.6;
    scaleButtonNextGame = 0.4;

    posImgFinal1X = window.innerWidth/8;
    posImgFinal1Y = window.innerHeight/14;
    posImgFinal2X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal2Y = window.innerHeight/14;
    posImgFinal3X = window.innerWidth/8;
    posImgFinal3Y = window.innerHeight/3;
    posImgFinal4X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal4Y = window.innerHeight/3;
    posImgFinal5X = window.innerWidth/8;
    posImgFinal5Y = window.innerHeight/1.6;
    posImgFinal6X = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/6;
    posImgFinal6Y = window.innerHeight/1.6;
    scaleImgFinal = 0.5;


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

     

    
    scaleCaldero = 0.08;
    posImgUnoX = window.innerWidth/8;
    posImgUnoY = window.innerHeight/4;
    posImgDosX = window.innerWidth/8 + window.innerWidth/4;
    posImgDosY = window.innerHeight/4;
    posImgTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posImgTresY = window.innerHeight/4;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posImgCuatroY = window.innerHeight/4;
    scaleImg = 0.35;
    posCalderoUnoX = window.innerWidth/8;
    posCalderoUnoY = window.innerHeight/2;
    posCalderoDosX = window.innerWidth/8 + window.innerWidth/4;
    posCalderoDosY = window.innerHeight/2;
    posCalderoTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoTresY = window.innerHeight/2;
    posCalderoCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoCuatroY = window.innerHeight/2;
    letrasSize = 80;
    posLetra1X = window.innerWidth/4;
    posLetra1Y = window.innerHeight/1.4;
    posLetra2X = window.innerWidth/4 + window.innerWidth/8;
    posLetra2Y = window.innerHeight/1.4;
    posLetra3X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra3Y = window.innerHeight/1.4;
    posLetra4X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra4Y = window.innerHeight/1.4;
    posLetra5X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra5Y = window.innerHeight/1.4;
    posLetra6X = window.innerWidth/4;
    posLetra6Y = window.innerHeight/1.17;
    posLetra7X = window.innerWidth/4 + window.innerWidth/8;
    posLetra7Y = window.innerHeight/1.17;
    posLetra8X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra8Y = window.innerHeight/1.17;
    posLetra9X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra9Y = window.innerHeight/1.17;
    posLetra10X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.17;
    posButtonNextGameX = window.innerWidth/2.35;
    posButtonNextGameY = window.innerHeight/1.6;
    scaleButtonNextGame = 0.3;

    posImgFinal1X = window.innerWidth/7.5;
    posImgFinal1Y = window.innerHeight/10;
    posImgFinal2X = window.innerWidth/7.5 + window.innerWidth/4;
    posImgFinal2Y = window.innerHeight/10;
    posImgFinal3X = window.innerWidth/7.5 + window.innerWidth/4 + window.innerWidth/4;
    posImgFinal3Y = window.innerHeight/10;
    posImgFinal4X = window.innerWidth/7.5;
    posImgFinal4Y = window.innerHeight/2;
    posImgFinal5X = window.innerWidth/7.5 + window.innerWidth/4;
    posImgFinal5Y = window.innerHeight/2;
    posImgFinal6X = window.innerWidth/7.5 + window.innerWidth/4 + window.innerWidth/4;
    posImgFinal6Y = window.innerHeight/2;
    scaleImgFinal = 0.47;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");

  }else if (window.innerWidth > 992 && window.innerWidth <= 1200){
    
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

        
    
    scaleCaldero = 0.08;
    posImgUnoX = window.innerWidth/8;
    posImgUnoY = window.innerHeight/4;
    posImgDosX = window.innerWidth/8 + window.innerWidth/4;
    posImgDosY = window.innerHeight/4;
    posImgTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posImgTresY = window.innerHeight/4;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posImgCuatroY = window.innerHeight/4;
    scaleImg = 0.4;
    posCalderoUnoX = window.innerWidth/8;
    posCalderoUnoY = window.innerHeight/2;
    posCalderoDosX = window.innerWidth/8 + window.innerWidth/4;
    posCalderoDosY = window.innerHeight/2;
    posCalderoTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoTresY = window.innerHeight/2;
    posCalderoCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoCuatroY = window.innerHeight/2;
    letrasSize = 90;
    posLetra1X = window.innerWidth/4;
    posLetra1Y = window.innerHeight/1.4;
    posLetra2X = window.innerWidth/4 + window.innerWidth/8;
    posLetra2Y = window.innerHeight/1.4;
    posLetra3X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra3Y = window.innerHeight/1.4;
    posLetra4X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra4Y = window.innerHeight/1.4;
    posLetra5X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra5Y = window.innerHeight/1.4;
    posLetra6X = window.innerWidth/4;
    posLetra6Y = window.innerHeight/1.17;
    posLetra7X = window.innerWidth/4 + window.innerWidth/8;
    posLetra7Y = window.innerHeight/1.17;
    posLetra8X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra8Y = window.innerHeight/1.17;
    posLetra9X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra9Y = window.innerHeight/1.17;
    posLetra10X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.17;
    posButtonNextGameX = window.innerWidth/2.35;
    posButtonNextGameY = window.innerHeight/1.6;
    scaleButtonNextGame = 0.35;

    posImgFinal1X = window.innerWidth/7.5;
    posImgFinal1Y = window.innerHeight/12;
    posImgFinal2X = window.innerWidth/7.5 + window.innerWidth/4;
    posImgFinal2Y = window.innerHeight/12;
    posImgFinal3X = window.innerWidth/7.5 + window.innerWidth/4 + window.innerWidth/4;
    posImgFinal3Y = window.innerHeight/12;
    posImgFinal4X = window.innerWidth/7.5;
    posImgFinal4Y = window.innerHeight/2.2;
    posImgFinal5X = window.innerWidth/7.5 + window.innerWidth/4;
    posImgFinal5Y = window.innerHeight/2.2;
    posImgFinal6X = window.innerWidth/7.5 + window.innerWidth/4 + window.innerWidth/4;
    posImgFinal6Y = window.innerHeight/2.2;
    scaleImgFinal = 0.55;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 1200 && window.innerWidth <= 1400){
    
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

    
    
    scaleCaldero = 0.09;
    posImgUnoX = window.innerWidth/8;
    posImgUnoY = window.innerHeight/4;
    posImgDosX = window.innerWidth/8 + window.innerWidth/4;
    posImgDosY = window.innerHeight/4;
    posImgTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posImgTresY = window.innerHeight/4;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posImgCuatroY = window.innerHeight/4;
    scaleImg = 0.5;
    posCalderoUnoX = window.innerWidth/8;
    posCalderoUnoY = window.innerHeight/2;
    posCalderoDosX = window.innerWidth/8 + window.innerWidth/4;
    posCalderoDosY = window.innerHeight/2;
    posCalderoTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoTresY = window.innerHeight/2;
    posCalderoCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoCuatroY = window.innerHeight/2;
    letrasSize = 100;
    posLetra1X = window.innerWidth/4;
    posLetra1Y = window.innerHeight/1.4;
    posLetra2X = window.innerWidth/4 + window.innerWidth/8;
    posLetra2Y = window.innerHeight/1.4;
    posLetra3X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra3Y = window.innerHeight/1.4;
    posLetra4X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra4Y = window.innerHeight/1.4;
    posLetra5X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra5Y = window.innerHeight/1.4;
    posLetra6X = window.innerWidth/4;
    posLetra6Y = window.innerHeight/1.17;
    posLetra7X = window.innerWidth/4 + window.innerWidth/8;
    posLetra7Y = window.innerHeight/1.17;
    posLetra8X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra8Y = window.innerHeight/1.17;
    posLetra9X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra9Y = window.innerHeight/1.17;
    posLetra10X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.17;
    posButtonNextGameX = window.innerWidth/2.3;
    posButtonNextGameY = window.innerHeight/1.6;
    scaleButtonNextGame = 0.35;


    posImgFinal1X = window.innerWidth/7.5;
    posImgFinal1Y = window.innerHeight/10;
    posImgFinal2X = window.innerWidth/7.5 + window.innerWidth/4;
    posImgFinal2Y = window.innerHeight/10;
    posImgFinal3X = window.innerWidth/7.5 + window.innerWidth/4 + window.innerWidth/4;
    posImgFinal3Y = window.innerHeight/10;
    posImgFinal4X = window.innerWidth/7.5;
    posImgFinal4Y = window.innerHeight/2.2;
    posImgFinal5X = window.innerWidth/7.5 + window.innerWidth/4;
    posImgFinal5Y = window.innerHeight/2.2;
    posImgFinal6X = window.innerWidth/7.5 + window.innerWidth/4 + window.innerWidth/4;
    posImgFinal6Y = window.innerHeight/2.2;
    scaleImgFinal = 0.6;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 1400){
   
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

    
    scaleCaldero = 0.1;
    posImgUnoX = window.innerWidth/8;
    posImgUnoY = window.innerHeight/4;
    posImgDosX = window.innerWidth/8 + window.innerWidth/4;
    posImgDosY = window.innerHeight/4;
    posImgTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posImgTresY = window.innerHeight/4;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posImgCuatroY = window.innerHeight/4;
    scaleImg = 0.7;
    posCalderoUnoX = window.innerWidth/8;
    posCalderoUnoY = window.innerHeight/2;
    posCalderoDosX = window.innerWidth/8 + window.innerWidth/4;
    posCalderoDosY = window.innerHeight/2;
    posCalderoTresX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoTresY = window.innerHeight/2;
    posCalderoCuatroX = window.innerWidth/8 + window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posCalderoCuatroY = window.innerHeight/2;
    letrasSize = 120;
    posLetra1X = window.innerWidth/4;
    posLetra1Y = window.innerHeight/1.4;
    posLetra2X = window.innerWidth/4 + window.innerWidth/8;
    posLetra2Y = window.innerHeight/1.4;
    posLetra3X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra3Y = window.innerHeight/1.4;
    posLetra4X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra4Y = window.innerHeight/1.4;
    posLetra5X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra5Y = window.innerHeight/1.4;
    posLetra6X = window.innerWidth/4;
    posLetra6Y = window.innerHeight/1.17;
    posLetra7X = window.innerWidth/4 + window.innerWidth/8;
    posLetra7Y = window.innerHeight/1.17;
    posLetra8X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8;
    posLetra8Y = window.innerHeight/1.17;
    posLetra9X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra9Y = window.innerHeight/1.17;
    posLetra10X = window.innerWidth/4 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.17;
    posButtonNextGameX = window.innerWidth/2.3;
    posButtonNextGameY = window.innerHeight/1.6;
    scaleButtonNextGame = 0.5;

    posImgFinal1X = window.innerWidth/7.5;
    posImgFinal1Y = window.innerHeight/6;
    posImgFinal2X = window.innerWidth/7.5 + window.innerWidth/4;
    posImgFinal2Y = window.innerHeight/6;
    posImgFinal3X = window.innerWidth/7.5 + window.innerWidth/4 + window.innerWidth/4;
    posImgFinal3Y = window.innerHeight/6;
    posImgFinal4X = window.innerWidth/7.5;
    posImgFinal4Y = window.innerHeight/2;
    posImgFinal5X = window.innerWidth/7.5 + window.innerWidth/4;
    posImgFinal5Y = window.innerHeight/2;
    posImgFinal6X = window.innerWidth/7.5 + window.innerWidth/4 + window.innerWidth/4;
    posImgFinal6Y = window.innerHeight/2;
    scaleImgFinal = 0.7;

    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }


  //Variables de bases de datos
  var aciertos = 0;
  var fallos = 0;
  var juego = 'Elige la letra';
  var dificultad = 'Cuatro palabras, normal';
  var puntuacion = 0;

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

//funcion para controlar los audios y que no se hagan muchos clicks repetidamente
  
  let resetAudio1 = 1;
  let resetAudio2 = 1;
  var reloj1;
  var reloj2;


  function detenerse1(){
    clearInterval(reloj1);
  }

  function detenerse2(){
    clearInterval(reloj2);
  }

  function clock1(){
    let totalTime1 = 0;

    reloj1 = setInterval(function(){
      if(totalTime1 == 2){
        totalTime1 = 0;
        resetAudio1 = 1;
        detenerse1();
      }else{
        resetAudio1 = 0;
      }
      totalTime1++;
    },1000);
  }

  function clock2(){
    let totalTime2 = 0;

    reloj2 = setInterval(function(){
      if(totalTime2 == 2){
        totalTime2 = 0;
        resetAudio2 = 1;
        detenerse2();
      }else{
        resetAudio2 = 0;
      }
      totalTime2++;
    },1000);
  }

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
  var arrLetrasCorrectasUno = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasCorrectasUno']->value);?>
;
  var arrLetrasCorrectasDos = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasCorrectasDos']->value);?>
;
  var arrLetrasCorrectasTres = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasCorrectasTres']->value);?>
;
  var arrLetrasCorrectasCuatro = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasCorrectasCuatro']->value);?>
;
  var arrLetrasFalsasUno = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasFalsasUno']->value);?>
;
  var arrLetrasFalsasDos = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasFalsasDos']->value);?>
;
  var arrLetrasFalsasTres = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasFalsasTres']->value);?>
;
  var arrLetrasFalsasCuatro = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasFalsasCuatro']->value);?>
;
  var arrLetrasFalsasCinco = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasFalsasCinco']->value);?>
;
  var arrLetrasFalsasSeis = <?php echo json_encode($_smarty_tpl->tpl_vars['arrLetrasFalsasSeis']->value);?>
;
  var arrImgUno = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgUno']->value);?>
;
  var arrImgDos = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgDos']->value);?>
;
  var arrImgTres = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgTres']->value);?>
;
  var arrImgCuatro = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgCuatro']->value);?>
;
  var arrImgFinalCorrecta = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgFinalCorrecta']->value);?>
;
  var arrImgFinalFalsaUno = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgFinalFalsaUno']->value);?>
;
  var arrImgFinalFalsaDos = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgFinalFalsaDos']->value);?>
;
  var arrImgFinalFalsaTres = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgFinalFalsaTres']->value);?>
;
  var arrImgFinalFalsaCuatro = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgFinalFalsaCuatro']->value);?>
;
  var arrImgFinalFalsaCinco = <?php echo json_encode($_smarty_tpl->tpl_vars['arrImgFinalFalsaCinco']->value);?>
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

  var letrasCorrectasUno1 =  arrLetrasCorrectasUno[level1];
  var letrasCorrectasUno2 =  arrLetrasCorrectasUno[level2];
  var letrasCorrectasUno3 =  arrLetrasCorrectasUno[level3];
  var letrasCorrectasUno4 =  arrLetrasCorrectasUno[level4];
  var letrasCorrectasUno5 =  arrLetrasCorrectasUno[level5];
  var letrasCorrectasUno6 =  arrLetrasCorrectasUno[level6];
  var letrasCorrectasUno7 =  arrLetrasCorrectasUno[level7];
  var letrasCorrectasUno8 =  arrLetrasCorrectasUno[level8];
  var letrasCorrectasUno9 =  arrLetrasCorrectasUno[level9];
  var letrasCorrectasUno10 =  arrLetrasCorrectasUno[level10];


  var letrasCorrectasDos1 =  arrLetrasCorrectasDos[level1];
  var letrasCorrectasDos2 =  arrLetrasCorrectasDos[level2];
  var letrasCorrectasDos3 =  arrLetrasCorrectasDos[level3];
  var letrasCorrectasDos4 =  arrLetrasCorrectasDos[level4];
  var letrasCorrectasDos5 =  arrLetrasCorrectasDos[level5];
  var letrasCorrectasDos6 =  arrLetrasCorrectasDos[level6];
  var letrasCorrectasDos7 =  arrLetrasCorrectasDos[level7];
  var letrasCorrectasDos8 =  arrLetrasCorrectasDos[level8];
  var letrasCorrectasDos9 =  arrLetrasCorrectasDos[level9];
  var letrasCorrectasDos10 =  arrLetrasCorrectasDos[level10];


  var letrasCorrectasTres1 =  arrLetrasCorrectasTres[level1];
  var letrasCorrectasTres2 =  arrLetrasCorrectasTres[level2];
  var letrasCorrectasTres3 =  arrLetrasCorrectasTres[level3];
  var letrasCorrectasTres4 =  arrLetrasCorrectasTres[level4];
  var letrasCorrectasTres5 =  arrLetrasCorrectasTres[level5];
  var letrasCorrectasTres6 =  arrLetrasCorrectasTres[level6];
  var letrasCorrectasTres7 =  arrLetrasCorrectasTres[level7];
  var letrasCorrectasTres8 =  arrLetrasCorrectasTres[level8];
  var letrasCorrectasTres9 =  arrLetrasCorrectasTres[level9];
  var letrasCorrectasTres10 =  arrLetrasCorrectasTres[level10];


  var letrasCorrectasCuatro1 =  arrLetrasCorrectasCuatro[level1];
  var letrasCorrectasCuatro2 =  arrLetrasCorrectasCuatro[level2];
  var letrasCorrectasCuatro3 =  arrLetrasCorrectasCuatro[level3];
  var letrasCorrectasCuatro4 =  arrLetrasCorrectasCuatro[level4];
  var letrasCorrectasCuatro5 =  arrLetrasCorrectasCuatro[level5];
  var letrasCorrectasCuatro6 =  arrLetrasCorrectasCuatro[level6];
  var letrasCorrectasCuatro7 =  arrLetrasCorrectasCuatro[level7];
  var letrasCorrectasCuatro8 =  arrLetrasCorrectasCuatro[level8];
  var letrasCorrectasCuatro9 =  arrLetrasCorrectasCuatro[level9];
  var letrasCorrectasCuatro10 =  arrLetrasCorrectasCuatro[level10];


  var letrasFalsasUno1 =  arrLetrasFalsasUno[level1];
  var letrasFalsasUno2 =  arrLetrasFalsasUno[level2];
  var letrasFalsasUno3 =  arrLetrasFalsasUno[level3];
  var letrasFalsasUno4 =  arrLetrasFalsasUno[level4];
  var letrasFalsasUno5 =  arrLetrasFalsasUno[level5];
  var letrasFalsasUno6 =  arrLetrasFalsasUno[level6];
  var letrasFalsasUno7 =  arrLetrasFalsasUno[level7];
  var letrasFalsasUno8 =  arrLetrasFalsasUno[level8];
  var letrasFalsasUno9 =  arrLetrasFalsasUno[level9];
  var letrasFalsasUno10 =  arrLetrasFalsasUno[level10];


  var letrasFalsasDos1 =  arrLetrasFalsasDos[level1];
  var letrasFalsasDos2 =  arrLetrasFalsasDos[level2];
  var letrasFalsasDos3 =  arrLetrasFalsasDos[level3];
  var letrasFalsasDos4 =  arrLetrasFalsasDos[level4];
  var letrasFalsasDos5 =  arrLetrasFalsasDos[level5];
  var letrasFalsasDos6 =  arrLetrasFalsasDos[level6];
  var letrasFalsasDos7 =  arrLetrasFalsasDos[level7];
  var letrasFalsasDos8 =  arrLetrasFalsasDos[level8];
  var letrasFalsasDos9 =  arrLetrasFalsasDos[level9];
  var letrasFalsasDos10 =  arrLetrasFalsasDos[level10];


  var letrasFalsasTres1 =  arrLetrasFalsasTres[level1];
  var letrasFalsasTres2 =  arrLetrasFalsasTres[level2];
  var letrasFalsasTres3 =  arrLetrasFalsasTres[level3];
  var letrasFalsasTres4 =  arrLetrasFalsasTres[level4];
  var letrasFalsasTres5 =  arrLetrasFalsasTres[level5];
  var letrasFalsasTres6 =  arrLetrasFalsasTres[level6];
  var letrasFalsasTres7 =  arrLetrasFalsasTres[level7];
  var letrasFalsasTres8 =  arrLetrasFalsasTres[level8];
  var letrasFalsasTres9 =  arrLetrasFalsasTres[level9];
  var letrasFalsasTres10 =  arrLetrasFalsasTres[level10];


  var letrasFalsasCuatro1 =  arrLetrasFalsasCuatro[level1];
  var letrasFalsasCuatro2 =  arrLetrasFalsasCuatro[level2];
  var letrasFalsasCuatro3 =  arrLetrasFalsasCuatro[level3];
  var letrasFalsasCuatro4 =  arrLetrasFalsasCuatro[level4];
  var letrasFalsasCuatro5 =  arrLetrasFalsasCuatro[level5];
  var letrasFalsasCuatro6 =  arrLetrasFalsasCuatro[level6];
  var letrasFalsasCuatro7 =  arrLetrasFalsasCuatro[level7];
  var letrasFalsasCuatro8 =  arrLetrasFalsasCuatro[level8];
  var letrasFalsasCuatro9 =  arrLetrasFalsasCuatro[level9];
  var letrasFalsasCuatro10 =  arrLetrasFalsasCuatro[level10];


  var letrasFalsasCinco1 =  arrLetrasFalsasCinco[level1];
  var letrasFalsasCinco2 =  arrLetrasFalsasCinco[level2];
  var letrasFalsasCinco3 =  arrLetrasFalsasCinco[level3];
  var letrasFalsasCinco4 =  arrLetrasFalsasCinco[level4];
  var letrasFalsasCinco5 =  arrLetrasFalsasCinco[level5];
  var letrasFalsasCinco6 =  arrLetrasFalsasCinco[level6];
  var letrasFalsasCinco7 =  arrLetrasFalsasCinco[level7];
  var letrasFalsasCinco8 =  arrLetrasFalsasCinco[level8];
  var letrasFalsasCinco9 =  arrLetrasFalsasCinco[level9];
  var letrasFalsasCinco10 =  arrLetrasFalsasCinco[level10];


  var letrasFalsasSeis1 =  arrLetrasFalsasSeis[level1];
  var letrasFalsasSeis2 =  arrLetrasFalsasSeis[level2];
  var letrasFalsasSeis3 =  arrLetrasFalsasSeis[level3];
  var letrasFalsasSeis4 =  arrLetrasFalsasSeis[level4];
  var letrasFalsasSeis5 =  arrLetrasFalsasSeis[level5];
  var letrasFalsasSeis6 =  arrLetrasFalsasSeis[level6];
  var letrasFalsasSeis7 =  arrLetrasFalsasSeis[level7];
  var letrasFalsasSeis8 =  arrLetrasFalsasSeis[level8];
  var letrasFalsasSeis9 =  arrLetrasFalsasSeis[level9];
  var letrasFalsasSeis10 =  arrLetrasFalsasSeis[level10];


  var imgUno1 =  arrImgUno[level1];
  var imgUno2 =  arrImgUno[level2];
  var imgUno3 =  arrImgUno[level3];
  var imgUno4 =  arrImgUno[level4];
  var imgUno5 =  arrImgUno[level5];
  var imgUno6 =  arrImgUno[level6];
  var imgUno7 =  arrImgUno[level7];
  var imgUno8 =  arrImgUno[level8];
  var imgUno9 =  arrImgUno[level9];
  var imgUno10 =  arrImgUno[level10];


  var imgDos1 =  arrImgDos[level1];
  var imgDos2 =  arrImgDos[level2];
  var imgDos3 =  arrImgDos[level3];
  var imgDos4 =  arrImgDos[level4];
  var imgDos5 =  arrImgDos[level5];
  var imgDos6 =  arrImgDos[level6];
  var imgDos7 =  arrImgDos[level7];
  var imgDos8 =  arrImgDos[level8];
  var imgDos9 =  arrImgDos[level9];
  var imgDos10 =  arrImgDos[level10];


  var imgTres1 =  arrImgTres[level1];
  var imgTres2 =  arrImgTres[level2];
  var imgTres3 =  arrImgTres[level3];
  var imgTres4 =  arrImgTres[level4];
  var imgTres5 =  arrImgTres[level5];
  var imgTres6 =  arrImgTres[level6];
  var imgTres7 =  arrImgTres[level7];
  var imgTres8 =  arrImgTres[level8];
  var imgTres9 =  arrImgTres[level9];
  var imgTres10 =  arrImgTres[level10];


  var imgCuatro1 =  arrImgCuatro[level1];
  var imgCuatro2 =  arrImgCuatro[level2];
  var imgCuatro3 =  arrImgCuatro[level3];
  var imgCuatro4 =  arrImgCuatro[level4];
  var imgCuatro5 =  arrImgCuatro[level5];
  var imgCuatro6 =  arrImgCuatro[level6];
  var imgCuatro7 =  arrImgCuatro[level7];
  var imgCuatro8 =  arrImgCuatro[level8];
  var imgCuatro9 =  arrImgCuatro[level9];
  var imgCuatro10 =  arrImgCuatro[level10];


  var imgFinalCorrecta1 =  arrImgFinalCorrecta[level1];
  var imgFinalCorrecta2 =  arrImgFinalCorrecta[level2];
  var imgFinalCorrecta3 =  arrImgFinalCorrecta[level3];
  var imgFinalCorrecta4 =  arrImgFinalCorrecta[level4];
  var imgFinalCorrecta5 =  arrImgFinalCorrecta[level5];
  var imgFinalCorrecta6 =  arrImgFinalCorrecta[level6];
  var imgFinalCorrecta7 =  arrImgFinalCorrecta[level7];
  var imgFinalCorrecta8 =  arrImgFinalCorrecta[level8];
  var imgFinalCorrecta9 =  arrImgFinalCorrecta[level9];
  var imgFinalCorrecta10 =  arrImgFinalCorrecta[level10];


  var imgFinalFalsaUno1 =  arrImgFinalFalsaUno[level1];
  var imgFinalFalsaUno2 =  arrImgFinalFalsaUno[level2];
  var imgFinalFalsaUno3 =  arrImgFinalFalsaUno[level3];
  var imgFinalFalsaUno4 =  arrImgFinalFalsaUno[level4];
  var imgFinalFalsaUno5 =  arrImgFinalFalsaUno[level5];
  var imgFinalFalsaUno6 =  arrImgFinalFalsaUno[level6];
  var imgFinalFalsaUno7 =  arrImgFinalFalsaUno[level7];
  var imgFinalFalsaUno8 =  arrImgFinalFalsaUno[level8];
  var imgFinalFalsaUno9 =  arrImgFinalFalsaUno[level9];
  var imgFinalFalsaUno10 =  arrImgFinalFalsaUno[level10];


  var imgFinalFalsaDos1 =  arrImgFinalFalsaDos[level1];
  var imgFinalFalsaDos2 =  arrImgFinalFalsaDos[level2];
  var imgFinalFalsaDos3 =  arrImgFinalFalsaDos[level3];
  var imgFinalFalsaDos4 =  arrImgFinalFalsaDos[level4];
  var imgFinalFalsaDos5 =  arrImgFinalFalsaDos[level5];
  var imgFinalFalsaDos6 =  arrImgFinalFalsaDos[level6];
  var imgFinalFalsaDos7 =  arrImgFinalFalsaDos[level7];
  var imgFinalFalsaDos8 =  arrImgFinalFalsaDos[level8];
  var imgFinalFalsaDos9 =  arrImgFinalFalsaDos[level9];
  var imgFinalFalsaDos10 =  arrImgFinalFalsaDos[level10];


  var imgFinalFalsaTres1 =  arrImgFinalFalsaTres[level1];
  var imgFinalFalsaTres2 =  arrImgFinalFalsaTres[level2];
  var imgFinalFalsaTres3 =  arrImgFinalFalsaTres[level3];
  var imgFinalFalsaTres4 =  arrImgFinalFalsaTres[level4];
  var imgFinalFalsaTres5 =  arrImgFinalFalsaTres[level5];
  var imgFinalFalsaTres6 =  arrImgFinalFalsaTres[level6];
  var imgFinalFalsaTres7 =  arrImgFinalFalsaTres[level7];
  var imgFinalFalsaTres8 =  arrImgFinalFalsaTres[level8];
  var imgFinalFalsaTres9 =  arrImgFinalFalsaTres[level9];
  var imgFinalFalsaTres10 =  arrImgFinalFalsaTres[level10];


  var imgFinalFalsaCuatro1 =  arrImgFinalFalsaCuatro[level1];
  var imgFinalFalsaCuatro2 =  arrImgFinalFalsaCuatro[level2];
  var imgFinalFalsaCuatro3 =  arrImgFinalFalsaCuatro[level3];
  var imgFinalFalsaCuatro4 =  arrImgFinalFalsaCuatro[level4];
  var imgFinalFalsaCuatro5 =  arrImgFinalFalsaCuatro[level5];
  var imgFinalFalsaCuatro6 =  arrImgFinalFalsaCuatro[level6];
  var imgFinalFalsaCuatro7 =  arrImgFinalFalsaCuatro[level7];
  var imgFinalFalsaCuatro8 =  arrImgFinalFalsaCuatro[level8];
  var imgFinalFalsaCuatro9 =  arrImgFinalFalsaCuatro[level9];
  var imgFinalFalsaCuatro10 =  arrImgFinalFalsaCuatro[level10];


  var imgFinalFalsaCinco1 =  arrImgFinalFalsaCinco[level1];
  var imgFinalFalsaCinco2 =  arrImgFinalFalsaCinco[level2];
  var imgFinalFalsaCinco3 =  arrImgFinalFalsaCinco[level3];
  var imgFinalFalsaCinco4 =  arrImgFinalFalsaCinco[level4];
  var imgFinalFalsaCinco5 =  arrImgFinalFalsaCinco[level5];
  var imgFinalFalsaCinco6 =  arrImgFinalFalsaCinco[level6];
  var imgFinalFalsaCinco7 =  arrImgFinalFalsaCinco[level7];
  var imgFinalFalsaCinco8 =  arrImgFinalFalsaCinco[level8];
  var imgFinalFalsaCinco9 =  arrImgFinalFalsaCinco[level9];
  var imgFinalFalsaCinco10 =  arrImgFinalFalsaCinco[level10];


  

  scene(1, () => {

    let contLetras = 0;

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
      sprite(imgUno1),
      pos(posImgUnoX, posImgUnoY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);
    add([
      sprite(imgDos1),
      pos(posImgDosX, posImgDosY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    add([
      sprite(imgTres1),
      pos(posImgTresX, posImgTresY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 =add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 =add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 =add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);

    add([
      sprite(imgCuatro1),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero4 =add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);



    let aux = random(0, 2);

    if (aux == 0) {
      // add character to screen, from a list of components
     
      const false1 = add([
        text(letrasFalsasUno1, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);
     
      const correct2 = add([
        text(letrasCorrectasDos1, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
     
      const correct4 = add([
        text(letrasCorrectasCuatro1, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);


      const correct1 = add([
        text(letrasCorrectasUno1, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
     
      const false3 = add([
        text(letrasFalsasDos1, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        origin("center"), // has a collider
      ]);
     
      const false4 = add([
        text(letrasFalsasTres1, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);
     
      const false5 = add([
        text(letrasFalsasCuatro1, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);
     
      const false6 = add([
        text(letrasFalsasCinco1, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
      ]);
     
      const false2 = add([
        text(letrasFalsasSeis1, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres1, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
      
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno1, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos1, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres1, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro1, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      
    } else if(aux == 1) {
      
      const false1 = add([
        text(letrasFalsasTres1, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);
     
      const false2 = add([
        text(letrasFalsasCinco1, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        origin("center"), // has a collider
      ]);

      const correct4 = add([
        text(letrasCorrectasCuatro1, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);

      const correct3 = add([
        text(letrasCorrectasTres1, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);

      const false4 = add([
        text(letrasFalsasSeis1, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        origin("center"), // has a collider
      ]);

      const correct1 = add([
        text(letrasCorrectasUno1, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false5 = add([
        text(letrasFalsasUno1, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);

      const false6 = add([
        text(letrasFalsasDos1, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
      ]);
           
      const correct2 = add([
        text(letrasCorrectasDos1, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false3 = add([
        text(letrasFalsasCuatro1, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);

      
      
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno1, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos1, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres1, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro1, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



    }else{

      const false1 = add([
        text(letrasFalsasCuatro1, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);

      const correct2 = add([
        text(letrasCorrectasDos1, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false2 = add([
        text(letrasFalsasUno1, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
      ]);

      const correct1 = add([
        text(letrasCorrectasUno1, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false3 = add([
        text(letrasFalsasDos1, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        origin("center"), // has a collider
      ]);

      const false4 = add([
        text(letrasFalsasSeis1, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres1, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const correct4 = add([
        text(letrasCorrectasCuatro1, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);

      const false6 = add([
        text(letrasFalsasTres1, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        origin("center"), // has a collider
      ]);

      const false5 = add([
        text(letrasFalsasCinco1, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);
 
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno1, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos1, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres1, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro1, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



    }

    onClick("buttonnextgame", (obj) => {
      go(1 + 'a')
    });


    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });


  scene(2, () => {

    let contLetras = 0;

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
      sprite(imgUno2),
      pos(posImgUnoX, posImgUnoY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);
    add([
      sprite(imgDos2),
      pos(posImgDosX, posImgDosY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);
    add([
      sprite(imgTres2),
      pos(posImgTresX, posImgTresY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 =add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 =add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 =add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);

    add([
      sprite(imgCuatro2),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero4 =add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);



    let aux = random(0, 2);

    if (aux == 0) {
      // add character to screen, from a list of components
     
      const false1 = add([
        text(letrasFalsasUno2, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        origin("center"), // has a collider
      ]);
     
      const correct2 = add([
        text(letrasCorrectasDos2, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
     
      const correct4 = add([
        text(letrasCorrectasCuatro2, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);


      const correct1 = add([
        text(letrasCorrectasUno2, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
     
      const false3 = add([
        text(letrasFalsasDos2, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        origin("center"), // has a collider
      ]);
     
      const false4 = add([
        text(letrasFalsasTres2, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);
     
      const false5 = add([
        text(letrasFalsasCuatro2, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);
     
      const false6 = add([
        text(letrasFalsasCinco2, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);
     
      const false2 = add([
        text(letrasFalsasSeis2, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres2, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
      
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno2, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos2, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres2, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro2, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


      
    } else if(aux == 1) {
      
      const false1 = add([
        text(letrasFalsasTres2, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);
     
      const false2 = add([
        text(letrasFalsasCinco2, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        origin("center"), // has a collider
      ]);

      const correct4 = add([
        text(letrasCorrectasCuatro2, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);

      const correct3 = add([
        text(letrasCorrectasTres2, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false4 = add([
        text(letrasFalsasSeis2, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        origin("center"), // has a collider
      ]);

      const correct1 = add([
        text(letrasCorrectasUno2, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false5 = add([
        text(letrasFalsasUno2, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);

      const false6 = add([
        text(letrasFalsasDos2, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);
           
      const correct2 = add([
        text(letrasCorrectasDos2, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false3 = add([
        text(letrasFalsasCuatro2, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);

      
      
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno2, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos2, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres2, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro2, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



    }else{

      const false1 = add([
        text(letrasFalsasCuatro2, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);

      const correct2 = add([
        text(letrasCorrectasDos2, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false2 = add([
        text(letrasFalsasUno2, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
      ]);

      const correct1 = add([
        text(letrasCorrectasUno2, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false3 = add([
        text(letrasFalsasDos2, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        origin("center"), // has a collider
      ]);

      const false4 = add([
        text(letrasFalsasSeis2, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres2, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const correct4 = add([
        text(letrasCorrectasCuatro2, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);

      const false6 = add([
        text(letrasFalsasTres2, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        origin("center"), // has a collider
      ]);

      const false5 = add([
        text(letrasFalsasCinco2, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);
 
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno2, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos2, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres2, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro2, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



    }

    onClick("buttonnextgame", (obj) => {
      go(1 + 'a')
    });


    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });













  scene(3, () => {

    let contLetras = 0;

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
      sprite(imgUno3),
      pos(posImgUnoX, posImgUnoY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);
    add([
      sprite(imgDos3),
      pos(posImgDosX, posImgDosY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);
    add([
      sprite(imgTres3),
      pos(posImgTresX, posImgTresY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 =add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 =add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 =add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);

    add([
      sprite(imgCuatro3),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero4 =add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    let aux = random(0, 2);

    if (aux == 0) {
      // add character to screen, from a list of components
     
      const false1 = add([
        text(letrasFalsasUno3, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        origin("center"), // has a collider
      ]);
     
      const correct2 = add([
        text(letrasCorrectasDos3, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
     
      const correct4 = add([
        text(letrasCorrectasCuatro3, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);


      const correct1 = add([
        text(letrasCorrectasUno3, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
     
      const false3 = add([
        text(letrasFalsasDos3, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        origin("center"), // has a collider
      ]);
     
      const false4 = add([
        text(letrasFalsasTres3, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);
     
      const false5 = add([
        text(letrasFalsasCuatro3, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);
     
      const false6 = add([
        text(letrasFalsasCinco3, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
      ]);
     
      const false2 = add([
        text(letrasFalsasSeis3, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres3, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
      
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno3, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos3, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres3, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro3, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


      
    } else if(aux == 1) {
      
      const false1 = add([
        text(letrasFalsasTres3, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);
     
      const false2 = add([
        text(letrasFalsasCinco3, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        origin("center"), // has a collider
      ]);

      const correc34 = add([
        text(letrasCorrectasCuatro3, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres3, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false4 = add([
        text(letrasFalsasSeis3, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        origin("center"), // has a collider
      ]);

      const correct1 = add([
        text(letrasCorrectasUno3, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false5 = add([
        text(letrasFalsasUno3, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);

      const false6 = add([
        text(letrasFalsasDos3, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
      ]);
           
      const correct2 = add([
        text(letrasCorrectasDos3, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false3 = add([
        text(letrasFalsasCuatro3, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);

      
      
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno3, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos3, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres3, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro3, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



    }else{

      const false1 = add([
        text(letrasFalsasCuatro3, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);

      const correct2 = add([
        text(letrasCorrectasDos3, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false2 = add([
        text(letrasFalsasUno3, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
      ]);

      const correct1 = add([
        text(letrasCorrectasUno3, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false3 = add([
        text(letrasFalsasDos3, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);

      const false4 = add([
        text(letrasFalsasSeis3, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres3, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const correct4 = add([
        text(letrasCorrectasCuatro3, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);

      const false6 = add([
        text(letrasFalsasTres3, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        origin("center"), // has a collider
      ]);

      const false5 = add([
        text(letrasFalsasCinco3, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);
 
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno3, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos3, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres3, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro3, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



    }

    onClick("buttonnextgame", (obj) => {
      go(1 + 'a')
    });


    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });











  scene(4, () => {

    let contLetras = 0;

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
      sprite(imgUno4),
      pos(posImgUnoX, posImgUnoY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);
    add([
      sprite(imgDos4),
      pos(posImgDosX, posImgDosY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);
    add([
      sprite(imgTres4),
      pos(posImgTresX, posImgTresY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 =add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 =add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 =add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);

    add([
      sprite(imgCuatro4),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero4 =add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);

    let aux = random(0, 2);

    if (aux == 0) {
      // add character to screen, from a list of components
     
      const false1 = add([
        text(letrasFalsasUno4, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        origin("center"), // has a collider
      ]);
     
      const correct2 = add([
        text(letrasCorrectasDos4, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
     
      const correct4 = add([
        text(letrasCorrectasCuatro4, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);


      const correct1 = add([
        text(letrasCorrectasUno4, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
     
      const false3 = add([
        text(letrasFalsasDos4, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        origin("center"), // has a collider
      ]);
     
      const false4 = add([
        text(letrasFalsasTres4, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);
     
      const false5 = add([
        text(letrasFalsasCuatro4, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);
     
      const false6 = add([
        text(letrasFalsasCinco4, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
      ]);
     
      const false2 = add([
        text(letrasFalsasSeis4, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres4, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);
      
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno4, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos4, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres4, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro4, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


      
    } else if(aux == 1) {
      
      const false1 = add([
        text(letrasFalsasTres4, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);
     
      const false2 = add([
        text(letrasFalsasCinco4, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        origin("center"), // has a collider
      ]);

      const correct4 = add([
        text(letrasCorrectasCuatro4, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);

      const correct3 = add([
        text(letrasCorrectasTres4, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false4 = add([
        text(letrasFalsasSeis4, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        origin("center"), // has a collider
      ]);

      const correct1 = add([
        text(letrasCorrectasUno4, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false5 = add([
        text(letrasFalsasUno4, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        origin("center"), // has a collider
      ]);

      const false6 = add([
        text(letrasFalsasDos4, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
      ]);
           
      const correct2 = add([
        text(letrasCorrectasDos4, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false3 = add([
        text(letrasFalsasCuatro4, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);

      
      
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno4, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos4, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres4, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro4, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



    }else{

      const false1 = add([
        text(letrasFalsasCuatro4, {
          size: letrasSize,
        }),
        pos(posLetra1X, posLetra1Y),
        origin("center"), // has a collider
      ]);

      const correct2 = add([
        text(letrasCorrectasDos4, {
          size: letrasSize,
        }),
        pos(posLetra2X, posLetra2Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false2 = add([
        text(letrasFalsasUno4, {
          size: letrasSize,
        }),
        pos(posLetra3X, posLetra3Y),
        origin("center"), // has a collider
      ]);

      const correct1 = add([
        text(letrasCorrectasUno4, {
          size: letrasSize,
        }),
        pos(posLetra4X, posLetra4Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const false3 = add([
        text(letrasFalsasDos4, {
          size: letrasSize,
        }),
        pos(posLetra5X, posLetra5Y),
        origin("center"), // has a collider
      ]);

      const false4 = add([
        text(letrasFalsasSeis4, {
          size: letrasSize,
        }),
        pos(posLetra6X, posLetra6Y),
        origin("center"), // has a collider
      ]);

      const correct3 = add([
        text(letrasCorrectasTres4, {
          size: letrasSize,
        }),
        pos(posLetra7X, posLetra7Y),
        area(),
        origin("center"), // has a collider
        solid(),
        drag()
      ]);

      const correct4 = add([
        text(letrasCorrectasCuatro4, {
          size: letrasSize,
        }),
        pos(posLetra8X, posLetra8Y),
        origin("center"), // has a collider
        area(),
        solid(),
        drag()
      ]);

      const false6 = add([
        text(letrasFalsasTres4, {
          size: letrasSize,
        }),
        pos(posLetra9X, posLetra9Y),
        origin("center"), // has a collider
      ]);

      const false5 = add([
        text(letrasFalsasCinco4, {
          size: letrasSize,
        }),
        pos(posLetra10X, posLetra10Y),
        origin("center"), // has a collider
      ]);
 
      correct1.onCollide("caldero1", (caldero1) => {
        destroy(caldero1),
        destroy(correct1),
        add([
          text(letrasCorrectasUno4, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct2.onCollide("caldero2", (caldero2) => {
        destroy(caldero2),
        destroy(correct2),
        add([
          text(letrasCorrectasDos4, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });

      correct3.onCollide("caldero3", (caldero3) => {
        destroy(caldero3),
        destroy(correct3),
        add([
          text(letrasCorrectasTres4, {
          size: letrasSize,
        }),
        pos(posCalderoTresX, posCalderoTresY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro4, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



    }

    onClick("buttonnextgame", (obj) => {
      go(1 + 'a')
    });


    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });












  
  scene(5, () => {

    let contLetras = 0;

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
  sprite(imgUno5),
  pos(posImgUnoX, posImgUnoY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgDos5),
  pos(posImgDosX, posImgDosY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgTres5),
  pos(posImgTresX, posImgTresY),
  origin("center"), // has a collider
  scale(scaleImg),
]);

const caldero1 =add([
  sprite("caldero"),
  "caldero1",
  area(),
  solid(),
  pos(posCalderoUnoX, posCalderoUnoY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero2 =add([
  sprite("caldero"),
  "caldero2",
  area(),
  solid(),
  pos(posCalderoDosX, posCalderoDosY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero3 =add([
  sprite("caldero"),
  "caldero3",
  area(),
  solid(),
  pos(posCalderoTresX, posCalderoTresY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

add([
      sprite(imgCuatro5),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

const caldero4 =add([
  sprite("caldero"),
  "caldero4",
  area(),
  solid(),
  pos(posCalderoCuatroX, posCalderoCuatroY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
let aux = random(0, 2);

if (aux == 0) {
  // add character to screen, from a list of components
 
  const false1 = add([
    text(letrasFalsasUno5, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    origin("center"), // has a collider
  ]);
 
  const correct2 = add([
    text(letrasCorrectasDos5, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const correct4 = add([
    text(letrasCorrectasCuatro5, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);


  const correct1 = add([
    text(letrasCorrectasUno5, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const false3 = add([
    text(letrasFalsasDos5, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);
 
  const false4 = add([
    text(letrasFalsasTres5, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);
 
  const false5 = add([
    text(letrasFalsasCuatro5, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);
 
  const false6 = add([
    text(letrasFalsasCinco5, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasSeis5, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres5, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno5, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos5, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres5, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro5, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


  
} else if(aux == 1) {
  
  const false1 = add([
    text(letrasFalsasTres5, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasCinco5, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    origin("center"), // has a collider
  ]);

  const correc4 = add([
    text(letrasCorrectasCuatro5, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres5, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false4 = add([
    text(letrasFalsasSeis5, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno5, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false5 = add([
    text(letrasFalsasUno5, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);

  const false6 = add([
    text(letrasFalsasDos5, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
       
  const correct2 = add([
    text(letrasCorrectasDos5, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasCuatro5, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno5, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos5, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres5, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro5, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}else{

  const false1 = add([
    text(letrasFalsasCuatro5, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);

  const correct2 = add([
    text(letrasCorrectasDos5, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false2 = add([
    text(letrasFalsasUno5, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno5, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasDos5, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    origin("center"), // has a collider
  ]);

  const false4 = add([
    text(letrasFalsasSeis5, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres5, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro5, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const false6 = add([
    text(letrasFalsasTres5, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const false5 = add([
    text(letrasFalsasCinco5, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno5, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos5, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres5, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro5, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}

onClick("buttonnextgame", (obj) => {
  go(1 + 'a')
});


onMouseRelease(() => {
  curDraggin = null
})
// reset cursor to default at frame start for easier cursor management
onUpdate(() => cursor("default"))
});

  
  scene(6, () => {

    let contLetras = 0;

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
  sprite(imgUno6),
  pos(posImgUnoX, posImgUnoY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgDos6),
  pos(posImgDosX, posImgDosY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgTres6),
  pos(posImgTresX, posImgTresY),
  origin("center"), // has a collider
  scale(scaleImg),
]);

const caldero1 =add([
  sprite("caldero"),
  "caldero1",
  area(),
  solid(),
  pos(posCalderoUnoX, posCalderoUnoY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero2 =add([
  sprite("caldero"),
  "caldero2",
  area(),
  solid(),
  pos(posCalderoDosX, posCalderoDosY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero3 =add([
  sprite("caldero"),
  "caldero3",
  area(),
  solid(),
  pos(posCalderoTresX, posCalderoTresY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

add([
      sprite(imgCuatro6),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

const caldero4 =add([
  sprite("caldero"),
  "caldero4",
  area(),
  solid(),
  pos(posCalderoCuatroX, posCalderoCuatroY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

let aux = random(0, 2);

if (aux == 0) {
  // add character to screen, from a list of components
 
  const false1 = add([
    text(letrasFalsasUno6, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const correct2 = add([
    text(letrasCorrectasDos6, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const correct4 = add([
    text(letrasCorrectasCuatro6, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);


  const correct1 = add([
    text(letrasCorrectasUno1, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const false3 = add([
    text(letrasFalsasDos6, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);
 
  const false4 = add([
    text(letrasFalsasTres6, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);
 
  const false5 = add([
    text(letrasFalsasCuatro6, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);
 
  const false6 = add([
    text(letrasFalsasCinco6, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasSeis6, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres6, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno6, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos6, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres6, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro6, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


  
} else if(aux == 1) {
  
  const false1 = add([
    text(letrasFalsasTres6, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasCinco6, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    origin("center"), // has a collider
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro6, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const correct3 = add([
    text(letrasCorrectasTres6, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false4 = add([
    text(letrasFalsasSeis6, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno6, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false5 = add([
    text(letrasFalsasUno6, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);

  const false6 = add([
    text(letrasFalsasDos6, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
       
  const correct2 = add([
    text(letrasCorrectasDos6, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasCuatro6, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno6, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos6, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres6, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro6, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}else{

  const false1 = add([
    text(letrasFalsasCuatro6, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    origin("center"), // has a collider
  ]);

  const correct2 = add([
    text(letrasCorrectasDos6, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false2 = add([
    text(letrasFalsasUno6, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno6, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasDos6, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const false4 = add([
    text(letrasFalsasSeis6, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres6, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro6, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const false6 = add([
    text(letrasFalsasTres6, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);

  const false5 = add([
    text(letrasFalsasCinco6, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno6, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos6, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres6, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro6, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}

onClick("buttonnextgame", (obj) => {
  go(1 + 'a')
});


onMouseRelease(() => {
  curDraggin = null
})
// reset cursor to default at frame start for easier cursor management
onUpdate(() => cursor("default"))
});

  
  scene(7, () => {

    let contLetras = 0;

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
  sprite(imgUno7),
  pos(posImgUnoX, posImgUnoY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgDos7),
  pos(posImgDosX, posImgDosY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgTres7),
  pos(posImgTresX, posImgTresY),
  origin("center"), // has a collider
  scale(scaleImg),
]);

const caldero1 =add([
  sprite("caldero"),
  "caldero1",
  area(),
  solid(),
  pos(posCalderoUnoX, posCalderoUnoY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero2 =add([
  sprite("caldero"),
  "caldero2",
  area(),
  solid(),
  pos(posCalderoDosX, posCalderoDosY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero3 =add([
  sprite("caldero"),
  "caldero3",
  area(),
  solid(),
  pos(posCalderoTresX, posCalderoTresY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

add([
      sprite(imgCuatro7),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

const caldero4 =add([
  sprite("caldero"),
  "caldero4",
  area(),
  solid(),
  pos(posCalderoCuatroX, posCalderoCuatroY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

let aux = random(0, 2);

if (aux == 0) {
  // add character to screen, from a list of components
 
  const false1 = add([
    text(letrasFalsasUno7, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const correct2 = add([
    text(letrasCorrectasDos7, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const correct4 = add([
    text(letrasCorrectasCuatro7, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);


  const correct1 = add([
    text(letrasCorrectasUno7, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const false3 = add([
    text(letrasFalsasDos7, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);
 
  const false4 = add([
    text(letrasFalsasTres7, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);
 
  const false5 = add([
    text(letrasFalsasCuatro7, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);
 
  const false6 = add([
    text(letrasFalsasCinco7, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasSeis7, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres7, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno7, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos7, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres7, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro7, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


  
} else if(aux == 1) {
  
  const false1 = add([
    text(letrasFalsasTres7, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasCinco7, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    origin("center"), // has a collider
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro7, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const correct3 = add([
    text(letrasCorrectasTres7, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false4 = add([
    text(letrasFalsasSeis7, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno7, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false5 = add([
    text(letrasFalsasUno7, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);

  const false6 = add([
    text(letrasFalsasDos7, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
       
  const correct2 = add([
    text(letrasCorrectasDos7, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasCuatro7, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno7, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos7, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres7, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro7, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}else{

  const false1 = add([
    text(letrasFalsasCuatro7, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);

  const correct2 = add([
    text(letrasCorrectasDos7, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false2 = add([
    text(letrasFalsasUno7, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno7, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasDos7, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const false4 = add([
    text(letrasFalsasSeis7, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres7, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const correc4 = add([
    text(letrasCorrectasCuatro7, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);

  const false6 = add([
    text(letrasFalsasTres7, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const false5 = add([
    text(letrasFalsasCinco7, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno7, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos7, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres7, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro7, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}

onClick("buttonnextgame", (obj) => {
  go(1 + 'a')
});


onMouseRelease(() => {
  curDraggin = null
})
// reset cursor to default at frame start for easier cursor management
onUpdate(() => cursor("default"))
});

  
  scene(8, () => {

    let contLetras = 0;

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
  sprite(imgUno8),
  pos(posImgUnoX, posImgUnoY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgDos8),
  pos(posImgDosX, posImgDosY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgTres8),
  pos(posImgTresX, posImgTresY),
  origin("center"), // has a collider
  scale(scaleImg),
]);

const caldero1 =add([
  sprite("caldero"),
  "caldero1",
  area(),
  solid(),
  pos(posCalderoUnoX, posCalderoUnoY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero2 =add([
  sprite("caldero"),
  "caldero2",
  area(),
  solid(),
  pos(posCalderoDosX, posCalderoDosY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero3 =add([
  sprite("caldero"),
  "caldero3",
  area(),
  solid(),
  pos(posCalderoTresX, posCalderoTresY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

add([
      sprite(imgCuatro8),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

const caldero4 =add([
  sprite("caldero"),
  "caldero4",
  area(),
  solid(),
  pos(posCalderoCuatroX, posCalderoCuatroY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

let aux = random(0, 2);

if (aux == 0) {
  // add character to screen, from a list of components
 
  const false1 = add([
    text(letrasFalsasUno8, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const correct2 = add([
    text(letrasCorrectasDos8, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const correct4 = add([
    text(letrasCorrectasCuatro8, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);


  const correct1 = add([
    text(letrasCorrectasUno8, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const false3 = add([
    text(letrasFalsasDos8, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);
 
  const false4 = add([
    text(letrasFalsasTres8, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);
 
  const false5 = add([
    text(letrasFalsasCuatro8, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);
 
  const false6 = add([
    text(letrasFalsasCinco8, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasSeis8, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres8, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno8, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos8, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres8, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro8, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


  
} else if(aux == 1) {
  
  const false1 = add([
    text(letrasFalsasTres8, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasCinco8, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    origin("center"), // has a collider
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro8, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const correct3 = add([
    text(letrasCorrectasTres8, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false4 = add([
    text(letrasFalsasSeis8, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno8, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false5 = add([
    text(letrasFalsasUno8, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);

  const false6 = add([
    text(letrasFalsasDos8, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
       
  const correct2 = add([
    text(letrasCorrectasDos8, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasCuatro8, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno8, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos8, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres8, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro8, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}else{

  const false1 = add([
    text(letrasFalsasCuatro8, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);

  const correct2 = add([
    text(letrasCorrectasDos8, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false2 = add([
    text(letrasFalsasUno8, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno8, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasDos8, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const false4 = add([
    text(letrasFalsasSeis8, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres8, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro8, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const false6 = add([
    text(letrasFalsasTres8, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const false5 = add([
    text(letrasFalsasCinco8, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno8, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos8, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres8, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro8, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}

onClick("buttonnextgame", (obj) => {
  go(1 + 'a')
});


onMouseRelease(() => {
  curDraggin = null
})
// reset cursor to default at frame start for easier cursor management
onUpdate(() => cursor("default"))
});


  
  scene(9, () => {

    let contLetras = 0;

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
  sprite(imgUno9),
  pos(posImgUnoX, posImgUnoY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgDos9),
  pos(posImgDosX, posImgDosY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgTres9),
  pos(posImgTresX, posImgTresY),
  origin("center"), // has a collider
  scale(scaleImg),
]);

const caldero1 =add([
  sprite("caldero"),
  "caldero1",
  area(),
  solid(),
  pos(posCalderoUnoX, posCalderoUnoY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero2 =add([
  sprite("caldero"),
  "caldero2",
  area(),
  solid(),
  pos(posCalderoDosX, posCalderoDosY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero3 =add([
  sprite("caldero"),
  "caldero3",
  area(),
  solid(),
  pos(posCalderoTresX, posCalderoTresY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

add([
      sprite(imgCuatro9),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

const caldero4 =add([
  sprite("caldero"),
  "caldero4",
  area(),
  solid(),
  pos(posCalderoCuatroX, posCalderoCuatroY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

let aux = random(0, 2);

if (aux == 0) {
  // add character to screen, from a list of components
 
  const false1 = add([
    text(letrasFalsasUno9, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const correct2 = add([
    text(letrasCorrectasDos9, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const correct4 = add([
    text(letrasCorrectasCuatro9, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);


  const correct1 = add([
    text(letrasCorrectasUno9, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const false3 = add([
    text(letrasFalsasDos9, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);
 
  const false4 = add([
    text(letrasFalsasTres9, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);
 
  const false5 = add([
    text(letrasFalsasCuatro9, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);
 
  const false6 = add([
    text(letrasFalsasCinco9, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasSeis9, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres9, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno9, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos9, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres9, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro9, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


  
} else if(aux == 1) {
  
  const false1 = add([
    text(letrasFalsasTres9, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasCinco9, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    origin("center"), // has a collider
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro9, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const correct3 = add([
    text(letrasCorrectasTres9, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false4 = add([
    text(letrasFalsasSeis9, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno9, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false5 = add([
    text(letrasFalsasUno9, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    origin("center"), // has a collider
  ]);

  const false6 = add([
    text(letrasFalsasDos9, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
       
  const correct2 = add([
    text(letrasCorrectasDos9, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasCuatro9, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno9, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos9, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres9, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro9, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}else{

  const false1 = add([
    text(letrasFalsasCuatro9, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);

  const correct2 = add([
    text(letrasCorrectasDos9, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false2 = add([
    text(letrasFalsasUno9, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno9, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasDos9, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const false4 = add([
    text(letrasFalsasSeis9, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres9, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro9, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const false6 = add([
    text(letrasFalsasTres9, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const false5 = add([
    text(letrasFalsasCinco9, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno9, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos9, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres9, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro9, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}

onClick("buttonnextgame", (obj) => {
  go(9 + 'a')
});


onMouseRelease(() => {
  curDraggin = null
})
// reset cursor to default at frame start for easier cursor management
onUpdate(() => cursor("default"))
});


  
scene(10, () => {

  let contLetras = 0;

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
  sprite(imgUno10),
  pos(posImgUnoX, posImgUnoY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgDos10),
  pos(posImgDosX, posImgDosY),
  origin("center"), // has a collider
  scale(scaleImg),
]);
add([
  sprite(imgTres10),
  pos(posImgTresX, posImgTresY),
  origin("center"), // has a collider
  scale(scaleImg),
]);

const caldero1 =add([
  sprite("caldero"),
  "caldero1",
  area(),
  solid(),
  pos(posCalderoUnoX, posCalderoUnoY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero2 =add([
  sprite("caldero"),
  "caldero2",
  area(),
  solid(),
  pos(posCalderoDosX, posCalderoDosY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);
const caldero3 =add([
  sprite("caldero"),
  "caldero3",
  area(),
  solid(),
  pos(posCalderoTresX, posCalderoTresY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

add([
      sprite(imgCuatro10),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

const caldero4 =add([
  sprite("caldero"),
  "caldero4",
  area(),
  solid(),
  pos(posCalderoCuatroX, posCalderoCuatroY),
  origin("center"), // has a collider
  scale(scaleCaldero),
]);

let aux = random(0, 2);

if (aux == 0) {
  // add character to screen, from a list of components
 
  const false1 = add([
    text(letrasFalsasUno10, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const correct2 = add([
    text(letrasCorrectasDos10, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const correct4 = add([
    text(letrasCorrectasCuatro10, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);


  const correct1 = add([
    text(letrasCorrectasUno10, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
 
  const false3 = add([
    text(letrasFalsasDos10, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);
 
  const false4 = add([
    text(letrasFalsasTres10, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);
 
  const false5 = add([
    text(letrasFalsasCuatro10, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);
 
  const false6 = add([
    text(letrasFalsasCinco10, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasSeis10, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres10, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno10, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos10, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres10, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro10, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });


  
} else if(aux == 1) {
  
  const false1 = add([
    text(letrasFalsasTres10, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);
 
  const false2 = add([
    text(letrasFalsasCinco10, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    origin("center"), // has a collider
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro10, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const correct3 = add([
    text(letrasCorrectasTres10, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false4 = add([
    text(letrasFalsasSeis10, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno10, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false5 = add([
    text(letrasFalsasUno10, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    origin("center"), // has a collider
  ]);

  const false6 = add([
    text(letrasFalsasDos10, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
  ]);
       
  const correct2 = add([
    text(letrasCorrectasDos10, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasCuatro10, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  
  
  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno10, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos10, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres10, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });



      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro10, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}else{

  const false1 = add([
    text(letrasFalsasCuatro10, {
      size: letrasSize,
    }),
    pos(posLetra1X, posLetra1Y),
    origin("center"), // has a collider
  ]);

  const correct2 = add([
    text(letrasCorrectasDos10, {
      size: letrasSize,
    }),
    pos(posLetra2X, posLetra2Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false2 = add([
    text(letrasFalsasUno10, {
      size: letrasSize,
    }),
    pos(posLetra3X, posLetra3Y),
    origin("center"), // has a collider
  ]);

  const correct1 = add([
    text(letrasCorrectasUno10, {
      size: letrasSize,
    }),
    pos(posLetra4X, posLetra4Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const false3 = add([
    text(letrasFalsasDos10, {
      size: letrasSize,
    }),
    pos(posLetra5X, posLetra5Y),
    origin("center"), // has a collider
  ]);

  const false4 = add([
    text(letrasFalsasSeis10, {
      size: letrasSize,
    }),
    pos(posLetra6X, posLetra6Y),
    origin("center"), // has a collider
  ]);

  const correct3 = add([
    text(letrasCorrectasTres10, {
      size: letrasSize,
    }),
    pos(posLetra7X, posLetra7Y),
    area(),
    origin("center"), // has a collider
    solid(),
    drag()
  ]);

  const correct4 = add([
    text(letrasCorrectasCuatro10, {
      size: letrasSize,
    }),
    pos(posLetra8X, posLetra8Y),
    origin("center"), // has a collider
    area(),
        solid(),
        drag()
  ]);

  const false6 = add([
    text(letrasFalsasTres10, {
      size: letrasSize,
    }),
    pos(posLetra9X, posLetra9Y),
    origin("center"), // has a collider
  ]);

  const false5 = add([
    text(letrasFalsasCinco10, {
      size: letrasSize,
    }),
    pos(posLetra10X, posLetra10Y),
    origin("center"), // has a collider
  ]);

  correct1.onCollide("caldero1", (caldero1) => {
    destroy(caldero1),
    destroy(correct1),
    add([
      text(letrasCorrectasUno10, {
        size: letrasSize,
      }),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct2.onCollide("caldero2", (caldero2) => {
    destroy(caldero2),
    destroy(correct2),
    add([
      text(letrasCorrectasDos10, {
        size: letrasSize,
      }),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });

  correct3.onCollide("caldero3", (caldero3) => {
    destroy(caldero3),
    destroy(correct3),
    add([
      text(letrasCorrectasTres10, {
      size: letrasSize,
    }),
    pos(posCalderoTresX, posCalderoTresY),
    origin("center"), // has a collider
    ])
    contLetras++;
    play("correctoJuego");
    if(contLetras == 4){
      destroy(false1),
      destroy(false2),
      destroy(false3),
      destroy(false4),
      destroy(false5),
      destroy(false6),
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextGameX, posButtonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }
  });


      correct4.onCollide("caldero4", (caldero4) => {
        destroy(caldero4),
        destroy(correct4),
        add([
          text(letrasCorrectasCuatro10, {
          size: letrasSize,
        }),
        pos(posCalderoCuatroX, posCalderoCuatroY),
        origin("center"), // has a collider
        ])
        contLetras++;
        play("correctoJuego");
        if(contLetras == 4){
          destroy(false1),
          destroy(false2),
          destroy(false3),
          destroy(false4),
          destroy(false5),
          destroy(false6),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
        }
      });



}

onClick("buttonnextgame", (obj) => {
  go(10 + 'a')
});


onMouseRelease(() => {
  curDraggin = null
})
// reset cursor to default at frame start for easier cursor management
onUpdate(() => cursor("default"))
});




  scene(1 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno1),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos1),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta1),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres1),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco1),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro1),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres1),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro1),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco1),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno1),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos1),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta1),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco1),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos1),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres1),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro1),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta1),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno1),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });



  scene(2 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno2),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos2),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta2),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres2),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco2),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro2),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres2),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro2),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco2),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno2),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos2),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta2),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco2),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos2),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres2),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro2),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta2),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno2),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });



  scene(3 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno3),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos3),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta3),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres3),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco3),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro3),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres3),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro3),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco3),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno3),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos3),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta3),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco3),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos3),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres3),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro3),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta3),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno3),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });



  scene(4 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno4),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos4),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta4),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres4),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco4),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro4),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres4),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro4),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco4),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno4),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos4),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta4),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco4),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos4),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres4),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro4),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta4),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno4),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });



  scene(5 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno5),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos5),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta5),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres5),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco5),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro5),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres5),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro5),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco5),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno5),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos5),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta5),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco5),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos5),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres5),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro5),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta5),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno5),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });



  scene(6 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno6),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos6),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta6),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres6),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco6),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro6),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres6),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro6),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco6),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno6),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos6),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta6),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco6),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos6),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres6),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro6),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta6),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno6),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });



  scene(7 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno7),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos7),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta7),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres7),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco7),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro7),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres7),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro7),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco7),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno7),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos7),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta7),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco7),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos7),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres7),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro7),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta7),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno7),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });


  scene(8 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno8),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos8),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta8),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres8),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco8),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro8),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres8),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro8),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco8),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno8),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos8),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta8),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco8),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos8),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres8),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro8),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta8),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno8),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });


  scene(9 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno9),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos9),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta9),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres9),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco9),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro9),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres9),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro9),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco9),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno9),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos9),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta9),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco9),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos9),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres9),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro9),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta9),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno9),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("correct");
    });
    
  });



  scene(10 + 'a', () => {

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

    let aux = random(0, 2);

    if(aux == 0){

      add([
        sprite(imgFinalFalsaUno10),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos10),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta10),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres10),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco10),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro10),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else if(aux == 1){

      add([
        sprite(imgFinalFalsaTres10),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro10),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCinco10),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno10),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos10),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta10),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }else{
   
      add([
        sprite(imgFinalFalsaCinco10),
        area(),
        pos(posImgFinal1X, posImgFinal1Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaDos10),
        area(),
        pos(posImgFinal2X, posImgFinal2Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaTres10),
        area(),
        pos(posImgFinal3X, posImgFinal3Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaCuatro10),
        area(),
        pos(posImgFinal4X, posImgFinal4Y),
        scale(scaleImgFinal)

      ]);

      add([
        'imgCorrecta',
        sprite(imgFinalCorrecta10),
        area(),
        pos(posImgFinal5X, posImgFinal5Y),
        scale(scaleImgFinal)

      ]);

      add([
        sprite(imgFinalFalsaUno10),
        area(),
        pos(posImgFinal6X, posImgFinal6Y),
        scale(scaleImgFinal)

      ]);

    }

    onClick("imgCorrecta", () => {
      puntuacion++;
      aciertos++;
      go("final");
    });
    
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
   
   /*  add([
      'buttonprev',
      sprite("buttonprev"),
      area(),
      pos(posButtonPrevX, posButtonPrevY),
      scale(scaleButtonPrev)
    ]); */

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

  /*   onClick("buttonprev", () => {
      if(pulsarBoton == 1){
      go(cont);
      }
    }); */
    onClick("buttonToInit", () => {
      if(pulsarBoton == 1){
      cont = 1;
      puntuacion = 0;
      aciertos = 0;
      go(cont);
      }
    });
  });


/*   scene("incorrect", () => {
    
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
  }); */


  scene("final", () => {

    puntuacion = puntuacion * 10;
    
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
>

<?php }
}
