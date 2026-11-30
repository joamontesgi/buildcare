<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matriculado;
use App\Services\MatriculadoExcelImporter;
use App\Services\MatriculadoPresenter;
use App\Support\AcademicPeriod;
use App\Support\ColombianCedula;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatriculadoController extends Controller
{
  public function historiaAcademica(string $periodo, MatriculadoPresenter $presenter): JsonResponse
  {
    if (! AcademicPeriod::isValid($periodo)) {
      return response()->json(['message' => 'Periodo académico inválido. Use formato AAAA_1 o AAAA_2.'], 422);
    }

    $data = Matriculado::query()
      ->where('periodo', $periodo)
      ->orderBy('id')
      ->get()
      ->map(fn (Matriculado $row) => $presenter->toPublicArray($row))
      ->values();

    return response()->json(['data' => $data]);
  }

  public function documentosDisponibles(Request $request): JsonResponse
  {
    $limit = (int) $request->query('limit', 10);
    $limit = min(max($limit, 1), 50);

    $data = Matriculado::query()
      ->whereNotNull('documento')
      ->where('documento', '!=', '')
      ->orderBy('id')
      ->get()
      ->unique('documento')
      ->take($limit)
      ->values()
      ->map(fn (Matriculado $row) => [
        'DOCUMENTO' => $row->documento,
        'NOMBRE_LEGAL' => $row->nombre_legal,
        'APELLIDO1_LEGAL' => $row->apellido1_legal,
        'APELLIDO2_LEGAL' => $row->apellido2_legal,
        'PERIODO' => $row->periodo,
      ]);

    return response()->json([
      'data' => $data,
      'consulta_ejemplo' => $data->isNotEmpty()
        ? '/api/historia_academica/documento/'.$data->first()['DOCUMENTO']
        : null,
    ]);
  }

  public function historiaAcademicaPorDocumento(string $documento, MatriculadoPresenter $presenter): JsonResponse
  {
    $documento = ColombianCedula::normalize($documento);

    if (! ColombianCedula::isValid($documento)) {
      return response()->json(['message' => 'Documento inválido. Use una cédula colombiana de 10 dígitos.'], 422);
    }

    $rows = Matriculado::query()
      ->where('documento', $documento)
      ->orderBy('periodo')
      ->orderBy('id')
      ->get();

    if ($rows->isEmpty()) {
      return response()->json(['message' => 'No se encontró matriculado con ese documento.'], 404);
    }

    $data = $rows
      ->map(fn (Matriculado $row) => $presenter->toPublicArrayByDocument($row))
      ->values();

    return response()->json(['data' => $data]);
  }

  public function import(Request $request, MatriculadoExcelImporter $importer): JsonResponse
  {
    $validated = $request->validate([
      'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:51200'],
    ]);

    $path = $validated['file']->getRealPath();
    if ($path === false) {
      return response()->json(['message' => 'No se pudo leer el archivo subido.'], 422);
    }

    try {
      $imported = $importer->import($path);
    } catch (\InvalidArgumentException $e) {
      return response()->json(['message' => $e->getMessage()], 422);
    }

    return response()->json([
      'message' => 'Importación completada.',
      'imported' => $imported,
    ]);
  }
}
