<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Poste;
use Illuminate\Http\Request;

class PosteController extends Controller
{
    private $poste;

    public function __construct()
    {
        $this->poste = new Poste();
    }

    public function index()
    {
        return response()->json($this->poste->all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'departmentId' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $this->poste->create($request->all());

        return response()->json(['message' => 'Poste ajouté']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'departmentId' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $this->poste->update($id, $request->all());

        return response()->json(['message' => 'Poste modifié']);
    }

    public function destroy($id)
    {
        $this->poste->delete($id);
        return response()->json(['message' => 'Poste supprimé']);
    }

    public function activate($id)
    {
        $this->poste->setActive($id, true);
        return response()->json(['message' => 'Poste activé']);
    }

    public function deactivate($id)
    {
        $this->poste->setActive($id, false);
        return response()->json(['message' => 'Poste désactivé']);
    }
}
