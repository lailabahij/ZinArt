<?php

namespace Database\Seeders;

use App\Models\Annance;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class stagaire extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Annance::create([
            'titre'=>'Module',
        ]);
    }
    //commande pour lancer les seeder en base de données
    //php artisan db:seed
    //php artisan db: seed --class=stagiare
}
