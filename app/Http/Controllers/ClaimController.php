<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class ClaimController extends Controller
{
    public function catalogUmum(Request $request)
    {
        return $this->renderCatalog(
            request: $request,
            offerType: 'discount',
            viewName: 'umum.index',
            pageTitle: 'Jelajah Paket'
        );
    }

    public function catalogKomunitas(Request $request)
    {
        return $this->renderCatalog(
            request: $request,
            offerType: 'donation',
            viewName: 'komunitas.index',
            pageTitle: 'Donasi Tersedia'
        );
    }

    public function store(Request $request, FoodItem $food)
    {
        $role = Auth::user()?->role;

        if ($role === 'mitra') {
            return back()->with('error', 'Akun Mitra Kuliner tidak dapat mengklaim makanan.');
        }

        if ($role === 'komunitas' && $food->offer_type !== 'donation') {
            return back()->with('error', 'Akun Komunitas hanya dapat mengklaim paket donasi.');
        }

        if ($role === 'umum' && $food->offer_type !== 'discount') {
            return back()->with('error', 'Akun Masyarakat Umum hanya dapat mengklaim paket diskon.');
        }

        if ($food->status !== 'available' || $food->stock < 1) {
            return back()->with('error', 'Maaf, stok makanan ini sudah habis atau tidak tersedia.');
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . (int) $food->stock],
            'pickup_time' => ['nullable', 'date'],
        ], [
            'quantity.max' => 'Jumlah porsi melebihi stok tersedia (:max porsi).',
            'pickup_time.date' => 'Format jadwal pengambilan tidak valid.',
        ]);

        $claim = DB::transaction(function () use ($data, $food) {
            $lockedFood = FoodItem::query()
                ->whereKey($food->id)
                ->lockForUpdate()
                ->firstOrFail();

            $qty = (int) $data['quantity'];

            if ($lockedFood->status !== 'available' || $lockedFood->stock < $qty) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi. Sisa stok saat ini: ' . max(0, (int) $lockedFood->stock) . ' porsi.',
                ]);
            }

            $prefix = $lockedFood->offer_type === 'donation' ? 'SF-DONASI-' : 'SF-UMUM-';
            $code = $this->generateUniqueClaimCode($prefix);

            $unitPrice = max(0, (int) ($lockedFood->discount_price ?? 0));
            $totalPrice = $lockedFood->offer_type === 'donation' ? 0 : ($unitPrice * $qty);
            $pickupTime = ! empty($data['pickup_time']) ? Carbon::parse($data['pickup_time']) : null;

            $claim = Claim::create([
                'claim_code' => $code,
                'food_item_id' => $lockedFood->id,
                'user_id' => Auth::id(),
                'quantity' => $qty,
                'total_price' => $totalPrice,
                'pickup_time' => $pickupTime,
                'status' => 'menunggu',
            ]);

            $remainingStock = (int) $lockedFood->stock - $qty;
            $lockedFood->update([
                'stock' => max(0, $remainingStock),
                'status' => $remainingStock <= 0 ? 'claimed' : $lockedFood->status,
            ]);

            return $claim;
        });

        return redirect()
            ->route('claims.show', $claim)
            ->with('success', 'Klaim berhasil dibuat!');
    }

    public function show(Claim $claim)
    {
        $claim->load(['foodItem.mitra', 'claimer']);

        abort_unless(
            $claim->user_id === Auth::id() || $claim->foodItem?->user_id === Auth::id(),
            403
        );

        $mitraName = $claim->foodItem?->mitra?->name ?? 'Mitra';
        $claimerName = $claim->claimer?->name ?? 'Pengklaim';
        $foodName = $claim->foodItem?->name ?? 'Paket Makanan';
        $offerLabel = $claim->foodItem?->offer_type === 'donation' ? 'donasi' : 'paket';
        $whatsapp = $this->formatWhatsappNumber($claim->foodItem?->mitra?->whatsapp);

        $waMessage = urlencode(
            "Halo {$mitraName}, saya/kami dari {$claimerName} baru saja mengklaim {$offerLabel} {$foodName} sebanyak {$claim->quantity} porsi melalui SuroFood dengan Kode Klaim: {$claim->claim_code}."
        );

        $waUrl = $whatsapp !== null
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
            ->with('foodItem.mitra')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('claims.my', [
            'pageTitle' => Auth::user()?->role === 'komunitas' ? 'Bukti Klaim' : 'Bukti Pengambilan',
            'claims' => $claims,
        ]);
    }

    public function mitraClaims()
    {
        abort_unless(Auth::user()?->role === 'mitra', 403);

        return view('mitra.claims.index', [
            'pageTitle' => 'Klaim Masuk',
        ]);
    }

    // Endpoint DataTables Server-Side (Modul 15)
    public function getData(Request $request)
    {
        abort_unless($request->ajax(), 404);
        abort_unless(Auth::user()?->role === 'mitra', 403);

        $claims = Claim::query()
            ->select('claims.*')
            ->with(['foodItem', 'claimer'])
            ->whereHas('foodItem', fn ($q) => $q->where('user_id', Auth::id()))
            ->latest('claims.created_at');

        return DataTables::eloquent($claims)
            ->addIndexColumn()
            ->addColumn('pengklaim', function (Claim $row) {
                $name = e($row->claimer?->name ?? '-');
                $role = e(ucfirst((string) ($row->claimer?->role ?? 'user')));

                return "{$name} ({$role})";
            })
            ->addColumn('menu', fn (Claim $row) => e($row->foodItem?->name ?? '-'))
            ->addColumn('total_price_formatted', fn (Claim $row) => (int) $row->total_price === 0
                ? 'Gratis (Donasi)'
                : 'Rp ' . number_format((int) $row->total_price, 0, ',', '.'))
            ->addColumn('pickup_time_formatted', fn (Claim $row) => $row->pickup_time?->format('d M Y H:i') ?? '-')
            ->addColumn('status_badge', function (Claim $row) {
                return match ($row->status) {
                    'selesai', 'picked_up' => '<span class="badge bg-success">Selesai</span>',
                    'cancelled' => '<span class="badge bg-secondary">Dibatalkan</span>',
                    default => '<span class="badge bg-warning text-dark">Menunggu</span>',
                };
            })
            ->rawColumns(['status_badge'])
            ->toJson();
    }

    private function renderCatalog(Request $request, string $offerType, string $viewName, string $pageTitle)
    {
        $baseQuery = FoodItem::query()
            ->where('offer_type', $offerType)
            ->where('status', 'available')
            ->where('stock', '>', 0);

        $districts = (clone $baseQuery)
            ->whereNotNull('district')
            ->where('district', '!=', '')
            ->distinct()
            ->orderBy('district')
            ->pluck('district');

        $query = (clone $baseQuery)->with('mitra');

        if ($request->filled('district')) {
            $query->where('district', $request->string('district')->toString());
        }

        return view($viewName, [
            'pageTitle' => $pageTitle,
            'foods' => $query->latest()->get(),
            'districts' => $districts,
            'selectedDistrict' => $request->string('district')->toString(),
        ]);
    }

    private function generateUniqueClaimCode(string $prefix): string
    {
        do {
            $code = $prefix . strtoupper(Str::random(6));
        } while (Claim::query()->where('claim_code', $code)->exists());

        return $code;
    }

    private function formatWhatsappNumber(?string $rawNumber): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $rawNumber);

        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return strlen($digits) >= 10 ? $digits : null;
    }
}
