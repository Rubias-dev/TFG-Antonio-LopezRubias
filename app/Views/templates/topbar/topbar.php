<nav class="navbar navbar-expand-lg navbar-light p-0 bg-light">
    <div class="container-fluid p-0">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 align-items-center justify-content-center">
                <a aria-current="page" href="{$baseurl}home">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Home</span>
                    </li>
                </a>
                <a aria-current="page" href="{$baseurl}dificultadJuegodos">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Pseudopalabras</span>
                    </li>
                </a>
                <a aria-current="page" href="{$baseurl}dificultadJuegocuatro">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Elige la letra</span>
                    </li>
                </a>
                <a aria-current="page" href="{$baseurl}dificultadJuegotres">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Rimas</span>
                    </li>
                </a>
                <a aria-current="page" href="{$baseurl}dificultadJuegouno">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Retirada del fonema</span>
                    </li>
                </a>
                {if $admin eq "admin"}
                <a aria-current="page" href="{$baseurl}admin">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Panel de administrador</span>
                    </li>
                </a>
                {else}
                <a aria-current="page" href="{$baseurl}profile">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Tu perfil</span>
                    </li>
                </a>
                {/if}
                {if $sesion eq ""}
                <a aria-current="page" href="{$baseurl}login">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active">Iniciar sesión</span>
                    </li>
                </a>
                {else}
                <a aria-current="page" href="{$baseurl}logout">
                    <li class="nav-item py-3 px-xl-3 px-xxl-4">
                        <span class="nav-link text-center fs-4 active" id="btn-logout">Salir</span>
                    </li>
                </a>
                {/if}
            </ul>
        </div>
    </div>
</nav>