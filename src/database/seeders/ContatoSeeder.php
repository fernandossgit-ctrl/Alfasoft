<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contato;

class ContatoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Contato::create([
            'nome'    => 'Adriano Silva', // > 5 caracteres
            'contato' => '912345678',     // 9 dígitos
            'email'   => 'adriano@exemplo.com'
        ]);

        Contato::create([
            'nome'    => 'Beatriz Oliveira',
            'contato' => '988887777',
            'email'   => 'beatriz@exemplo.com'
        ]);
    }
}
