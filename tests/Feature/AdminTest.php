<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Planta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function getAdmin(): User
    {
        return User::where('email', 'admin@lojadeplantas.pt')->first();
    }

    protected function getRegularUser(): User
    {
        return User::factory()->create();
    }

    // ===== Categorias =====

    public function test_admin_can_access_categorias_index(): void
    {
        $response = $this->actingAs($this->getAdmin())->get(route('admin.categorias.index'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.categorias.index');
    }

    public function test_non_admin_cannot_access_categorias_index(): void
    {
        $response = $this->actingAs($this->getRegularUser())->get(route('admin.categorias.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_create_categoria(): void
    {
        $response = $this->actingAs($this->getAdmin())->post(route('admin.categorias.store'), [
            'nome' => 'Nova Categoria Teste',
            'descricao' => 'Descrição da categoria',
        ]);

        $response->assertRedirect(route('admin.categorias.index'));
        $response->assertSessionHas('criada');
        $this->assertDatabaseHas('categorias', ['nome' => 'Nova Categoria Teste']);
    }

    public function test_admin_can_edit_categoria(): void
    {
        $categoria = Categoria::first();

        $response = $this->actingAs($this->getAdmin())->patch(route('admin.categorias.update', $categoria), [
            'nome' => 'Categoria Editada',
            'descricao' => 'Nova descrição',
        ]);

        $response->assertRedirect(route('admin.categorias.index'));
        $response->assertSessionHas('atualizada');
        $this->assertDatabaseHas('categorias', ['nome' => 'Categoria Editada']);
    }

    public function test_admin_can_delete_categoria(): void
    {
        $categoria = Categoria::first();

        $response = $this->actingAs($this->getAdmin())->delete(route('admin.categorias.destroy', $categoria));

        $response->assertRedirect(route('admin.categorias.index'));
        $response->assertSessionHas('eliminada');
        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }

    // ===== Plantas =====

    public function test_admin_can_access_plantas_index(): void
    {
        $response = $this->actingAs($this->getAdmin())->get(route('admin.plantas.index'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.plantas.index');
    }

    public function test_non_admin_cannot_access_plantas_index(): void
    {
        $response = $this->actingAs($this->getRegularUser())->get(route('admin.plantas.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_create_planta(): void
    {
        $categoria = Categoria::first();

        $response = $this->actingAs($this->getAdmin())->post(route('admin.plantas.store'), [
            'categoria_id' => $categoria->id,
            'nome' => 'Planta Teste',
            'nome_cientifico' => 'Planta testus',
            'descricao' => 'Descrição da planta',
            'preco' => 15.50,
            'stock' => 10,
            'imagem' => \Illuminate\Http\UploadedFile::fake()->image('planta.jpg', 100, 100),
        ]);

        $response->assertRedirect(route('admin.plantas.index'));
        $response->assertSessionHas('criada');
        $this->assertDatabaseHas('plantas', ['nome' => 'Planta Teste']);
    }

    public function test_admin_can_edit_planta(): void
    {
        $planta = Planta::first();

        $response = $this->actingAs($this->getAdmin())->patch(route('admin.plantas.update', $planta), [
            'categoria_id' => $planta->categoria_id,
            'nome' => 'Planta Editada',
            'nome_cientifico' => 'Planta editus',
            'descricao' => 'Nova descrição',
            'preco' => 20.00,
            'stock' => 5,
        ]);

        $response->assertRedirect(route('admin.plantas.index'));
        $response->assertSessionHas('atualizada');
        $this->assertDatabaseHas('plantas', ['nome' => 'Planta Editada']);
    }

    public function test_admin_can_delete_planta(): void
    {
        $planta = Planta::first();

        $response = $this->actingAs($this->getAdmin())->delete(route('admin.plantas.destroy', $planta));

        $response->assertRedirect(route('admin.plantas.index'));
        $response->assertSessionHas('eliminada');
        $this->assertDatabaseMissing('plantas', ['id' => $planta->id]);
    }
}