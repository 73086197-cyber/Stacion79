<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Mesa;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Poblar la base de datos con datos iniciales del sistema.
     */
    public function run(): void
    {
        // ── 1. Usuarios de prueba (contraseñas cifradas via cast 'hashed') ────
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@stacion79.com',
            'password' => 'password123',   // el cast 'hashed' en User lo cifra automáticamente
            'role'     => 'admin',
            'activo'   => true,
        ]);

        User::create([
            'name'     => 'Mesero 1',
            'email'    => 'mesero@stacion79.com',
            'password' => 'password123',
            'role'     => 'mesero',
            'activo'   => true,
        ]);

        User::create([
            'name'     => 'Cocina',
            'email'    => 'cocina@stacion79.com',
            'password' => 'password123',
            'role'     => 'cocina',
            'activo'   => true,
        ]);

        // ── 2. Mesas (Mesa 1 al 12) ───────────────────────────────────────────
        for ($i = 1; $i <= 12; $i++) {
            Mesa::create([
                'numero' => (string) $i,
                'estado' => 'disponible',
            ]);
        }

        // ── 3. Categorías del menú ────────────────────────────────────────────
        $entradas     = Categoria::create(['nombre' => 'Entradas',        'descripcion' => 'Aperitivos y entradas de la casa', 'activo' => true]);
        $platosFondo  = Categoria::create(['nombre' => 'Platos de Fondo', 'descripcion' => 'Platos principales',               'activo' => true]);
        $bebidas      = Categoria::create(['nombre' => 'Bebidas',         'descripcion' => 'Bebidas frías, calientes y coctelería', 'activo' => true]);
        $postres      = Categoria::create(['nombre' => 'Postres',         'descripcion' => 'Postres y dulces',                  'activo' => true]);

        // ── 4. Productos de ejemplo ───────────────────────────────────────────

        // Entradas
        Producto::create(['categoria_id' => $entradas->id,    'nombre' => 'Tequeños con guacamole',   'descripcion' => 'Tequeños crujientes con dip de guacamole',    'precio' => 18.00, 'disponible' => true]);
        Producto::create(['categoria_id' => $entradas->id,    'nombre' => 'Papas fritas con queso',   'descripcion' => 'Papas fritas con queso cheddar derretido',    'precio' => 15.00, 'disponible' => true]);
        Producto::create(['categoria_id' => $entradas->id,    'nombre' => 'Alitas BBQ (6 uds)',       'descripcion' => 'Alitas de pollo glaseadas en salsa BBQ',      'precio' => 25.00, 'disponible' => true]);

        // Platos de Fondo
        Producto::create(['categoria_id' => $platosFondo->id, 'nombre' => 'Lomo saltado',             'descripcion' => 'Lomo fino saltado con papa y arroz',          'precio' => 38.00, 'disponible' => true]);
        Producto::create(['categoria_id' => $platosFondo->id, 'nombre' => 'Pollo a la plancha',       'descripcion' => 'Pechuga a la plancha con ensalada y papas',   'precio' => 32.00, 'disponible' => true]);
        Producto::create(['categoria_id' => $platosFondo->id, 'nombre' => 'Hamburguesa clásica',      'descripcion' => 'Hamburguesa con carne, lechuga, tomate y queso', 'precio' => 28.00, 'disponible' => true]);
        Producto::create(['categoria_id' => $platosFondo->id, 'nombre' => 'Pizza Stación 79',         'descripcion' => 'Pizza especial de la casa con ingredientes seleccionados', 'precio' => 45.00, 'disponible' => true]);

        // Bebidas
        Producto::create(['categoria_id' => $bebidas->id,     'nombre' => 'Cerveza nacional',         'descripcion' => 'Botella 620 ml',                              'precio' => 12.00, 'disponible' => true]);
        Producto::create(['categoria_id' => $bebidas->id,     'nombre' => 'Pisco sour',               'descripcion' => 'Cóctel preparado con pisco, limón y clara',   'precio' => 22.00, 'disponible' => true]);
        Producto::create(['categoria_id' => $bebidas->id,     'nombre' => 'Chicha morada',            'descripcion' => 'Vaso de chicha morada natural',                'precio' => 8.00,  'disponible' => true]);
        Producto::create(['categoria_id' => $bebidas->id,     'nombre' => 'Gaseosa personal',         'descripcion' => 'Lata 355 ml a elección',                      'precio' => 7.00,  'disponible' => true]);
        Producto::create(['categoria_id' => $bebidas->id,     'nombre' => 'Agua mineral',             'descripcion' => 'Botella 625 ml',                              'precio' => 5.00,  'disponible' => true]);

        // Postres
        Producto::create(['categoria_id' => $postres->id,     'nombre' => 'Brownie con helado',       'descripcion' => 'Brownie tibio con helado de vainilla',        'precio' => 16.00, 'disponible' => true]);
        Producto::create(['categoria_id' => $postres->id,     'nombre' => 'Cheesecake de maracuyá',   'descripcion' => 'Porción de cheesecake con coulis de maracuyá', 'precio' => 18.00, 'disponible' => true]);
    }
}
