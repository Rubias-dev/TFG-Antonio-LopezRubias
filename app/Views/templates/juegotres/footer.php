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
loadSound("aplausos", "{$spriteurl}common/sounds/aplausos.mp3")


var array = [1,2,3,4,5,6,7,8,9,10]
var aux = array[0];
var uno = 4;
//Escenas de niveles
for (var i=0 ; i<10 ; i++){
    uno = array[i];
    console.log(uno);
scene(uno , () => {

  add([
    text("Si a PELOTA le quitamos TA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    
  // add character to screen, from a list of components
  const img = add([
      sprite("pelota"),
      area(),
      //sprite("bean"),  // renders as a sprite
      pos(512, 384),
      origin("center"),        // has a collider
      scale(0.8),
  ]);

   add([
    scale(0.55),
    'correct',
    text("Pelo"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Palo"),
    pos(460, 680),
  ]);

   add([
    scale(0.55),
    text("Tela"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct")
  });

  add([
    'buttonnext',
    sprite("buttonnext"),
    area(),
    pos(900, 350),
    scale(0.15)
  ]);

  onClick("buttonnext", () => {
    go("level2");
  });

 
});
}

//Escenas de acierto

scene("correct", () =>{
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
      aux++;
    go(aux);
  });

  onClick("buttonprev", () => {
      aux--;
    go(aux);
  });
});

go(1);
</script>