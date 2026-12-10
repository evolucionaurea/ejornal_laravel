<?php

namespace App\Http\Controllers;

use App\Agenda;
use App\AgendaMotivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Nomina;
use App\Ausentismo;
use App\Caratula;
use App\Cliente;
use App\EdicionFichada;
use App\FichadaNueva;
use App\Patologia;
use Carbon\Carbon;
use Jenssegers\Agent\Agent;
use DateTime;

class EndpointsController extends Controller
{

		private function resolveClienteByToken($token)
		{
			if (!is_string($token) || trim($token) === '') {
				return null;
			}

			return DB::table('clientes')
				->where('token', '=', $token)
				->whereNull('deleted_at')
				->select('id', 'nombre')
				->first();
		}

		private function resolvePerPage(Request $request, $default = 100, $max = 500)
		{
			$perPage = (int) $request->query('por_pagina', $default);
			if ($perPage < 1) {
				$perPage = $default;
			}

			return min($perPage, $max);
		}

		private function paginatedResponse($paginator)
		{
			return response()->json([
				'datos' => $paginator->items(),
				'paginacion' => [
					'pagina_actual' => $paginator->currentPage(),
					'por_pagina' => $paginator->perPage(),
					'total' => $paginator->total(),
					'ultima_pagina' => $paginator->lastPage(),
					'desde' => $paginator->firstItem(),
					'hasta' => $paginator->lastItem(),
					'siguiente_pagina_url' => $paginator->nextPageUrl(),
					'pagina_anterior_url' => $paginator->previousPageUrl(),
				],
			]);
		}

		public function ausentismosMesActual(Request $request, $token)
		{
			$cliente = $this->resolveClienteByToken($token);
			if (!$cliente) {
				return response()->json([
					'mensaje' => 'Token inválido o no autorizado'
				], 401);
			}

			$inicio_mes_actual = Carbon::now()->startOfMonth()->toDateString();
			$final_mes_actual = Carbon::now()->endOfMonth()->toDateString();
			$perPage = $this->resolvePerPage($request);

			$ausentismos_mes_actual = DB::table('ausentismos')
				->join('nominas', 'ausentismos.id_trabajador', '=', 'nominas.id')
				->join('ausentismo_tipo', 'ausentismos.id_tipo', '=', 'ausentismo_tipo.id')
				->where('nominas.id_cliente', $cliente->id)
				->where('ausentismos.fecha_inicio', '<=', $final_mes_actual)
				->where(function ($query) use ($inicio_mes_actual) {
					$query->whereNull('ausentismos.fecha_final')
						->orWhere('ausentismos.fecha_final', '>=', $inicio_mes_actual);
				})
				->select(
					'ausentismos.id',
					'ausentismos.fecha_inicio',
					'ausentismos.fecha_final',
					'ausentismos.fecha_regreso_trabajar',
					'nominas.nombre',
					'nominas.email',
					'nominas.telefono',
					'nominas.dni',
					'ausentismo_tipo.nombre as tipo_ausentismo',
					'ausentismos.user as profesional_cargo_info'
				)
				->orderBy('ausentismos.fecha_inicio', 'desc')
				->orderBy('ausentismos.id', 'desc')
				->paginate($perPage, ['*'], 'pagina')
				->appends(['por_pagina' => $perPage]);

			return $this->paginatedResponse($ausentismos_mes_actual);
		}

		public function ausentismosHoy(Request $request, $token)
		{
			$cliente = $this->resolveClienteByToken($token);
			if (!$cliente) {
				return response()->json([
					'mensaje' => 'Token inválido o no autorizado'
				], 401);
			}

			$hoy = Carbon::today()->toDateString();
			$perPage = $this->resolvePerPage($request);

			$ausentismos_hoy = DB::table('ausentismos')
				->join('nominas', 'ausentismos.id_trabajador', '=', 'nominas.id')
				->join('ausentismo_tipo', 'ausentismos.id_tipo', '=', 'ausentismo_tipo.id')
				->where('nominas.id_cliente', $cliente->id)
				->where('ausentismos.fecha_inicio', '<=', $hoy)
				->where(function ($query) use ($hoy) {
					$query->whereNull('ausentismos.fecha_final')
						->orWhere('ausentismos.fecha_final', '>=', $hoy);
				})
				->where(function ($query) use ($hoy) {
					$query->whereNull('ausentismos.fecha_regreso_trabajar')
						->orWhere('ausentismos.fecha_regreso_trabajar', '>', $hoy);
				})
				->select(
					'ausentismos.id',
					'ausentismos.fecha_inicio',
					'ausentismos.fecha_final',
					'ausentismos.fecha_regreso_trabajar',
					'nominas.nombre',
					'nominas.email',
					'nominas.telefono',
					'nominas.dni',
					'ausentismo_tipo.nombre as tipo_ausentismo',
					'ausentismos.user as profesional_cargo_info'
				)
				->orderBy('ausentismos.fecha_inicio', 'desc')
				->orderBy('ausentismos.id', 'desc')
				->paginate($perPage, ['*'], 'pagina')
				->appends(['por_pagina' => $perPage]);

			return $this->paginatedResponse($ausentismos_hoy);
		}

		public function getNominas(Request $request, $token)
		{
			$cliente = $this->resolveClienteByToken($token);
			if (!$cliente) {
				return response()->json([
					'mensaje' => 'Token inválido o no autorizado'
				], 401);
			}

			$perPage = $this->resolvePerPage($request);

			$nominas = DB::table('nominas')
				->where('nominas.id_cliente', $cliente->id)
				->whereNull('nominas.deleted_at')
				->select(
					'nominas.id',
					'nominas.nombre',
					'nominas.email',
					'nominas.telefono',
					'nominas.dni',
					'nominas.sector',
					'nominas.estado'
				)
				->orderBy('nominas.id', 'asc')
				->paginate($perPage, ['*'], 'pagina')
				->appends(['por_pagina' => $perPage]);

			return $this->paginatedResponse($nominas);
		}

		public function setNominas(Request $request)
		{
			$validator = Validator::make($request->all(), [
				'token'    => 'required|string',
				'nombre'   => 'required|string|max:50',
				'email'    => 'required|email|max:255',
				'telefono' => 'required|max:50',
				'dni'      => 'required|max:50',
				'estado'   => 'required|in:0,1',
				'sector'   => 'required|string|max:255',
			]);

			if ($validator->fails()) {
				return response()->json([
					'mensaje' => 'Campos invalidos',
					'errores' => $validator->errors(),
				], 422);
			}

			$cliente_existe = $this->resolveClienteByToken($request->input('token'));

			if (!$cliente_existe) {
				return response()->json([
					'mensaje' => 'No existe el cliente'
				], 401);
			}

			$nomina = new Nomina();
			$nomina->id_cliente = $cliente_existe->id;
			$nomina->nombre = trim((string) $request->input('nombre'));
			$nomina->email = trim((string) $request->input('email'));
			$nomina->telefono = trim((string) $request->input('telefono'));
			$nomina->dni = trim((string) $request->input('dni'));
			$nomina->estado = (string) $request->input('estado');
			$nomina->sector = trim((string) $request->input('sector'));
			$nomina->save();

			return response()->json([
				'mensaje' => 'Guardado correctamente',
				'datos' => [
					'id' => $nomina->id,
					'nombre' => $nomina->nombre,
					'email' => $nomina->email,
					'telefono' => $nomina->telefono,
					'dni' => $nomina->dni,
					'estado' => $nomina->estado,
					'sector' => $nomina->sector,
				],
			], 201);
		}

		public function deleteNominas(Request $request)
		{
			$validator = Validator::make($request->all(), [
				'token'     => 'required|string',
				'id_nomina' => 'required|integer',
			]);

			if ($validator->fails()) {
				return response()->json([
					'mensaje' => 'Formato invalido',
					'errores' => $validator->errors(),
				], 422);
			}

			$cliente_existe = $this->resolveClienteByToken($request->input('token'));

			if (!$cliente_existe) {
				return response()->json([
					'mensaje' => 'No existe el cliente'
				], 401);
			}

			$nomina = Nomina::where('id_cliente', $cliente_existe->id)
				->where('id', (int) $request->input('id_nomina'))
				->first();

			if (!$nomina) {
				return response()->json([
					'mensaje' => 'No existe el trabajador en la nómina de este cliente'
				], 404);
			}

			$nomina->delete();

			return response()->json([
				'mensaje' => 'Eliminado correctamente'
			], 200);
		}


		public function getCaratulaNomina($id_nomina)
		{
			$caratula = Caratula::with(['patologias', 'nomina', 'cliente'])  // Cargar patologías desde la tabla intermedia
				->where('id_nomina', $id_nomina)
				->latest()
				->first();			
			if(!$caratula) return '<div class="alert alert-info">No se ha creado una carátula para este trabajador de la nómina aún.</div>';

			return view('modulos.caratula_trabajador', compact('caratula'));
		
			// Formatear la respuesta antes de devolverla
			/* $caratulaData = [
				'estado' => !empty($caratula) ? true : false,
				'data' => $caratula ? $caratula->toArray() + [  // Incluye todos los campos de la carátula
					'patologias' => $caratula->patologias->map(function($patologia) {
						return [
							'id' => $patologia->id,
							'nombre' => $patologia->nombre
						];
					}),
					'nomina' => $caratula->nomina ? [
						'id' => $caratula->nomina->id,
						'nombre' => $caratula->nomina->nombre
					] : null,
					'cliente' => $caratula->cliente ? [
						'id' => $caratula->cliente->id,
						'nombre' => $caratula->cliente->nombre
					] : null
				] : null
			];
		
			return response()->json($caratulaData); */
		}
		public function getCaratulaModal($id_nomina)
		{
			$caratula = Caratula::with(['patologias', 'nomina', 'cliente'])  // Cargar patologías desde la tabla intermedia
				->where('id_nomina', $id_nomina)
				->latest()
				->first();	
			$patologias = Patologia::all();

			return view('modulos.modal_caratula_trabajador', compact('caratula','patologias'));
		}
		

    
		/***************
		TODO: mover este método al controlador de Caratulas
		ya que se omite el middleware y no se puedo obtener los datos del usuario logueado
		*****************/
		public function actualizarCaratula(Request $request)
		{
			try {
				// Claves de la carátula
				$idNomina  = $request->input('trabajador_id_edit_caratula');
				$idCliente = $request->input('cliente_id_edit_caratula');

				// Buscar existente o crear uno nuevo (sin mass-assignment)
				$caratula = Caratula::firstOrNew([
					'id_nomina'  => $idNomina,
					'id_cliente' => $idCliente,
				]);

				// Normalizar números (coma a punto)
				$pesoRaw   = (string) $request->input('peso_edit_caratula', '');
				$alturaRaw = (string) $request->input('altura_edit_caratula', '');
				$peso      = $pesoRaw   !== '' ? (float) str_replace(',', '.', $pesoRaw)   : null;
				$altura    = $alturaRaw !== '' ? (float) str_replace(',', '.', $alturaRaw) : null;

				// Set de campos
				$caratula->medicacion_habitual = $request->input('medicacion_habitual_edit_caratula');
				$caratula->antecedentes        = $request->input('antecedentes_edit_caratula');
				$caratula->alergias            = $request->input('alergias_edit_caratula');
				$caratula->peso                = $peso;
				$caratula->altura              = $altura;

				// IMC: usar el enviado o calcular si hay datos
				$imc = $request->input('imc_edit_caratula');
				if ($imc === null && $peso && $altura) {
					$imc = round($peso / pow($altura / 100, 2), 2);
				}
				$caratula->imc = $imc;

				// (opcional) auditoría
				if (auth()->check()) {
					$caratula->user = auth()->user()->nombre ?? auth()->user()->name ?? null;
				}

				$caratula->save();

				// ---- Patologías: aceptar ambos nombres y sincronizar SIEMPRE ----
				// Puede venir como 'patologia_edit_caratula[]' (array) o 'patologia_id_edit_caratula' (string/array)
				$patologias = $request->input('patologia_edit_caratula[]');
				if ($patologias === null) {
					$patologias = $request->input('patologia_edit_caratula'); // por si en algún lugar no usan []
				}
				if ($patologias === null) {
					$patologias = $request->input('patologia_id_edit_caratula');
				}
				if ($patologias === null) {
					$patologias = [];
				}
				if (!is_array($patologias)) {
					$patologias = [$patologias];
				}
				// Limpiar/convertir a enteros y quitar vacíos
				$patologias = collect($patologias)
					->map(function ($v) { return (int) $v; })
					->filter() // quita 0/null
					->values()
					->all();

				// sync SIEMPRE (incluso vacío para remover relaciones)
				$caratula->patologias()->sync($patologias);

				return response()->json([
					'estado'  => true,
					'message' => 'Carátula actualizada correctamente',
				]);
			} catch (\Throwable $th) {
				return response()->json([
					'estado'  => false,
					'message' => $th->getMessage(),
				], 500);
			}
		}


		public function getPatologias()
		{
			try {
				$patologias = Patologia::all();

				return response()->json([
					'estado' => true,
					'data' => $patologias
				]);
			} catch (\Throwable $th) {
				return response()->json([
					'estado' => false,
					'data' => $th->getMessage()
				]);
			}
		}
		
    


}
