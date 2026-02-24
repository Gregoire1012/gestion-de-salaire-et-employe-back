<?php

namespace App\Models;

use MongoDB\Client;

class Employe
{
    private $collection;

    public function __construct()
    {
        $client = new Client("mongodb://127.0.0.1:27017");
        $this->collection = $client->gestion_employes->employes;
    }

    public function all()
    {
        return $this->collection->find()->toArray();
    }

    public function create(array $data)
    {
        $this->collection->insertOne($data);
        return $data;
    }

    public function update($id, array $data)
    {
        $this->collection->updateOne(
            ['_id' => new \MongoDB\BSON\ObjectId($id)],
            ['$set' => $data]
        );
        return $data;
    }

    public function delete($id)
    {
        $this->collection->deleteOne(['_id' => new \MongoDB\BSON\ObjectId($id)]);
    }
}
