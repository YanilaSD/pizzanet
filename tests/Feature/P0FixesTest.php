<?php

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Festividad;
use App\Models\Producto;
use App\Models\TipoPago;
use App\Models\User;
use App\Models\Venta;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RolPrivilegioSeeder;
use Illuminate\Support\Facades\DB;

function actingAsAdmin()
{
    test()->seed([RolPrivilegioSeeder::class, AdminSeeder::class]);

    $admin = User::where('email', 'admin@pizzeria.com')->firstOrFail();
    test()->actingAs($admin);

    return $admin;
}

test('el listado de ventas muestra la fecha real de created_at', function () {
    $admin = actingAsAdmin();

    $cliente = Cliente::create([
        'nombre' => 'Cliente Fecha',
        'ci' => '5550001',
        'celular' => '71110001',
        'correo' => 'fecha@example.com',
        'estado' => 1,
    ]);

    $tipoPago = TipoPago::create([
        'nombre' => 'Efectivo fecha',
        'estado' => 1,
        'activo' => 1,
    ]);

    $venta = Venta::create([
        'usuario_id' => $admin->id,
        'cliente_id' => $cliente->id,
        'tipo_pago_id' => $tipoPago->id,
        'puntos' => 4,
        'subtotal' => 40,
        'descuento' => 0,
        'total' => 40,
        'estado' => 1,
    ]);

    $venta->forceFill([
        'created_at' => now()->subDays(5)->setTime(14, 30),
        'updated_at' => now()->subDays(5)->setTime(14, 30),
    ])->save();

    $this->get(route('ventas.index'))
        ->assertOk()
        ->assertSee($venta->fresh()->created_at->format('d/m/Y'))
        ->assertSee('14:30')
        ->assertDontSee(now()->format('d/m/Y'));
});

test('apexcharts solo se carga en el dashboard', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertDontSee('apexcharts', false);

    actingAsAdmin();

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('apexcharts', false);

    $this->get(route('ventas.index'))
        ->assertOk()
        ->assertDontSee('apexcharts', false);
});

test('el listado de clientes calcula el saldo sin una consulta por fila', function () {
    actingAsAdmin();

    foreach (range(1, 5) as $i) {
        Cliente::create([
            'nombre' => 'Cliente '.$i,
            'ci' => '600000'.$i,
            'celular' => '7222000'.$i,
            'correo' => "cliente{$i}@example.com",
            'estado' => 1,
        ]);
    }

    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->get(route('clientes.index'))->assertOk();

    $saldoQueries = collect(DB::getQueryLog())
        ->filter(fn (array $query) => str_contains(strtolower($query['query']), 'puntos'));

    expect($saldoQueries->count())->toBeLessThanOrEqual(2);
});

test('la busqueda de productos no incluye productos dados de baja', function () {
    actingAsAdmin();

    $categoria = Categoria::create([
        'nombre' => 'Pizzas busqueda',
        'descripcion' => 'Prueba',
        'estado' => 1,
    ]);

    Producto::create([
        'categoria_id' => $categoria->id,
        'nombre' => 'Pizza Activa Busqueda',
        'descripcion' => 'Disponible',
        'precio' => 40,
        'estado' => 1,
    ]);

    Producto::create([
        'categoria_id' => $categoria->id,
        'nombre' => 'Pizza Baja Busqueda',
        'descripcion' => 'Pizza Activa Busqueda dada de baja',
        'precio' => 35,
        'estado' => 0,
    ]);

    $this->get(route('productos.index', ['search' => 'Pizza']))
        ->assertOk()
        ->assertSee('Pizza Activa Busqueda')
        ->assertDontSee('Pizza Baja Busqueda');
});

test('la busqueda de festividades no incluye festividades dadas de baja', function () {
    actingAsAdmin();

    Festividad::create([
        'nombre' => 'Navidad Activa',
        'descripcion' => 'Vigente',
        'estado' => 1,
    ]);

    Festividad::create([
        'nombre' => 'Navidad Baja',
        'descripcion' => 'Navidad Activa dada de baja',
        'estado' => 0,
    ]);

    $this->get(route('festividades.index', ['search' => 'Navidad']))
        ->assertOk()
        ->assertSee('Navidad Activa')
        ->assertDontSee('Navidad Baja');
});

test('las bajas y toggles ya no aceptan GET', function () {
    actingAsAdmin();

    $cliente = Cliente::create([
        'nombre' => 'Cliente Destroy',
        'ci' => '7770001',
        'celular' => '73330001',
        'correo' => 'destroy@example.com',
        'estado' => 1,
    ]);

    $this->get(route('clientes.destroy', $cliente))->assertStatus(405);
    $this->get(route('usuarios.reset', User::where('email', 'cajero@pizzeria.com')->first()))->assertStatus(405);
});

test('la baja de cliente funciona por POST', function () {
    actingAsAdmin();

    $cliente = Cliente::create([
        'nombre' => 'Cliente Baja Post',
        'ci' => '7770002',
        'celular' => '73330002',
        'correo' => 'bajapost@example.com',
        'estado' => 1,
    ]);

    $this->post(route('clientes.destroy', $cliente))
        ->assertRedirect(route('clientes.index'));

    expect($cliente->fresh()->estado)->toBe(0);
});

test('el portal exige CI y celular', function () {
    Cliente::create([
        'nombre' => 'Cliente Portal',
        'ci' => '8880001',
        'celular' => '74440001',
        'correo' => 'portal2@example.com',
        'estado' => 1,
    ]);

    $this->from(route('cliente.portal'))
        ->post(route('clientes.search'), ['ci' => '8880001'])
        ->assertRedirect(route('cliente.portal'))
        ->assertSessionHasErrors('celular');

    $this->from(route('cliente.portal'))
        ->post(route('clientes.search'), [
            'ci' => '8880001',
            'celular' => '70000000',
        ])
        ->assertRedirect(route('cliente.portal'))
        ->assertSessionHasErrors('ci');

    $this->post(route('clientes.search'), [
        'ci' => '8880001',
        'celular' => '74440001',
    ])->assertRedirect(route('cliente.portal'));

    $this->get(route('cliente.portal'))
        ->assertOk()
        ->assertSee('Puntos disponibles');
});

test('el portal rechaza al cliente anonimo', function () {
    Cliente::create([
        'nombre' => 'Sin nombre',
        'ci' => config('app.ci_anonimo'),
        'celular' => config('app.ci_anonimo'),
        'estado' => 1,
    ]);

    $this->from(route('cliente.portal'))
        ->post(route('clientes.search'), [
            'ci' => config('app.ci_anonimo'),
            'celular' => config('app.ci_anonimo'),
        ])
        ->assertRedirect(route('cliente.portal'))
        ->assertSessionHasErrors('ci');
});
