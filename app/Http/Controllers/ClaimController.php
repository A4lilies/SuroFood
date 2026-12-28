<?php
namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClaimController extends Controller
{
    public function catalogUmum(Request $request)
    {
        $query = FoodItem::where('offer_type', 'diskon')->where('stock', '>', 0);
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }
        return view('umum.index', ['pageTitle' => 'Jelajah Paket', 'foods' => $query->get()]);
    }

    public function catalogKomunitas(Request $request)
    {
        $query = FoodItem::where('offer_type', 'donasi')->where('stock', '>', 0);
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }
        return view('komunitas.index', ['pageTitle' => 'Donasi Tersedia', 'foods' => $query->get()]);
    }

    public function store(Request $request, FoodItem $food)
    {
        $data = $request->validate([
            'quantity' => "required|integer|min:1|max:{$food->stock}",
            'pickup_time' => 'nullable|string',
        ]);

        $prefix = $food->offer_type === 'donasi' ? 'SF-DONASI-' : 'SF-UMUM-';
        $code = $prefix . strtoupper(Str::random(4));

        $claim = Claim::create([
            'claim_code' => $code,
            'food_item_id' => $food->id,
            'user_id' => Auth::id(),
            'quantity' => $data['quantity'],
            'total_price' => $food->offer_type === 'donasi' ? 0 : ($food->discount_price * $data['quantity']),
            'pickup_time' => $data['pickup_time'] ?? $food->pickup_window,
            'status' => 'menunggu',
        ]);

        $food->decrement('stock', $data['quantity']);
        return redirect()->route('claims.show', $claim)->with('success', 'Klaim berhasil dibuat!');
    }

    public function show(Claim $claim)
    {
        $claim->load(['foodItem.mitra', 'claimer']);
        $waMessage = urlencode("Halo {$claim->foodItem->mitra->name}, kami dari {$claim->claimer->name} baru saja mengklaim donasi {$claim->foodItem->name} sebanyak {$claim->quantity} porsi melalui SuroFood dengan Kode Klaim: {$claim->claim_code}.");
        $waUrl = "https://wa.me/{$claim->foodItem->mitra->whatsapp}?text={$waMessage}";

        return view('claims.show', [
            'pageTitle' => 'Bukti Klaim',
            'claim' => $claim,
            'waUrl' => $waUrl,
        ]);
    }

    public function myClaims()
    {
        $claims = Claim::with('foodItem')->where('user_id', Auth::id())->latest()->get();
        return view('claims.my', ['pageTitle' => 'Bukti Pengambilan', 'claims' => $claims]);
    }

    public function mitraClaims()
    {
        return view('mitra.claims.index', ['pageTitle' => 'Klaim Masuk']);
    }

    // Endpoint DataTables Server-Side (Modul 15)
    public function getData(Request $request)
    {
        $claims = Claim::with(['foodItem', 'claimer'])
            ->whereHas('foodItem', fn($q) => $q->where('user_id', Auth::id()));

        if ($request->ajax()) {
            return datatables()->of($claims)
                ->addIndexColumn()
                ->addColumn('pengklaim', fn($row) => $row->claimer->name . ' (' . ucfirst($row->claimer->role) . ')')
                ->addColumn('menu', fn($row) => $row->foodItem->name)
                ->addColumn('status_badge', fn($row) => $row->status === 'selesai'
                    ? '<span class="badge bg-success">Selesai</span>'
                    : '<span class="badge bg-warning text-dark">Menunggu</span>')
                ->rawColumns(['status_badge'])
                ->toJson();
        }
    }
}
