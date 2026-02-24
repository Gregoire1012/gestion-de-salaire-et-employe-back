<?php
namespace App\Models;

use MongoDB\Client;

class Salaire 
{
    protected $connection = 'mongodb';
    protected $collection = 'salaires';
    protected $fillable = [
        'employe', 'salaireBase', 'heureSup', 'absences', 
        'bonus', 'primes', 'avance', 'deductions', 'cotisations', 'mois', 'net'
    ];

        public function delete($id)
    {
        $this->collection->deleteOne(['_id' => new \MongoDB\BSON\ObjectId($id)]);
    }
}
