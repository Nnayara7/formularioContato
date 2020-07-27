<?php

use Illuminate\Database\Seeder;

class formularioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	$formulario = [
    		0 => ['nome' => 'Naiara',
    		'email' => 'contato@example.com',
    		'telefone' => '62999990000',
    		'mensagem' => 'teste Naiara',
    		'arquivo' => 'teste Naiara']

    	];
        DB::table('formulario')->insert($formulario);
    }
}
