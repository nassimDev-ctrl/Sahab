<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PromoCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promocodes = PromoCode::orderByDesc('created_at')->get();

        return view('admin.promoCodes.list', compact('promocodes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $promoCode = new PromoCode();
            $promoCode->code = $request->code;
            $promoCode->discount = $request->discount;

            if ($request->status)
                $promoCode->is_active = $request->status;
            else
                $promoCode->is_active = 0;
            $promoCode->save();
            return response()->json(['message' => 'Promo code added successfully'], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PromoCode $promocode)
    {
        try {
            $promocode->code = $request->code;
            $promocode->discount = $request->discount;
            if ($request->status)
                $promocode->is_active = $request->status;
            else
                $promocode->is_active = 0;
            $promocode->save();
            return response()->json(['message' => 'Promo code updated successfully'], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
    public function updateStatus(Request $request, PromoCode $promocode)
    {
        $status = $request->query('status');
        $promocode->is_active = $status;
        $promocode->save();

        return response()->json(['message' => 'promocode status updated successfully'], Response::HTTP_OK);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PromoCode $promocode)
    {
        try {
            $promocode->delete();
            return response()->json(['message' => 'Promo code deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
}
