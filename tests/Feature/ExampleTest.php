<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_employee_creation_form_is_available(): void
    {
        $response = $this->get('/empleado/create');

        $response->assertOk()
            ->assertSee('Introduzca los nombres')
            ->assertSee('name="_token"', false)
            ->assertSee('type="submit" value="Enviar"', false)
            ->assertDontSee('name="Enviar"', false);
    }

    public function test_submitting_the_employee_form_saves_only_employee_fields_and_downloads_json(): void
    {
        $response = $this->post('/empleado', [
            'Nombres' => 'Ana',
            'PrimerApel' => 'Pérez',
            'SegundoApel' => 'López',
            'Correo' => 'ana@example.com',
            'Enviar' => 'Enviar',
        ]);

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertHeader('Content-Disposition', 'attachment; filename="empleado.json"')
            ->assertJsonPath('Nombres', 'Ana')
            ->assertJsonPath('Correo', 'ana@example.com')
            ->assertJsonPath('Foto', null)
            ->assertJsonMissingPath('Enviar')
            ->assertJsonMissingPath('_token');

        $this->assertDatabaseHas('empleados', [
            'Nombres' => 'Ana',
            'PrimerApel' => 'Pérez',
            'SegundoApel' => 'López',
            'Correo' => 'ana@example.com',
            'Foto' => null,
        ]);
    }
}
