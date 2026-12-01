<?php

namespace Tests\Feature;

use App\Models\ClienteBarberia;
use App\Models\ContadorClientes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TurnosBarberiaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropAllTables();

        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->unique();
            $table->text('valor')->nullable();
            $table->timestamps();
        });

        Schema::create('precios', function (Blueprint $table) {
            $table->id();
            $table->string('servicio');
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->boolean('activo')->default(true);
            $table->integer('orden')->default(0);
            $table->timestamps();
        });

        Schema::create('contador_clientes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('cantidad')->default(0);
            $table->timestamp('updated_at')->nullable();
        });

        $migration = require database_path('migrations/2026_12_01_164313_create_clientes_barberia_table.php');
        $migration->up();
    }

    public function test_vistas_admin_y_landing_cargan_correctamente(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Clientes en Barbería');
        $this->get('/admin')->assertStatus(200)->assertSee('Clientes en barbería');
    }

    public function test_validar_nombre_obligatorio_y_proteccion_doble_clic(): void
    {
        $this->postJson('/admin/incrementar', ['nombre' => '   '])
            ->assertStatus(422);

        $this->postJson('/admin/incrementar', ['nombre' => 'A'])
            ->assertStatus(422);

        $this->assertDatabaseCount('clientes_barberia', 0);

        // Primer registro válido
        $this->postJson('/admin/incrementar', [
            'nombre'   => 'Carlos',
            'servicio' => 'Corte Clásico',
        ])->assertStatus(201)->assertJson([
            'success'  => true,
            'cantidad' => 1,
        ]);

        // Doble clic inmediato con el mismo nombre
        $this->postJson('/admin/incrementar', [
            'nombre'   => 'Carlos',
            'servicio' => 'Corte Clásico',
        ])->assertStatus(409)->assertJson([
            'success'  => false,
            'cantidad' => 1,
        ]);

        $this->assertDatabaseCount('clientes_barberia', 1);
    }

    public function test_flujo_completo_de_fila_salida_y_volver(): void
    {
        // 1. Registrar varios clientes (con y sin servicio)
        $this->postJson('/admin/incrementar', ['nombre' => 'Carlos', 'servicio' => 'Corte + Barba'])->assertStatus(201);
        $this->travel(4)->seconds();
        $this->postJson('/admin/incrementar', ['nombre' => 'José'])->assertStatus(201);
        $this->travel(4)->seconds();
        $this->postJson('/admin/incrementar', ['nombre' => 'Andrés', 'servicio' => 'Degradado'])->assertStatus(201);
        $this->travel(4)->seconds();
        $this->postJson('/admin/incrementar', ['nombre' => 'Miguel'])->assertStatus(201);

        $this->getJson('/api/contador')->assertStatus(200)->assertJson(['cantidad' => 4]);

        $carlos = ClienteBarberia::where('nombre', 'Carlos')->firstOrFail();
        $fechaOriginal = $carlos->fecha->toDateString();
        $horaEntradaOriginal = $carlos->hora_entrada;

        $this->assertNull($carlos->hora_salida);
        $this->assertSame(1, $carlos->posicion);
        $this->assertSame('Corte + Barba', $carlos->servicio);

        // 2. Atender al primer cliente (Carlos)
        $resSalida = $this->postJson('/admin/decrementar')->assertStatus(200);
        $resSalida->assertJson([
            'success'      => true,
            'cantidad'     => 3,
            'puede_volver' => true,
        ]);

        // Verificar que Carlos no se eliminó y conserva historial
        $carlos->refresh();
        $this->assertSame(ClienteBarberia::ESTADO_ATENDIDO, $carlos->estado);
        $this->assertNotNull($carlos->hora_salida);
        $this->assertNull($carlos->posicion);

        // Verificar que José pasó a posición 1
        $jose = ClienteBarberia::where('nombre', 'José')->firstOrFail();
        $this->assertSame(1, $jose->posicion);
        $this->assertSame(2, ClienteBarberia::where('nombre', 'Andrés')->value('posicion'));
        $this->assertSame(3, ClienteBarberia::where('nombre', 'Miguel')->value('posicion'));

        $this->getJson('/api/contador')->assertStatus(200)->assertJson(['cantidad' => 3]);
        $this->assertSame(3, ContadorClientes::instancia()->cantidad);

        // 3. Deshacer salida ("Volver")
        $resVolver = $this->postJson('/admin/volver')->assertStatus(200);
        $resVolver->assertJson([
            'success'      => true,
            'cantidad'     => 4,
            'puede_volver' => false,
        ]);

        // Verificar que se recuperó el registro original sin alterar fecha, hora_entrada ni servicio
        $carlos->refresh();
        $this->assertSame(ClienteBarberia::ESTADO_EN_ESPERA, $carlos->estado);
        $this->assertNull($carlos->hora_salida);
        $this->assertSame(1, $carlos->posicion);
        $this->assertSame($fechaOriginal, $carlos->fecha->toDateString());
        $this->assertSame($horaEntradaOriginal, $carlos->hora_entrada);
        $this->assertSame('Corte + Barba', $carlos->servicio);

        // Verificar que José volvió a posición 2
        $this->assertSame(2, $jose->fresh()->posicion);
        $this->getJson('/api/contador')->assertStatus(200)->assertJson(['cantidad' => 4]);

        // 4. Evitar deshacer dos veces la misma salida
        $this->postJson('/admin/volver')->assertStatus(422)->assertJson(['success' => false]);
        $this->assertSame(4, ClienteBarberia::enEspera()->count());
    }

    public function test_salida_con_fila_vacia_retorna_error_controlado(): void
    {
        $this->postJson('/admin/decrementar')
            ->assertStatus(422)
            ->assertJson([
                'success'  => false,
                'cantidad' => 0,
            ]);

        $this->getJson('/api/contador')->assertStatus(200)->assertJson(['cantidad' => 0]);
    }
}
