<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        return response()->json(Package::all());
    }

    public function show($id)
    {
        return response()->json(Package::with('bookings')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $package = Package::create($request->all());
        return response()->json($package, 201);
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);
        $package->update($request->all());

        return response()->json($package);
    }

    public function destroy($id)
    {
        Package::destroy($id);
        return response()->json(['message' => 'Package deleted']);
    }
}
