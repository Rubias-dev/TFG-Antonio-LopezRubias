<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
</script>



<script type="module">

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
loadSprite("aro", "{$spriteurl}juegouno/aro.png")
loadSprite("bata", "{$spriteurl}juegouno/bata.png")
loadSprite("boca", "{$spriteurl}juegouno/boca.png")
loadSprite("bocadillo", "{$spriteurl}juegouno/bocadillo.png")
loadSprite("bote", "{$spriteurl}juegouno/bote.png")
loadSprite("botella", "{$spriteurl}juegouno/botella.png")
loadSprite("callar", "{$spriteurl}juegouno/callar.png")
loadSprite("cama", "{$spriteurl}juegouno/cama.png")
loadSprite("camara", "{$spriteurl}juegouno/camara.png")
loadSprite("camilla", "{$spriteurl}juegouno/camilla.png")
loadSprite("camisa", "{$spriteurl}juegouno/camisa.png")
loadSprite("candado", "{$spriteurl}juegouno/candado.png")
loadSprite("cara", "{$spriteurl}juegouno/cara.png")
loadSprite("caracol", "{$spriteurl}juegouno/caracol.png")
loadSprite("caro", "{$spriteurl}juegouno/caro.png")
loadSprite("carpeta", "{$spriteurl}juegouno/carpeta.png")
loadSprite("carta", "{$spriteurl}juegouno/carta.png")
loadSprite("casa", "{$spriteurl}juegouno/casa.png")
loadSprite("cola", "{$spriteurl}juegouno/cola.png")
loadSprite("comer", "{$spriteurl}juegouno/comer.png")
loadSprite("cometa", "{$spriteurl}juegouno/cometa.png")
loadSprite("corbata", "{$spriteurl}juegouno/corbata.png")
loadSprite("dado", "{$spriteurl}juegouno/dado.png")
loadSprite("foca", "{$spriteurl}juegouno/foca.png")
loadSprite("galleta", "{$spriteurl}juegouno/galleta.png")
loadSprite("gato", "{$spriteurl}juegouno/gato.png")
loadSprite("kimono", "{$spriteurl}juegouno/kimono.png")
loadSprite("lago", "{$spriteurl}juegouno/lago.png")
loadSprite("leche", "{$spriteurl}juegouno/leche.png")
loadSprite("libro", "{$spriteurl}juegouno/libro.png")
loadSprite("luna", "{$spriteurl}juegouno/luna.png")
loadSprite("mapa", "{$spriteurl}juegouno/mapa.png")
loadSprite("mapache", "{$spriteurl}juegouno/mapache.png")
loadSprite("medusa", "{$spriteurl}juegouno/medusa.png")
loadSprite("mesa", "{$spriteurl}juegouno/mesa.png")
loadSprite("mesilla", "{$spriteurl}juegouno/mesilla.png")
loadSprite("misa", "{$spriteurl}juegouno/misa.png")
loadSprite("molino", "{$spriteurl}juegouno/molino.png")
loadSprite("mono", "{$spriteurl}juegouno/mono.png")
loadSprite("oca", "{$spriteurl}juegouno/oca.png")
loadSprite("ola", "{$spriteurl}juegouno/ola.png")
loadSprite("palo", "{$spriteurl}juegouno/palo.png")
loadSprite("paloma", "{$spriteurl}juegouno/paloma.png")
loadSprite("pantalon", "{$spriteurl}juegouno/pantalon.png")
loadSprite("pato", "{$spriteurl}juegouno/pato.png")
loadSprite("pecera", "{$spriteurl}juegouno/pecera.png")
loadSprite("pelo", "{$spriteurl}juegouno/pelo.png")
loadSprite("pelota", "{$spriteurl}juegouno/pelota.png")
loadSprite("pera", "{$spriteurl}juegouno/pera.png")
loadSprite("pie", "{$spriteurl}juegouno/pie.png")
loadSprite("piedra", "{$spriteurl}juegouno/piedra.png")
loadSprite("pino", "{$spriteurl}juegouno/pino.png")
loadSprite("pinocho", "{$spriteurl}juegouno/pinocho.png")
loadSprite("pirata", "{$spriteurl}juegouno/pirata.png")
loadSprite("plata", "{$spriteurl}juegouno/plata.png")
loadSprite("platano", "{$spriteurl}juegouno/platano.png")
loadSprite("rata", "{$spriteurl}juegouno/rata.png")
loadSprite("silla", "{$spriteurl}juegouno/silla.png")
loadSprite("talon", "{$spriteurl}juegouno/talon.png")
loadSprite("vela", "{$spriteurl}juegouno/vela.png")
loadSprite("zapato", "{$spriteurl}juegouno/zapato.png")
loadSprite("buttonnext", "{$spriteurl}common/buttonnext.png")
loadSprite("buttonprev", "{$spriteurl}common/buttonprev.png")
loadSprite("burbuja", "{$spriteurl}juegodos/burbuja.png")
loadSprite("caldero", "{$spriteurl}juegodos/caldero.png")
loadSprite("collider", "{$spriteurl}juegodos/collider.png")
loadSound("aplausos", "{$spriteurl}common/sounds/aplausos.mp3")
loadSound("notification", "{$spriteurl}common/sounds/notification.mp3")
loadSound("bark", "{$spriteurl}common/sounds/bark.mp3")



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

</script>



