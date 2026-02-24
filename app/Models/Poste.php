<?php

namespace App\Models;

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

class Poste
{
    private $collection;

    public function __construct()
    {
        $client = new Client(env('MONGO_DSN'));
        $db = $client->selectDatabase(env('MONGO_DB'));
        $this->collection = $db->selectCollection('postes');
    }

    public function all(): array
    {
        $data = [];

        foreach ($this->collection->find([]) as $p) {
            $data[] = [
                '_id' => (string) $p->_id,
                'title' => $p->title ?? '',
                'departmentId' => isset($p->departmentId)
                    ? (string) $p->departmentId
                    : null,
                'price' => $p->price ?? 0,
                'active' => $p->active ?? true,
            ];
        }

        return $data;
    }

    public function create(array $data)
    {
        return $this->collection->insertOne([
            'title' => $data['title'],
            'departmentId' => new ObjectId($data['departmentId']),
            'price' => (float) $data['price'],
            'active' => true,
            'createdAt' => now(),
            'updatedAt' => now(),
        ]);
    }

    public function update(string $id, array $data)
    {
        return $this->collection->updateOne(
            ['_id' => new ObjectId($id)],
            [
                '$set' => [
                    'title' => $data['title'],
                    'departmentId' => new ObjectId($data['departmentId']),
                    'price' => (float) $data['price'],
                    'updatedAt' => now(),
                ]
            ]
        );
    }

    public function delete(string $id)
    {
        return $this->collection->deleteOne([
            '_id' => new ObjectId($id)
        ]);
    }

    public function setActive(string $id, bool $active)
    {
        return $this->collection->updateOne(
            ['_id' => new ObjectId($id)],
            [
                '$set' => [
                    'active' => $active,
                    'updatedAt' => now(),
                ]
            ]
        );
    }
}
