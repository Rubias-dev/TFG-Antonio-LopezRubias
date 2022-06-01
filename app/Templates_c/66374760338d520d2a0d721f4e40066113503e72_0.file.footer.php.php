<?php
/* Smarty version 4.1.1, created on 2022-06-01 17:28:26
  from 'C:\xampp\htdocs\tfg\app\Views\templates\juegotres\facil\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6297e80a52e5d9_52824212',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '66374760338d520d2a0d721f4e40066113503e72' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\juegotres\\facil\\footer.php',
      1 => 1654122494,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6297e80a52e5d9_52824212 (Smarty_Internal_Template $_smarty_tpl) {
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
kaboom();

// load a default sprite

  loadSprite("buttonnext", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buttonnext.png")
  loadSprite("buttonprev", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buttonprev.png")
  loadSprite("restart", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/restart.png")
  loadSprite("brujita", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/brujita.png")
  loadSprite("botonSonido", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/botonSonido.png")
  loadSprite("botonSalir", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/botonSalir.png")

  //Carga de sonidos
  loadSound("queso", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/queso.mp3")
  loadSound("lobo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/lobo.mp3")
  loadSound("caballo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/caballo.mp3")
  loadSound("cebolla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/cebolla.mp3")
  loadSound("pata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/pata.mp3")
  loadSound("veinte", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/veinte.mp3")
  loadSound("hielo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/hielo.mp3")
  loadSound("abuelo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/abuelo.mp3")
  loadSound("floja", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/floja.mp3")
  loadSound("zapato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/zapato.mp3")
  loadSound("tejado", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/tejado.mp3")
  loadSound("playa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/playa.mp3")
  loadSound("gaviota", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/gaviota.mp3")
  loadSound("raton", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/raton.mp3")
  loadSound("anillo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/anillo.mp3")
  loadSound("ballena", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/ballena.mp3")
  loadSound("boton", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/boton.mp3")
  loadSound("vestido", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/vestido.mp3")
  loadSound("pato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/pato.mp3")
  loadSound("lechuga", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/lechuga.mp3")
  loadSound("fresa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/fresa.mp3")
  loadSound("avion", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/avion.mp3")
  loadSound("dinero", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/dinero.mp3")
  loadSound("galleta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/galleta.mp3")
  loadSound("oveja", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/oveja.mp3")
  loadSound("campana", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/campana.mp3")
  loadSound("guante", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/guante.mp3")
  loadSound("rojo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/rojo.mp3")
  loadSound("barco", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/barco.mp3")
  loadSound("bota", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/bota.mp3")
  loadSound("mano", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/mano.mp3")
  loadSound("conejo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/conejo.mp3")
  loadSound("sol", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/sol.mp3")
  loadSound("maleta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/maleta.mp3")
  loadSound("marcador", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/marcador.mp3")
  loadSound("botella", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/botella.mp3")
  loadSound("cuna", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/cuna.mp3")
  loadSound("rosa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/rosa.mp3")
  loadSound("bombilla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/bombilla.mp3")
  loadSound("silla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/silla.mp3")
  loadSound("helado", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/helado.mp3")
  loadSound("elefante", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/elefante.mp3")
  loadSound("kilo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/kilo.mp3")
  loadSound("maraca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/maraca.mp3")
  loadSound("rama", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/rama.mp3")
  loadSound("ropa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/ropa.mp3")
  loadSound("naranja", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/naranja.mp3")
  loadSound("oruga", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/oruga.mp3")
  loadSound("hueso", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/hueso.mp3")
  loadSound("globo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/globo.mp3")
  loadSound("gallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/gallo.mp3")
  loadSound("olla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/olla.mp3")
  loadSound("pirata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/pirata.mp3")
  loadSound("diente", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/diente.mp3")
  loadSound("cielo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/cielo.mp3")
  loadSound("suelo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/suelo.mp3")
  loadSound("hoja", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/hoja.mp3")
  loadSound("boniato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/boniato.mp3")
  loadSound("pelado", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/pelado.mp3")
  loadSound("cobaya", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/cobaya.mp3")
  loadSound("pelota", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/pelota.mp3")
  loadSound("martillo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/martillo.mp3")
  loadSound("sirena", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/sirena.mp3")
  loadSound("leon", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/leon.mp3")
  loadSound("nido", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/nido.mp3")
  loadSound("gato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/gato.mp3")
  loadSound("mesa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/mesa.mp3")
  loadSound("camion", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/camion.mp3")
  loadSound("cartero", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/cartero.mp3")
  loadSound("bicicleta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/bicicleta.mp3")
  loadSound("abeja", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/abeja.mp3")
  loadSound("manzana", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/manzana.mp3")
  loadSound("ojo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/ojo.mp3")
  loadSound("arco", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/arco.mp3")
  loadSound("gota", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/gota.mp3")
  loadSound("piano", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/piano.mp3")
  loadSound("espejo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/espejo.mp3")
  loadSound("caracol", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/caracol.mp3")
  loadSound("paleta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/paleta.mp3")
  loadSound("borrador", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/borrador.mp3")
  loadSound("estrella", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/estrella.mp3")
  loadSound("luna", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/luna.mp3")
  loadSound("mariposa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/mariposa.mp3")
  loadSound("sombrilla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/sombrilla.mp3")
  loadSound("ardilla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/ardilla.mp3")
  loadSound("dado", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/dado.mp3")
  loadSound("gigante", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/gigante.mp3")
  loadSound("hilo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/hilo.mp3")
  loadSound("vaca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/vaca.mp3")
  loadSound("cama", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/cama.mp3")
  loadSound("sopa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/sopa.mp3")
  loadSound("granja", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/granja.mp3")
  loadSound("tortuga", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/tortuga.mp3")
  loadSound("mar", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/mar.mp3")
  loadSound("foco", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/foco.mp3")
  loadSound("ventana", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/ventana.mp3")
  loadSound("billete", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/billete.mp3")
  loadSound("lago", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/lago.mp3")
  loadSound("flor", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/flor.mp3")
  loadSound("caldero", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/caldero.mp3")
  loadSound("marco", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/marco.mp3")
  loadSound("puerta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/puerta.mp3")
  loadSound("piscina", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/piscina.mp3")
  loadSound("parque", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/parque.mp3")
  loadSound("cuadro", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/cuadro.mp3")
  loadSound("luz", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/luz.mp3")
  loadSound("caliente", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/caliente.mp3")
  loadSound("columpio", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegotres/columpio.mp3")
  loadSound("aplausos", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/aplausos.mp3")
  loadSound("incorrecto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/incorrecto.mp3")
  loadSound("fanfarria", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/fanfarria.mp3")


  //Responsive

  var posBotonSonido1X = null;
  var posBotonSonido1Y = null;
  var posBotonSonido2X = null;
  var posBotonSonido2Y = null;
  var scaleBotonSonido = null;
  var titleSize = null;
  var titleWidth = null;
  var posTitleX = null;
  var posTitleY = null;
  var sizePalabras = null;
  var widthPalabras = null;
  var posPalabra1X = null;
  var posPalabra1Y = null;
  var posPalabra2X = null;
  var posPalabra2Y = null;
  var sizeRespuestas = null;
  var widthRespuestas = null;
  var posRespuesta1X = null;
  var posRespuesta1Y = null;
  var posRespuesta2X = null;
  var posRespuesta2Y = null;
  var buttonNextGameX = null;
  var buttonNextGameY = null;
  var scaleButtonNextGame = null;
  var buttonPrevGameX = null;
  var buttonPrevGameY = null;
  var scaleButtonPrevGame = null;
  var sizeAcierto = null;
  var widthAcierto = null;
  var posTextAciertoX = null;
  var posTextAciertoY = null;
  var posBrujitaX = null;
  var posBrujitaY = null;
  var scaleBrujita = null;
  var posButtonNextX = null;
  var posButtonNextY = null;
  var scaleButtonNext = null;
  var posButtonPrevX = null;
  var posButtonPrevY = null;
  var scaleButtonPrev = null;
  var posButtonRestX = null;
  var posButtonRestY = null;
  var scaleButtonRest = null;
  var sizeFallo = null;
  var widthFallo = null;
  var posTextFalloX = null;
  var posTextFalloY = null;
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
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posBotonSonido1X = window.innerWidth/4;
    posBotonSonido1Y = window.innerHeight/3;
    posBotonSonido2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBotonSonido2Y = window.innerHeight/3;
    scaleBotonSonido = 0.09;
    sizePalabras = 25;
    widthPalabras = 300;
    posPalabra1X = window.innerWidth/7.5;
    posPalabra1Y = window.innerHeight/2;
    posPalabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/7.5;
    posPalabra2Y = window.innerHeight/2;
    sizeRespuestas = 40;
    widthRespuestas = 300;
    posRespuesta1X = window.innerWidth/2.3;
    posRespuesta1Y = window.innerHeight/1.5;
    posRespuesta2X = window.innerWidth/2.3;
    posRespuesta2Y = window.innerHeight/1.3;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/6;
    buttonNextGameY = window.innerHeight/1.2;
    buttonPrevGameX = window.innerWidth/9;
    buttonPrevGameY = window.innerHeight/1.2;
    scaleButtonNextGame = 0.1;
    scaleButtonPrevGame = 0.1;
    sizeAcierto = 40;
    widthAcierto = 319;
    posTextAciertoX = window.innerWidth/9;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 35;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/8;
    scaleButtonNext = 0.13;
    scaleButtonPrev = 0.13;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/3.1;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.5;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.07;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/30;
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
common/buho-bg-mobile-640.jpg")
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");;
  }else if (window.innerWidth > 375 && window.innerWidth <= 463){
    titleWidth = window.innerWidth;
    titleSize = 25;
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posBotonSonido1X = window.innerWidth/4;
    posBotonSonido1Y = window.innerHeight/3;
    posBotonSonido2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBotonSonido2Y = window.innerHeight/3;
    scaleBotonSonido = 0.09;
    sizePalabras = 30;
    widthPalabras = 300;
    posPalabra1X = window.innerWidth/7.3;
    posPalabra1Y = window.innerHeight/2;
    posPalabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/7.5;
    posPalabra2Y = window.innerHeight/2;
    sizeRespuestas = 40;
    widthRespuestas = 300;
    posRespuesta1X = window.innerWidth/2.3;
    posRespuesta1Y = window.innerHeight/1.5;
    posRespuesta2X = window.innerWidth/2.3;
    posRespuesta2Y = window.innerHeight/1.3;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/6;
    buttonNextGameY = window.innerHeight/1.2;
    buttonPrevGameX = window.innerWidth/9;
    buttonPrevGameY = window.innerHeight/1.2;
    scaleButtonNextGame = 0.1;
    scaleButtonPrevGame = 0.1;
    sizeAcierto = 55;
    widthAcierto = 400;
    posTextAciertoX = window.innerWidth/9;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 45;
    widthFallo = 500;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.13;
    scaleButtonPrev = 0.13;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.8;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.63;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.07;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/30;
    sizeFinal = 50;
    widthFinal = 450;
    posTextFinalX = window.innerWidth/20;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.7;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.6;
    sizePuntuacion = 45;
    widthPuntuacion = 450;
    posTextPuntuacionX = window.innerWidth/15;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buho-bg-mobile-640.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");
  }else if (window.innerWidth > 463 && window.innerWidth <= 576){
    titleWidth = window.innerWidth;
    titleSize = 30;
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posBotonSonido1X = window.innerWidth/4;
    posBotonSonido1Y = window.innerHeight/3;
    posBotonSonido2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBotonSonido2Y = window.innerHeight/3;
    scaleBotonSonido = 0.12;
    sizePalabras = 35;
    widthPalabras = 350;
    posPalabra1X = window.innerWidth/7.3;
    posPalabra1Y = window.innerHeight/2;
    posPalabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/7.5;
    posPalabra2Y = window.innerHeight/2;
    sizeRespuestas = 50;
    widthRespuestas = 300;
    posRespuesta1X = window.innerWidth/2.3;
    posRespuesta1Y = window.innerHeight/1.5;
    posRespuesta2X = window.innerWidth/2.3;
    posRespuesta2Y = window.innerHeight/1.3;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5.7;
    buttonNextGameY = window.innerHeight/1.2;
    buttonPrevGameX = window.innerWidth/9;
    buttonPrevGameY = window.innerHeight/1.2;
    scaleButtonNextGame = 0.1;
    scaleButtonPrevGame = 0.1;
    sizeAcierto = 70;
    widthAcierto = 500;
    posTextAciertoX = window.innerWidth/9;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 55;
    widthFallo = 500;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.13;
    scaleButtonPrev = 0.13;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.6;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.75;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.09;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/3.4;
    posButtonRestY = window.innerHeight/30;
    sizeFinal = 60;
    widthFinal = 560;
    posTextFinalX = window.innerWidth/20;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.7;
    sizePuntuacion = 50;
    widthPuntuacion = 560;
    posTextPuntuacionX = window.innerWidth/8;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buho-bg-mobile-640.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");
  }else if (window.innerWidth > 576 && window.innerWidth <= 768){
    titleWidth = window.innerWidth-50;
    titleSize = 36;
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posBotonSonido1X = window.innerWidth/4;
    posBotonSonido1Y = window.innerHeight/3;
    posBotonSonido2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBotonSonido2Y = window.innerHeight/3;
    scaleBotonSonido = 0.13;
    sizePalabras = 40;
    widthPalabras = 400;
    posPalabra1X = window.innerWidth/7.3;
    posPalabra1Y = window.innerHeight/2;
    posPalabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/7.5;
    posPalabra2Y = window.innerHeight/2;
    sizeRespuestas = 60;
    widthRespuestas = 300;
    posRespuesta1X = window.innerWidth/2.3;
    posRespuesta1Y = window.innerHeight/1.5;
    posRespuesta2X = window.innerWidth/2.3;
    posRespuesta2Y = window.innerHeight/1.3;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5.7;
    buttonNextGameY = window.innerHeight/1.2;
    buttonPrevGameX = window.innerWidth/9;
    buttonPrevGameY = window.innerHeight/1.2;
    scaleButtonNextGame = 0.15;
    scaleButtonPrevGame = 0.15;
    sizeAcierto = 80;
    widthAcierto = 600;
    posTextAciertoX = window.innerWidth/6.5;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 70;
    widthFallo = 600;
    posTextFalloX = window.innerWidth/15;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.17;
    scaleButtonPrev = 0.17;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.15;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/8;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.9;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.14;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/40;
    sizeFinal = 70;
    widthFinal = 700;
    posTextFinalX = window.innerWidth/8;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.6;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.8;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/5.5;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buho-bg-mobile-1280.jpg");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");
  }else if (window.innerWidth > 768 && window.innerWidth <= 992){
    //tablet
    titleWidth = window.innerWidth-60;
    titleSize = 36;
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posBotonSonido1X = window.innerWidth/4;
    posBotonSonido1Y = window.innerHeight/3;
    posBotonSonido2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBotonSonido2Y = window.innerHeight/3;
    scaleBotonSonido = 0.14;
    sizePalabras = 45;
    widthPalabras = 450;
    posPalabra1X = window.innerWidth/6;
    posPalabra1Y = window.innerHeight/2;
    posPalabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/5.8;
    posPalabra2Y = window.innerHeight/2;
    sizeRespuestas = 70;
    widthRespuestas = 300;
    posRespuesta1X = window.innerWidth/3;
    posRespuesta1Y = window.innerHeight/1.4;
    posRespuesta2X = window.innerWidth/1.8;
    posRespuesta2Y = window.innerHeight/1.4;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5.7;
    buttonNextGameY = window.innerHeight/1.2;
    buttonPrevGameX = window.innerWidth/9;
    buttonPrevGameY = window.innerHeight/1.2;
    scaleButtonNextGame = 0.15;
    scaleButtonPrevGame = 0.15;
    sizeAcierto = 70;
    widthAcierto = 700;
    posTextAciertoX = window.innerWidth/3.8;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 70;
    widthFallo = 700;
    posTextFalloX = window.innerWidth/5.7;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.16;
    scaleButtonPrev = 0.16;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.4;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.6;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.14;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 65;
    widthFinal = 700;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.6;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.65;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/4;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/paisaje-bg-desktop-1280.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 992 && window.innerWidth <= 1200){
    titleWidth = window.innerWidth-60;
    titleSize = 43;
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posBotonSonido1X = window.innerWidth/4;
    posBotonSonido1Y = window.innerHeight/3;
    posBotonSonido2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBotonSonido2Y = window.innerHeight/3;
    scaleBotonSonido = 0.14;
    sizePalabras = 50;
    widthPalabras = 500;
    posPalabra1X = window.innerWidth/5.5;
    posPalabra1Y = window.innerHeight/2;
    posPalabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/5.5;
    posPalabra2Y = window.innerHeight/2;
    sizeRespuestas = 80;
    widthRespuestas = 300;
    posRespuesta1X = window.innerWidth/3;
    posRespuesta1Y = window.innerHeight/1.4;
    posRespuesta2X = window.innerWidth/1.8;
    posRespuesta2Y = window.innerHeight/1.4;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    buttonNextGameY = window.innerHeight/1.2;
    buttonPrevGameX = window.innerWidth/15;
    buttonPrevGameY = window.innerHeight/1.2;
    scaleButtonNextGame = 0.17;
    scaleButtonPrevGame = 0.17;
    sizeAcierto = 80;
    widthAcierto = 700;
    posTextAciertoX = window.innerWidth/3.7;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 80;
    widthFallo = 700;
    posTextFalloX = window.innerWidth/5;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.18;
    scaleButtonPrev = 0.18;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.35;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.7;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.16;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 75;
    widthFinal = 900;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.6;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.75;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/3.2;
    posTextPuntuacionY = window.innerHeight/1.26;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/paisaje-bg-desktop-1280.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 1200 && window.innerWidth <= 1400){
    titleWidth = window.innerWidth-100;
    titleSize = 43;
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posBotonSonido1X = window.innerWidth/4;
    posBotonSonido1Y = window.innerHeight/3;
    posBotonSonido2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBotonSonido2Y = window.innerHeight/3;
    scaleBotonSonido = 0.18;
    sizePalabras = 55;
    widthPalabras = 500;
    posPalabra1X = window.innerWidth/5.5;
    posPalabra1Y = window.innerHeight/2;
    posPalabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/5.5;
    posPalabra2Y = window.innerHeight/2;
    sizeRespuestas = 85;
    widthRespuestas = 300;
    posRespuesta1X = window.innerWidth/3;
    posRespuesta1Y = window.innerHeight/1.4;
    posRespuesta2X = window.innerWidth/1.8;
    posRespuesta2Y = window.innerHeight/1.4;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    buttonNextGameY = window.innerHeight/1.2;
    buttonPrevGameX = window.innerWidth/15;
    buttonPrevGameY = window.innerHeight/1.2;
    scaleButtonNextGame = 0.18;
    scaleButtonPrevGame = 0.18;
    sizeAcierto = 80;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth/3.4;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 80;
    widthFallo = 800;
    posTextFalloX = window.innerWidth/4.3;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.18;
    scaleButtonPrev = 0.18;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.3;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.8;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.18;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 90;
    widthFinal = 1200;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.55;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.8;
    sizePuntuacion = 70;
    widthPuntuacion = 1000;
    posTextPuntuacionX = window.innerWidth/3.6;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/paisaje-bg-desktop-1280.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 1400){
    //desktop
    titleWidth = window.innerWidth-300;
    titleSize = 55;
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posBotonSonido1X = window.innerWidth/4;
    posBotonSonido1Y = window.innerHeight/3;
    posBotonSonido2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBotonSonido2Y = window.innerHeight/3;
    scaleBotonSonido = 0.2;
    sizePalabras = 65;
    widthPalabras = 500;
    posPalabra1X = window.innerWidth/5.1;
    posPalabra1Y = window.innerHeight/2;
    posPalabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/5.2;
    posPalabra2Y = window.innerHeight/2;
    sizeRespuestas = 95;
    widthRespuestas = 300;
    posRespuesta1X = window.innerWidth/3;
    posRespuesta1Y = window.innerHeight/1.4;
    posRespuesta2X = window.innerWidth/1.8;
    posRespuesta2Y = window.innerHeight/1.4;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/3.7;
    buttonNextGameY = window.innerHeight/1.2;
    buttonPrevGameX = window.innerWidth/17;
    buttonPrevGameY = window.innerHeight/1.2;
    scaleButtonNextGame = 0.2;
    scaleButtonPrevGame = 0.2;
    sizeAcierto = 90;
    widthAcierto = 900;
    posTextAciertoX = window.innerWidth/2.95;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 90;
    widthFallo = 900;
    posTextFalloX = window.innerWidth/3.5;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.2;
    scaleButtonPrev = 0.2;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.2;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 1;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.2;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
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
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/paisaje-bg-desktop-1920.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }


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



  var array = <?php echo json_encode($_smarty_tpl->tpl_vars['array']->value);?>
;
  var arrayCorrectasUno = <?php echo json_encode($_smarty_tpl->tpl_vars['arrCorrectasUno']->value);?>
;
  var arrayCorrectasDos = <?php echo json_encode($_smarty_tpl->tpl_vars['arrCorrectasDos']->value);?>
;
  var arrFalsasUno = <?php echo json_encode($_smarty_tpl->tpl_vars['arrFalsasUno']->value);?>
;
  var arrFalsasDos = <?php echo json_encode($_smarty_tpl->tpl_vars['arrFalsasDos']->value);?>
;
  var sonidosCorrectasUno = <?php echo json_encode($_smarty_tpl->tpl_vars['arrSonidosCorrectasUno']->value);?>
;
  var sonidosCorrectasDos = <?php echo json_encode($_smarty_tpl->tpl_vars['arrSonidosCorrectasDos']->value);?>
;
  var sonidosFalsasUno = <?php echo json_encode($_smarty_tpl->tpl_vars['arrSonidosFalsasUno']->value);?>
;
  var sonidosFalsasDos = <?php echo json_encode($_smarty_tpl->tpl_vars['arrSonidosFalsasDos']->value);?>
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

  //palabras
  var palabraCorrectaUno1 = arrayCorrectasUno[level1];
  var palabraCorrectaUno2 = arrayCorrectasUno[level2];
  var palabraCorrectaUno3 = arrayCorrectasUno[level3];
  var palabraCorrectaUno4 = arrayCorrectasUno[level4];
  var palabraCorrectaUno5 = arrayCorrectasUno[level5];
  var palabraCorrectaUno6 = arrayCorrectasUno[level6];
  var palabraCorrectaUno7 = arrayCorrectasUno[level7];
  var palabraCorrectaUno8 = arrayCorrectasUno[level8];
  var palabraCorrectaUno9 = arrayCorrectasUno[level9];
  var palabraCorrectaUno10 = arrayCorrectasUno[level10];
  var palabraCorrectaDos1 =arrayCorrectasDos[level1];
  var palabraCorrectaDos2 =arrayCorrectasDos[level2];
  var palabraCorrectaDos3 =arrayCorrectasDos[level3];
  var palabraCorrectaDos4 =arrayCorrectasDos[level4];
  var palabraCorrectaDos5 =arrayCorrectasDos[level5];
  var palabraCorrectaDos6 =arrayCorrectasDos[level6];
  var palabraCorrectaDos7 =arrayCorrectasDos[level7];
  var palabraCorrectaDos8 =arrayCorrectasDos[level8];
  var palabraCorrectaDos9 =arrayCorrectasDos[level9];
  var palabraCorrectaDos10 =arrayCorrectasDos[level10];
  var palabraFalsaUno1 =arrFalsasUno[level1];
  var palabraFalsaUno2 =arrFalsasUno[level2];
  var palabraFalsaUno3 =arrFalsasUno[level3];
  var palabraFalsaUno4 =arrFalsasUno[level4];
  var palabraFalsaUno5 =arrFalsasUno[level5];
  var palabraFalsaUno6 =arrFalsasUno[level6];
  var palabraFalsaUno7 =arrFalsasUno[level7];
  var palabraFalsaUno8 =arrFalsasUno[level8];
  var palabraFalsaUno9 =arrFalsasUno[level9];
  var palabraFalsaUno10 =arrFalsasUno[level10];
  var palabraFalsaDos1 = arrFalsasDos[level1];
  var palabraFalsaDos2 = arrFalsasDos[level2];
  var palabraFalsaDos3 = arrFalsasDos[level3];
  var palabraFalsaDos4 = arrFalsasDos[level4];
  var palabraFalsaDos5 = arrFalsasDos[level5];
  var palabraFalsaDos6 = arrFalsasDos[level6];
  var palabraFalsaDos7 = arrFalsasDos[level7];
  var palabraFalsaDos8 = arrFalsasDos[level8];
  var palabraFalsaDos9 = arrFalsasDos[level9];
  var palabraFalsaDos10 = arrFalsasDos[level10];

  //sonidos
  var sonidoCorrectaUno1 = sonidosCorrectasUno[level1];
  var sonidoCorrectaUno2 = sonidosCorrectasUno[level2];
  var sonidoCorrectaUno3 = sonidosCorrectasUno[level3];
  var sonidoCorrectaUno4 = sonidosCorrectasUno[level4];
  var sonidoCorrectaUno5 = sonidosCorrectasUno[level5];
  var sonidoCorrectaUno6 = sonidosCorrectasUno[level6];
  var sonidoCorrectaUno7 = sonidosCorrectasUno[level7];
  var sonidoCorrectaUno8 = sonidosCorrectasUno[level8];
  var sonidoCorrectaUno9 = sonidosCorrectasUno[level9];
  var sonidoCorrectaUno10 = sonidosCorrectasUno[level10];
  var sonidoCorrectaDos1 =sonidosCorrectasDos[level1];
  var sonidoCorrectaDos2 =sonidosCorrectasDos[level2];
  var sonidoCorrectaDos3 =sonidosCorrectasDos[level3];
  var sonidoCorrectaDos4 =sonidosCorrectasDos[level4];
  var sonidoCorrectaDos5 =sonidosCorrectasDos[level5];
  var sonidoCorrectaDos6 =sonidosCorrectasDos[level6];
  var sonidoCorrectaDos7 =sonidosCorrectasDos[level7];
  var sonidoCorrectaDos8 =sonidosCorrectasDos[level8];
  var sonidoCorrectaDos9 =sonidosCorrectasDos[level9];
  var sonidoCorrectaDos10 =sonidosCorrectasDos[level10];
  var sonidoFalsaUno1 =sonidosFalsasUno[level1];
  var sonidoFalsaUno2 =sonidosFalsasUno[level2];
  var sonidoFalsaUno3 =sonidosFalsasUno[level3];
  var sonidoFalsaUno4 =sonidosFalsasUno[level4];
  var sonidoFalsaUno5 =sonidosFalsasUno[level5];
  var sonidoFalsaUno6 =sonidosFalsasUno[level6];
  var sonidoFalsaUno7 =sonidosFalsasUno[level7];
  var sonidoFalsaUno8 =sonidosFalsasUno[level8];
  var sonidoFalsaUno9 =sonidosFalsasUno[level9];
  var sonidoFalsaUno10 =sonidosFalsasUno[level10];
  var sonidoFalsaDos1 = sonidosFalsasDos[level1];
  var sonidoFalsaDos2 = sonidosFalsasDos[level2];
  var sonidoFalsaDos3 = sonidosFalsasDos[level3];
  var sonidoFalsaDos4 = sonidosFalsasDos[level4];
  var sonidoFalsaDos5 = sonidosFalsasDos[level5];
  var sonidoFalsaDos6 = sonidosFalsasDos[level6];
  var sonidoFalsaDos7 = sonidosFalsasDos[level7];
  var sonidoFalsaDos8 = sonidosFalsasDos[level8];
  var sonidoFalsaDos9 = sonidosFalsasDos[level9];
  var sonidoFalsaDos10 = sonidosFalsasDos[level10];

//variables de gestion de datos
  var aciertos = 0;
  var fallos = 0;
  var juego = 'Rimas';
  var dificultad = 'facil';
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);



    onClick("sonido1", (obj) => {
      if (resetAudio1 == 1) {
        play(sonidoCorrectaUno1)
        clock1();
      }
    });

    onClick("sonido2", (obj) => {
      if (resetAudio2 == 1) {
        play(sonidoCorrectaDos1)
        clock2();
      }
    });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno1)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos1)
          clock2();
        }
      });
    }

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux1 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux1 = 1;
        };
    });

    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux1 == 0 && auxFallo1 == 0){
          fallos++;
          aux1 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo1 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);


      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno2)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos2)
          clock2();
        }
      });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno2)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos2)
          clock2();
        }
      });

    }

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux2 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux2 = 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux2 == 0 && auxFallo2 == 0){
          fallos++;
          aux2 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo2 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno3)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos3)
          clock2();
        }
      });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno3)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos3)
          clock2();
        }
      });
    }

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux3 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux3 = 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux3 == 0 && auxFallo3 == 0){
          fallos++;
          aux3 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo3 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno4)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos4)
          clock2();
        }
      });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno4)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos4)
          clock2();
        }
      });

    }

  

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux4 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux4 = 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux4 == 0 && auxFallo4 == 0){
          fallos++;
          aux4 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo4 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno5)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos5)
          clock2();
        }
      });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno5)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos5)
          clock2();
        }
      });

    }

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux5 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux5 = 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux5 == 0 && auxFallo5 == 0){
          fallos++;
          aux5 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo5 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno6)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos6)
          clock2();
        }
      });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno6)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos6)
          clock2();
        }
      });

    }

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux6 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux6 = 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux6 == 0 && auxFallo6 == 0){
          fallos++;
          aux6 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo6 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno7)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos7)
          clock2();
        }
      });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno7)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos7)
          clock2();
        }
      });
    }

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux7 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux7 = 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux7 == 0 && auxFallo7 == 0){
          fallos++;
          aux7 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo7 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno8)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos8)
          clock2();
        }
      });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno8)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos8)
          clock2();
        }
      });

    }

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux8 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux8 = 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux8 == 0 && auxFallo8 == 0){
          fallos++;
          aux8 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo8 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno9)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos9)
          clock2();
        }
      });


    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno9)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos9)
          clock2();
        }
      });

    }

    onClick("correct", (obj) => {
      play("aplausos")
      go("correct");
      if (aux9 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux9 = 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("incorrect");
      if(aux9 == 0 && auxFallo9 == 0){
          fallos++;
          aux9 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo9 = 1;
        }
    });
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
      text("Seleccione si las siguientes dos palabras riman entre ellas:", {
        size: titleSize,
        width: titleWidth,
      }),
      pos(posTitleX, posTitleY),
    ])

    let aux = random(0, 1);
    if(aux == 0){
      // add character to screen, from a list of components
      add([
        sprite("botonSonido"),
        area(),
        "sonido1",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido2",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text( palabraCorrectaUno10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text( palabraCorrectaDos10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido1", (obj) => {
        if (resetAudio1 == 1) {
          play(sonidoCorrectaUno10)
          clock1();
        }
      });

      onClick("sonido2", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoCorrectaDos10)
          clock2();
        }
      });

    }else{
       // add character to screen, from a list of components
       add([
        sprite("botonSonido"),
        area(),
        "sonido3",
        pos(posBotonSonido1X, posBotonSonido1Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        sprite("botonSonido"),
        area(),
        "sonido4",
        pos(posBotonSonido2X, posBotonSonido2Y),
        origin("center"), // has a collider
        scale(scaleBotonSonido),
        solid()
      ]);

      add([
        text(palabraFalsaUno10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra1X, posPalabra1Y),
      ])

      add([
        text(palabraFalsaDos10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(posPalabra2X, posPalabra2Y),
      ])

      add([
        text("SI", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "incorrect",
        pos(posRespuesta1X, posRespuesta1Y),
      ])

      add([
        text("NO", {
          size: sizeRespuestas,
          width: widthRespuestas,
        }),
        area(),
        "correct",
        pos(posRespuesta2X, posRespuesta2Y),
      ]);

      onClick("sonido3", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaUno10)
          clock1();
        }
      });

      onClick("sonido4", (obj) => {
        if (resetAudio2 == 1) {
          play(sonidoFalsaDos10)
          clock2();
        }
      });

    }
    
    onClick("correct", (obj) => {
      play("aplausos")
      go("final");
      if (aux10 == 0){
          aciertos++;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          aux10= 1;
        };
    });
    onClick("incorrect", (obj) => {
      go("final");
      if(aux10 == 0 && auxFallo10 == 0){
          fallos++;
          aux10 = 1;
          racha= 1;
          puntuacion = puntuacion + aciertos * 10 * racha - fallos * 3;
          auxFallo10 = 1;
        }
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
   
/*     add([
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
    ]); */

    onClick("buttonnext", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });
    
/*     onClick("buttonprev", () => {
      go(cont);
    });
   
    onClick("buttonToInit", () => {
      cont = 1;
      go(cont);
    }); */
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
    
/*     add([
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
    ]); */

    onClick("buttonnext", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

/*     onClick("buttonprev", () => {
      go(cont);
    });
    onClick("buttonToInit", () => {
      cont = 1;
      go(cont);
    }); */
  });

  scene("final", () => {

    var puntuacion2 = aciertos * 10;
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
      text("PUNTUACION:" + puntuacion2 + "/100", {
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
