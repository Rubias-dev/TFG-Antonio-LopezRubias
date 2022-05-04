<?php
/* Smarty version 4.1.0, created on 2022-05-04 06:13:39
  from 'C:\xampp\htdocs\tfg\app\Views\templates\juegodos\footer.php' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.1.0',
  'unifunc' => 'content_62725fe3657583_14247355',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '96e1988dcc5466b83ededb8fd290f0e7d7e7cb34' => 
    array (
      0 => 'C:\\xampp\\htdocs\\tfg\\app\\Views\\templates\\juegodos\\footer.php',
      1 => 1651662818,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_62725fe3657583_14247355 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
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
loadSprite("buttonnext", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buttonnext.png")
loadSprite("buttonprev", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/buttonprev.png")
loadSprite("burbuja", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/burbuja.png")
loadSprite("caldero", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/caldero.png")
loadSprite("collider", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
juegodos/collider.png")
loadSound("aplausos", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/aplausos.mp3")
loadSound("notification", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/notification.mp3")
loadSound("bark", "<?php echo $_smarty_tpl->tpl_vars['spriteurl']->value;?>
common/sounds/bark.mp3")



let totalTime = 10;
let resetAudio = 1;

function updateClock() {
  if(totalTime==0){
    resetAudio = 1;
  }else{
    totalTime-=1;
    resetAudio = 0;
    setTimeout('updateClock()',1000);
  }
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
		require: [ "pos", "area", ],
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
        while(aux = 0){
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



scene("level1", () => {

  add([
    text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
      size: 35,
      width: 930,
    }),
    pos(100,60),
  ])
    
  // add character to screen, from a list of components
  const correct = add([
      sprite("burbuja"),
      area(),
      'correct',
      pos(230, 270),
      origin("center"),        // has a collider
      scale(0.13),
      solid(),
      drag()
      
  ]);

  const incorrect = add([
      sprite("burbuja"),
      area(),
      'incorrect',
      pos(730, 270),
      origin("center"),        // has a collider
      scale(0.13),
      solid(),
      drag()
     
  ]);

  const caldero = add([
      sprite("caldero"),
      area(),
      pos(370, 600),
      "caldero",
      scale(0.3),
  ]);

  correct.onCollide("caldero", (caldero) => {
    go("correct1")
  });

  incorrect.onCollide("caldero", (caldero) => {
    go("incorrect1")
  });


  //add([
  //  'buttonnext',
  //  sprite("buttonnext"),
  //  area(),
  //  pos(900, 350),
  //  scale(0.15)
  //]);

  onClick("correct", (obj) => {

    if(resetAudio == 1){
      play("notification")
    }
  });
  
  onClick("incorrect", (obj) => {
    if(resetAudio == 1){
      play("bark") 
    }
  });


  onMouseRelease(() => {
	curDraggin = null
  })
  // reset cursor to default at frame start for easier cursor management
  onUpdate(() => cursor("default"))
});

scene("correct1", () =>{
  add([
    text("¡ACIERTO!"),
    pos(300, 350)
  ]);

  add([
    'buttonnext',
    sprite("buttonnext"),
    area(),
    pos(900, 350),
    scale(0.15)
  ]);

  add([
    'buttonprev',
    sprite("buttonprev"),
    area(),
    pos(50, 350),
    scale(0.15)
  ]);

  onClick("buttonnext", () => {
    go("level2");
  });

  onClick("buttonprev", () => {
    go("level1");
  });
});


scene("incorrect1", () =>{
  add([
    text("¡HAS FALLADO!"),
    pos(200, 350)
  ]);

  add([
    'buttonnext',
    sprite("buttonnext"),
    area(),
    pos(900, 350),
    scale(0.15)
  ]);

  add([
    'buttonprev',
    sprite("buttonprev"),
    area(),
    pos(50, 350),
    scale(0.15)
  ]);

  onClick("buttonnext", () => {
    go("level2");
  });

  onClick("buttonprev", () => {
    go("level1");
  });
});

go("level1");

<?php echo '</script'; ?>
>



<?php }
}
