<?php

namespace App\Http\Controllers;

class ReservationController extends Controller
{
    public function index()
    {
        if (! session()->has('hotel_user')) {
            return redirect()->route('login')->with('notice', 'Silakan login atau daftar dulu untuk melihat reservasi kamar.');
        }

        $reservedIds = session('reservation_cart', []);
        $rooms = collect(ProductController::rooms())
            ->whereIn('id', $reservedIds)
            ->values();
        $total = $rooms->sum('harga');
        $checkInCode = 'NGH-' . now()->format('ymd') . '-' . str_pad((string) count($reservedIds), 2, '0', STR_PAD_LEFT);

        return view('reservasi.index', compact('rooms', 'total', 'checkInCode'));
    }

    public function store(int $id)
    {
        if (! session()->has('hotel_user')) {
            return redirect()->route('login')->with('notice', 'Silakan login atau daftar dulu untuk reservasi kamar.');
        }

        $room = collect(ProductController::rooms())->firstWhere('id', $id);

        if (! $room) {
            return redirect()->route('produk.index')->with('notice', 'Kamar tidak tersedia untuk reservasi.');
        }

        $reservedIds = session('reservation_cart', []);

        if (! in_array($id, $reservedIds, true)) {
            $reservedIds[] = $id;
        }

        session()->put('reservation_cart', $reservedIds);

        return redirect()->route('reservasi.index')->with('success', 'Kamar berhasil masuk ke Reservasi Kamar.');
    }

    public function remove(int $id)
    {
        $reservedIds = collect(session('reservation_cart', []))
            ->reject(fn ($reservedId) => (int) $reservedId === $id)
            ->values()
            ->all();

        session()->put('reservation_cart', $reservedIds);

        return redirect()->route('reservasi.index')->with('success', 'Kamar dihapus dari reservasi.');
    }
}
