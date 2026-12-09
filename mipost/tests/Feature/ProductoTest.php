<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ProductoTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_audits_product_lifecycle_with_bearer_tokens(): void
    {
        $creator = User::factory()->create();
        $editor = User::factory()->create();
        $creatorToken = $creator->createToken('creator')->plainTextToken;
        $editorToken = $editor->createToken('editor')->plainTextToken;
        $fields = ['nombre' => 'Cuaderno', 'descripcion' => 'Papel rayado', 'codigo' => 'CUA-01'];

        $this->postJson('/api/productos', $fields)->assertUnauthorized();
        $this->withToken($creatorToken)->postJson('/api/productos', [])->assertUnprocessable();
        Auth::forgetGuards();

        $id = $this->postJson('/api/productos', $fields + ['created_by' => $editor->id])
            ->assertCreated()->assertJsonPath('created_by', $creator->id)->json('id');
        $url = "/api/productos/$id";

        Auth::forgetGuards();
        $this->withToken($editorToken)->putJson($url, array_replace($fields, ['nombre' => 'Cuaderno A4']))
            ->assertOk()->assertJsonPath('updated_by', $editor->id);

        Auth::forgetGuards();
        $this->withToken($creatorToken)->deleteJson($url)->assertNoContent();
        $this->assertSoftDeleted('productos', ['id' => $id, 'deleted_by' => $creator->id]);
        $this->getJson($url)->assertNotFound();
        $this->getJson('/api/productos/papelera?q=CUA')->assertJsonPath('total', 1);

        Auth::forgetGuards();
        $this->withToken($editorToken)->postJson("$url/restaurar")->assertOk()
            ->assertJsonPath('created_by', $creator->id)
            ->assertJsonPath('updated_by', $editor->id)
            ->assertJsonPath('deleted_by', null)
            ->assertJsonPath('deleted_at', null);
    }

    public function test_blade_list_and_partial_search_filter_and_paginate_factory_products(): void
    {
        $user = User::factory()->create();
        $this->get('/productos')->assertRedirect('/login');
        $this->actingAs($user);

        Producto::factory()->count(11)->create(['nombre' => 'Agenda', 'created_at' => '2026-01-10 12:00:00']);
        Producto::factory()->create(['nombre' => 'Agenda anterior', 'created_at' => '2025-12-31 12:00:00']);
        $this->assertDatabaseHas('productos', ['nombre' => 'Agenda', 'created_by' => $user->id]);

        $query = 'q=Agenda&fecha_desde=2026-01-01&fecha_hasta=2026-01-10&per_page=10';
        $this->get("/productos?$query")->assertOk()->assertSee('11 productos')
            ->assertSee('Página 1 de 2')->assertDontSee('Agenda anterior');
        $this->get("/productos?$query&page=2", ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertSee('Página 2 de 2')->assertDontSee('data-list-form', false);
    }
}