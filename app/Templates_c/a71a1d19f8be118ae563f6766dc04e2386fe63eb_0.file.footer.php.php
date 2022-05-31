<?php
/* Smarty version 4.1.1, created on 2022-05-30 11:06:15
  from 'C:\xampp\htdocs\tfg\app\Views\templates\juegouno\facil\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.1',
  'unifunc' => 'content_6294eb77025f37_58907776',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a71a1d19f8be118ae563f6766dc04e2386fe63eb' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\juegouno\\facil\\footer.php',
      1 => 1653820156,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6294eb77025f37_58907776 (Smarty_Internal_Template $_smarty_tpl) {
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
  // Array aleatorio
  // var numbers = []; // this array will store the available numbers..
  // var array = []; // randomized array 
  // window.onload= generateArray();
  // function generateArray()
  // {
  //     // populate the available numbers however you need to..
  //     for(var i=1; i<33; i++)
  //     {
  //         numbers.push(i);
  //     }
  // 
  //     fill();
  // }
  // function fill(){
  //   for(var t=0 ; t<32 ; t++){
  //     var rand = Math.floor(Math.random()*numbers.length); // select an index randomly based on the number of remaining available numbers..
  //     var num = numbers[rand];
  //     numbers.splice(rand,1); // remove the number we selected so it can't be selected next time..
  //     array[t] = num;
  //   }
  //   console.log(array);
  // }

  // import kaboom lib
  import kaboom from "https://unpkg.com/kaboom/dist/kaboom.mjs";
  // start the game
  kaboom({
    background: [355, 355, 355]
  })

  // load a default sprite
  loadBean()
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
  loadSound("tituloPelota", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloPelota.mp3")
  loadSound("tituloFoca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloFoca.mp3")
  loadSound("tituloGalleta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloGalleta.mp3")
  loadSound("tituloCamara", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCamara.mp3")
  loadSound("tituloBotella", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloBotella.mp3")
  loadSound("tituloZapato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloZapato.mp3")
  loadSound("tituloPaloma", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloPaloma.mp3")
  loadSound("tituloPinocho", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloPinocho.mp3")
  loadSound("tituloCamilla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCamilla.mp3")
  loadSound("tituloCamisa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCamisa.mp3")
  loadSound("tituloCaro", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCaro.mp3")
  loadSound("tituloPecera", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloPecera.mp3")
  loadSound("tituloNovela", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloNovela.mp3")
  loadSound("tituloCandado", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCandado.mp3")
  loadSound("tituloLaguna", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloLaguna.mp3")
  loadSound("tituloKimono", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloKimono.mp3")
  loadSound("tituloCarpeta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCarpeta.mp3")
  loadSound("tituloCola", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCola.mp3")
  loadSound("tituloMapache", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloMapache.mp3")
  loadSound("tituloPirata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloPirata.mp3")
  loadSound("tituloCorbata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCorbata.mp3")
  loadSound("tituloPantalon", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloPantalon.mp3")
  loadSound("tituloMesilla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloMesilla.mp3")
  loadSound("tituloCaracol", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCaracol.mp3")
  loadSound("tituloPiedra", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloPiedra.mp3")
  loadSound("tituloPlatano", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloPlatano.mp3")
  loadSound("tituloCamisa2", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCamisa2.mp3")
  loadSound("tituloMolino", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloMolino.mp3")
  loadSound("tituloMedusa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloMedusa.mp3")
  loadSound("tituloCometa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloCometa.mp3")
  loadSound("tituloBocata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloBocata.mp3")
  loadSound("tituloLechero", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tituloLechero.mp3")

  loadSound("pelo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/pelo.mp3")
  loadSound("oca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/oca.mp3")
  loadSound("gata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/gata.mp3")
  loadSound("cama", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/cama.mp3")
  loadSound("bote", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/bote.mp3")
  loadSound("pato", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/pato.mp3")
  loadSound("palo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/palo.mp3")
  loadSound("pino", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/pino.mp3")
  loadSound("calla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/calla.mp3")
  loadSound("casa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/casa.mp3")
  loadSound("aro", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/aro.mp3")
  loadSound("pera", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/pera.mp3")
  loadSound("vela", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/vela.mp3")
  loadSound("dado", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/dado.mp3")
  loadSound("luna", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/luna.mp3")
  loadSound("mono", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/mono.mp3")
  loadSound("carta", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/carta.mp3")
  loadSound("ola", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/ola.mp3")
  loadSound("mapa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/mapa.mp3")
  loadSound("rata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/rata.mp3")
  loadSound("bata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/bata.mp3")
  loadSound("talon", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/talon.mp3")
  loadSound("silla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/silla.mp3")
  loadSound("cara", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/cara.mp3")
  loadSound("pie", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/pie.mp3")
  loadSound("plata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/plata.mp3")
  loadSound("misa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/misa.mp3")
  loadSound("mono", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/mono.mp3")
  loadSound("mesa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/mesa.mp3")
  loadSound("come", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/come.mp3")
  loadSound("boca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/boca.mp3")
  loadSound("leche", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/leche.mp3")
  loadSound("ata", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/ata.mp3")
  loadSound("gota", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/gota.mp3")
  loadSound("maca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/maca.mp3")
  loadSound("pota", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/pota.mp3")
  loadSound("pola", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/pola.mp3")
  loadSound("poni", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/poni.mp3")
  loadSound("colla", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/colla.mp3")
  loadSound("cosa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/cosa.mp3")
  loadSound("faro", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/faro.mp3")
  loadSound("peca", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/peca.mp3")
  loadSound("vale", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/vale.mp3")
  loadSound("dedo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/dedo.mp3")
  loadSound("nula", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/nula.mp3")
  loadSound("mano", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/mano.mp3")
  loadSound("carto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/carto.mp3")
  loadSound("palma", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/palma.mp3")
  loadSound("tara", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/tara.mp3")
  loadSound("bate", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/bate.mp3")
  loadSound("lona", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/lona.mp3")
  loadSound("salli", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/salli.mp3")
  loadSound("caro", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/caro.mp3")
  loadSound("pia", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/pia.mp3")
  loadSound("plano", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/plano.mp3")
  loadSound("mosa", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/mosa.mp3")
  loadSound("cabo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/cabo.mp3")
  loadSound("locha", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/juegouno/locha.mp3")
  loadSound("fanfarria", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/fanfarria.mp3")




  //Responsive

  var titleWidth = null;
  var titleSize = null;
  var posTitleX = null;
  var posTitleY = null;
  var posImgX = null;
  var posImgY = null;
  var imgScale = null;
  var sizePalabras = null;
  var widthPalabras = null;
  var palabra1X = null;
  var palabra1Y = null;
  var palabra2X = null;
  var palabra2Y = null;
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
  var scaleButtonNextGame= null;
  var buttonNextGameX = null;
  var buttonNextGameY = null;
  var scaleButtonPrevGame= null;
  var buttonPrevGameX = null;
  var buttonPrevGameY = null;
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
  var scaleCaldero = null;
  var posCaldero1X = null;
  var posCaldero1Y = null;
  var posCaldero2X = null;
  var posCaldero2Y = null;


  var sizePuntuacion = null;
  var widthPuntuacion = null;
  var posTextPuntuacionX = null;
  var posTextPuntuacionY = null;



  if (window.innerWidth <= 375){
    //mobile
    titleWidth = window.innerWidth;
    titleSize = 25;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posImgX = window.innerWidth/2;
    posImgY = window.innerHeight/2.5;
    imgScale = 0.4;
    sizePalabras = 25;
    widthPalabras = 300;
    palabra1X = window.innerWidth/10;
    palabra1Y = window.innerHeight/1.6;
    palabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/15;
    palabra2Y = window.innerHeight/1.6;
    sizeAcierto = 40;
    widthAcierto = 319;
    posTextAciertoX = window.innerWidth/9;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 30;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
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
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 35;
    widthFinal = 400;
    posTextFinalX = window.innerWidth/20;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.4;
    scaleCaldero = 0.18;
    posCaldero1X = window.innerWidth/8;
    posCaldero1Y = window.innerHeight/1.35;
    posCaldero2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/20;
    posCaldero2Y = window.innerHeight/1.35;
    sizePuntuacion = 35;
    widthPuntuacion = 350;
    posTextPuntuacionX = window.innerWidth/15;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/gato-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");

  }else if (window.innerWidth > 375 && window.innerWidth <= 463){
    titleWidth = window.innerWidth;
    titleSize = 25;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posImgX = window.innerWidth/2;
    posImgY = window.innerHeight/2.5;
    imgScale = 0.4;
    sizePalabras = 35;
    widthPalabras = 300;
    palabra1X = window.innerWidth/9;
    palabra1Y = window.innerHeight/1.6;
    palabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/15;
    palabra2Y = window.innerHeight/1.6;
    sizeAcierto = 50;
    widthAcierto = 400;
    posTextAciertoX = window.innerWidth/8;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 30;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.15;
    scaleButtonPrev = 0.15;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/3;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.6;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.07;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 50;
    widthFinal = 450;
    posTextFinalX = window.innerWidth/20;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.6;
    scaleCaldero = 0.18;
    posCaldero1X = window.innerWidth/5.8;
    posCaldero1Y = window.innerHeight/1.35;
    posCaldero2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/10;
    posCaldero2Y = window.innerHeight/1.35;
    sizePuntuacion = 45;
    widthPuntuacion = 450;
    posTextPuntuacionX = window.innerWidth/15;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/gato-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");
  }else if (window.innerWidth > 463 && window.innerWidth <= 576){
    titleWidth = window.innerWidth;
    titleSize = 35;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posImgX = window.innerWidth/2;
    posImgY = window.innerHeight/2.5;
    imgScale = 0.6;
    sizePalabras = 40;
    widthPalabras = 400;
    palabra1X = window.innerWidth/10;
    palabra1Y = window.innerHeight/1.6;
    palabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/15;
    palabra2Y = window.innerHeight/1.6;
    sizeAcierto = 55;
    widthAcierto = 500;
    posTextAciertoX = window.innerWidth/6.5;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 30;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.17;
    scaleButtonPrev = 0.17;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.9;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.7;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.07;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 60;
    widthFinal = 560;
    posTextFinalX = window.innerWidth/20;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.7;
    scaleCaldero = 0.2;
    posCaldero1X = window.innerWidth/6.3;
    posCaldero1Y = window.innerHeight/1.35;
    posCaldero2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/11;
    posCaldero2Y = window.innerHeight/1.35;
    sizePuntuacion = 50;
    widthPuntuacion = 560;
    posTextPuntuacionX = window.innerWidth/13;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/gato-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");
  }else if (window.innerWidth > 576 && window.innerWidth <= 767){
    titleWidth = window.innerWidth;
    titleSize = 45;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posImgX = window.innerWidth/2;
    posImgY = window.innerHeight/2.5;
    imgScale = 0.6;
    sizePalabras = 55;
    widthPalabras = 400;
    palabra1X = window.innerWidth/10;
    palabra1Y = window.innerHeight/1.6;
    palabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/15;
    palabra2Y = window.innerHeight/1.6;
    sizeAcierto = 70;
    widthAcierto = 600;
    posTextAciertoX = window.innerWidth/6;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 30;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.2;
    scaleButtonPrev = 0.2;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.8;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleBrujita = 0.9;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.12;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 70;
    widthFinal = 700;
    posTextFinalX = window.innerWidth/8;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/3.5;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.9;
    scaleCaldero = 0.3;
    posCaldero1X = window.innerWidth/6.3;
    posCaldero1Y = window.innerHeight/1.35;
    posCaldero2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/12;
    posCaldero2Y = window.innerHeight/1.35;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/6.5;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/gato-bg-mobile-640.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-mobile-640.jpg");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-mobile-640.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-mobile-640.png");
  }else if (window.innerWidth > 767 && window.innerWidth <= 992){
    //tablet
    titleWidth = window.innerWidth;
    titleSize = 45;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posImgX = window.innerWidth/2;
    posImgY = window.innerHeight/2.4;
    imgScale = 0.5;
    sizePalabras = 45;
    widthPalabras = 400;
    palabra1X = window.innerWidth/6.5;
    palabra1Y = window.innerHeight/1.6;
    palabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/10;
    palabra2Y = window.innerHeight/1.6;
    sizeAcierto = 70;
    widthAcierto = 700;
    posTextAciertoX = window.innerWidth/4;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 30;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.17;
    scaleButtonPrev = 0.17;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.5;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/4.7;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleButtonNextGame = 0.17;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    buttonNextGameY = window.innerHeight/2.2;
    scaleButtonPrevGame = 0.17;
    buttonPrevGameX = window.innerWidth/20;
    buttonPrevGameY = window.innerHeight/2.2;
    scaleBrujita = 0.6;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.12;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 65;
    widthFinal = 700;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.6;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.65;
    scaleCaldero = 0.18;
    posCaldero1X = window.innerWidth/5.1;
    posCaldero1Y = window.innerHeight/1.35;
    posCaldero2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/7.2;
    posCaldero2Y = window.innerHeight/1.35;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/4;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/naranja-bg-desktop-1920.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 992 && window.innerWidth <= 1200){
    titleWidth = window.innerWidth;
    titleSize = 50;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posImgX = window.innerWidth/2;
    posImgY = window.innerHeight/2.4;
    imgScale = 0.55;
    sizePalabras = 50;
    widthPalabras = 400;
    palabra1X = window.innerWidth/6.5;
    palabra1Y = window.innerHeight/1.6;
    palabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/10;
    palabra2Y = window.innerHeight/1.6;
    sizeAcierto = 75;
    widthAcierto = 700;
    posTextAciertoX = window.innerWidth/3.6;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 30;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.17;
    scaleButtonPrev = 0.17;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.3;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleButtonNextGame = 0.17;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    buttonNextGameY = window.innerHeight/2.2;
    scaleButtonPrevGame = 0.17;
    buttonPrevGameX = window.innerWidth/20;
    buttonPrevGameY = window.innerHeight/2.2;
    scaleBrujita = 0.8;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.12;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 75;
    widthFinal = 900;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.7;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.8;
    scaleCaldero = 0.22;
    posCaldero1X = window.innerWidth/5.1;
    posCaldero1Y = window.innerHeight/1.35;
    posCaldero2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/7.2;
    posCaldero2Y = window.innerHeight/1.35;
    sizePuntuacion = 55;
    widthPuntuacion = 700;
    posTextPuntuacionX = window.innerWidth/3.4;
    posTextPuntuacionY = window.innerHeight/1.26;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/naranja-bg-desktop-1920.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 1200 && window.innerWidth <= 1400){
    titleWidth = window.innerWidth;
    titleSize = 50;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posImgX = window.innerWidth/2.1;
    posImgY = window.innerHeight/2.4;
    imgScale = 0.6;
    sizePalabras = 50;
    widthPalabras = 400;
    palabra1X = window.innerWidth/6.3;
    palabra1Y = window.innerHeight/1.6;
    palabra2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/10;
    palabra2Y = window.innerHeight/1.6;
    sizeAcierto = 75;
    widthAcierto = 800;
    posTextAciertoX = window.innerWidth/3.2;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 30;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.17;
    scaleButtonPrev = 0.17;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.3;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleButtonNextGame = 0.17;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    buttonNextGameY = window.innerHeight/2.2;
    scaleButtonPrevGame = 0.17;
    buttonPrevGameX = window.innerWidth/20;
    buttonPrevGameY = window.innerHeight/2.2;
    scaleBrujita = 0.8;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.12;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 90;
    widthFinal = 1200;
    posTextFinalX = window.innerWidth/4.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.65;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 0.9;
    scaleCaldero = 0.25;
    posCaldero1X = window.innerWidth/5.5;
    posCaldero1Y = window.innerHeight/1.35;
    posCaldero2X = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/7.7;
    posCaldero2Y = window.innerHeight/1.35;
    sizePuntuacion = 70;
    widthPuntuacion = 1000;
    posTextPuntuacionX = window.innerWidth/3.6;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/naranja-bg-desktop-1920.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
  }else if (window.innerWidth > 1400){
    //desktop
    titleWidth = window.innerWidth;
    titleSize = 70;
    posTitleX = window.innerWidth/10;
    posTitleY = window.innerHeight/20;
    posImgX = window.innerWidth/2.1;
    posImgY = window.innerHeight/2.2;
    imgScale = 0.9;
    sizePalabras = 70;
    widthPalabras = 400;
    palabra1X = window.innerWidth/5.5;
    palabra1Y = window.innerHeight/1.45;
    palabra2X = window.innerWidth/4.5 + window.innerWidth/4.5 + window.innerWidth/5.4;
    palabra2Y = window.innerHeight/1.45;
    sizeAcierto = 80;
    widthAcierto = 1200;
    posTextAciertoX = window.innerWidth/2.8;
    posTextAciertoY = window.innerHeight/10;
    sizeFallo = 30;
    widthFallo = 319;
    posTextFalloX = window.innerWidth/20;
    posTextFalloY = window.innerHeight/10;
    scaleButtonNext = 0.25;
    scaleButtonPrev = 0.25;
    posButtonNextX = window.innerWidth/3.5 + window.innerWidth/2.2;
    posButtonNextY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    posButtonPrevX = window.innerWidth/5;
    posButtonPrevY = window.innerHeight/4 + window.innerHeight/4 + window.innerHeight/4;
    scaleButtonNextGame = 0.25;
    buttonNextGameX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    buttonNextGameY = window.innerHeight/2.2;
    scaleButtonPrevGame = 0.25;
    buttonPrevGameX = window.innerWidth/20;
    buttonPrevGameY = window.innerHeight/2.2;
    scaleBrujita = 1;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
    scaleButtonRest = 0.15;
    posButtonRestX = window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/5 + window.innerWidth/4;
    posButtonRestY = window.innerHeight/20;
    sizeFinal = 100;
    widthFinal = 1400;
    posTextFinalX = window.innerWidth/3.5;
    posTextFinalY = window.innerHeight/10;
    posButtonSalirX = window.innerWidth/2.46;
    posButtonSalirY = window.innerHeight/1.13;
    scaleButtonSalir = 1;
    scaleCaldero = 0.3;
    posCaldero1X = window.innerWidth/4.7;
    posCaldero1Y = window.innerHeight/1.27;
    posCaldero2X = window.innerWidth/1.51;
    posCaldero2Y = window.innerHeight/1.27;
    sizePuntuacion = 80;
    widthPuntuacion = 1400;
    posTextPuntuacionX = window.innerWidth/3.2;
    posTextPuntuacionY = window.innerHeight/1.28;
    bgImage = await loadSprite("bg", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/naranja-bg-desktop-1920.png");
    bgAcierto = await loadSprite("bgAcierto", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/acierto-bg-desktop-1920.png");
    bgFallo = await loadSprite("bgFallo", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/fallo-bg-desktop-1920.jpg");
    bgFinal = await loadSprite("bgFinal", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/final-bg-desktop-1920.jpg");
    
  }

  let pulsarBoton = 0;
  let pulsarCaldero1 = 1;
  let pulsarCaldero2 = 1;
  var reloj;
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
        pulsarCaldero1 = 1;
        detenerse1();
      }else{
        pulsarCaldero1 = 0;
      }
      totalTime1++;
    },1000);
  }

  function clock2(){
    let totalTime2 = 0;

    reloj2 = setInterval(function(){
      if(totalTime2 == 2){
        totalTime2 = 0;
        pulsarCaldero2 = 1;
        detenerse2();
      }else{
        pulsarCaldero2 = 0;
      }
      totalTime2++;
    },1000);
  }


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

  //Escenas de niveles

  var array = <?php echo json_encode($_smarty_tpl->tpl_vars['array']->value);?>
;
  var arraySprites = <?php echo json_encode($_smarty_tpl->tpl_vars['sprites']->value);?>
;
  var arrayPhrase = <?php echo json_encode($_smarty_tpl->tpl_vars['phrase']->value);?>
;
  var arrayTituloSonidos = <?php echo json_encode($_smarty_tpl->tpl_vars['tituloSonidos']->value);?>
;
  var arraySonidosCorrectos = <?php echo json_encode($_smarty_tpl->tpl_vars['sonidosCorrectos']->value);?>
;
  var arraySonidosFalsos = <?php echo json_encode($_smarty_tpl->tpl_vars['sonidosFalsos']->value);?>
;
  var arrayPalCorr = <?php echo json_encode($_smarty_tpl->tpl_vars['arrPalabrasCorrectas']->value);?>
;
  var arrayPalFalsas1 = <?php echo json_encode($_smarty_tpl->tpl_vars['arrPalabrasFalsas1']->value);?>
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
  var sprite1 = arraySprites[level1];
  var sprite2 = arraySprites[level2];
  var sprite3 = arraySprites[level3];
  var sprite4 = arraySprites[level4];
  var sprite5 = arraySprites[level5];
  var sprite6 = arraySprites[level6];
  var sprite7 = arraySprites[level7];
  var sprite8 = arraySprites[level8];
  var sprite9 = arraySprites[level9];
  var sprite10 = arraySprites[level10];
  var textoInicial1 = arrayPhrase[level1];
  var textoInicial2 = arrayPhrase[level2];
  var textoInicial3 = arrayPhrase[level3];
  var textoInicial4 = arrayPhrase[level4];
  var textoInicial5 = arrayPhrase[level5];
  var textoInicial6 = arrayPhrase[level6];
  var textoInicial7 = arrayPhrase[level7];
  var textoInicial8 = arrayPhrase[level8];
  var textoInicial9 = arrayPhrase[level9];
  var textoInicial10 = arrayPhrase[level10];
  var tituloSonidos1 = arrayTituloSonidos[level1];
  var tituloSonidos2 = arrayTituloSonidos[level2];
  var tituloSonidos3 = arrayTituloSonidos[level3];
  var tituloSonidos4 = arrayTituloSonidos[level4];
  var tituloSonidos5 = arrayTituloSonidos[level5];
  var tituloSonidos6 = arrayTituloSonidos[level6];
  var tituloSonidos7 = arrayTituloSonidos[level7];
  var tituloSonidos8 = arrayTituloSonidos[level8];
  var tituloSonidos9 = arrayTituloSonidos[level9];
  var tituloSonidos10 = arrayTituloSonidos[level10];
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
  var palabraFalsa1 = arrayPalFalsas1[level1];
  var palabraFalsa2 = arrayPalFalsas1[level2];
  var palabraFalsa3 = arrayPalFalsas1[level3];
  var palabraFalsa4 = arrayPalFalsas1[level4];
  var palabraFalsa5 = arrayPalFalsas1[level5];
  var palabraFalsa6 = arrayPalFalsas1[level6];
  var palabraFalsa7 = arrayPalFalsas1[level7];
  var palabraFalsa8 = arrayPalFalsas1[level8];
  var palabraFalsa9 = arrayPalFalsas1[level9];
  var palabraFalsa10 = arrayPalFalsas1[level10];
  var sonidoCorrecto1 = arraySonidosCorrectos[level1];
  var sonidoCorrecto2 = arraySonidosCorrectos[level2];
  var sonidoCorrecto3 = arraySonidosCorrectos[level3];
  var sonidoCorrecto4 = arraySonidosCorrectos[level4];
  var sonidoCorrecto5 = arraySonidosCorrectos[level5];
  var sonidoCorrecto6 = arraySonidosCorrectos[level6];
  var sonidoCorrecto7 = arraySonidosCorrectos[level7];
  var sonidoCorrecto8 = arraySonidosCorrectos[level8];
  var sonidoCorrecto9 = arraySonidosCorrectos[level9];
  var sonidoCorrecto10 = arraySonidosCorrectos[level10];
  var sonidoFalso1 = arraySonidosFalsos[level1];
  var sonidoFalso2 = arraySonidosFalsos[level2];
  var sonidoFalso3 = arraySonidosFalsos[level3];
  var sonidoFalso4 = arraySonidosFalsos[level4];
  var sonidoFalso5 = arraySonidosFalsos[level5];
  var sonidoFalso6 = arraySonidosFalsos[level6];
  var sonidoFalso7 = arraySonidosFalsos[level7];
  var sonidoFalso8 = arraySonidosFalsos[level8];
  var sonidoFalso9 = arraySonidosFalsos[level9];
  var sonidoFalso10 = arraySonidosFalsos[level10];



  var aciertos = 0;
  var fallos = 0;
  var juego = 'RetiradaFonema';
  var dificultad = 'facil';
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

  scene(1, () => {
    
    clock();
    play(tituloSonidos1);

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
      text(textoInicial1, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])

    // add character to screen, from a list of components
    const img = add([
      sprite(sprite1),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {
      add([
        'correct',
        text(palabraCorrecta1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        text(palabraFalsa1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta1, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);
    }



    onClick("correct", () => {
      if(pulsarBoton == 1){
        play("aplausos"),
        go("correct")
        if (aux1 == 0){
          aciertos++;
          aux1 = 1;
        }
      }
    });

    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto1),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso1),
        clock2();
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
        cont++;
        go(cont);
      }
    });

    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos1);
        clock();
      }
    });

  });

  scene(2, () => {

    clock();
    play(tituloSonidos2);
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
      text(textoInicial2, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])


    // add character to screen, from a list of components
    const img = add([
      sprite(sprite2),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);
    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta2, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
        play("aplausos"),
          go("correct")
          if (aux2 == 0){
          aciertos++;
          aux2 = 1;
        }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });

    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos2);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto2),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso2),
        clock2();
      }
    });

  });


  scene(3, () => {

    clock();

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
      text(textoInicial3, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])

    // add character to screen, from a list of components
    const img = add([
      sprite(sprite3),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta3, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
      play("aplausos"),
      go("correct")
      if (aux3 == 0){
        aciertos++;
        aux3 = 1;
      }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont)
      }
    });

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });

    play(tituloSonidos3);
    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos3);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto3),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso3),
        clock2();
      }
    });

  });

  scene(4, () => {
    clock();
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
      text(textoInicial4, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])

    // add character to screen, from a list of components
    const img = add([
      sprite(sprite4),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta4, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
      play("aplausos"),
        go("correct")
        if (aux4 == 0){
        aciertos++;
        aux4 = 1;
      }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });

    play(tituloSonidos4);
    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos4);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto4),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso4),
        clock2();
      }
    });

  });

  scene(5, () => {

    clock();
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
      text(textoInicial5, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])

    // add character to screen, from a list of components
    const img = add([
      sprite(sprite5),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta5, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
      play("aplausos"),
        go("correct")
        if (aux5 == 0){
        aciertos++;
        aux5 = 1;
      }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });

    play(tituloSonidos5);
    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos5);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto5),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso5),
        clock2();
      }
    });

  });

  scene(6, () => {
    clock();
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
      text(textoInicial6, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])

    // add character to screen, from a list of components
    const img = add([
      sprite(sprite6),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta6, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
      play("aplausos"),
      go("correct")
      if (aux6 == 0){
        aciertos++;
        aux6 = 1;
      }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });

    play(tituloSonidos6);
    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos6);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto6),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso6),
        clock2();
      }
    });

  });

  scene(7, () => {
    clock();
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
      text(textoInicial7, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])



    // add character to screen, from a list of components
    const img = add([
      sprite(sprite7),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta7, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
      play("aplausos"),
        go("correct")
        if (aux7 == 0){
        aciertos++;
        aux7 = 1;
      }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });

    play(tituloSonidos7);
    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos7);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto7),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso7),
        clock2();
      }
    });

  });

  scene(8, () => {
    clock();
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
      text(textoInicial8, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])

    // add character to screen, from a list of components
    const img = add([
      sprite(sprite8),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta8, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
      play("aplausos"),
        go("correct")
        if (aux8 == 0){
        aciertos++;
        aux8 = 1;
      }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });
    play(tituloSonidos8);
    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos8);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto8),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso8),
        clock2();
      }
    });

  });

  scene(9, () => {
    clock();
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
      text(textoInicial9, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])

    // add character to screen, from a list of components
    const img = add([
      sprite(sprite9),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta9, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
      play("aplausos"),
      go("correct")
      if (aux9 == 0){
        aciertos++;
        aux9 = 1;
      }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonnextgame',
        sprite("buttonnext"),
        area(),
        pos(buttonNextGameX, buttonNextGameY),
        scale(scaleButtonNextGame)
      ]);
    }

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonnextgame", () => {
      if(pulsarBoton == 1){
      cont++;
      go(cont);
      }
    });

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });

    play(tituloSonidos9);
    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos9);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto9),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso9),
        clock2();
      }
    });

  });

  scene(10, () => {
    clock();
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
      text(textoInicial10, {
        size: titleSize,
        width: titleWidth,
      }),
      area(),
      'botonSonido',
      pos(posTitleX, posTitleY),
    ])

    // add character to screen, from a list of components
    const img = add([
      sprite(sprite10),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(posImgX, posImgY),
      origin("center"), // has a collider
      scale(imgScale),
    ]);

    let aux = random(0, 1);

    if (aux == 0) {

     add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoCorrect'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoFalse'
      ])

      add([
        'correct',
        text(palabraCorrecta10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        text(palabraFalsa10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra2X, palabra2Y),
      ]);

    }

    if (aux == 1) {

      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero1X, posCaldero1Y),
        'calderoFalse'
      ])
      
      add([
        sprite("caldero"),
        area(),
        scale(scaleCaldero),
        pos(posCaldero2X, posCaldero2Y),
        'calderoCorrect'
      ])

      add([
        text(palabraFalsa10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        pos(palabra1X, palabra1Y),
      ]);

      add([
        'correct',
        text(palabraCorrecta10, {
          size: sizePalabras,
          width: widthPalabras,
        }),
        area(),
        pos(palabra2X, palabra2Y),
      ]);

    }

    onClick("correct", () => {
      if(pulsarBoton == 1){
      play("aplausos"),
      go("final")
      if (aux10 == 0){
        aciertos++;
        aux10 = 1;
      }
      }
    });

    if (window.innerWidth > 768) {
      add([
        'buttonprevgame',
        sprite("buttonprev"),
        area(),
        pos(buttonPrevGameX, buttonPrevGameY),
        scale(scaleButtonPrevGame)
      ]);
    }

    onClick("buttonprevgame", () => {
      if(pulsarBoton == 1){
      cont--;
      go(cont);
      }
    });

    play(tituloSonidos10);
    onClick("botonSonido", () => {
      if(pulsarBoton == 1){
        play(tituloSonidos10);
        clock();
      }
    });
    
    onClick("calderoCorrect", () => {
      if(pulsarBoton == 1 && pulsarCaldero1 == 1){
        play(sonidoCorrecto10),
        clock1();
      }
    });

    onClick("calderoFalse", () => {
      if(pulsarBoton == 1 && pulsarCaldero2 == 1){
        play(sonidoFalso10),
        clock2();
      }
    });

  });

  //Escenas de acierto

  scene("correct", () => {
    clock();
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

    puntuacion = aciertos * 10;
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
        size: sizeFinal,
        width: widthFinal,
      }),
      pos(posTextFinalX, posTextFinalY)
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
