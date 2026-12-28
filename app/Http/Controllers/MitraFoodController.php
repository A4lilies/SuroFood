<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MitraFoodController extends Controller
{
    public function index()
    {
        $foods = FoodItem::where('user_id', Auth::id())->latest()->get();

        return view('mitra.foods.index', [
            'pageTitle' => 'Daftar Unggahan',
            'foods' => $foods,
        ]);
    }

    public function create()
    {
        return redirect()->route('mitra.foods.index');
    }

public function store(Request $request)
    {
        $data = $request->validate([
            'offer_type' => 'required|in:discount,donation',
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:80',
            'description' => 'nullable|string',
            'normal_price' => 'required|integer|min:0',
            'discount_price' => 'nullable|integer|min:0',
            'stock' => 'required|integer|min:1',
            'district' => 'required|string|max:100',
            'pickup_address' => 'required|string',
            'pickup_window' => 'required|string|max:100',
            'best_before' => 'required|date',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('foods', 'public');
        }

        $data['user_id'] = Auth::id();
        $data['discount_price'] = $data['offer_type'] === 'donation' ? 0 : ($data['discount_price'] ?? 0);

        FoodItem::create($data);

        return redirect()->route('mitra.foods.index')->with('success', 'Flash-Claim berhasil diterbitkan.');
    }

    public function show(FoodItem $food)
    {
        return redirect()->route('mitra.foods.index');
    }

    public function edit(FoodItem $food)
    {
        return redirect()->route('mitra.foods.index');
    }

    public function update(Request $request, FoodItem $food)
    {
        return redirect()->route('mitra.foods.index');
    }

    public function destroy(FoodItem $food)
    {
        if ($food->image_path) {
            Storage::disk('public')->delete($food->image_path);
        }

        $food->delete();

        return redirect()->route('mitra.foods.index')->with('success', 'Unggahan berhasil dihapus.');
    }

    public function showVerifyForm()
    {
        return view('mitra.verify', [
            'pageTitle' => 'Verifikasi Kode',
        ]);
    }

    public function verifyCode(Request $request)
    {
        $request->validate(['claim_code' => 'required|string']);

        $claim = Claim::with(['foodItem', 'claimer'])
            ->where('claim_code', strtoupper(trim($request->claim_code)))
            ->first();

        if (!$claim) {
            return back()->with('error', 'Kode voucher tidak ditemukan.');
        }

        return view('mitra.verify', [
            'pageTitle' => 'Verifikasi Kode',
            'claim' => $claim,
        ]);
    }

    public function completeClaim(Claim $claim)
    {
        $claim->update(['status' => 'selesai']);

        return redirect()->route('mitra.verify.form')->with('success', 'Pengambilan selesai! Kode telah digunakan.');
    }
}
