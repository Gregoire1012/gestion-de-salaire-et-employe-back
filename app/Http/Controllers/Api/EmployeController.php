<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use MongoDB\Client;
use MongoDB\BSON\ObjectId;

class EmployeController extends Controller
{
    protected $collection;

    public function __construct()
    {
        // Connexion MongoDB
        $client = new Client("mongodb://127.0.0.1:27017");
        $this->collection = $client->gestion_employes->employes;
    }

    public function index()
    {
        try {
            $employees = $this->collection->find()->toArray();

            // Convert _id en string pour Vue
            $employees = array_map(function($emp) {
                $emp = (array)$emp;
                $emp['id'] = (string)$emp['_id'];
                unset($emp['_id']);
                return $emp;
            }, $employees);

            return response()->json($employees, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur serveur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $this->collection->insertOne($data);
        return response()->json($data, 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $this->collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => $data]
        );
        return response()->json($data);
    }

    public function destroy($id)
    {
        $this->collection->deleteOne(['_id' => new ObjectId($id)]);
        return response()->json(['message' => 'Supprimé']);
    }
}
