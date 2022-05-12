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
  loadSprite("brujita", "{$spriteurl}juegodos/brujita.png")
  loadSprite("caldero", "{$spriteurl}juegodos/caldero.png")
  loadSprite("collider", "{$spriteurl}juegodos/collider.png")
  loadSound("aplausos", "{$spriteurl}common/sounds/aplausos.mp3")
  loadSound("notification", "{$spriteurl}common/sounds/notification.mp3")
  loadSound("bark", "{$spriteurl}common/sounds/bark.mp3")



  var titleWith = null;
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
  var sizeAcierto = null;
  var widthAcierto = null;
  var sizeFallo = null;
  var widthFallo = null;
  var posBrujitaX = null;
  var posBrujitaY = null;
  var scaleBrujita = null;

  console.log(window.innerWidth)

  if (window.innerWidth <= 375){
    titleWith = window.innerWidth;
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
  }else if (window.innerWidth > 375 && window.innerWidth <= 463){
    titleWith = window.innerWidth;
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
    scaleBrujita = 0.8;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2.1;

  }else if (window.innerWidth > 463 && window.innerWidth <= 576){
    titleWith = window.innerWidth;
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
    posPalabra_unoX = window.innerWidth/6;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6;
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
  }else if (window.innerWidth > 576 && window.innerWidth <= 768){
    titleWith = window.innerWidth;
    titleSize = 40;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.15;
    sizePalabras = 40;
    widthPalabras = 250;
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
  }else if (window.innerWidth > 768 && window.innerWidth <= 992){
    titleWith = window.innerWidth;
    titleSize = 35;
    posTitleX = window.innerWidth/20;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.13;
    sizePalabras = 40;
    widthPalabras = 250;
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
  }else if (window.innerWidth > 992 && window.innerWidth <= 1200){
    titleWith = window.innerWidth-45;
    titleSize = 45;
    posTitleX = window.innerWidth/18;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.13;
    sizePalabras = 40;
    widthPalabras = 250;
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
    scaleBrujita = 0.9;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
  }else if (window.innerWidth > 1200 && window.innerWidth <= 1400){
    titleWith = window.innerWidth-45;
    titleSize = 50;
    posTitleX = window.innerWidth/18;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.13;
    sizePalabras = 45;
    widthPalabras = 250;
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
    scaleBrujita = 0.9;
    posBrujitaX = window.innerWidth/2;
    posBrujitaY = window.innerHeight/2;
  }else if (window.innerWidth > 1400){
    titleWith = window.innerWidth-100;
    titleSize = 60;
    posTitleX = window.innerWidth/18;
    posTitleY = window.innerHeight/20;
    posBurbuja_unoX = window.innerWidth/4;
    posBurbuja_unoY = window.innerHeight/3;
    posBurbuja_dosX = window.innerWidth/4 + window.innerWidth/4 + window.innerWidth/4;
    posBurbuja_dosY = window.innerHeight/3;
    scaleBurbuja = 0.2;
    sizePalabras = 45;
    widthPalabras = 250;
    posPalabra_unoX = window.innerWidth/4.85;
    posPalabra_unoY = window.innerHeight/2;
    posPalabra_dosX = window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/6 + window.innerWidth/4.7;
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
  }


  let totalTime = 10;
  let resetAudio = 1;

  function updateClock() {
    if (totalTime == 0) {
      resetAudio = 1;
    } else {
      totalTime -= 1;
      resetAudio = 0;
      setTimeout('updateClock()', 1000);
    }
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


  scene("level-{$array.0}", () => {

    add([
      text("Arrastre la burbuja con la palabra correcta hacia el caldero", {
        size: titleSize,
        width: titleWith,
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
        text("{$arrPalabrasCorrectas.{$array.0}}", {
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
        text("{$arrPalabrasFalsas.{$array.0}}", {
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
        go("correct1")
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect1")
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
        text("{$arrPalabrasFalsas.{$array.0}}", {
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
        text("{$arrPalabrasCorrectas.{$array.0}}", {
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
        go("correct1")
      });

      incorrect.onCollide("caldero", (caldero) => {
        go("incorrect1")
      });
    }


    //add([
    //  'buttonnext',
    //  sprite("buttonnext"),
    //  area(),
    //  pos(900, 350),
    //  scale(0.15)
    //]);

    onClick("correct", (obj) => {

      if (resetAudio == 1) {
        play("notification")
      }
    });

    onClick("incorrect", (obj) => {
      if (resetAudio == 1) {
        play("bark")
      }
    });


    onMouseRelease(() => {
      curDraggin = null
    })
    // reset cursor to default at frame start for easier cursor management
    onUpdate(() => cursor("default"))
  });

  scene("correct1", () => {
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

    add([
      'buttonnext',
      sprite("buttonnext"),
      area(),
      pos(posButtonNextX, posButtonNextY),
      scale(scaleButtonNext)
    ]);

    add([
      'buttonprev',
      sprite("buttonprev"),
      area(),
      pos(posButtonPrevX, posButtonPrevY),
      scale(scaleButtonPrev)
    ]);

    onClick("buttonnext", () => {
      go("level2");
    });

    onClick("buttonprev", () => {
      go("level-1");
    });
  });


  scene("incorrect1", () => {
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

    add([
      'buttonnext',
      sprite("buttonnext"),
      area(),
      pos(posButtonNextX, posButtonNextY),
      scale(scaleButtonNext)
    ]);

    add([
      'buttonprev',
      sprite("buttonprev"),
      area(),
      pos(posButtonPrevX, posButtonPrevY),
      scale(scaleButtonPrev)
    ]);

    onClick("buttonnext", () => {
      go("level2");
    });

    onClick("buttonprev", () => {
      go("level-1");
    });
  });

  go("level-{$array.0}");
</script>