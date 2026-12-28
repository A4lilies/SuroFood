<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ClaimController extends Controller
{
    public function catalogUmum(Request $request)
    {
        $query = FoodItem::query()
            ->where('offer_type', 'diskon')
            ->where('stock', '>', 0);

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        return view('umum.index', [
            'pageTitle' => 'Jelajah Paket',
            'foods' => $query->latest()->get(),
        ]);
    }

    public function catalogKomunitas(Request $request)
    {
        $query = FoodItem::query()
            ->where('offer_type', 'donasi')
            ->where('stock', '>', 0);

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        return view('komunitas.index', [
            'pageTitle' => 'Donasi Tersedia',
            'foods' => $query->latest()->get(),
        ]);
    }

    public function store(Request $request, FoodItem $food)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . max(1, (int) $food->stock)],
            'pickup_time' => ['nullable', 'string', 'max:255'],
        ]);

        $claim = DB::transaction(function () use ($data, $food) {
            $lockedFood = FoodItem::query()
                ->whereKey($food->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedFood->stock < $data['quantity']) {
                abort(422, 'Stok tidak mencukupi.');
            }

            $prefix = $lockedFood->offer_type === 'donasi' ? 'SF-DONASI-' : 'SF-UMUM-';
            $code = $prefix . strtoupper(Str::random(4));

            $unitPrice = (int) ($lockedFood->discount_price ?? 0);
            $totalPrice = $lockedFood->offer_type === 'donasi'
                ? 0
                : ($unitPrice * (int) $data['quantity']);

            $claim = Claim::create([
                'claim_code' => $code,
                'food_item_id' => $lockedFood->id,
                'user_id' => Auth::id(),
                'quantity' => (int) $data['quantity'],
                'total_price' => $totalPrice,
                'pickup_time' => $data['pickup_time'] ?? $lockedFood->pickup_window,
                'status' => 'menunggu',
            ]);

            $lockedFood->decrement('stock', (int) $data['quantity']);

            return $claim;
        });

        return redirect()
            ->route('claims.show', $claim)
            ->with('success', 'Klaim berhasil dibuat!');
    }

    public function show(Claim $claim)
    {
        $claim->load(['foodItem.mitra', 'claimer']);

        $mitraName = $claim->foodItem?->mitra?->name ?? 'Mitra';
        $claimerName = $claim->claimer?->name ?? 'Pengklaim';
        $foodName = $claim->foodItem?->name ?? 'Paket Makanan';
        $whatsapp = preg_replace('/\D+/', '', (string) ($claim->foodItem?->mitra?->whatsapp ?? ''));

        $waMessage = urlencode(
            "Halo {$mitraName}, kami dari {$claimerName} baru saja mengklaim {$foodName} sebanyak {$claim->quantity} porsi melalui SuroFood dengan Kode Klaim: {$claim->claim_code}."
        );

        $waUrl = $whatsapp !== ''
            ? "https://wa.me/{$whatsapp}?text={$waMessage}"
            : null;

        return view('claims.show', [
            'pageTitle' => 'Bukti Klaim',
            'claim' => $claim,
            'waUrl' => $waUrl,
        ]);
    }

    public function myClaims()
    {
        $claims = Claim::query()
            ->with('foodItem')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('claims.my', [
            'pageTitle' => 'Bukti Pengambilan',
            'claims' => $claims,
        ]);
    }

    public function mitraClaims()
    {
        return view('mitra.claims.index', [
            'pageTitle' => 'Klaim Masuk',
        ]);
    }

    // Endpoint DataTables Server-Side (Modul 15)
    public function getData(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $claims = Claim::query()
            ->with(['foodItem', 'claimer'])
            ->whereHas('foodItem', fn ($q) => $q->where('user_id', Auth::id()));

        return DataTables::of($claims)
            ->addIndexColumn()
            ->addColumn('pengklaim', function ($row) {
                $name = e($row->claimer?->name ?? '-');
                $role = e(ucfirst((string) ($row->claimer?->role ?? 'user')));
                return "{$name} ({$role})";
            })
            ->addColumn('menu', fn ($row) => e($row->foodItem?->name ?? '-'))
            ->addColumn('status_badge', fn ($row) => $row->status === 'selesai'
                ? '<span class="badge bg-success">Selesai</span>'
                : '<span class="badge bg-warning text-dark">Menunggu</span>')
            ->rawColumns(['status_badge'])
            ->toJson();
    }
}
