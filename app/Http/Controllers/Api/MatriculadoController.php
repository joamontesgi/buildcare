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
