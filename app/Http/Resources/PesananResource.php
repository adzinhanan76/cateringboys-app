<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesananResource extends JsonResource {
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'tanggal_acara' => $this->tanggal_acara,
            'total_harga' => $this->total_harga,
            'status_pesanan' => $this->status_pesanan,
            'detail' => $this->detailPesanan->map(function ($detail) {
                return [
                    'menu' => $detail->menu->nama_menu,
                    'jumlah' => $detail->jumlah,
                    'subtotal' => $detail->subtotal,
                ];
            }),
        ];
    }
}