<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Designation;

class DesignationController extends Controller
{
    // Load Blade View
    public function designation()
    {
       
        return view('backend/designation');
    }

    // Return JSON List for DataTable
    public function list()
    {
        $data = Designation::orderBy('id', 'desc')->get();

        $result = [];

        foreach ($data as $row) {
            $result[] = [
                "id" => $row->id,
                "designation" => $row->designation,
                "action" => '<button class="btn btn-sm btn-info edit-designation" data-id="'.$row->id.'">
                <i class="bi bi-pencil"></i>
                </button>',
            ];
        }

        return response()->json([
            "data" => $result
        ]);
    }

    // Store New Designation
    public function store(Request $request)
    {
        if (!$request->designation) {
            return response()->json(["status" => 0, "msg" => "Designation field required"]);
        }

        Designation::create([
            "designation" => $request->designation,
            "created_at" => now(),
        ]);

        return response()->json(["status" => 1, "msg" => "Designation added successfully"]);
    }

    // Load Edit Data
    public function edit(Request $request)
    {
        $data = Designation::find($request->id);

        if (!$data) {
            return response()->json(["status" => 0, "msg" => "Data not found"]);
        }

        return response()->json([
            "status" => 1,
            "data" => $data
        ]);
    }

    // Update Data
    public function update(Request $request)
    {
        $data = Designation::find($request->id);

        if (!$data) {
            return response()->json(["status" => 0, "msg" => "Data not found"]);
        }

        $data->designation = $request->designation;
        $data->updated_at = now();
        $data->save();

        return response()->json(["status" => 1, "msg" => "Designation updated"]);
    }
}
