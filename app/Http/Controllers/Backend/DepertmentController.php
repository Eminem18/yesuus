<?php
namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Depertment;

class DepertmentController extends Controller
{
    // Load Blade View
    public function depertment()
    {
       
        return view('backend/depertment');
    }

    // Return JSON List for DataTable
    public function depertment_list()
    {
        $data = Depertment::orderBy('id', 'desc')->get();

        $result = [];

        foreach ($data as $row) {
            $result[] = [
                "id" => $row->id,
                "depertment" => $row->depertment,
                "action" => '<button class="btn btn-sm btn-info edit-depertment" data-id="'.$row->id.'">
                <i class="bi bi-pencil"></i>
                </button>',
            ];
        }

        return response()->json([
            "data" => $result
        ]);
    }

    // Store New Depertment
    public function depertment_store(Request $request)
    {
        if (!$request->depertment) {
            return response()->json(["status" => 0, "msg" => "Depertment field required"]);
        }

        Depertment::create([
            "depertment" => $request->depertment,
            "created_at" => now(),
        ]);

        return response()->json(["status" => 1, "msg" => "Depertment added successfully"]);
    }

    // Load Edit Data
    public function depertment_edit(Request $request)
    {
        $data = Depertment::find($request->id);

        if (!$data) {
            return response()->json(["status" => 0, "msg" => "Data not found"]);
        }

        return response()->json([
            "status" => 1,
            "data" => $data
        ]);
    }

    // Update Data
    public function depertment_update(Request $request)
    {
        $data = Depertment::find($request->id);

        if (!$data) {
            return response()->json(["status" => 0, "msg" => "Data not found"]);
        }

        $data->depertment = $request->depertment;
        $data->updated_at = now();
        $data->save();

        return response()->json(["status" => 1, "msg" => "Depertment updated"]);
    }
}