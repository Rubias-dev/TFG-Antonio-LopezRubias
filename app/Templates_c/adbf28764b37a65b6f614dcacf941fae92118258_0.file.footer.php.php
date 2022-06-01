<?php
/* Smarty version 4.1.1, created on 2022-06-01 17:47:59
  from 'C:\xampp\htdocs\tfg\app\Views\templates\juegocuatro\dificil\cuatroLetras\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297ec9f95a039_08734923',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'adbf28764b37a65b6f614dcacf941fae92118258' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\juegocuatro\\dificil\\cuatroLetras\\footer.php',
      1 => 1654105420,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297ec9f95a039_08734923 (Smarty_Internal_Template $_smarty_tpl) {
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
  var posButtonRestX = null;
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
  var posLetra11X = null;
  var posLetra11Y = null;
  var posLetra12X = null;
  var posLetra12Y = null;
  var posLetra13X = null;
  var posLetra13Y = null;
  var posLetra14X = null;
  var posLetra14Y = null;
  var posLetra15X = null;
  var posLetra15Y = null;
  var posLetra16X = null;
  var posLetra16Y = null;
  var posLetra17X = null;
  var posLetra17Y = null;
  var posLetra18X = null;
  var posLetra18Y = null;
  var posLetra19X = null;
  var posLetra19Y = null;
  var posLetra20X = null;
  var posLetra20Y = null;
  var posLetra21X = null;
  var posLetra21Y = null;
  var posLetra22X = null;
  var posLetra22Y = null;
  var posLetra23X = null;
  var posLetra23Y = null;
  var posLetra24X = null;
  var posLetra24Y = null;
  var posLetra25X = null;
  var posLetra25Y = null;
  var posLetra26X = null;
  var posLetra26Y = null;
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







  if (window.innerWidth <= 375) {
    //mobile

    sizeAcierto = 40;
    widthAcierto = 300;
    posTextAciertoX = window.innerWidth / 7;
    posTextAciertoY = window.innerHeight / 7;
    sizeFallo = 35;
    widthFallo = 319;
    posTextFalloX = window.innerWidth / 20;
    posTextFalloY = window.innerHeight / 7;
    scaleButtonNext = 0.15;
    scaleButtonPrev = 0.15;
    posButtonNextX = window.innerWidth / 3.5 + window.innerWidth / 3.5;
    posButtonNextY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    posButtonPrevX = window.innerWidth / 5;
    posButtonPrevY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    scaleBrujita = 0.5;
    posBrujitaX = window.innerWidth / 2;
    posBrujitaY = window.innerHeight / 2;
    scaleButtonRest = 0.07;
    posButtonRestX = window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 4;
    posButtonRestY = window.innerHeight / 20;
    sizeFinal = 35;
    widthFinal = 400;
    posTextFinalX = window.innerWidth / 20;
    posTextFinalY = window.innerHeight / 10;
    posButtonSalirX = window.innerWidth / 3.5;
    posButtonSalirY = window.innerHeight / 1.13;
    scaleButtonSalir = 0.4;
    sizePuntuacion = 35;
    widthPuntuacion = 350;
    posTextPuntuacionX = window.innerWidth / 15;
    posTextPuntuacionY = window.innerHeight / 1.28;


    scaleCaldero = 0.04;
    posImgUnoX = window.innerWidth / 8;
    posImgUnoY = window.innerHeight / 5;
    posImgDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posImgDosY = window.innerHeight / 5;
    posImgTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgTresY = window.innerHeight / 5;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgCuatroY = window.innerHeight / 5;
    scaleImg = 0.15;
    posCalderoUnoX = window.innerWidth / 8;
    posCalderoUnoY = window.innerHeight / 2.5;
    posCalderoDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posCalderoDosY = window.innerHeight / 2.5;
    posCalderoTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoTresY = window.innerHeight / 2.5;
    posCalderoCuatroX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoCuatroY = window.innerHeight / 2.5;
    letrasSize = 50;


    posLetra1X  = window.innerWidth/7.7;
    posLetra1Y  = window.innerHeight/1.8; 
    posLetra2X  = window.innerWidth/7.7 + window.innerWidth/8; 
    posLetra2Y  = window.innerHeight/1.8; 
    posLetra3X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra3Y  = window.innerHeight/1.8; 
    posLetra4X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra4Y  = window.innerHeight/1.8; 
    posLetra5X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra5Y  = window.innerHeight/1.8; 
    posLetra6X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra6Y  = window.innerHeight/1.8; 
    posLetra7X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra7Y  = window.innerHeight/1.8; 
    posLetra8X  = window.innerWidth/7.7; 
    posLetra8Y  = window.innerHeight/1.5; 
    posLetra9X  = window.innerWidth/7.7 + window.innerWidth/8; 
    posLetra9Y  = window.innerHeight/1.5; 
    posLetra10X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.5; 
    posLetra11X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra11Y = window.innerHeight/1.5;
    posLetra12X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra12Y = window.innerHeight/1.5;
    posLetra13X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra13Y = window.innerHeight/1.5;
    posLetra14X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra14Y = window.innerHeight/1.5;
    posLetra15X = window.innerWidth/7.7;
    posLetra15Y = window.innerHeight/1.33;
    posLetra16X = window.innerWidth/7.7 + window.innerWidth/8;
    posLetra16Y = window.innerHeight/1.33;
    posLetra17X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra17Y = window.innerHeight/1.33;
    posLetra18X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra18Y = window.innerHeight/1.33;
    posLetra19X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra19Y = window.innerHeight/1.33;
    posLetra20X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra20Y = window.innerHeight/1.33;
    posLetra21X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra21Y = window.innerHeight/1.33;
    posLetra22X = window.innerWidth/7.7 + window.innerWidth/8;
    posLetra22Y = window.innerHeight/1.18;
    posLetra23X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra23Y = window.innerHeight/1.18;
    posLetra24X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra24Y = window.innerHeight/1.18;
    posLetra25X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra25Y = window.innerHeight/1.18;
    posLetra26X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra26Y = window.innerHeight/1.18;

    
    posButtonNextGameX = window.innerWidth / 2.5;
    posButtonNextGameY = window.innerHeight / 1.8;
    scaleButtonNextGame = 0.2;

    posImgFinal1X = window.innerWidth / 10;
    posImgFinal1Y = window.innerHeight / 14;
    posImgFinal2X = window.innerWidth / 10 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal2Y = window.innerHeight / 14;
    posImgFinal3X = window.innerWidth / 10;
    posImgFinal3Y = window.innerHeight / 3;
    posImgFinal4X = window.innerWidth / 10 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal4Y = window.innerHeight / 3;
    posImgFinal5X = window.innerWidth / 10;
    posImgFinal5Y = window.innerHeight / 1.6;
    posImgFinal6X = window.innerWidth / 10 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal6Y = window.innerHeight / 1.6;
    scaleImgFinal = 0.28;

    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  } else if (window.innerWidth > 375 && window.innerWidth <= 463) {


    sizeAcierto = 60;
    widthAcierto = 400;
    posTextAciertoX = window.innerWidth / 15;
    posTextAciertoY = window.innerHeight / 10;
    sizeFallo = 45;
    widthFallo = 450;
    posTextFalloX = window.innerWidth / 17;
    posTextFalloY = window.innerHeight / 10;
    scaleButtonNext = 0.2;
    scaleButtonPrev = 0.2;
    posButtonNextX = window.innerWidth / 3.5 + window.innerWidth / 3.5;
    posButtonNextY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    posButtonPrevX = window.innerWidth / 5;
    posButtonPrevY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    scaleBrujita = 0.7;
    posBrujitaX = window.innerWidth / 2;
    posBrujitaY = window.innerHeight / 2.1;
    scaleButtonRest = 0.09
    posButtonRestX = window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5;
    posButtonRestY = window.innerHeight / 50;
    sizeFinal = 50;
    widthFinal = 450;
    posTextFinalX = window.innerWidth / 20;
    posTextFinalY = window.innerHeight / 10;
    posButtonSalirX = window.innerWidth / 3.5;
    posButtonSalirY = window.innerHeight / 1.13;
    scaleButtonSalir = 0.6;
    sizePuntuacion = 45;
    widthPuntuacion = 450;
    posTextPuntuacionX = window.innerWidth / 15;
    posTextPuntuacionY = window.innerHeight / 1.28;


    scaleCaldero = 0.06;
    posImgUnoX = window.innerWidth / 8;
    posImgUnoY = window.innerHeight / 5;
    posImgDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posImgDosY = window.innerHeight / 5;
    posImgTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgTresY = window.innerHeight / 5;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgCuatroY = window.innerHeight / 5;
    scaleImg = 0.2;
    posCalderoUnoX = window.innerWidth / 8;
    posCalderoUnoY = window.innerHeight / 2.5;
    posCalderoDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posCalderoDosY = window.innerHeight / 2.5;
    posCalderoTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoTresY = window.innerHeight / 2.5;
    posCalderoCuatroX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoCuatroY = window.innerHeight / 2.5;
    letrasSize = 50;


    posLetra1X  = window.innerWidth/7.7;
    posLetra1Y  = window.innerHeight/1.8; 
    posLetra2X  = window.innerWidth/7.7 + window.innerWidth/8; 
    posLetra2Y  = window.innerHeight/1.8; 
    posLetra3X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra3Y  = window.innerHeight/1.8; 
    posLetra4X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra4Y  = window.innerHeight/1.8; 
    posLetra5X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra5Y  = window.innerHeight/1.8; 
    posLetra6X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra6Y  = window.innerHeight/1.8; 
    posLetra7X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra7Y  = window.innerHeight/1.8; 
    posLetra8X  = window.innerWidth/7.7; 
    posLetra8Y  = window.innerHeight/1.5; 
    posLetra9X  = window.innerWidth/7.7 + window.innerWidth/8; 
    posLetra9Y  = window.innerHeight/1.5; 
    posLetra10X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.5; 
    posLetra11X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra11Y = window.innerHeight/1.5;
    posLetra12X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra12Y = window.innerHeight/1.5;
    posLetra13X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra13Y = window.innerHeight/1.5;
    posLetra14X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra14Y = window.innerHeight/1.5;
    posLetra15X = window.innerWidth/7.7;
    posLetra15Y = window.innerHeight/1.33;
    posLetra16X = window.innerWidth/7.7 + window.innerWidth/8;
    posLetra16Y = window.innerHeight/1.33;
    posLetra17X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra17Y = window.innerHeight/1.33;
    posLetra18X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra18Y = window.innerHeight/1.33;
    posLetra19X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra19Y = window.innerHeight/1.33;
    posLetra20X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra20Y = window.innerHeight/1.33;
    posLetra21X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra21Y = window.innerHeight/1.33;
    posLetra22X = window.innerWidth/7.7 + window.innerWidth/8;
    posLetra22Y = window.innerHeight/1.18;
    posLetra23X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra23Y = window.innerHeight/1.18;
    posLetra24X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra24Y = window.innerHeight/1.18;
    posLetra25X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra25Y = window.innerHeight/1.18;
    posLetra26X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra26Y = window.innerHeight/1.18;


    posButtonNextGameX = window.innerWidth / 2.5;
    posButtonNextGameY = window.innerHeight / 1.6;
    scaleButtonNextGame = 0.2;

    posImgFinal1X = window.innerWidth / 8;
    posImgFinal1Y = window.innerHeight / 14;
    posImgFinal2X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal2Y = window.innerHeight / 14;
    posImgFinal3X = window.innerWidth / 8;
    posImgFinal3Y = window.innerHeight / 3;
    posImgFinal4X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal4Y = window.innerHeight / 3;
    posImgFinal5X = window.innerWidth / 8;
    posImgFinal5Y = window.innerHeight / 1.6;
    posImgFinal6X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal6Y = window.innerHeight / 1.6;
    scaleImgFinal = 0.33;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");


  } else if (window.innerWidth > 463 && window.innerWidth <= 576) {


    sizeAcierto = 60;
    widthAcierto = 400;
    posTextAciertoX = window.innerWidth / 7;
    posTextAciertoY = window.innerHeight / 10;
    sizeFallo = 55;
    widthFallo = 470;
    posTextFalloX = window.innerWidth / 20;
    posTextFalloY = window.innerHeight / 10;
    scaleButtonNext = 0.2;
    scaleButtonPrev = 0.2;
    posButtonNextX = window.innerWidth / 3.5 + window.innerWidth / 3.5;
    posButtonNextY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    posButtonPrevX = window.innerWidth / 4;
    posButtonPrevY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    scaleBrujita = 0.8;
    posBrujitaX = window.innerWidth / 2;
    posBrujitaY = window.innerHeight / 2.1;
    scaleButtonRest = 0.1;
    posButtonRestX = window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 3.8;
    posButtonRestY = window.innerHeight / 20;
    sizeFinal = 60;
    widthFinal = 560;
    posTextFinalX = window.innerWidth / 20;
    posTextFinalY = window.innerHeight / 10;
    posButtonSalirX = window.innerWidth / 3.5;
    posButtonSalirY = window.innerHeight / 1.13;
    scaleButtonSalir = 0.7;
    sizePuntuacion = 50;
    widthPuntuacion = 560;
    posTextPuntuacionX = window.innerWidth / 10;
    posTextPuntuacionY = window.innerHeight / 1.28;



    scaleCaldero = 0.06;
    posImgUnoX = window.innerWidth / 8;
    posImgUnoY = window.innerHeight / 5;
    posImgDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posImgDosY = window.innerHeight / 5;
    posImgTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgTresY = window.innerHeight / 5;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgCuatroY = window.innerHeight / 5;
    scaleImg = 0.22;
    posCalderoUnoX = window.innerWidth / 8;
    posCalderoUnoY = window.innerHeight / 2.5;
    posCalderoDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posCalderoDosY = window.innerHeight / 2.5;
    posCalderoTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoTresY = window.innerHeight / 2.5;
    posCalderoCuatroX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoCuatroY = window.innerHeight / 2.5;
    letrasSize = 60;


    posLetra1X  = window.innerWidth/7.7;
    posLetra1Y  = window.innerHeight/1.8; 
    posLetra2X  = window.innerWidth/7.7 + window.innerWidth/8; 
    posLetra2Y  = window.innerHeight/1.8; 
    posLetra3X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra3Y  = window.innerHeight/1.8; 
    posLetra4X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra4Y  = window.innerHeight/1.8; 
    posLetra5X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra5Y  = window.innerHeight/1.8; 
    posLetra6X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra6Y  = window.innerHeight/1.8; 
    posLetra7X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra7Y  = window.innerHeight/1.8; 
    posLetra8X  = window.innerWidth/7.7; 
    posLetra8Y  = window.innerHeight/1.5; 
    posLetra9X  = window.innerWidth/7.7 + window.innerWidth/8; 
    posLetra9Y  = window.innerHeight/1.5; 
    posLetra10X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.5; 
    posLetra11X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra11Y = window.innerHeight/1.5;
    posLetra12X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra12Y = window.innerHeight/1.5;
    posLetra13X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra13Y = window.innerHeight/1.5;
    posLetra14X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra14Y = window.innerHeight/1.5;
    posLetra15X = window.innerWidth/7.7;
    posLetra15Y = window.innerHeight/1.33;
    posLetra16X = window.innerWidth/7.7 + window.innerWidth/8;
    posLetra16Y = window.innerHeight/1.33;
    posLetra17X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra17Y = window.innerHeight/1.33;
    posLetra18X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra18Y = window.innerHeight/1.33;
    posLetra19X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra19Y = window.innerHeight/1.33;
    posLetra20X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra20Y = window.innerHeight/1.33;
    posLetra21X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra21Y = window.innerHeight/1.33;
    posLetra22X = window.innerWidth/7.7 + window.innerWidth/8;
    posLetra22Y = window.innerHeight/1.18;
    posLetra23X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra23Y = window.innerHeight/1.18;
    posLetra24X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra24Y = window.innerHeight/1.18;
    posLetra25X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra25Y = window.innerHeight/1.18;
    posLetra26X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra26Y = window.innerHeight/1.18;

    posButtonNextGameX = window.innerWidth / 2.7;
    posButtonNextGameY = window.innerHeight / 1.6;
    scaleButtonNextGame = 0.3;

    posImgFinal1X = window.innerWidth / 8;
    posImgFinal1Y = window.innerHeight / 14;
    posImgFinal2X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal2Y = window.innerHeight / 14;
    posImgFinal3X = window.innerWidth / 8;
    posImgFinal3Y = window.innerHeight / 3;
    posImgFinal4X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal4Y = window.innerHeight / 3;
    posImgFinal5X = window.innerWidth / 8;
    posImgFinal5Y = window.innerHeight / 1.6;
    posImgFinal6X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal6Y = window.innerHeight / 1.6;
    scaleImgFinal = 0.4;



    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  } else if (window.innerWidth > 576 && window.innerWidth <= 768) {

    sizeAcierto = 70;
    widthAcierto = 750;
    posTextAciertoX = window.innerWidth / 7;
    posTextAciertoY = window.innerHeight / 10;
    sizeFallo = 70;
    widthFallo = 750;
    posTextFalloX = window.innerWidth / 16;
    posTextFalloY = window.innerHeight / 10;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth / 3.5 + window.innerWidth / 3.5;
    posButtonNextY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    posButtonPrevX = window.innerWidth / 4;
    posButtonPrevY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    scaleBrujita = 0.9;
    posBrujitaX = window.innerWidth / 2;
    posBrujitaY = window.innerHeight / 2.1;
    scaleButtonRest = 0.1;
    posButtonRestX = window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 3.5;
    posButtonRestY = window.innerHeight / 20;
    sizeFinal = 70;
    widthFinal = 700;
    posTextFinalX = window.innerWidth / 8;
    posTextFinalY = window.innerHeight / 10;
    posButtonSalirX = window.innerWidth / 3.5;
    posButtonSalirY = window.innerHeight / 1.13;
    scaleButtonSalir = 0.9;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth / 5.5;
    posTextPuntuacionY = window.innerHeight / 1.28;


    scaleCaldero = 0.08;
    posImgUnoX = window.innerWidth / 8;
    posImgUnoY = window.innerHeight / 5;
    posImgDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posImgDosY = window.innerHeight / 5;
    posImgTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgTresY = window.innerHeight / 5;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgCuatroY = window.innerHeight / 5;
    scaleImg = 0.25;
    posCalderoUnoX = window.innerWidth / 8;
    posCalderoUnoY = window.innerHeight / 2.5;
    posCalderoDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posCalderoDosY = window.innerHeight / 2.5;
    posCalderoTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoTresY = window.innerHeight / 2.5;
    posCalderoCuatroX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoCuatroY = window.innerHeight / 2.5;
    letrasSize = 70;


    posLetra1X  = window.innerWidth/7.7;
    posLetra1Y  = window.innerHeight/1.8; 
    posLetra2X  = window.innerWidth/7.7 + window.innerWidth/8; 
    posLetra2Y  = window.innerHeight/1.8; 
    posLetra3X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra3Y  = window.innerHeight/1.8; 
    posLetra4X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra4Y  = window.innerHeight/1.8; 
    posLetra5X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra5Y  = window.innerHeight/1.8; 
    posLetra6X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra6Y  = window.innerHeight/1.8; 
    posLetra7X  = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8; 
    posLetra7Y  = window.innerHeight/1.8; 
    posLetra8X  = window.innerWidth/7.7; 
    posLetra8Y  = window.innerHeight/1.5; 
    posLetra9X  = window.innerWidth/7.7 + window.innerWidth/8; 
    posLetra9Y  = window.innerHeight/1.5; 
    posLetra10X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra10Y = window.innerHeight/1.5; 
    posLetra11X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra11Y = window.innerHeight/1.5;
    posLetra12X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra12Y = window.innerHeight/1.5;
    posLetra13X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra13Y = window.innerHeight/1.5;
    posLetra14X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra14Y = window.innerHeight/1.5;
    posLetra15X = window.innerWidth/7.7;
    posLetra15Y = window.innerHeight/1.33;
    posLetra16X = window.innerWidth/7.7 + window.innerWidth/8;
    posLetra16Y = window.innerHeight/1.33;
    posLetra17X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra17Y = window.innerHeight/1.33;
    posLetra18X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra18Y = window.innerHeight/1.33;
    posLetra19X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra19Y = window.innerHeight/1.33;
    posLetra20X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra20Y = window.innerHeight/1.33;
    posLetra21X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra21Y = window.innerHeight/1.33;
    posLetra22X = window.innerWidth/7.7 + window.innerWidth/8;
    posLetra22Y = window.innerHeight/1.18;
    posLetra23X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8;
    posLetra23Y = window.innerHeight/1.18;
    posLetra24X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra24Y = window.innerHeight/1.18;
    posLetra25X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra25Y = window.innerHeight/1.18;
    posLetra26X = window.innerWidth/7.7 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8 + window.innerWidth/8;
    posLetra26Y = window.innerHeight/1.18;

    
    posButtonNextGameX = window.innerWidth / 2.7;
    posButtonNextGameY = window.innerHeight / 1.6;
    scaleButtonNextGame = 0.4;

    posImgFinal1X = window.innerWidth / 8;
    posImgFinal1Y = window.innerHeight / 14;
    posImgFinal2X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal2Y = window.innerHeight / 14;
    posImgFinal3X = window.innerWidth / 8;
    posImgFinal3Y = window.innerHeight / 3;
    posImgFinal4X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal4Y = window.innerHeight / 3;
    posImgFinal5X = window.innerWidth / 8;
    posImgFinal5Y = window.innerHeight / 1.6;
    posImgFinal6X = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 6;
    posImgFinal6Y = window.innerHeight / 1.6;
    scaleImgFinal = 0.5;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  } else if (window.innerWidth > 768 && window.innerWidth <= 992) {
    //tablet

    sizeAcierto = 90;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth / 7;
    posTextAciertoY = window.innerHeight / 20;
    sizeFallo = 90;
    widthFallo = 800;
    posTextFalloX = window.innerWidth / 13;
    posTextFalloY = window.innerHeight / 20;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth / 3 + window.innerWidth / 3.5;
    posButtonNextY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    posButtonPrevX = window.innerWidth / 4.2;
    posButtonPrevY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    scaleBrujita = 0.7;
    posBrujitaX = window.innerWidth / 2;
    posBrujitaY = window.innerHeight / 2;
    scaleButtonRest = 0.12;
    posButtonRestX = window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 3.6;
    posButtonRestY = window.innerHeight / 20;
    sizeFinal = 65;
    widthFinal = 700;
    posTextFinalX = window.innerWidth / 4.5;
    posTextFinalY = window.innerHeight / 10;
    posButtonSalirX = window.innerWidth / 2.8;
    posButtonSalirY = window.innerHeight / 1.13;
    scaleButtonSalir = 0.65;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth / 4;
    posTextPuntuacionY = window.innerHeight / 1.28;



    scaleCaldero = 0.08;
    posImgUnoX = window.innerWidth / 8;
    posImgUnoY = window.innerHeight / 4;
    posImgDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posImgDosY = window.innerHeight / 4;
    posImgTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgTresY = window.innerHeight / 4;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgCuatroY = window.innerHeight / 4;
    scaleImg = 0.35;
    posCalderoUnoX = window.innerWidth / 8;
    posCalderoUnoY = window.innerHeight / 2;
    posCalderoDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posCalderoDosY = window.innerHeight / 2;
    posCalderoTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoTresY = window.innerHeight / 2;
    posCalderoCuatroX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoCuatroY = window.innerHeight / 2;
    letrasSize = 70;

   
    posLetra1X = window.innerWidth / 15;
    posLetra1Y = window.innerHeight / 1.4;
    posLetra2X = window.innerWidth / 15 + window.innerWidth / 14;
    posLetra2Y = window.innerHeight / 1.4;
    posLetra3X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra3Y = window.innerHeight / 1.4;
    posLetra4X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra4Y = window.innerHeight / 1.4;
    posLetra5X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra5Y = window.innerHeight / 1.4;
    posLetra6X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra6Y = window.innerHeight / 1.4;
    posLetra7X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra7Y = window.innerHeight / 1.4;
    posLetra8X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra8Y = window.innerHeight / 1.4;
    posLetra9X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra9Y = window.innerHeight / 1.4;
    posLetra10X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra10Y = window.innerHeight / 1.4;
    posLetra11X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra11Y = window.innerHeight / 1.4;
    posLetra12X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra12Y = window.innerHeight / 1.4;
    posLetra13X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra13Y = window.innerHeight / 1.4;
    posLetra14X = window.innerWidth / 15;
    posLetra14Y = window.innerHeight / 1.17;
    posLetra15X = window.innerWidth / 15 + window.innerWidth / 14;
    posLetra15Y = window.innerHeight / 1.17;
    posLetra16X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra16Y = window.innerHeight / 1.17;
    posLetra17X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra17Y = window.innerHeight / 1.17;
    posLetra18X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra18Y = window.innerHeight / 1.17;
    posLetra19X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra19Y = window.innerHeight / 1.17;
    posLetra20X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra20Y = window.innerHeight / 1.17;
    posLetra21X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra21Y = window.innerHeight / 1.17;
    posLetra22X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra22Y = window.innerHeight / 1.17;
    posLetra23X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra23Y = window.innerHeight / 1.17;
    posLetra24X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra24Y = window.innerHeight / 1.17;
    posLetra25X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra25Y = window.innerHeight / 1.17;
    posLetra26X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra26Y = window.innerHeight / 1.17;
    
    posButtonNextGameX = window.innerWidth / 2.35;
    posButtonNextGameY = window.innerHeight / 1.6;
    scaleButtonNextGame = 0.3;

    posImgFinal1X = window.innerWidth / 7.5;
    posImgFinal1Y = window.innerHeight / 10;
    posImgFinal2X = window.innerWidth / 7.5 + window.innerWidth / 4;
    posImgFinal2Y = window.innerHeight / 10;
    posImgFinal3X = window.innerWidth / 7.5 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgFinal3Y = window.innerHeight / 10;
    posImgFinal4X = window.innerWidth / 7.5;
    posImgFinal4Y = window.innerHeight / 2;
    posImgFinal5X = window.innerWidth / 7.5 + window.innerWidth / 4;
    posImgFinal5Y = window.innerHeight / 2;
    posImgFinal6X = window.innerWidth / 7.5 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgFinal6Y = window.innerHeight / 2;
    scaleImgFinal = 0.47;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");

  } else if (window.innerWidth > 992 && window.innerWidth <= 1200) {

    sizeAcierto = 95;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth / 4.5;
    posTextAciertoY = window.innerHeight / 20;
    sizeFallo = 95;
    widthFallo = 800;
    posTextFalloX = window.innerWidth / 7;
    posTextFalloY = window.innerHeight / 20;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth / 3 + window.innerWidth / 3.2;
    posButtonNextY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    posButtonPrevX = window.innerWidth / 4.2;
    posButtonPrevY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    scaleBrujita = 0.8;
    posBrujitaX = window.innerWidth / 2;
    posBrujitaY = window.innerHeight / 2;
    scaleButtonRest = 0.13;
    posButtonRestX = window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 3.5;
    posButtonRestY = window.innerHeight / 20;
    sizeFinal = 75;
    widthFinal = 900;
    posTextFinalX = window.innerWidth / 4.5;
    posTextFinalY = window.innerHeight / 10;
    posButtonSalirX = window.innerWidth / 2.7;
    posButtonSalirY = window.innerHeight / 1.13;
    scaleButtonSalir = 0.8;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth / 3.2;
    posTextPuntuacionY = window.innerHeight / 1.26;



    scaleCaldero = 0.09;
    posImgUnoX = window.innerWidth / 8;
    posImgUnoY = window.innerHeight / 4;
    posImgDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posImgDosY = window.innerHeight / 4;
    posImgTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgTresY = window.innerHeight / 4;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgCuatroY = window.innerHeight / 4;
    scaleImg = 0.4;
    posCalderoUnoX = window.innerWidth / 8;
    posCalderoUnoY = window.innerHeight / 2;
    posCalderoDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posCalderoDosY = window.innerHeight / 2;
    posCalderoTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoTresY = window.innerHeight / 2;
    posCalderoCuatroX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoCuatroY = window.innerHeight / 2;
    letrasSize = 80;

   
    posLetra1X = window.innerWidth / 15;
    posLetra1Y = window.innerHeight / 1.4;
    posLetra2X = window.innerWidth / 15 + window.innerWidth / 14;
    posLetra2Y = window.innerHeight / 1.4;
    posLetra3X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra3Y = window.innerHeight / 1.4;
    posLetra4X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra4Y = window.innerHeight / 1.4;
    posLetra5X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra5Y = window.innerHeight / 1.4;
    posLetra6X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra6Y = window.innerHeight / 1.4;
    posLetra7X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra7Y = window.innerHeight / 1.4;
    posLetra8X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra8Y = window.innerHeight / 1.4;
    posLetra9X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra9Y = window.innerHeight / 1.4;
    posLetra10X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra10Y = window.innerHeight / 1.4;
    posLetra11X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra11Y = window.innerHeight / 1.4;
    posLetra12X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra12Y = window.innerHeight / 1.4;
    posLetra13X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra13Y = window.innerHeight / 1.4;
    posLetra14X = window.innerWidth / 15;
    posLetra14Y = window.innerHeight / 1.17;
    posLetra15X = window.innerWidth / 15 + window.innerWidth / 14;
    posLetra15Y = window.innerHeight / 1.17;
    posLetra16X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra16Y = window.innerHeight / 1.17;
    posLetra17X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra17Y = window.innerHeight / 1.17;
    posLetra18X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra18Y = window.innerHeight / 1.17;
    posLetra19X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra19Y = window.innerHeight / 1.17;
    posLetra20X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra20Y = window.innerHeight / 1.17;
    posLetra21X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra21Y = window.innerHeight / 1.17;
    posLetra22X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra22Y = window.innerHeight / 1.17;
    posLetra23X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra23Y = window.innerHeight / 1.17;
    posLetra24X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra24Y = window.innerHeight / 1.17;
    posLetra25X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra25Y = window.innerHeight / 1.17;
    posLetra26X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra26Y = window.innerHeight / 1.17;


    posButtonNextGameX = window.innerWidth / 2.35;
    posButtonNextGameY = window.innerHeight / 1.6;
    scaleButtonNextGame = 0.35;

    posImgFinal1X = window.innerWidth / 7.5;
    posImgFinal1Y = window.innerHeight / 12;
    posImgFinal2X = window.innerWidth / 7.5 + window.innerWidth / 4;
    posImgFinal2Y = window.innerHeight / 12;
    posImgFinal3X = window.innerWidth / 7.5 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgFinal3Y = window.innerHeight / 12;
    posImgFinal4X = window.innerWidth / 7.5;
    posImgFinal4Y = window.innerHeight / 2.2;
    posImgFinal5X = window.innerWidth / 7.5 + window.innerWidth / 4;
    posImgFinal5Y = window.innerHeight / 2.2;
    posImgFinal6X = window.innerWidth / 7.5 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgFinal6Y = window.innerHeight / 2.2;
    scaleImgFinal = 0.55;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  } else if (window.innerWidth > 1200 && window.innerWidth <= 1400) {

    sizeAcierto = 100;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth / 4.2;
    posTextAciertoY = window.innerHeight / 20;
    sizeFallo = 100;
    widthFallo = 800;
    posTextFalloX = window.innerWidth / 5.8;
    posTextFalloY = window.innerHeight / 20;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth / 3 + window.innerWidth / 3;
    posButtonNextY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    posButtonPrevX = window.innerWidth / 4.2;
    posButtonPrevY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    scaleBrujita = 0.85;
    posBrujitaX = window.innerWidth / 2;
    posBrujitaY = window.innerHeight / 2;
    scaleButtonRest = 0.14;
    posButtonRestX = window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 3.5;
    posButtonRestY = window.innerHeight / 20;
    sizeFinal = 90;
    widthFinal = 1200;
    posTextFinalX = window.innerWidth / 4.5;
    posTextFinalY = window.innerHeight / 10;
    posButtonSalirX = window.innerWidth / 2.65;
    posButtonSalirY = window.innerHeight / 1.13;
    scaleButtonSalir = 0.8;
    sizePuntuacion = 70;
    widthPuntuacion = 1000;
    posTextPuntuacionX = window.innerWidth / 3.6;
    posTextPuntuacionY = window.innerHeight / 1.28;

    scaleCaldero = 0.1;
    posImgUnoX = window.innerWidth / 8;
    posImgUnoY = window.innerHeight / 4;
    posImgDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posImgDosY = window.innerHeight / 4;
    posImgTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgTresY = window.innerHeight / 4;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgCuatroY = window.innerHeight / 4;
    scaleImg = 0.5;
    posCalderoUnoX = window.innerWidth / 8;
    posCalderoUnoY = window.innerHeight / 2;
    posCalderoDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posCalderoDosY = window.innerHeight / 2;
    posCalderoTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoTresY = window.innerHeight / 2;
    posCalderoCuatroX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoCuatroY = window.innerHeight / 2;
    letrasSize = 90;

   
    posLetra1X = window.innerWidth / 15;
    posLetra1Y = window.innerHeight / 1.4;
    posLetra2X = window.innerWidth / 15 + window.innerWidth / 14;
    posLetra2Y = window.innerHeight / 1.4;
    posLetra3X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra3Y = window.innerHeight / 1.4;
    posLetra4X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra4Y = window.innerHeight / 1.4;
    posLetra5X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra5Y = window.innerHeight / 1.4;
    posLetra6X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra6Y = window.innerHeight / 1.4;
    posLetra7X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra7Y = window.innerHeight / 1.4;
    posLetra8X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra8Y = window.innerHeight / 1.4;
    posLetra9X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra9Y = window.innerHeight / 1.4;
    posLetra10X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra10Y = window.innerHeight / 1.4;
    posLetra11X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra11Y = window.innerHeight / 1.4;
    posLetra12X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra12Y = window.innerHeight / 1.4;
    posLetra13X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra13Y = window.innerHeight / 1.4;
    posLetra14X = window.innerWidth / 15;
    posLetra14Y = window.innerHeight / 1.17;
    posLetra15X = window.innerWidth / 15 + window.innerWidth / 14;
    posLetra15Y = window.innerHeight / 1.17;
    posLetra16X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra16Y = window.innerHeight / 1.17;
    posLetra17X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra17Y = window.innerHeight / 1.17;
    posLetra18X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra18Y = window.innerHeight / 1.17;
    posLetra19X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra19Y = window.innerHeight / 1.17;
    posLetra20X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra20Y = window.innerHeight / 1.17;
    posLetra21X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra21Y = window.innerHeight / 1.17;
    posLetra22X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra22Y = window.innerHeight / 1.17;
    posLetra23X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra23Y = window.innerHeight / 1.17;
    posLetra24X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra24Y = window.innerHeight / 1.17;
    posLetra25X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra25Y = window.innerHeight / 1.17;
    posLetra26X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra26Y = window.innerHeight / 1.17;


    posButtonNextGameX = window.innerWidth / 2.3;
    posButtonNextGameY = window.innerHeight / 1.6;
    scaleButtonNextGame = 0.35;


    posImgFinal1X = window.innerWidth / 7.5;
    posImgFinal1Y = window.innerHeight / 10;
    posImgFinal2X = window.innerWidth / 7.5 + window.innerWidth / 4;
    posImgFinal2Y = window.innerHeight / 10;
    posImgFinal3X = window.innerWidth / 7.5 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgFinal3Y = window.innerHeight / 10;
    posImgFinal4X = window.innerWidth / 7.5;
    posImgFinal4Y = window.innerHeight / 2.2;
    posImgFinal5X = window.innerWidth / 7.5 + window.innerWidth / 4;
    posImgFinal5Y = window.innerHeight / 2.2;
    posImgFinal6X = window.innerWidth / 7.5 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgFinal6Y = window.innerHeight / 2.2;
    scaleImgFinal = 0.6;


    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/castillo-bg-desktop-1920.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  } else if (window.innerWidth > 1400) {

    sizeAcierto = 120;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth / 3.45;
    posTextAciertoY = window.innerHeight / 20;
    sizeFallo = 120;
    widthFallo = 1000;
    posTextFalloX = window.innerWidth / 4.2;
    posTextFalloY = window.innerHeight / 20;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth / 3 + window.innerWidth / 2.65;
    posButtonNextY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    posButtonPrevX = window.innerWidth / 4.2;
    posButtonPrevY = window.innerHeight / 4 + window.innerHeight / 4 + window.innerHeight / 4;
    scaleBrujita = 1.2;
    posBrujitaX = window.innerWidth / 2;
    posBrujitaY = window.innerHeight / 2;
    scaleButtonRest = 0.25;
    posButtonRestX = window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5 + window.innerWidth / 5;
    posButtonRestY = window.innerHeight / 20;
    sizeFinal = 100;
    widthFinal = 1400;
    posTextFinalX = window.innerWidth / 3.5;
    posTextFinalY = window.innerHeight / 10;
    posButtonSalirX = window.innerWidth / 2.46;
    posButtonSalirY = window.innerHeight / 1.13;
    scaleButtonSalir = 1;
    sizePuntuacion = 80;
    widthPuntuacion = 1400;
    posTextPuntuacionX = window.innerWidth / 3;
    posTextPuntuacionY = window.innerHeight / 1.25;


    scaleCaldero = 0.1;
    posImgUnoX = window.innerWidth / 8;
    posImgUnoY = window.innerHeight / 4;
    posImgDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posImgDosY = window.innerHeight / 4;
    posImgTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgTresY = window.innerHeight / 4;
    posImgCuatroX = window.innerWidth/8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgCuatroY = window.innerHeight / 4;
    scaleImg = 0.7;
    posCalderoUnoX = window.innerWidth / 8;
    posCalderoUnoY = window.innerHeight / 2;
    posCalderoDosX = window.innerWidth / 8 + window.innerWidth / 4;
    posCalderoDosY = window.innerHeight / 2;
    posCalderoTresX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoTresY = window.innerHeight / 2;
    posCalderoCuatroX = window.innerWidth / 8 + window.innerWidth / 4 + window.innerWidth / 4 + window.innerWidth / 4;
    posCalderoCuatroY = window.innerHeight / 2;
    letrasSize = 120;

   
    posLetra1X = window.innerWidth / 15;
    posLetra1Y = window.innerHeight / 1.4;
    posLetra2X = window.innerWidth / 15 + window.innerWidth / 14;
    posLetra2Y = window.innerHeight / 1.4;
    posLetra3X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra3Y = window.innerHeight / 1.4;
    posLetra4X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra4Y = window.innerHeight / 1.4;
    posLetra5X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra5Y = window.innerHeight / 1.4;
    posLetra6X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra6Y = window.innerHeight / 1.4;
    posLetra7X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra7Y = window.innerHeight / 1.4;
    posLetra8X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra8Y = window.innerHeight / 1.4;
    posLetra9X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra9Y = window.innerHeight / 1.4;
    posLetra10X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra10Y = window.innerHeight / 1.4;
    posLetra11X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra11Y = window.innerHeight / 1.4;
    posLetra12X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra12Y = window.innerHeight / 1.4;
    posLetra13X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra13Y = window.innerHeight / 1.4;
    posLetra14X = window.innerWidth / 15;
    posLetra14Y = window.innerHeight / 1.17;
    posLetra15X = window.innerWidth / 15 + window.innerWidth / 14;
    posLetra15Y = window.innerHeight / 1.17;
    posLetra16X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra16Y = window.innerHeight / 1.17;
    posLetra17X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra17Y = window.innerHeight / 1.17;
    posLetra18X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra18Y = window.innerHeight / 1.17;
    posLetra19X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra19Y = window.innerHeight / 1.17;
    posLetra20X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra20Y = window.innerHeight / 1.17;
    posLetra21X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra21Y = window.innerHeight / 1.17;
    posLetra22X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra22Y = window.innerHeight / 1.17;
    posLetra23X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra23Y = window.innerHeight / 1.17;
    posLetra24X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra24Y = window.innerHeight / 1.17;
    posLetra25X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra25Y = window.innerHeight / 1.17;
    posLetra26X = window.innerWidth / 15 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14 + window.innerWidth / 14;
    posLetra26Y = window.innerHeight / 1.17;


    posButtonNextGameX = window.innerWidth / 2.3;
    posButtonNextGameY = window.innerHeight / 1.6;
    scaleButtonNextGame = 0.5;

    posImgFinal1X = window.innerWidth / 7.5;
    posImgFinal1Y = window.innerHeight / 6;
    posImgFinal2X = window.innerWidth / 7.5 + window.innerWidth / 4;
    posImgFinal2Y = window.innerHeight / 6;
    posImgFinal3X = window.innerWidth / 7.5 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgFinal3Y = window.innerHeight / 6;
    posImgFinal4X = window.innerWidth / 7.5;
    posImgFinal4Y = window.innerHeight / 2;
    posImgFinal5X = window.innerWidth / 7.5 + window.innerWidth / 4;
    posImgFinal5Y = window.innerHeight / 2;
    posImgFinal6X = window.innerWidth / 7.5 + window.innerWidth / 4 + window.innerWidth / 4;
    posImgFinal6Y = window.innerHeight / 2;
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
  var dificultad = 'Tres palabras, dificil';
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


  function detenerse1() {
    clearInterval(reloj1);
  }

  function detenerse2() {
    clearInterval(reloj2);
  }

  function clock1() {
    let totalTime1 = 0;

    reloj1 = setInterval(function() {
      if (totalTime1 == 2) {
        totalTime1 = 0;
        resetAudio1 = 1;
        detenerse1();
      } else {
        resetAudio1 = 0;
      }
      totalTime1++;
    }, 1000);
  }

  function clock2() {
    let totalTime2 = 0;

    reloj2 = setInterval(function() {
      if (totalTime2 == 2) {
        totalTime2 = 0;
        resetAudio2 = 1;
        detenerse2();
      } else {
        resetAudio2 = 0;
      }
      totalTime2++;
    }, 1000);
  }

  let pulsarBoton = 0;
  var reloj;

  function detenerse() {
    clearInterval(reloj);
  }

  function clock() {
    let totalTime = 0;

    reloj = setInterval(function() {
      if (totalTime == 3) {
        totalTime = 0;
        pulsarBoton = 1;
        detenerse();
      } else {
        pulsarBoton = 0;
      }
      totalTime++;
    }, 1000);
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

  var letrasCorrectasUno1 = arrLetrasCorrectasUno[level1];
  var letrasCorrectasUno2 = arrLetrasCorrectasUno[level2];
  var letrasCorrectasUno3 = arrLetrasCorrectasUno[level3];
  var letrasCorrectasUno4 = arrLetrasCorrectasUno[level4];
  var letrasCorrectasUno5 = arrLetrasCorrectasUno[level5];
  var letrasCorrectasUno6 = arrLetrasCorrectasUno[level6];
  var letrasCorrectasUno7 = arrLetrasCorrectasUno[level7];
  var letrasCorrectasUno8 = arrLetrasCorrectasUno[level8];
  var letrasCorrectasUno9 = arrLetrasCorrectasUno[level9];
  var letrasCorrectasUno10 = arrLetrasCorrectasUno[level10];


  var letrasCorrectasDos1 = arrLetrasCorrectasDos[level1];
  var letrasCorrectasDos2 = arrLetrasCorrectasDos[level2];
  var letrasCorrectasDos3 = arrLetrasCorrectasDos[level3];
  var letrasCorrectasDos4 = arrLetrasCorrectasDos[level4];
  var letrasCorrectasDos5 = arrLetrasCorrectasDos[level5];
  var letrasCorrectasDos6 = arrLetrasCorrectasDos[level6];
  var letrasCorrectasDos7 = arrLetrasCorrectasDos[level7];
  var letrasCorrectasDos8 = arrLetrasCorrectasDos[level8];
  var letrasCorrectasDos9 = arrLetrasCorrectasDos[level9];
  var letrasCorrectasDos10 = arrLetrasCorrectasDos[level10];


  var letrasCorrectasTres1 = arrLetrasCorrectasTres[level1];
  var letrasCorrectasTres2 = arrLetrasCorrectasTres[level2];
  var letrasCorrectasTres3 = arrLetrasCorrectasTres[level3];
  var letrasCorrectasTres4 = arrLetrasCorrectasTres[level4];
  var letrasCorrectasTres5 = arrLetrasCorrectasTres[level5];
  var letrasCorrectasTres6 = arrLetrasCorrectasTres[level6];
  var letrasCorrectasTres7 = arrLetrasCorrectasTres[level7];
  var letrasCorrectasTres8 = arrLetrasCorrectasTres[level8];
  var letrasCorrectasTres9 = arrLetrasCorrectasTres[level9];
  var letrasCorrectasTres10 = arrLetrasCorrectasTres[level10];


  var letrasCorrectasCuatro1 = arrLetrasCorrectasCuatro[level1];
  var letrasCorrectasCuatro2 = arrLetrasCorrectasCuatro[level2];
  var letrasCorrectasCuatro3 = arrLetrasCorrectasCuatro[level3];
  var letrasCorrectasCuatro4 = arrLetrasCorrectasCuatro[level4];
  var letrasCorrectasCuatro5 = arrLetrasCorrectasCuatro[level5];
  var letrasCorrectasCuatro6 = arrLetrasCorrectasCuatro[level6];
  var letrasCorrectasCuatro7 = arrLetrasCorrectasCuatro[level7];
  var letrasCorrectasCuatro8 = arrLetrasCorrectasCuatro[level8];
  var letrasCorrectasCuatro9 = arrLetrasCorrectasCuatro[level9];
  var letrasCorrectasCuatro10 = arrLetrasCorrectasCuatro[level10];


  var imgUno1 = arrImgUno[level1];
  var imgUno2 = arrImgUno[level2];
  var imgUno3 = arrImgUno[level3];
  var imgUno4 = arrImgUno[level4];
  var imgUno5 = arrImgUno[level5];
  var imgUno6 = arrImgUno[level6];
  var imgUno7 = arrImgUno[level7];
  var imgUno8 = arrImgUno[level8];
  var imgUno9 = arrImgUno[level9];
  var imgUno10 = arrImgUno[level10];


  var imgDos1 = arrImgDos[level1];
  var imgDos2 = arrImgDos[level2];
  var imgDos3 = arrImgDos[level3];
  var imgDos4 = arrImgDos[level4];
  var imgDos5 = arrImgDos[level5];
  var imgDos6 = arrImgDos[level6];
  var imgDos7 = arrImgDos[level7];
  var imgDos8 = arrImgDos[level8];
  var imgDos9 = arrImgDos[level9];
  var imgDos10 = arrImgDos[level10];


  var imgTres1 = arrImgTres[level1];
  var imgTres2 = arrImgTres[level2];
  var imgTres3 = arrImgTres[level3];
  var imgTres4 = arrImgTres[level4];
  var imgTres5 = arrImgTres[level5];
  var imgTres6 = arrImgTres[level6];
  var imgTres7 = arrImgTres[level7];
  var imgTres8 = arrImgTres[level8];
  var imgTres9 = arrImgTres[level9];
  var imgTres10 = arrImgTres[level10];


  var imgCuatro1 = arrImgCuatro[level1];
  var imgCuatro2 = arrImgCuatro[level2];
  var imgCuatro3 = arrImgCuatro[level3];
  var imgCuatro4 = arrImgCuatro[level4];
  var imgCuatro5 = arrImgCuatro[level5];
  var imgCuatro6 = arrImgCuatro[level6];
  var imgCuatro7 = arrImgCuatro[level7];
  var imgCuatro8 = arrImgCuatro[level8];
  var imgCuatro9 = arrImgCuatro[level9];
  var imgCuatro10 = arrImgCuatro[level10];


  var imgFinalCorrecta1 = arrImgFinalCorrecta[level1];
  var imgFinalCorrecta2 = arrImgFinalCorrecta[level2];
  var imgFinalCorrecta3 = arrImgFinalCorrecta[level3];
  var imgFinalCorrecta4 = arrImgFinalCorrecta[level4];
  var imgFinalCorrecta5 = arrImgFinalCorrecta[level5];
  var imgFinalCorrecta6 = arrImgFinalCorrecta[level6];
  var imgFinalCorrecta7 = arrImgFinalCorrecta[level7];
  var imgFinalCorrecta8 = arrImgFinalCorrecta[level8];
  var imgFinalCorrecta9 = arrImgFinalCorrecta[level9];
  var imgFinalCorrecta10 = arrImgFinalCorrecta[level10];


  var imgFinalFalsaUno1 = arrImgFinalFalsaUno[level1];
  var imgFinalFalsaUno2 = arrImgFinalFalsaUno[level2];
  var imgFinalFalsaUno3 = arrImgFinalFalsaUno[level3];
  var imgFinalFalsaUno4 = arrImgFinalFalsaUno[level4];
  var imgFinalFalsaUno5 = arrImgFinalFalsaUno[level5];
  var imgFinalFalsaUno6 = arrImgFinalFalsaUno[level6];
  var imgFinalFalsaUno7 = arrImgFinalFalsaUno[level7];
  var imgFinalFalsaUno8 = arrImgFinalFalsaUno[level8];
  var imgFinalFalsaUno9 = arrImgFinalFalsaUno[level9];
  var imgFinalFalsaUno10 = arrImgFinalFalsaUno[level10];


  var imgFinalFalsaDos1 = arrImgFinalFalsaDos[level1];
  var imgFinalFalsaDos2 = arrImgFinalFalsaDos[level2];
  var imgFinalFalsaDos3 = arrImgFinalFalsaDos[level3];
  var imgFinalFalsaDos4 = arrImgFinalFalsaDos[level4];
  var imgFinalFalsaDos5 = arrImgFinalFalsaDos[level5];
  var imgFinalFalsaDos6 = arrImgFinalFalsaDos[level6];
  var imgFinalFalsaDos7 = arrImgFinalFalsaDos[level7];
  var imgFinalFalsaDos8 = arrImgFinalFalsaDos[level8];
  var imgFinalFalsaDos9 = arrImgFinalFalsaDos[level9];
  var imgFinalFalsaDos10 = arrImgFinalFalsaDos[level10];


  var imgFinalFalsaTres1 = arrImgFinalFalsaTres[level1];
  var imgFinalFalsaTres2 = arrImgFinalFalsaTres[level2];
  var imgFinalFalsaTres3 = arrImgFinalFalsaTres[level3];
  var imgFinalFalsaTres4 = arrImgFinalFalsaTres[level4];
  var imgFinalFalsaTres5 = arrImgFinalFalsaTres[level5];
  var imgFinalFalsaTres6 = arrImgFinalFalsaTres[level6];
  var imgFinalFalsaTres7 = arrImgFinalFalsaTres[level7];
  var imgFinalFalsaTres8 = arrImgFinalFalsaTres[level8];
  var imgFinalFalsaTres9 = arrImgFinalFalsaTres[level9];
  var imgFinalFalsaTres10 = arrImgFinalFalsaTres[level10];


  var imgFinalFalsaCuatro1 = arrImgFinalFalsaCuatro[level1];
  var imgFinalFalsaCuatro2 = arrImgFinalFalsaCuatro[level2];
  var imgFinalFalsaCuatro3 = arrImgFinalFalsaCuatro[level3];
  var imgFinalFalsaCuatro4 = arrImgFinalFalsaCuatro[level4];
  var imgFinalFalsaCuatro5 = arrImgFinalFalsaCuatro[level5];
  var imgFinalFalsaCuatro6 = arrImgFinalFalsaCuatro[level6];
  var imgFinalFalsaCuatro7 = arrImgFinalFalsaCuatro[level7];
  var imgFinalFalsaCuatro8 = arrImgFinalFalsaCuatro[level8];
  var imgFinalFalsaCuatro9 = arrImgFinalFalsaCuatro[level9];
  var imgFinalFalsaCuatro10 = arrImgFinalFalsaCuatro[level10];


  var imgFinalFalsaCinco1 = arrImgFinalFalsaCinco[level1];
  var imgFinalFalsaCinco2 = arrImgFinalFalsaCinco[level2];
  var imgFinalFalsaCinco3 = arrImgFinalFalsaCinco[level3];
  var imgFinalFalsaCinco4 = arrImgFinalFalsaCinco[level4];
  var imgFinalFalsaCinco5 = arrImgFinalFalsaCinco[level5];
  var imgFinalFalsaCinco6 = arrImgFinalFalsaCinco[level6];
  var imgFinalFalsaCinco7 = arrImgFinalFalsaCinco[level7];
  var imgFinalFalsaCinco8 = arrImgFinalFalsaCinco[level8];
  var imgFinalFalsaCinco9 = arrImgFinalFalsaCinco[level9];
  var imgFinalFalsaCinco10 = arrImgFinalFalsaCinco[level10];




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
    add([
      sprite(imgCuatro1),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno1) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos1) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres1) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro1){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno1) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos1) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres1) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro1){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno1) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos1) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres1) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro1){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno1) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos1) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres1) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro1){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno1) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos1) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres1) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro1){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno1) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos1) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres1) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro1){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno1) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos1) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres1) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro1){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno1) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos1) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres1) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro1){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno1) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos1) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres1) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro1){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno1) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos1) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres1) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro1){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno1) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos1) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres1) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro1){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno1) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos1) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres1) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro1){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno1) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos1) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres1) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro1){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno1) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos1) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres1) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro1){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno1) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos1) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres1) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro1){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno1) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos1) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres1) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro1){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno1) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos1) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres1) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro1){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno1) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos1) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres1) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro1){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno1) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos1) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres1) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro1){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno1) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos1) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres1) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro1){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno1) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos1) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres1) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro1){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno1) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos1) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres1) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro1){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno1) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos1) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres1) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro1){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno1) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos1) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres1) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro1){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno1) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos1) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres1) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro1){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno1) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos1) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres1) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro1){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno1, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos1, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres1, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro1, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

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
    add([
      sprite(imgCuatro2),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno2) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos2) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres2) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro2){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno2) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos2) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres2) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro2){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno2) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos2) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres2) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro2){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno2) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos2) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres2) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro2){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno2) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos2) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres2) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro2){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno2) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos2) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres2) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro2){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno2) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos2) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres2) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro2){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno2) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos2) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres2) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro2){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno2) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos2) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres2) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro2){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno2) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos2) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres2) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro2){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno2) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos2) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres2) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro2){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno2) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos2) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres2) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro2){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno2) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos2) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres2) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro2){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno2) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos2) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres2) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro2){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno2) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos2) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres2) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro2){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno2) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos2) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres2) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro2){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno2) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos2) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres2) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro2){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno2) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos2) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres2) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro2){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno2) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos2) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres2) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro2){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno2) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos2) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres2) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro2){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno2) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos2) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres2) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro2){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno2) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos2) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres2) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro2){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno2) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos2) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres2) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro2){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno2) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos2) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres2) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro2){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno2) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos2) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres2) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro2){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno2) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos2) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres2) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro2){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno2, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos2, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres2, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro2, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onClick("buttonnextgame", (obj) => {
      go(2 + 'a')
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
    add([
      sprite(imgCuatro3),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno3) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos3) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres3) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro3){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno3) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos3) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres3) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro3){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno3) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos3) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres3) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro3){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno3) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos3) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres3) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro3){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno3) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos3) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres3) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro3){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno3) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos3) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres3) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro3){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno3) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos3) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres3) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro3){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno3) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos3) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres3) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro3){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno3) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos3) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres3) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro3){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno3) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos3) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres3) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro3){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno3) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos3) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres3) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro3){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno3) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos3) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres3) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro3){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno3) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos3) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres3) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro3){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno3) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos3) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres3) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro3){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno3) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos3) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres3) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro3){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno3) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos3) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres3) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro3){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno3) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos3) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres3) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro3){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno3) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos3) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres3) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro3){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno3) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos3) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres3) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro3){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno3) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos3) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres3) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro3){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno3) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos3) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres3) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro3){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno3) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos3) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres3) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro3){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno3) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos3) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres3) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro3){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno3) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos3) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres3) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro3){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno3) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos3) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres3) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro3){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno3) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos3) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres3) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro3){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno3, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos3, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres3, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro3, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onClick("buttonnextgame", (obj) => {
      go(3 + 'a')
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
    add([
      sprite(imgCuatro4),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno4) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos4) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres4) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro4){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno4) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos4) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres4) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro4){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno4) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos4) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres4) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro4){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno4) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos4) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres4) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro4){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno4) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos4) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres4) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro4){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno4) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos4) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres4) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro4){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno4) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos4) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres4) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro4){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno4) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos4) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres4) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro4){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno4) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos4) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres4) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro4){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno4) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos4) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres4) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro4){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno4) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos4) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres4) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro4){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno4) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos4) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres4) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro4){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno4) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos4) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres4) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro4){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno4) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos4) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres4) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro4){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno4) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos4) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres4) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro4){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno4) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos4) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres4) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro4){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno4) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos4) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres4) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro4){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno4) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos4) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres4) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro4){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno4) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos4) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres4) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro4){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno4) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos4) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres4) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro4){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno4) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos4) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres4) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro4){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno4) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos4) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres4) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro4){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno4) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos4) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres4) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro4){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno4) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos4) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres4) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro4){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno4) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos4) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres4) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro4){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno4) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos4) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres4) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro4){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno4, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos4, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres4, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro4, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onClick("buttonnextgame", (obj) => {
      go(4 + 'a')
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
    add([
      sprite(imgCuatro5),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno5) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos5) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres5) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro5){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno5) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos5) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres5) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro5){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno5) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos5) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres5) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro5){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno5) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos5) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres5) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro5){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno5) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos5) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres5) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro5){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno5) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos5) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres5) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro5){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno5) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos5) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres5) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro5){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno5) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos5) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres5) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro5){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno5) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos5) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres5) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro5){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno5) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos5) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres5) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro5){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno5) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos5) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres5) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro5){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno5) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos5) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres5) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro5){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno5) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos5) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres5) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro5){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno5) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos5) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres5) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro5){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno5) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos5) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres5) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro5){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno5) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos5) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres5) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro5){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno5) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos5) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres5) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro5){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno5) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos5) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres5) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro5){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno5) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos5) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres5) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro5){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno5) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos5) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres5) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro5){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno5) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos5) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres5) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro5){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno5) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos5) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres5) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro5){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno5) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos5) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres5) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro5){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno5) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos5) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres5) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro5){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno5) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos5) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres5) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro5){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno5) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos5) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres5) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro5){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno5, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos5, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres5, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro5, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onClick("buttonnextgame", (obj) => {
      go(5 + 'a')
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
    add([
      sprite(imgCuatro6),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno6) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos6) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres6) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro6){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno6) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos6) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres6) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro6){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno6) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos6) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres6) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro6){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno6) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos6) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres6) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro6){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno6) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos6) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres6) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro6){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno6) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos6) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres6) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro6){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno6) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos6) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres6) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro6){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno6) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos6) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres6) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro6){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno6) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos6) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres6) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro6){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno6) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos6) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres6) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro6){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno6) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos6) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres6) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro6){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno6) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos6) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres6) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro6){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno6) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos6) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres6) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro6){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno6) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos6) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres6) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro6){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno6) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos6) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres6) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro6){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno6) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos6) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres6) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro6){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno6) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos6) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres6) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro6){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno6) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos6) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres6) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro6){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno6) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos6) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres6) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro6){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno6) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos6) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres6) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro6){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno6) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos6) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres6) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro6){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno6) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos6) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres6) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro6){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno6) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos6) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres6) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro6){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno6) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos6) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres6) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro6){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno6) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos6) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres6) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro6){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno6) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos6) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres6) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro6){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno6, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos6, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres6, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro6, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onClick("buttonnextgame", (obj) => {
      go(6 + 'a')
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
    add([
      sprite(imgCuatro7),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno7) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos7) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres7) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro7){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno7) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos7) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres7) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro7){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno7) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos7) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres7) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro7){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno7) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos7) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres7) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro7){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno7) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos7) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres7) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro7){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno7) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos7) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres7) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro7){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno7) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos7) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres7) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro7){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno7) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos7) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres7) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro7){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno7) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos7) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres7) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro7){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno7) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos7) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres7) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro7){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno7) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos7) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres7) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro7){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno7) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos7) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres7) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro7){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno7) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos7) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres7) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro7){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno7) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos7) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres7) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro7){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno7) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos7) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres7) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro7){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno7) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos7) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres7) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro7){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno7) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos7) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres7) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro7){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno7) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos7) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres7) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro7){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno7) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos7) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres7) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro7){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno7) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos7) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres7) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro7){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno7) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos7) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres7) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro7){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno7) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos7) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres7) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro7){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno7) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos7) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres7) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro7){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno7) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos7) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres7) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro7){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno7) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos7) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres7) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro7){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno7) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos7) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres7) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro7){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno7, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos7, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres7, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro7, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onClick("buttonnextgame", (obj) => {
      go(7 + 'a')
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
    add([
      sprite(imgCuatro8),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno8) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos8) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres8) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro8){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno8) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos8) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres8) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro8){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno8) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos8) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres8) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro8){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno8) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos8) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres8) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro8){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno8) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos8) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres8) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro8){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno8) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos8) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres8) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro8){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno8) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos8) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres8) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro8){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno8) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos8) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres8) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro8){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno8) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos8) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres8) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro8){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno8) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos8) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres8) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro8){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno8) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos8) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres8) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro8){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno8) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos8) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres8) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro8){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno8) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos8) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres8) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro8){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno8) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos8) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres8) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro8){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno8) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos8) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres8) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro8){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno8) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos8) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres8) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro8){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno8) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos8) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres8) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro8){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno8) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos8) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres8) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro8){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno8) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos8) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres8) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro8){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno8) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos8) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres8) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro8){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno8) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos8) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres8) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro8){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno8) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos8) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres8) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro8){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno8) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos8) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres8) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro8){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno8) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos8) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres8) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro8){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno8) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos8) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres8) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro8){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno8) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos8) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres8) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro8){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno8, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos8, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres8, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro8, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onClick("buttonnextgame", (obj) => {
      go(8 + 'a')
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
    add([
      sprite(imgCuatro9),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno9) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos9) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres9) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro9){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno9) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos9) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres9) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro9){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno9) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos9) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres9) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro9){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno9) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos9) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres9) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro9){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno9) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos9) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres9) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro9){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno9) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos9) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres9) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro9){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno9) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos9) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres9) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro9){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno9) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos9) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres9) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro9){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno9) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos9) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres9) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro9){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno9) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos9) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres9) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro9){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno9) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos9) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres9) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro9){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno9) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos9) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres9) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro9){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno9) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos9) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres9) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro9){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno9) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos9) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres9) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro9){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno9) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos9) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres9) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro9){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno9) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos9) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres9) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro9){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno9) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos9) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres9) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro9){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno9) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos9) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres9) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro9){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno9) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos9) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres9) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro9){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno9) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos9) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres9) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro9){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno9) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos9) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres9) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro9){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno9) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos9) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres9) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro9){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno9) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos9) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres9) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro9){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno9) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos9) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres9) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro9){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno9) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos9) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres9) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro9){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno9) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos9) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres9) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro9){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno9, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos9, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres9, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro9, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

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
    add([
      sprite(imgCuatro10),
      pos(posImgCuatroX, posImgCuatroY),
      origin("center"), // has a collider
      scale(scaleImg),
    ]);

    const caldero1 = add([
      sprite("caldero"),
      "caldero1",
      area(),
      solid(),
      pos(posCalderoUnoX, posCalderoUnoY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero2 = add([
      sprite("caldero"),
      "caldero2",
      area(),
      solid(),
      pos(posCalderoDosX, posCalderoDosY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero3 = add([
      sprite("caldero"),
      "caldero3",
      area(),
      solid(),
      pos(posCalderoTresX, posCalderoTresY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);
    const caldero4 = add([
      sprite("caldero"),
      "caldero4",
      area(),
      solid(),
      pos(posCalderoCuatroX, posCalderoCuatroY),
      origin("center"), // has a collider
      scale(scaleCaldero),
    ]);


    if ('a' == letrasCorrectasUno10) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasDos10) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('a' == letrasCorrectasTres10) {
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('a' == letrasCorrectasCuatro10){
      add([
        text('a', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('a', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra1X, posLetra1Y),
        origin("center"),
      ]);
    }

    if ('b' == letrasCorrectasUno10) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasDos10) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('b' == letrasCorrectasTres10) {
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('b' == letrasCorrectasCuatro10){
      add([
        text('b', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('b', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra2X, posLetra2Y),
        origin("center"),
      ]);
    }
    if ('c' == letrasCorrectasUno10) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasDos10) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('c' == letrasCorrectasTres10) {
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('c' == letrasCorrectasCuatro10){
      add([
        text('c', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('c', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra3X, posLetra3Y),
        origin("center"),
      ]);
    }

    if ('d' == letrasCorrectasUno10) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasDos10) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('d' == letrasCorrectasTres10) {
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('d' == letrasCorrectasCuatro10){
      add([
        text('d', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('d', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra4X, posLetra4Y),
        origin("center"),
      ]);
    }
    if ('e' == letrasCorrectasUno10) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasDos10) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('e' == letrasCorrectasTres10) {
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('e' == letrasCorrectasCuatro10){
      add([
        text('e', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('e', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra5X, posLetra5Y),
        origin("center"),
      ]);
    }
    if ('f' == letrasCorrectasUno10) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasDos10) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('f' == letrasCorrectasTres10) {
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('f' == letrasCorrectasCuatro10){
      add([
        text('f', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('f', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra6X, posLetra6Y),
        origin("center"),
      ]);
    }

    if ('g' == letrasCorrectasUno10) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasDos10) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('g' == letrasCorrectasTres10) {
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('g' == letrasCorrectasCuatro10){
      add([
        text('g', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('g', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra7X, posLetra7Y),
        origin("center"),
      ]);
    }
    if ('h' == letrasCorrectasUno10) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasDos10) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('h' == letrasCorrectasTres10) {
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('h' == letrasCorrectasCuatro10){
      add([
        text('h', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('h', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra8X, posLetra8Y),
        origin("center"),
      ]);
    }

    if ('i' == letrasCorrectasUno10) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasDos10) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('i' == letrasCorrectasTres10) {
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('i' == letrasCorrectasCuatro10){
      add([
        text('i', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('i', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra9X, posLetra9Y),
        origin("center"),
      ]);
    }
    if ('j' == letrasCorrectasUno10) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasDos10) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('j' == letrasCorrectasTres10) {
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('j' == letrasCorrectasCuatro10){
      add([
        text('j', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('j', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra10X, posLetra10Y),
        origin("center"),
      ]);
    }

    if ('k' == letrasCorrectasUno10) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasDos10) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('k' == letrasCorrectasTres10) {
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('k' == letrasCorrectasCuatro10){
      add([
        text('k', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('k', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra11X, posLetra11Y),
        origin("center"),
      ]);
    }    if ('l' == letrasCorrectasUno10) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasDos10) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('l' == letrasCorrectasTres10) {
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('l' == letrasCorrectasCuatro10){
      add([
        text('l', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('l', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra12X, posLetra12Y),
        origin("center"),
      ]);
    }    if ('m' == letrasCorrectasUno10) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasDos10) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('m' == letrasCorrectasTres10) {
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('m' == letrasCorrectasCuatro10){
      add([
        text('m', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('m', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra13X, posLetra13Y),
        origin("center"),
      ]);
    }

    if ('n' == letrasCorrectasUno10) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasDos10) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('n' == letrasCorrectasTres10) {
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('n' == letrasCorrectasCuatro10){
      add([
        text('n', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('n', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra14X, posLetra14Y),
        origin("center"),
      ]);
    }

    if ('o' == letrasCorrectasUno10) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasDos10) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('o' == letrasCorrectasTres10) {
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('o' == letrasCorrectasCuatro10){
      add([
        text('o', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('o', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra15X, posLetra15Y),
        origin("center"),
      ]);
    }
    if ('p' == letrasCorrectasUno10) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasDos10) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('p' == letrasCorrectasTres10) {
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('p' == letrasCorrectasCuatro10){
      add([
        text('p', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('p', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra16X, posLetra16Y),
        origin("center"),
      ]);
    }
    if ('q' == letrasCorrectasUno10) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasDos10) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('q' == letrasCorrectasTres10) {
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('q' == letrasCorrectasCuatro10){
      add([
        text('q', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('q', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra17X, posLetra17Y),
        origin("center"),
      ]);
    }

    if ('r' == letrasCorrectasUno10) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasDos10) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('r' == letrasCorrectasTres10) {
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('r' == letrasCorrectasCuatro10){
      add([
        text('r', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('r', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra18X, posLetra18Y),
        origin("center"),
      ]);
    }

    if ('s' == letrasCorrectasUno10) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasDos10) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('s' == letrasCorrectasTres10) {
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('s' == letrasCorrectasCuatro10){
      add([
        text('s', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('s', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra19X, posLetra19Y),
        origin("center"),
      ]);
    }

    if ('t' == letrasCorrectasUno10) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasDos10) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('t' == letrasCorrectasTres10) {
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('t' == letrasCorrectasCuatro10){
      add([
        text('t', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('t', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra20X, posLetra20Y),
        origin("center"),
      ]);
    }

    if ('u' == letrasCorrectasUno10) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasDos10) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('u' == letrasCorrectasTres10) {
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('u' == letrasCorrectasCuatro10){
      add([
        text('u', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('u', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra21X, posLetra21Y),
        origin("center"),
      ]);
    }
    if ('v' == letrasCorrectasUno10) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasDos10) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('v' == letrasCorrectasTres10) {
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('v' == letrasCorrectasCuatro10){
      add([
        text('v', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('v', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra22X, posLetra22Y),
        origin("center"),
      ]);
    }

    if ('w' == letrasCorrectasUno10) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasDos10) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('w' == letrasCorrectasTres10) {
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('w' == letrasCorrectasCuatro10){
      add([
        text('w', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('w', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra23X, posLetra23Y),
        origin("center"),
      ]);
    }
    if ('x' == letrasCorrectasUno10) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasDos10) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('x' == letrasCorrectasTres10) {
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('x' == letrasCorrectasCuatro10){
      add([
        text('x', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('x', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra24X, posLetra24Y),
        origin("center"),
      ]);
    }

    if ('y' == letrasCorrectasUno10) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasDos10) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('y' == letrasCorrectasTres10) {
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('y' == letrasCorrectasCuatro10){
      add([
        text('y', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('y', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra25X, posLetra25Y),
        origin("center"),
      ]);
    }

    if ('z' == letrasCorrectasUno10) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra1",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasDos10) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra2",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if ('z' == letrasCorrectasTres10) {
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra3",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ]);
    } else if('z' == letrasCorrectasCuatro10){
      add([
        text('z', {
          size: letrasSize,
        }),
        "letra4",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
        drag(),
        area(),
        solid()
      ])        
    }else {
      add([
        text('z', {
          size: letrasSize,
        }),
        "falsa",
        pos(posLetra26X, posLetra26Y),
        origin("center"),
      ]);
    }

    onCollide("letra1", "caldero1", (letra1, caldero1) => {
      destroy(caldero1),
        destroy(letra1),
        add([
          text(letrasCorrectasUno10, {
            size: letrasSize,
          }),
          pos(posCalderoUnoX, posCalderoUnoY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra2", "caldero2", (letra2, caldero2) => {
      destroy(caldero2),
        destroy(letra2),
        add([
          text(letrasCorrectasDos10, {
            size: letrasSize,
          }),
          pos(posCalderoDosX, posCalderoDosY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra3", "caldero3", (letra3, caldero3) => {
      destroy(caldero3),
        destroy(letra3),
        add([
          text(letrasCorrectasTres10, {
            size: letrasSize,
          }),
          pos(posCalderoTresX, posCalderoTresY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

    onCollide("letra4", "caldero4", (letra4, caldero4) => {
      destroy(caldero4),
        destroy(letra4),
        add([
          text(letrasCorrectasCuatro10, {
            size: letrasSize,
          }),
          pos(posCalderoCuatroX, posCalderoCuatroY),
          origin("center"), // has a collider
        ])
      contLetras++;
      play("correctoJuego");
      if (contLetras == 4) {
        destroyAll("falsa"),
          add([
            'buttonnextgame',
            sprite("buttonnext"),
            area(),
            pos(posButtonNextGameX, posButtonNextGameY),
            scale(scaleButtonNextGame)
          ]);
      }
    });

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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

    if (aux == 0) {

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

    } else if (aux == 1) {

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

    } else {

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
    if (cont != 10) {
      add([
        'buttonnext',
        sprite("buttonnext"),
        area(),
        pos(posButtonNextX, posButtonNextY),
        scale(scaleButtonNext)
      ]);
    }

/*     add([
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
      if (pulsarBoton == 1) {
        cont++;
        go(cont);
      }
    });

    onClick("buttonprev", () => {
      if (pulsarBoton == 1) {
        go(cont);
      }
    });
    onClick("buttonToInit", () => {
      if (pulsarBoton == 1) {
        cont = 1;
        puntuacion = 0;
        aciertos = 0;
        go(cont);
      }
    });
  });

/* 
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
    if (cont != 10) {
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
      if (pulsarBoton == 1) {
        cont++;
        go(cont);
      }
    });

    onClick("buttonprev", () => {
      if (pulsarBoton == 1) {
        go(cont);
      }
    });
    onClick("buttonToInit", () => {
      if (pulsarBoton == 1) {
        cont = 1;
        go(cont);
      }
    });
  });
 */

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
      text("PUNTUACION:" + puntuacion + "/100", {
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
      success: function(data) {

        if (data.respuesta === 'si') {

        } else if (data.respuesta === 'no') {

        }
      }
    });

  });

  go(1);
<?php echo '</script'; ?>
><?php }
}
