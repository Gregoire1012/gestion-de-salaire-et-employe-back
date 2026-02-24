<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contrat;
use Illuminate\Http\Request;

class ContratController extends Controller
{
    public function index()
    {
        return response()->json(
            (new Contrat())->all()
        );
    }

    public function store(Request $request)
    {
        return response()->json(
            (new Contrat())->create($request->all())
        );
    }

    public function update(Request $request, $id)
    {
        (new Contrat())->update($id, $request->all());
        return response()->json(['success' => true]);
    }

    public function toggle($id)
    {
        (new Contrat())->toggle($id);
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        (new Contrat())->delete($id);
        return response()->json(['success' => true]);
    }
}
