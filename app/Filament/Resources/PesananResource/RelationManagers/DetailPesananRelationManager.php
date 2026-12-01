<?php

namespace App\Filament\Resources\PesananResource\RelationManagers;

use App\Models\PaketMenu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DetailPesananRelationManager extends RelationManager
{
    protected static string $relationship = 'detailPesanan';

    protected static ?string $title = 'Detail Pesanan';

    protected static ?string $modelLabel = 'Item Pesanan';

    protected static ?string $recordTitleAttribute = 'id_detail';

    /** Hitung subtotal untuk tampilan form secara langsung. */
    protected static function hitungSubtotal(Get $get, Set $set): void
    {
        $harga = PaketMenu::find($get('id_paket'))?->harga_per_porsi ?? 0;
        $set('subtotal', $harga * (int) $get('jumlah_porsi'));
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('id_paket')
                ->label('Paket Menu')
                ->relationship('paket', 'nama_paket')
                ->searchable()
                ->preload()
                ->required()
                ->live()
                ->afterStateUpdated(fn (Get $get, Set $set) => self::hitungSubtotal($get, $set)),
            Forms\Components\TextInput::make('jumlah_porsi')
                ->numeric()
                ->minValue(1)
                ->default(1)
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Get $get, Set $set) => self::hitungSubtotal($get, $set)),
            Forms\Components\TextInput::make('subtotal')
                ->numeric()
                ->prefix('Rp')
                ->disabled()
                ->dehydrated(false)
                ->helperText('Otomatis: harga per porsi x jumlah porsi.'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id_detail')
            ->columns([
                Tables\Columns\TextColumn::make('paket.nama_paket')
                    ->label('Paket Menu')
                    ->searchable(),
                Tables\Columns\TextColumn::make('paket.harga_per_porsi')
                    ->label('Harga / Porsi')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('jumlah_porsi')
                    ->label('Porsi'),
                Tables\Columns\TextColumn::make('subtotal')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->summarize(
                        Tables\Columns\Summarizers\Sum::make()
                            ->label('Total')
                            ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ),
            ])
            ->headerActions([
                // subtotal dihitung di model DetailPesanan (event saving),
                // total_harga pesanan diperbarui di event saved/deleted.
                Tables\Actions\CreateAction::make()
                    ->after(fn ($livewire) => $livewire->dispatch('refreshPesananTotal')),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(fn ($livewire) => $livewire->dispatch('refreshPesananTotal')),
                Tables\Actions\DeleteAction::make()
                    ->after(fn ($livewire) => $livewire->dispatch('refreshPesananTotal')),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(fn ($livewire) => $livewire->dispatch('refreshPesananTotal')),
                ]),
            ]);
    }
}
