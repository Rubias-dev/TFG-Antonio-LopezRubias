{include file="{$viewurl}admin/header.php"}

<body>
  {include file="{$viewurl}topbar/topbar.php"}
  <div class="row justify-content-center">
    <div class="col-10 text-end mt-5">
      <input class="m-0" type="text" id="searchBar" onkeyup="searchBar()" placeholder="Buscar por nombre...">
    </div>
    <div class="col-xxl-10">
      <table id="adminTable" class="table table-hover table-success table-bordered caption-top">
        <caption class="text-center text-black"><h2>Tabla de Datos</h2></caption>
        <thead>
          <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Juego</th>
            <th>Dificultad</th>
            <th>Aciertos</th>
            <th>Fallos</th>
            <th>Puntuación</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>

          {foreach item=item key=key from=$items}
          <tr>
            <td>{$item.id}</td>
            <td>{$item.usuario}</td>
            <td>{$item.juego}</td>
            <td>{$item.dificultad}</td>
            <td>{$item.aciertos}</td>
            <td>{$item.fallos}</td>
            <td>{$item.puntuacion}</td>
            <td>{$item.fecha}</td>
          </tr>
          {/foreach}
        </tbody>
      </table>
    </div>
  </div>


  {include file="{$viewurl}admin/footer.php"}
</body>

</html>