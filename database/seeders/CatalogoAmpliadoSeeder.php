<?php
namespace Database\Seeders;
use App\Models\Juego;
use Illuminate\Database\Seeder;
class CatalogoAmpliadoSeeder extends Seeder
{
    public function run(): void
    {
        $juegos = json_decode(file_get_contents(database_path('data/catalogo_ampliado.json')), true, 512, JSON_THROW_ON_ERROR);
        foreach ($juegos as $juego) {
            if (!Juego::whereRaw('LOWER(nombre) = ?', [mb_strtolower($juego['nombre'])])->where('consola', $juego['consola'])->exists()) {
                Juego::firstOrCreate(['codigo_acceso' => $juego['codigo_acceso']], $juego);
            }
        }
    }
}
