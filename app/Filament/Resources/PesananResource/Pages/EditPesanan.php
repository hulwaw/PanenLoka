<?php

namespace App\Filament\Resources\PesananResource\Pages;

use App\Filament\Resources\PesananResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Livewire\Attributes\On;

class EditPesanan extends EditRecord
{
    protected static string $resource = PesananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Dipanggil oleh DetailPesananRelationManager setiap detail ditambah/diubah/dihapus,
     * supaya field total_harga di form langsung menampilkan angka terbaru.
     */
    #[On('refreshPesananTotal')]
    public function refreshTotal(): void
    {
        $this->getRecord()->refresh();
        $this->refreshFormData(['total_harga']);
    }
}
