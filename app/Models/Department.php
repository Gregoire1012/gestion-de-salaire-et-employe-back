<?php

namespace App\Models;

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

class Department
{
    private $collection;

    public function __construct()
    {
        $client = new Client(env('MONGO_DSN'));
        $db = $client->selectDatabase(env('MONGO_DB'));
        $this->collection = $db->selectCollection('departements');
    }

    public function all(): array
    {
        $data = [];
        foreach ($this->collection->find() as $d) {
            $data[] = $this->format($d);
        }
        return $data;
    }

    public function create(array $payload): array
    {
        $doc = [
            'name'   => $payload['name'],
            'note'   => $payload['note'] ?? '',
            'active' => true,
        ];

        $this->collection->insertOne($doc);
        return $doc;
    }

    public function update(string $id, array $payload): bool
    {
        $this->collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => [
                'name' => $payload['name'],
                'note' => $payload['note'] ?? ''
            ]]
        );
        return true;
    }

    public function toggle(string $id): bool
    {
        $dep = $this->collection->findOne(['_id' => new ObjectId($id)]);
        if (!$dep) return false;

        $this->collection->updateOne(
            ['_id' => $dep->_id],
            ['$set' => ['active' => !$dep->active]]
        );
        return true;
    }

    public function delete(string $id): bool
    {
        $this->collection->deleteOne(['_id' => new ObjectId($id)]);
        return true;
    }

    private function format($d): array
    {
        return [
            '_id'    => (string) $d->_id,
            'name'   => $d->name ?? '',
            'note'   => $d->note ?? '',
            'active' => $d->active ?? false,
        ];
    }
}
