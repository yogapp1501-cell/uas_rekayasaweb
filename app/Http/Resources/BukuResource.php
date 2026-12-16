<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'isbn' => $this->isbn,
            'judul' => $this->judul,
            'penulis' => $this->penulis,
            'kategori' => $this->whenLoaded('kategori', fn () => [
                'id' => $this->kategori->id,
                'nama' => $this->kategori->nama,
            ]),
            'penerbit' => $this->whenLoaded('penerbit', fn () => [
                'id' => $this->penerbit->id,
                'nama' => $this->penerbit->nama,
            ]),
            'tahun_terbit' => $this->tahun_terbit,
            'bahasa' => $this->bahasa,
            'stok' => $this->stok,
            'sampul_url' => $this->sampul ? asset('storage/'.$this->sampul) : null,
            'deskripsi' => $this->deskripsi,
        ];
    }
}
