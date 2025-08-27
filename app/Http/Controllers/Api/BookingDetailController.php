<?php

namespace App\Http\Controllers\Api;

use App\Models\BookingDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookingDetailController extends Controller
{
    public function index()
    {
        return response()->json(BookingDetail::with('booking')->get());
    }

    public function show($id)
    {
        return response()->json(BookingDetail::with('booking')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $detail = BookingDetail::create($request->all());
        return response()->json($detail, 201);
    }

    public function update(Request $request, $id)
    {
        $detail = BookingDetail::findOrFail($id);
        $detail->update($request->all());

        return response()->json($detail);
    }

    public function destroy($id)
    {
        BookingDetail::destroy($id);
        return response()->json(['message' => 'Booking detail deleted']);
    }
}
