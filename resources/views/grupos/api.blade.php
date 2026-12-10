@extends('partials.layout')

@section('title', 'Grupos')

@section('content')

<div class="d-flex" id="wrapper">
    @include('partials.sidebar_grupos')
    <div id="page-content-wrapper">
        @include('partials.nav_sup')


        {{-- Contenido de la pagina --}}

        <div class="cabecera">
            <h2>Api</h2>
            <p>Aquí puedes ver los recursos de los que dispone tu empresa para utilizar la API</p>
            <div class="cabecera_acciones">
                <a data-toggle="modal" data-target="#explicacion_api" class="btn-ejornal btn-ejornal-gris-claro" href="#">
                  <i class="fas fa-question"></i>
                  ¿Qué es una API?
                </a>
            </div>
        </div>

        <input type="hidden" name="token" value="{{$cliente->token}}">

        @if ($cliente->token == null)
          <div class="tarjeta">
            <div class="alert alert-danger mb-0">
              Este cliente no tiene un Token generado por eJornal.
              Póngase en contacto con Jornal Salud para poder utilizar este recurso.
            </div>
          </div>
        @else
          <div class="tarjeta">
            <h4>Paginación y formato de respuesta</h4>
            <p class="mb-2">
              Todos los endpoints <code>GET</code> devuelven resultados paginados en formato JSON con las claves
              <code>datos</code> (registros de la página actual) y <code>paginacion</code> (metadatos de navegación).
            </p>
            <p class="mb-0">
              Parámetros opcionales en la URL:
              <code>?pagina=1&amp;por_pagina=100</code>
              <small class="text-muted">(por defecto <code>pagina=1</code>, <code>por_pagina=100</code>, máximo <code>500</code> por página)</small>.
            </p>
          </div>

          <div class="tarjeta">
            <h4>Ausentismos del mes</h4>
            <p class="text-muted small mb-2">
              Incluye los ausentismos iniciados durante el mes actual y aquellos iniciados anteriormente que siguen activos en el mes en curso.
            </p>
            <div class="bloque_codigo">
              <p>Solicitud: <span class="badge badge-info">GET</span>
                <pre>fetch('{{ url('/api/ausentismos_mes_actual') }}/{token}?pagina=1&amp;por_pagina=100')
.then(response => response.json())
.then(resultado => console.log(resultado.datos, resultado.paginacion));</pre>
              </p>
              <hr>
              <p class="mb-2">Respuesta: <span class="badge badge-light">JSON</span>
                <small class="api_ausentismos_mes_results text-muted ml-1"></small>
              </p>
              <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 8px;">
                <label class="mb-0 small text-muted" for="per_page_ausentismos_mes">Por página:</label>
                <select id="per_page_ausentismos_mes" class="form-control form-control-sm" style="width: auto;">
                  <option value="10">10</option>
                  <option value="25" selected>25</option>
                  <option value="50">50</option>
                  <option value="100">100</option>
                  <option value="250">250</option>
                  <option value="500">500</option>
                </select>
                <a class="btn-ejornal btn-ejornal-base click_api_ausentismos_mes" href="#!">Consultar API</a>
                <a class="btn-ejornal btn-ejornal-gris-claro limpiar_api_ausentismos_mes" href="#!">Limpiar consulta</a>
              </div>
              <div class="paginacion_ausentismos_mes d-none align-items-center mb-2" style="gap: 8px;">
                <button type="button" class="btn btn-sm btn-outline-secondary prev_ausentismos_mes">&laquo; Anterior</button>
                <span class="small text-muted info_paginacion_ausentismos_mes"></span>
                <button type="button" class="btn btn-sm btn-outline-secondary next_ausentismos_mes">Siguiente &raquo;</button>
              </div>
              <pre class="mostrar_api_ausentismos_mes" style="max-height: 400px; overflow: auto;"></pre>
            </div>
          </div>

          <div class="tarjeta">
            <h4>Ausentismos de hoy</h4>
            <p class="text-muted small mb-2">
              Incluye los ausentismos vigentes al día de hoy (con fecha de fin igual o posterior a hoy, o sin fecha de fin cerrada) cuyo trabajador aún no regresó a trabajar.
            </p>
            <div class="bloque_codigo">
              <p>Solicitud: <span class="badge badge-info">GET</span>
                <pre>fetch('{{ url('/api/ausentismos_hoy') }}/{token}?pagina=1&amp;por_pagina=100')
.then(response => response.json())
.then(resultado => console.log(resultado.datos, resultado.paginacion));</pre>
              </p>
              <hr>
              <p class="mb-2">Respuesta: <span class="badge badge-light">JSON</span>
                <small class="api_ausentismos_hoy_results text-muted ml-1"></small>
              </p>
              <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 8px;">
                <label class="mb-0 small text-muted" for="per_page_ausentismos_hoy">Por página:</label>
                <select id="per_page_ausentismos_hoy" class="form-control form-control-sm" style="width: auto;">
                  <option value="10">10</option>
                  <option value="25" selected>25</option>
                  <option value="50">50</option>
                  <option value="100">100</option>
                  <option value="250">250</option>
                  <option value="500">500</option>
                </select>
                <a class="btn-ejornal btn-ejornal-base click_api_ausentismos_hoy" href="#!">Consultar API</a>
                <a class="btn-ejornal btn-ejornal-gris-claro limpiar_api_ausentismos_hoy" href="#!">Limpiar consulta</a>
              </div>
              <div class="paginacion_ausentismos_hoy d-none align-items-center mb-2" style="gap: 8px;">
                <button type="button" class="btn btn-sm btn-outline-secondary prev_ausentismos_hoy">&laquo; Anterior</button>
                <span class="small text-muted info_paginacion_ausentismos_hoy"></span>
                <button type="button" class="btn btn-sm btn-outline-secondary next_ausentismos_hoy">Siguiente &raquo;</button>
              </div>
              <pre class="mostrar_api_ausentismos_hoy" style="max-height: 400px; overflow: auto;"></pre>
            </div>
          </div>

          <div class="tarjeta">
            <h4>Mi nómina</h4>
            <p class="text-muted small mb-2">
              Devuelve el listado paginado de trabajadores de la nómina (<code>id</code>, <code>nombre</code>, <code>email</code>, <code>telefono</code>, <code>dni</code>, <code>sector</code>, <code>estado</code>).
            </p>
            <div class="bloque_codigo">
              <p>Solicitud: <span class="badge badge-info">GET</span>
                <pre>fetch('{{ url('/api/get_nominas') }}/{token}?pagina=1&amp;por_pagina=100')
.then(response => response.json())
.then(resultado => console.log(resultado.datos, resultado.paginacion));</pre>
              </p>
              <hr>
              <p class="mb-2">Respuesta: <span class="badge badge-light">JSON</span>
                <small class="api_nominas_results text-muted ml-1"></small>
              </p>
              <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 8px;">
                <label class="mb-0 small text-muted" for="per_page_get_nominas">Por página:</label>
                <select id="per_page_get_nominas" class="form-control form-control-sm" style="width: auto;">
                  <option value="10">10</option>
                  <option value="25" selected>25</option>
                  <option value="50">50</option>
                  <option value="100">100</option>
                  <option value="250">250</option>
                  <option value="500">500</option>
                </select>
                <a class="btn-ejornal btn-ejornal-base click_api_get_nominas" href="#!">Consultar API</a>
                <a class="btn-ejornal btn-ejornal-gris-claro limpiar_api_get_nominas" href="#!">Limpiar consulta</a>
              </div>
              <div class="paginacion_get_nominas d-none align-items-center mb-2" style="gap: 8px;">
                <button type="button" class="btn btn-sm btn-outline-secondary prev_get_nominas">&laquo; Anterior</button>
                <span class="small text-muted info_paginacion_get_nominas"></span>
                <button type="button" class="btn btn-sm btn-outline-secondary next_get_nominas">Siguiente &raquo;</button>
              </div>
              <pre class="mostrar_api_get_nominas" style="max-height: 400px; overflow: auto;"></pre>
            </div>
          </div>

          <div class="tarjeta">
            <h4>Agregar trabajador a la nómina</h4>
            <div class="bloque_codigo">
              <p>Solicitud: <span class="badge badge-success">POST</span>
                <pre>{{ url('/api/set_nominas') }}</pre>
              </p>
              <hr>
              <p>Respuesta: <span class="badge badge-light">JSON</span>
                <small class="text-muted ml-1">HTTP 201 (creado) / 422 (campos inválidos) / 401 (token inválido)</small>
                <pre>Formato (JSON o form-data):
token:    string  | required (token del cliente)
nombre:   string  | required (máx. 50 caracteres)
email:    email   | required
telefono: string  | required (máx. 50 caracteres)
dni:      string  | required (máx. 50 caracteres)
estado:   integer | required (1 es activo - 0 es inactivo)
sector:   string  | required</pre>
              </p>
            </div>
          </div>

          <div class="tarjeta">
            <h4>Eliminar trabajador de la nómina</h4>
            <p class="alert alert-danger">
              <b>¡Cuidado!</b>
              Utilice este recurso con mucho cuidado. El trabajador puede
              tener asociadas ausencias, preocupacionales, estudios médicos asociados,
              entre otras vinculaciones. (Se realiza una baja lógica del registro).
            </p>
            <div class="bloque_codigo">
              <p>Solicitud: <span class="badge badge-danger">DELETE</span>
                <pre>{{ url('/api/delete_nominas') }}</pre>
              </p>
              <hr>
              <p>Respuesta: <span class="badge badge-light">JSON</span>
                <small class="text-muted ml-1">HTTP 200 (eliminado) / 404 (no encontrado) / 422 (formato inválido) / 401 (token inválido)</small>
                <pre>Formato (JSON o form-data):
token:     string  | required (token del cliente)
id_nomina: integer | required</pre>
              </p>
            </div>
          </div>
        @endif

        {{-- Contenido de la pagina --}}
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="explicacion_api" tabindex="-1" aria-labelledby="title_explicaicon_api" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title_explicaicon_api">API</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="card mb-4">
                    <h5 class="card-header">¿Qué es una API?</h5>
                    <div class="card-body">
                        <p class="card-text">
                          Una API es un puente entre sistemas. Es la "autopista" que conecta dos sistemas o que
                          permite acceso a un sistema. Esa autopista tiene carriles. Estos carriles se llaman
                          "Endpoints". Los endpoints son lo que encontrará a continuación. Parecen links visualmente.
                        </p>
                    </div>
                </div>
                <div class="card mb-4">
                    <h5 class="card-header">¿Cómo se usa?</h5>
                    <div class="card-body">
                        <p>
                          Al ser una herramienta técnica debe tener un programador para hacer uso de la misma.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script type="text/javascript">
window.onload = function() {
  let token = $("input[name='token']").val();

  function setupPaginatedApiTester(config) {
    let state = { page: 1, lastPage: 1 };

    function fetchPage(page) {
      let perPage = $(config.perPageSelector).val() || 25;
      let url = config.endpoint + encodeURIComponent(token) + '?pagina=' + page + '&por_pagina=' + perPage;

      $(config.resultsSelector).text(' (Consultando...)');

      fetch(url)
        .then(function(response) {
          return response.json().then(function(body) {
            return { ok: response.ok, status: response.status, body: body };
          });
        })
        .then(function(res) {
          $(config.outputSelector).text(JSON.stringify(res.body, undefined, 2));

          if (!res.ok || !res.body.paginacion) {
            $(config.resultsSelector).text(' (Error HTTP ' + res.status + ')');
            $(config.paginationBarSelector).addClass('d-none').removeClass('d-flex');
            return;
          }

          let p = res.body.paginacion;
          state.page = p.pagina_actual;
          state.lastPage = p.ultima_pagina;

          let summary = p.total > 0
            ? ' (Mostrando ' + p.desde + '-' + p.hasta + ' de ' + p.total + ' resultados)'
            : ' (0 resultados)';
          $(config.resultsSelector).text(summary);

          $(config.paginationInfoSelector).text('Página ' + p.pagina_actual + ' de ' + p.ultima_pagina);
          $(config.prevSelector).prop('disabled', p.pagina_actual <= 1);
          $(config.nextSelector).prop('disabled', p.pagina_actual >= p.ultima_pagina);
          $(config.paginationBarSelector).removeClass('d-none').addClass('d-flex');
        })
        .catch(function(err) {
          $(config.resultsSelector).text(' (Error de conexión)');
          $(config.outputSelector).text(String(err));
          $(config.paginationBarSelector).addClass('d-none').removeClass('d-flex');
        });
    }

    $(config.triggerSelector).click(function(e) {
      e.preventDefault();
      fetchPage(1);
    });

    $(config.prevSelector).click(function() {
      if (state.page > 1) {
        fetchPage(state.page - 1);
      }
    });

    $(config.nextSelector).click(function() {
      if (state.page < state.lastPage) {
        fetchPage(state.page + 1);
      }
    });

    $(config.clearSelector).click(function(e) {
      e.preventDefault();
      $(config.outputSelector).empty();
      $(config.resultsSelector).empty();
      $(config.paginationBarSelector).addClass('d-none').removeClass('d-flex');
      state = { page: 1, lastPage: 1 };
    });
  }

  setupPaginatedApiTester({
    endpoint: '/api/ausentismos_mes_actual/',
    triggerSelector: '.click_api_ausentismos_mes',
    clearSelector: '.limpiar_api_ausentismos_mes',
    perPageSelector: '#per_page_ausentismos_mes',
    outputSelector: '.mostrar_api_ausentismos_mes',
    resultsSelector: '.api_ausentismos_mes_results',
    paginationBarSelector: '.paginacion_ausentismos_mes',
    paginationInfoSelector: '.info_paginacion_ausentismos_mes',
    prevSelector: '.prev_ausentismos_mes',
    nextSelector: '.next_ausentismos_mes'
  });

  setupPaginatedApiTester({
    endpoint: '/api/ausentismos_hoy/',
    triggerSelector: '.click_api_ausentismos_hoy',
    clearSelector: '.limpiar_api_ausentismos_hoy',
    perPageSelector: '#per_page_ausentismos_hoy',
    outputSelector: '.mostrar_api_ausentismos_hoy',
    resultsSelector: '.api_ausentismos_hoy_results',
    paginationBarSelector: '.paginacion_ausentismos_hoy',
    paginationInfoSelector: '.info_paginacion_ausentismos_hoy',
    prevSelector: '.prev_ausentismos_hoy',
    nextSelector: '.next_ausentismos_hoy'
  });

  setupPaginatedApiTester({
    endpoint: '/api/get_nominas/',
    triggerSelector: '.click_api_get_nominas',
    clearSelector: '.limpiar_api_get_nominas',
    perPageSelector: '#per_page_get_nominas',
    outputSelector: '.mostrar_api_get_nominas',
    resultsSelector: '.api_nominas_results',
    paginationBarSelector: '.paginacion_get_nominas',
    paginationInfoSelector: '.info_paginacion_get_nominas',
    prevSelector: '.prev_get_nominas',
    nextSelector: '.next_get_nominas'
  });
};
</script>

@endsection
