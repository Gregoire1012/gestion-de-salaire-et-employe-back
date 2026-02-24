<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use MongoDB\Client;
use MongoDB\BSON\ObjectId;

class SalaireController extends Controller
{
    protected $collection;

    public function __construct()
    {
        $client = new Client("mongodb://127.0.0.1:27017");
        $this->collection = $client->gestion_employes->salaires;
    }

    // ✅ LISTE DES SALAIRES
    public function index()
    {
        $salaires = iterator_to_array($this->collection->find());

        // Convertir _id → string pour Vue.js
        $salaires = array_map(function ($s) {
            $s['_id'] = (string) $s['_id'];
            return $s;
        }, $salaires);

        return response()->json($salaires);
    }

    // ✅ AJOUT SALAIRE
    public function store(Request $request)
    {
        $this->collection->insertOne($request->all());

        return response()->json([
            'message' => 'Salaire ajouté avec succès'
        ], 201);
    }

    // ✅ SUPPRESSION SALAIRE (🔥 IMPORTANT)
    public function destroy($id)
    {
        try {
            $result = $this->collection->deleteOne([
                '_id' => new ObjectId($id)
            ]);

            if ($result->getDeletedCount() === 0) {
                return response()->json([
                    'message' => 'Salaire introuvable'
                ], 404);
            }

            return response()->json([
                'message' => 'Salaire supprimé avec succès'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur suppression',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
