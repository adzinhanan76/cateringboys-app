<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource {
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'nama_menu' => $this->nama_menu,
            'deskripsi' => $this->deskripsi,
            'harga' => $this->harga,
            'gambar' => $this->gambar ? asset('storage/' . $this->gambar) : null,
            'kategori' => $this->kategori->nama_kategori,
        ];
    }
}