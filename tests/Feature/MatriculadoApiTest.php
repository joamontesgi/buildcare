<?php

namespace Tests\Feature;

use App\Models\Matriculado;
use App\Support\MatriculadoFields;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MatriculadoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_historia_academica_returns_public_fields_and_faker_for_sensitive_data(): void
    {
        Matriculado::query()->create([
            'nombre_legal' => 'NombreReal',
            'apellido1_legal' => 'ApellidoReal',
            'apellido2_legal' => 'SegundoReal',
            'documento' => '900000001',
            'papa' => '3.70',
            'promedio_actual' => '3.85',
            'cupo_creditos' => 16,
            'porcentaje_avance' => '45.50',
            'matriculas' => '7',
            'periodo' => '2026_1',
        ]);

        $response = $this->getJson('/api/historia_academica/2026_1');

        $response->assertOk();
        $row = $response->json('data.0');

        $this->assertEqualsCanonicalizing(
            MatriculadoFields::API_PUBLIC,
            array_keys($row)
        );

        $this->assertNotSame('NombreReal', $row['NOMBRE_LEGAL']);
        $this->assertNotSame('ApellidoReal', $row['APELLIDO1_LEGAL']);
        $this->assertNotSame('SegundoReal', $row['APELLIDO2_LEGAL']);
        $this->assertNotSame('900000001', $row['DOCUMENTO']);
        $this->assertSame('3.70', $row['PAPA']);
        $this->assertSame('3.85', $row['PROMEDIO_ACTUAL']);
        $this->assertSame(16, $row['CUPO_CREDITOS']);
        $this->assertSame('45.50', $row['PORCENTAJE_AVANCE']);
        $this->assertSame('7', $row['CANTIDAD_MATRICULAS']);
    }

    public function test_historia_academica_filters_rows_by_periodo(): void
    {
        Matriculado::query()->create([
            'documento' => '100',
            'periodo' => '2026_1',
        ]);
        Matriculado::query()->create([
            'documento' => '200',
            'periodo' => '2025_2',
        ]);

        $response = $this->getJson('/api/historia_academica/2026_1');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
    }

    public function test_historia_academica_rejects_invalid_periodo(): void
    {
        $response = $this->getJson('/api/historia_academica/2025-2');

        $response->assertStatus(422);
    }

    public function test_documentos_disponibles_returns_sample_cedulas(): void
    {
        Matriculado::query()->create([
            'documento' => '1053123456',
            'nombre_legal' => 'Camila',
            'apellido1_legal' => 'Rodríguez',
            'apellido2_legal' => 'García',
            'periodo' => '2026_1',
        ]);
        Matriculado::query()->create([
            'documento' => '9876543210',
            'nombre_legal' => 'Juan',
            'periodo' => '2025_2',
        ]);

        $response = $this->getJson('/api/historia_academica/documentos?limit=5');

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
        $this->assertSame('1053123456', $response->json('data.0.DOCUMENTO'));
        $this->assertSame('/api/historia_academica/documento/1053123456', $response->json('consulta_ejemplo'));
    }

    public function test_historia_academica_por_documento_returns_real_identity_and_periodo(): void
    {
        Matriculado::query()->create([
            'nombre_legal' => 'Andrés',
            'apellido1_legal' => 'Vélez',
            'apellido2_legal' => 'Muñoz',
            'documento' => '1053123456',
            'papa' => '3.20',
            'promedio_actual' => '3.45',
            'cupo_creditos' => 18,
            'porcentaje_avance' => '60.00',
            'matriculas' => '5',
            'periodo' => '2026_1',
        ]);

        $response = $this->getJson('/api/historia_academica/documento/1053123456');

        $response->assertOk();
        $row = $response->json('data.0');
        $this->assertSame('Andrés', $row['NOMBRE_LEGAL']);
        $this->assertSame('Vélez', $row['APELLIDO1_LEGAL']);
        $this->assertSame('Muñoz', $row['APELLIDO2_LEGAL']);
        $this->assertSame('1053123456', $row['DOCUMENTO']);
        $this->assertSame('2026_1', $row['PERIODO']);
    }

    public function test_historia_academica_por_documento_rejects_invalid_cedula(): void
    {
        $response = $this->getJson('/api/historia_academica/documento/1053');

        $response->assertStatus(422);
    }

    public function test_historia_academica_por_documento_returns_not_found_when_missing(): void
    {
        $response = $this->getJson('/api/historia_academica/documento/1234567890');

        $response->assertNotFound();
    }

    public function test_post_imports_only_allowed_columns_from_excel(): void
    {
        $source = base_path('MATRICULADOS 2026-1S.xlsx');
        if (! is_file($source)) {
            $this->markTestSkipped('Archivo MATRICULADOS 2026-1S.xlsx no disponible.');
        }

        Storage::fake('local');
        $upload = new UploadedFile($source, 'matriculados.xlsx', null, null, true);

        $response = $this->postJson('/api/matriculados/import', [
            'file' => $upload,
        ]);

        $response->assertOk();
        $this->assertGreaterThan(0, $response->json('imported'));
        $this->assertGreaterThan(0, Matriculado::query()->count());

        $stored = Matriculado::query()->first();
        $this->assertNotNull($stored->acceso);
        $this->assertNotNull($stored->papa);
    }
}