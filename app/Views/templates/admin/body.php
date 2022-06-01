{include file="{$viewurl}admin/header.php"}

<body>
  {include file="{$viewurl}topbar/topbar.php"}
  <div class="row gx-0 justify-content-center align-items-center mb-5">
    <div class="col-3 m-0 mt-5  text-center">
      <a href="{$baseurl}registro">
        <button type="button" class="btn btn-login">
          <h4>Registrar usuario</h4>
        </button>
      </a>
    </div>
    <div class="col-3 m-0 mt-5  text-center">
      <a href="{$baseurl}eliminarUsuario">
        <button type="button" class="btn btn-login">
          <h4>Eliminar usuario</h4>
        </button>
      </a>
    </div>
    <div class="col-3 m-0 mt-5  text-center">
      <a href="{$baseurl}eliminarHistorial">
        <button type="button" class="btn btn-login">
          <h4>Eliminar historial</h4>
        </button>
      </a>
    </div>

    <div class="col-7 m-0 mt-5  text-center">
      <button id="buttonHistorial" class="btn btn-login" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHistorial" aria-expanded="false" aria-controls="collapseHistorial">
        <h4>Tabla de historial de usuarios</h4>
      </button>
    </div>

    <div class="collapse" id="collapseHistorial">
      <div class="row gx-0 justify-content-center align-items-center">
        <div class="col-10 text-end mt-5">
          <input class="m-0" type="text" id="searchBar" onkeyup="searchBar()" placeholder="Buscar por nombre...">
        </div>
        <div class="col-xxl-10">
          <table id="adminTable" class="table table-hover table-success table-bordered caption-top">
            <caption class="text-center text-black">
              <h2>Historial de usuarios</h2>
            </caption>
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
                <th>Hora</th>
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
                <td>{$item.hora}</td>
              </tr>
              {/foreach}
            </tbody>
          </table>
        </div>
      </div>
    </div>


    <div class="col-7 m-0 mt-5  text-center">
      <button id="buttonControl" class="btn btn-login" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUsuarios" aria-expanded="false" aria-controls="collapseUsuarios">
        <h4>Tabla de control de usuarios</h4>
      </button>
    </div>

    <div class="collapse" id="collapseUsuarios">
      <div class="row gx-0 justify-content-center align-items-center">
        <div class="col-10 text-end mt-5">
          <input class="m-0" type="text" id="searchBarUsuarios" onkeyup="searchBarUsuarios()" placeholder="Buscar por nombre...">
        </div>
        <div class="col-xxl-10">
          <table id="adminTableUsuarios" class="table table-hover table-success table-bordered caption-top">
            <caption class="text-center text-black">
              <h2>Control de usuarios</h2>
            </caption>
            <thead>
              <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Contraseña</th>
                <th>Tipo</th>
                <!-- <th>Activo</th> -->
              </tr>
            </thead>
            <tbody>

              {foreach item=item key=key from=$itemsUsuarios}
              <tr>
                <td>{$item.id}</td>
                <td>{$item.usuario}</td>
                <td>{$item.password}</td>
                <td>{$item.type}</td>
                <!-- <td>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="checkActive-{$item.id}">
                    <label class="form-check-label" for="checkActive">
                    </label>
                  </div>
                </td> -->
              </tr>
              {/foreach}
            </tbody>
          </table>
        </div>
      </div>
    </div>


  </div>

  <div id="invisibleRow" class="row gx-0 py-5 my-5 d-block">
    <div class="col-12 my-5 py-3"></div>
  </div>


  {include file="{$viewurl}admin/footer.php"}
</body>

<footer>
  {include file="{$viewurl}downbar/downbar.php"}
</footer>

</html>