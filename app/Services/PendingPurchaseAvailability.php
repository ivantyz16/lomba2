<?php

namespace App\Services;

use App\Models\DetailPembelian;
use App\Models\StokSampah;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class PendingPurchaseAvailability
{
    /**
     * @param  EloquentCollection<int, StokSampah>  $stocks
     * @return Collection<string, float>
     */
    public function reservedQuantities(EloquentCollection $stocks): Collection
    {
        if ($stocks->isEmpty()) {
            return collect();
        }

        return DetailPembelian::query()
            ->join('pembelian', 'detail_pembelian.pembelian_id', '=', 'pembelian.id')
            ->where('pembelian.status', 'menunggu')
            ->whereIn('pembelian.bank_sampah_id', $stocks->pluck('bank_sampah_id')->unique())
            ->whereIn('detail_pembelian.kategori_sampah_id', $stocks->pluck('kategori_sampah_id')->unique())
            ->selectRaw('pembelian.bank_sampah_id, detail_pembelian.kategori_sampah_id, SUM(detail_pembelian.jumlah) as jumlah_menunggu')
            ->groupBy('pembelian.bank_sampah_id', 'detail_pembelian.kategori_sampah_id')
            ->get()
            ->mapWithKeys(fn (object $row): array => [
                $this->key((int) $row->bank_sampah_id, (int) $row->kategori_sampah_id) => (float) $row->jumlah_menunggu,
            ]);
    }

    /**
     * @param  Collection<string, float>  $reservedQuantities
     */
    public function availableQuantity(int $bankSampahId, int $kategoriSampahId, float $stockQuantity, Collection $reservedQuantities): float
    {
        $reserved = $reservedQuantities->get($this->key($bankSampahId, $kategoriSampahId), 0);

        return max(0, round($stockQuantity - (float) $reserved, 2));
    }

    private function key(int $bankSampahId, int $kategoriSampahId): string
    {
        return $bankSampahId.':'.$kategoriSampahId;
    }
}
