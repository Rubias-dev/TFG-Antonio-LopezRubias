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



//Escenas de niveles

scene("level1", () => {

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
    go("correct1")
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

scene("level2", () => {

  add([
    text("Si a FOCA le quitamos F queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("foca"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Ata"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    'correct',
    text("Oca"),
    area(),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Oco"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct2")
  });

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
    go("level3");
  });

  onClick("buttonprev", () => {
    go("level1");
  });

});

scene("level3", () => {

  add([
    text("Si a GALLETA le quitamos LLE queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("galleta"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Gata"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Gota"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Taga"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct3")
  });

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
    go("level4");
  });

  onClick("buttonprev", () => {
    go("level2");
  });

});


scene("level4", () => {

  add([
    text("Si a CAMARA le quitamos RA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("camara"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Maca"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Coma"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Cama"),
    area(),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct4")
  });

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
    go("level5");
  });

  onClick("buttonprev", () => {
    go("level3");
  });

});


scene("level5", () => {

  add([
    text("Si a BOTELLA le quitamos LLA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("botella"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Bate"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    'correct',
    area(),
    text("Bote"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Bota"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct5")
  });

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
    go("level6");
  });

  onClick("buttonprev", () => {
    go("level4");
  });

});


scene("level6", () => {

  add([
    text("Si a ZAPATO le quitamos ZA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("zapato"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Pato"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Pata"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Pota"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct6")
  });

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
    go("level7");
  });

  onClick("buttonprev", () => {
    go("level5");
  });

});


scene("level7", () => {

  add([
    text("Si a PALOMA le quitamos MA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("paloma"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Palo"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Pola"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Pala"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct7")
  });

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
    go("level8");
  });

  onClick("buttonprev", () => {
    go("level6");
  });

});


scene("level8", () => {

  add([
    text("Si a PINOCHO le quitamos CHO queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("pinocho"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Nipo"),
    pos(160, 680),
  ]);

  add([
    scale(0.55),
    text("Poni"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Pino"),
    pos(760, 680),
    'correct',
    area(),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct8")
  });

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
    go("level9");
  });

  onClick("buttonprev", () => {
    go("level7");
  });

});


scene("level9", () => {

  add([
    text("Si a CAMILLA le quitamos MI queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("camilla"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Calla"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Colla"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Calle"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct9")
  });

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
    go("level10");
  });

  onClick("buttonprev", () => {
    go("level8");
  });

});


scene("level10", () => {

  add([
    text("Si a CAMISA le quitamos MI queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("camisa"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Cosa"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Casa"),
    'correct',
    area(),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Cesa"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct10")
  });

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
    go("level11");
  });

  onClick("buttonprev", () => {
    go("level9");
  });

});


scene("level11", () => {

  add([
    text("Si a CARO le quitamos A queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("caro"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Aro"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Faro"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Oro"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct11")
  });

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
    go("level12");
  });

  onClick("buttonprev", () => {
    go("level10");
  });

});


scene("level12", () => {

  add([
    text("Si a PECERA le quitamos CE queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("pecera"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Peca"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Para"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Pera"),
    'correct',
    area(),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct12")
  });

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
    go("level13");
  });

  onClick("buttonprev", () => {
    go("level11");
  });

});


scene("level13", () => {

  add([
    text("Si a NOVELA le quitamos TA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("vela"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Vela"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Vale"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Leva"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct13")
  });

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
    go("level14");
  });

  onClick("buttonprev", () => {
    go("level12");
  });

});


scene("level14", () => {

  add([
    text("Si a CANDADO le quitamos CAN queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("candado"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Dedo"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Duda"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Dado"),
    pos(760, 680),
    'correct',
    area(),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct14")
  });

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
    go("level15");
  });

  onClick("buttonprev", () => {
    go("level13");
  });

});


scene("level15", () => {

  add([
    text("Si a LAGUNA le quitamos AG queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("lago"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Lana"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Luna"),
    'correct',
    area(),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Nula"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct15")
  });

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
    go("level16");
  });

  onClick("buttonprev", () => {
    go("level14");
  });

});


scene("level16", () => {

  add([
    text("Si a KIMONO le quitamos KI queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("kimono"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Mano"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Mono"),
    'correct',
    area(),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Mona"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct16")
  });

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
    go("level17");
  });

  onClick("buttonprev", () => {
    go("level15");
  });

});


scene("level17", () => {

  add([
    text("Si a CARPETA le quitamos PE queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("carpeta"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Carta"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Corta"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Carto"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct17")
  });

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
    go("level18");
  });

  onClick("buttonprev", () => {
    go("level16");
  });

});


scene("level18", () => {

  add([
    text("Si a COLA le quitamos C queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("cola"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Olla"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Aro"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Ola"),
    'correct',
    area(),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct18")
  });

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
    go("level19");
  });

  onClick("buttonprev", () => {
    go("level17");
  });

});


scene("level19", () => {

  add([
    text("Si a MAPACHE le quitamos CHE queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("mapache"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Mapa"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Mopa"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Palma"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct19")
  });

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
    go("level20");
  });

  onClick("buttonprev", () => {
    go("level18");
  });

});


scene("level20", () => {

  add([
    text("Si a PIRATA le quitamos PI queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("pirata"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Tara"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Rata"),
    'correct',
    area(),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Trata"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct20")
  });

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
    go("level21");
  });

  onClick("buttonprev", () => {
    go("level19");
  });

});


scene("level21", () => {

  add([
    text("Si a CORBATA le quitamos COR queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("corbata"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Bata"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Bate"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Bota"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct21")
  });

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
    go("level22");
  });

  onClick("buttonprev", () => {
    go("level20");
  });

});


scene("level22", () => {

  add([
    text("Si a PANTALON le quitamos PAN queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("pantalon"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Lona"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Lonta"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Talon"),
    'correct',
    area(),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct22")
  });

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
    go("level23");
  });

  onClick("buttonprev", () => {
    go("level21");
  });

});


scene("level23", () => {

  add([
    text("Si a MESILLA le quitamos ME queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("mesilla"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Silla"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Sello"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Salli"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct23")
  });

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
    go("level24");
  });

  onClick("buttonprev", () => {
    go("level22");
  });

});


scene("level24", () => {

  add([
    text("Si a CARACOL le quitamos COL queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("caracol"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Cara"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Caro"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Aro"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct24")
  });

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
    go("level25");
  });

  onClick("buttonprev", () => {
    go("level23");
  });

});


scene("level25", () => {

  add([
    text("Si a PIEDRA le quitamos DRA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("piedra"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Pia"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Pie"),
    pos(460, 680),
    'correct',
    area(),
  ]);

  add([
    scale(0.55),
    text("Pei"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct25")
  });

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
    go("level26");
  });

  onClick("buttonprev", () => {
    go("level24");
  });

});


scene("level26", () => {

  add([
    text("Si a PLATANO le quitamos NO queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("platano"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Plano"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Plata"),
    'correct',
    area(),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Plato"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct26")
  });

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
    go("level27");
  });

  onClick("buttonprev", () => {
    go("level25");
  });

});


scene("level27", () => {

  add([
    text("Si a CAMISA le quitamos CA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("camisa"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Misa"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Mesa"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Masa"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct27")
  });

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
    go("level28");
  });

  onClick("buttonprev", () => {
    go("level26");
  });

});


scene("level28", () => {

  add([
    text("Si a MOLINO le quitamos LI queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("molino"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Moto"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Mano"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Mono"),
    pos(760, 680),
    'correct',
    area(),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct28")
  });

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
    go("level29");
  });

  onClick("buttonprev", () => {
    go("level27");
  });

});


scene("level29", () => {

  add([
    text("Si a MEDUSA le quitamos DU queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("pelota"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    'correct',
    text("Mesa"),
    area(),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Masa"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Mosa"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct29")
  });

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
    go("level30");
  });

  onClick("buttonprev", () => {
    go("level28");
  });

});


scene("level30", () => {

  add([
    text("Si a COMETA le quitamos TA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("cometa"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Cama"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Come"),
    'correct',
    area(),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Coma"),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct30")
  });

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
    go("level31");
  });

  onClick("buttonprev", () => {
    go("level29");
  });

});


scene("level31", () => {

  add([
    text("Si a BOCATA le quitamos TA queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("bocadillo"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Cabo"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Bata"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Boca"),
    'correct',
    area(),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct31")
  });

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
    go("level32");
  });

  onClick("buttonprev", () => {
    go("level30");
  });

});


scene("level32", () => {

  add([
    text("Si a LECHERO le quitamos RO queda..."),
    pos(100,80),
    scale(0.5)
  ])
    

  const img = add([
      sprite("leche"),
      area(),
      pos(512, 384),
      origin("center"),
      scale(0.8),
  ]);

  add([
    scale(0.55),
    text("Locha"),
    pos(160, 680),

  ]);

  add([
    scale(0.55),
    text("Lache"),
    pos(460, 680),
  ]);

  add([
    scale(0.55),
    text("Leche"),
    'correct',
    area(),
    pos(760, 680),
  ]);

  onClick("correct", () => {
    play("aplausos"),
    go("correct32")
  });

  add([
    'buttonprev',
    sprite("buttonprev"),
    area(),
    pos(50, 350),
    scale(0.15)
  ]);

  onClick("buttonprev", () => {
    go("level31");
  });

});

//Escenas de acierto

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


scene("correct2", () =>{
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
    go("level3");
  });

  onClick("buttonprev", () => {
    go("level2");
  });
});


scene("correct3", () =>{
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
    go("level4");
  });

  onClick("buttonprev", () => {
    go("level3");
  });
});


scene("correct4", () =>{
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
    go("level5");
  });

  onClick("buttonprev", () => {
    go("level4");
  });
});


scene("correct5", () =>{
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
    go("level6");
  });

  onClick("buttonprev", () => {
    go("level5");
  });
});


scene("correct6", () =>{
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
    go("level7");
  });

  onClick("buttonprev", () => {
    go("level6");
  });
});


scene("correct7", () =>{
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
    go("level8");
  });

  onClick("buttonprev", () => {
    go("level7");
  });
});


scene("correct8", () =>{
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
    go("level9");
  });

  onClick("buttonprev", () => {
    go("level8");
  });
});


scene("correct9", () =>{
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
    go("level10");
  });

  onClick("buttonprev", () => {
    go("level9");
  });
});


scene("correct10", () =>{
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
    go("level11");
  });

  onClick("buttonprev", () => {
    go("level10");
  });
});


scene("correct11", () =>{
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
    go("level12");
  });

  onClick("buttonprev", () => {
    go("level11");
  });
});


scene("correct12", () =>{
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
    go("level13");
  });

  onClick("buttonprev", () => {
    go("level12");
  });
});


scene("correct13", () =>{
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
    go("level14");
  });

  onClick("buttonprev", () => {
    go("level13");
  });
});


scene("correct14", () =>{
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
    go("level15");
  });

  onClick("buttonprev", () => {
    go("level14");
  });
});


scene("correct15", () =>{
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
    go("level16");
  });

  onClick("buttonprev", () => {
    go("level15");
  });
});


scene("correct16", () =>{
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
    go("level17");
  });

  onClick("buttonprev", () => {
    go("level16");
  });
});


scene("correct17", () =>{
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
    go("level18");
  });

  onClick("buttonprev", () => {
    go("level17");
  });
});


scene("correct18", () =>{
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
    go("level19");
  });

  onClick("buttonprev", () => {
    go("level18");
  });
});


scene("correct19", () =>{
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
    go("level20");
  });

  onClick("buttonprev", () => {
    go("level19");
  });
});


scene("correct20", () =>{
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
    go("level21");
  });

  onClick("buttonprev", () => {
    go("level20");
  });
});


scene("correct21", () =>{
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
    go("level22");
  });

  onClick("buttonprev", () => {
    go("level21");
  });
});


scene("correct22", () =>{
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
    go("level23");
  });

  onClick("buttonprev", () => {
    go("level22");
  });
});


scene("correct23", () =>{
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
    go("level24");
  });

  onClick("buttonprev", () => {
    go("level23");
  });
});


scene("correct24", () =>{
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
    go("level25");
  });

  onClick("buttonprev", () => {
    go("level24");
  });
});


scene("correct25", () =>{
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
    go("level26");
  });

  onClick("buttonprev", () => {
    go("level25");
  });
});


scene("correct26", () =>{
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
    go("level27");
  });

  onClick("buttonprev", () => {
    go("level26");
  });
});


scene("correct27", () =>{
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
    go("level28");
  });

  onClick("buttonprev", () => {
    go("level27");
  });
});


scene("correct28", () =>{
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
    go("level29");
  });

  onClick("buttonprev", () => {
    go("level28");
  });
});


scene("correct29", () =>{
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
    go("level30");
  });

  onClick("buttonprev", () => {
    go("level29");
  });
});


scene("correct30", () =>{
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
    go("level31");
  });

  onClick("buttonprev", () => {
    go("level30");
  });
});


scene("correct31", () =>{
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
    go("level32");
  });

  onClick("buttonprev", () => {
    go("level31");
  });
});


scene("correct32", () =>{
  add([
    text("¡ACIERTO!"),
    pos(300, 350)
  ]);

  add([
    'buttonprev',
    sprite("buttonprev"),
    area(),
    pos(50, 350),
    scale(0.15)
  ]);

  onClick("buttonprev", () => {
    go("level32");
  });
});

go("level1");


</script>