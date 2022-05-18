

  {include file="{$viewurl}mainpage/header.php"}
  <body>
    <div class="container-fluid h-100">
      <div class="row justify-content-center">
        <div class="col-12 mt-5 text-center">
          <h1>{$title}</h1>
          <p>{$subtitle}</p>
        </div>
      </div>
    </div>

    <div class="container-fluid h-100">
      <div class="row justify-content-center align-items-center">
        <div class="col-12 m-5 text-center">
          <a href="app\Views\templates\juegouno\body.php" rel="nofollow">
            <button type="button" class="btn btn-primary">Primary</button>
          </a>
        </div>
        <div class="col-12 m-5 text-center">
        <a href="{$viewurl}juegodos" rel="nofollow">
          <button type="button" class="btn btn-primary">Primary</button>
          </a>
        </div>
        <div class="col-12 m-5 text-center">
        <a href="{$viewurl}juegotres" rel="nofollow">
          <button type="button" class="btn btn-primary">Primary</button>
          </a>
        </div>
        <div class="col-12 m-5 text-center">
        <a href="{$viewurl}juegouno" rel="nofollow">
          <button type="button" class="btn btn-primary">Primary</button>
          </a>
        </div>
      </div>
    </div>











    {include file="{$viewurl}mainpage/footer.php"}
  </body>
  
</html>


   
