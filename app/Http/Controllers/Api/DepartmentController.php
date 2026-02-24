<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        return response()->json((new Department())->all());
    }

    public function store(Request $request)
    {
        return response()->json(
            (new Department())->create($request->all())
        );
    }

    public function update(Request $request, $id)
    {
        (new Department())->update($id, $request->all());
        return response()->json(['success' => true]);
    }

    public function toggle($id)
    {
        (new Department())->toggle($id);
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        (new Department())->delete($id);
        return response()->json(['success' => true]);
    }
}
