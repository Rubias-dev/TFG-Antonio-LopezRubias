{include file="{$viewurl}profile/header.php"}

<body>
  {include file="{$viewurl}topbar/topbar.php"}
  <div class="row gx-0 justify-content-center align-items-center mb-5">
    <div class="col-12 col-md-11 col-xxl-10">
      <div class="table-responsive">
        <table id="profileTable" class="table table-hover table-success table-bordered caption-top colorPrimary">
          <caption class="text-center text-black">
            <h2 class="my-4 fw-bold colorPrimary">Tus partidas</h2>
          </caption>
          <thead>
            <tr>
              <th>Juego</th>
              <th>Dificultad</th>
              <th>Aciertos</th>
              <th>Fallos</th>
              <th>Puntuación</th>
              <th>Fecha</th>
              <th>Hora</th>
            </tr>
          </thead>
          <tbody>

            {foreach item=item key=key from=$itemsUsuario}
            <tr>
              <td>{$item.juego}</td>
              <td>{$item.dificultad}</td>
              <td>{$item.aciertos}</td>
              <td>{$item.fallos}</td>
              <td>{$item.puntuacion}</td>
              <td>{$item.fecha}</td>
              <td>{$item.hora}</td>
            </tr>
            {/foreach}
          </tbody>
        </table>
      </div>
    </div>
  </div>

  
  <div id="invisibleRow" class="row gx-0 py-5 my-5 d-block">
    <div class="col-12 my-5 py-3"></div>
  </div>

  {include file="{$viewurl}profile/footer.php"}
</body>

<footer>
  {include file="{$viewurl}downbar/downbar.php"}
</footer>
</html>