<?php

namespace App\Http\Controllers\Logic;

use App\Models\Depot;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;

class DepotController extends Controller
{
    public function index()
    {
        // $categories = Depot::distinct('category')->pluck('category');
        $categories = Category::all();
        return response()->json(array('depots' => $categories));
    }

    public function getDepotByCategpry($category)
    {
        // $depots = Depot::where('category', $category)->get();
        $depots = Depot::where('category_id', $category)->get();
        return response()->json(array('depots' => $depots));
    }

    public function addDepot(Request $request)
    {
        $atter = $request->validate([
            'scientific_name' => ['required'],
            'trade_name' => ['required'],
            'category' => ['required'],
            'manufacturer' => ['required'],
            'quantity' => ['required'],
            'expir_date' => ['required'],
            'price' => ['required'],
        ]);

        $cat = Category::where('category', $atter['category'])->first();
        if (!$cat) {
            $c = Category::create(['Category' => $atter['category']]);
            $atter['category_id'] = $c['id'];
        } else {
            $atter['category_id'] = $cat['id'];
        }
        $newAtter = Arr::except($atter, ['category']);
        $newAtter['user_id'] = auth()->user()->id;
        $depot = Depot::create($newAtter);
        return response()->json(array('depot' => $depot));
    }


    public function updateDepot(Request $request, $id)
    {
        $atter = $request->validate([
            'price'
        ]);
        $depot = Depot::where('id', $id)->first();
        $depot->update([
            'price' => $request->input('price') ?? $depot['price'],
            'scientific_name' => $request->input('scientific_name') ?? $depot['scientific_name'],
            'category' => $request->input('category') ?? $depot['category'],
            'manufacturer' => $request->input('manufacturer') ?? $depot['manufacturer'],
            'quantity' => $request->input('quantity') ?? $depot['quantity'],
            'expir_date' => $request->input('expir_date') ?? $depot['expir_date'],
        ]);

        return response()->json([
            'message' => $depot,
        ]);
    }

    public function deleteDepot($id)
    {
        $depot = Depot::where('id', $id)->first();
        return response()->json([
            'message' => $depot->delete(),
        ]);
    }
}
