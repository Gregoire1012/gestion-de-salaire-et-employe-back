<?php

namespace App\Models;

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

class Contrat
{
    private $collection;

    public function __construct()
    {
        $client = new Client(env('MONGO_DSN'));
        $db = $client->selectDatabase(env('MONGO_DB'));
        $this->collection = $db->selectCollection('contrats');
    }

    /* ================= LIST ================= */
    public function all(): array
    {
        $data = [];
        foreach ($this->collection->find() as $c) {
            $data[] = $this->format($c);
        }
        return $data;
    }

    /* ================= CREATE ================= */
    public function create(array $payload): array
    {
        $doc = [
            'name'   => $payload['name'],
            'active' => true,
        ];

        $this->collection->insertOne($doc);
        return $doc;
    }

    /* ================= UPDATE ================= */
    public function update(string $id, array $payload): bool
    {
        $this->collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => [
                'name' => $payload['name']
            ]]
        );
        return true;
    }

    /* ================= ACTIVER / DESACTIVER ================= */
    public function toggle(string $id): bool
    {
        $contrat = $this->collection->findOne([
            '_id' => new ObjectId($id)
        ]);

        if (!$contrat) {
            return false;
        }

        // Sécurisation du booléen
        $currentActive = isset($contrat->active) ? (bool) $contrat->active : false;

        $this->collection->updateOne(
            ['_id' => $contrat->_id],
            ['$set' => ['active' => !$currentActive]]
        );

        return true;
    }


    /* ================= DELETE ================= */
    public function delete(string $id): bool
    {
        $this->collection->deleteOne(['_id' => new ObjectId($id)]);
        return true;
    }

    /* ================= FORMAT ================= */
    private function format($c): array
    {
        return [
            '_id'    => (string) $c->_id,
            'name'   => $c->name ?? '',
            'active' => $c->active ?? false,
        ];
    }
}
