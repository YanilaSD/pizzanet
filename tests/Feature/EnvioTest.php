<?php

use App\Models\Cliente;
use App\Models\Envio;
use App\Models\Privilegio;
use App\Models\Rol;
use App\Models\TipoPago;
use App\Models\User;
use App\Models\Venta;

function usuarioConPrivilegiosEnvio(): User
{
    $user = User::factory()->withoutTwoFactor()->create();

    $rol = Rol::create([
        'nombre' => 'Cajero envios '.uniqid(),
        'descripcion' => 'Prueba',
        'estado' => 1,
    ]);

    $privilegios = collect([
        ['nombre' => 'Ver envíos', 'slug' => 'ver-envios', 'descripcion' => 'Ver listado de envíos'],
        ['nombre' => 'Ver detalle envío', 'slug' => 'ver-detalle-envio', 'descripcion' => 'Ver detalle de envío'],
        ['nombre' => 'Actualizar envío', 'slug' => 'actualizar-envio', 'descripcion' => 'Marcar salida o entrega'],
        ['nombre' => 'Ver detalle venta', 'slug' => 'ver-detalle-venta', 'descripcion' => 'Ver detalle de venta'],
        ['nombre' => 'Eliminar venta', 'slug' => 'eliminar-venta', 'descripcion' => 'Eliminar venta'],
    ])->map(function (array $privilegio) {
        return Privilegio::firstOrCreate(
            ['slug' => $privilegio['slug']],
            [...$privilegio, 'estado' => 1]
        );
    });

    $rol->privilegios()->sync($privilegios->pluck('id'));
    $user->roles()->sync([$rol->id]);

    return $user;
}

function crearVentaConEnvio(User $user): Envio
{
    $cliente = Cliente::create([
        'nombre' => 'Cliente Envio',
        'ci' => (string) fake()->unique()->numerify('#######'),
        'celular' => (string) fake()->unique()->numerify('7#######'),
        'correo' => fake()->unique()->safeEmail(),
        'estado' => 1,
    ]);

    $tipoPago = TipoPago::create([
        'nombre' => 'Efectivo '.uniqid(),
        'estado' => 1,
        'activo' => 1,
    ]);

    $venta = Venta::create([
        'usuario_id' => $user->id,
        'cliente_id' => $cliente->id,
        'tipo_pago_id' => $tipoPago->id,
        'tipo_venta' => 'envio',
        'puntos' => 4,
        'subtotal' => 40,
        'descuento' => 0,
        'total' => 50,
        'estado' => 1,
    ]);

    return Envio::create([
        'venta_id' => $venta->id,
        'costo' => 10,
        'direccion' => 'Av. Principal 100',
        'referencia' => 'Casa azul',
        'estado' => 1,
    ]);
}

test('lista y muestra el detalle de un envio', function () {
    $user = usuarioConPrivilegiosEnvio();
    $envio = crearVentaConEnvio($user);

    $this->actingAs($user)
        ->get(route('envios.index'))
        ->assertOk()
        ->assertSee('Av. Principal 100')
        ->assertSee('Pendiente');

    $this->actingAs($user)
        ->get(route('envios.show', $envio))
        ->assertOk()
        ->assertSee('Av. Principal 100')
        ->assertSee('Casa azul')
        ->assertSee('Marcar salida');
});

test('marca salida y luego entrega de un envio', function () {
    $user = usuarioConPrivilegiosEnvio();
    $envio = crearVentaConEnvio($user);

    $this->actingAs($user)
        ->post(route('envios.salida', $envio))
        ->assertRedirect(route('envios.show', $envio));

    $envio->refresh();

    expect($envio->fecha_salida)->not->toBeNull()
        ->and($envio->fecha_entrega)->toBeNull()
        ->and($envio->situacion())->toBe(Envio::SITUACION_EN_CAMINO);

    $this->actingAs($user)
        ->post(route('envios.entrega', $envio))
        ->assertRedirect(route('envios.show', $envio));

    $envio->refresh();

    expect($envio->fecha_entrega)->not->toBeNull()
        ->and($envio->situacion())->toBe(Envio::SITUACION_ENTREGADO);
});

test('no permite marcar entrega antes de la salida', function () {
    $user = usuarioConPrivilegiosEnvio();
    $envio = crearVentaConEnvio($user);

    $this->actingAs($user)
        ->post(route('envios.entrega', $envio))
        ->assertRedirect(route('envios.show', $envio));

    expect($envio->fresh()->fecha_entrega)->toBeNull();
});

test('el voucher de un envio muestra direccion y costo de envio', function () {
    $user = usuarioConPrivilegiosEnvio();
    $envio = crearVentaConEnvio($user);

    $this->actingAs($user)
        ->get(route('ventas.show', $envio->venta_id))
        ->assertOk()
        ->assertSee('Av. Principal 100')
        ->assertSee('Casa azul')
        ->assertSee('Envío:')
        ->assertSee('50,00');
});

test('al dar de baja una venta tambien se da de baja su envio', function () {
    $user = usuarioConPrivilegiosEnvio();
    $envio = crearVentaConEnvio($user);

    $this->actingAs($user)
        ->post(route('ventas.destroy', $envio->venta_id))
        ->assertRedirect(route('ventas.index'));

    expect((int) $envio->venta()->first()->estado)->toBe(0)
        ->and((int) $envio->fresh()->estado)->toBe(0);
});
