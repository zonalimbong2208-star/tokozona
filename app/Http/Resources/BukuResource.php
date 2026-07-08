<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'judul_buku'    => $this->judul,
            'penulis'       => $this->pengarang,
            'tahun_terbit'  => $this->tahun_terbit,
            'sinopsis'      => $this->sinopsis,
        ];
    }
}