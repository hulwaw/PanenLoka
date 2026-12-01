<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PembayaranResource\Pages;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PembayaranResource extends Resource
{
    protected static ?string $model = Pembayaran::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $modelLabel = 'Pembayaran';

    protected static ?string $pluralModelLabel = 'Pembayaran';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Pembayaran')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('id_pesanan')
                        ->label('Pesanan')
                        ->relationship('pesanan', 'id_pesanan')
                        ->getOptionLabelFromRecordUsing(
                            fn (Pesanan $record) => "Pesanan #{$record->id_pesanan} - {$record->user?->nama}"
                        )
                        ->preload()
                        ->required()
                        ->unique(table: 'pembayaran', column: 'id_pesanan', ignoreRecord: true)
                        ->helperText('Satu pesanan hanya memiliki satu pembayaran.'),
                    Forms\Components\TextInput::make('metode_bayar')
                        ->placeholder('Contoh: Transfer BCA, QRIS')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('status_bayar')
                        ->options([
                            'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                            'Terverifikasi' => 'Terverifikasi',
                            'Ditolak' => 'Ditolak',
                        ])
                        ->default('Menunggu Verifikasi')
                        ->required(),
                    Forms\Components\DateTimePicker::make('waktu_bayar'),
                    Forms\Components\FileUpload::make('bukti_transfer')
                        ->label('Bukti Transfer')
                        ->image()
                        ->disk('public')
                        ->directory('bukti-transfer')
                        ->visibility('public')
                        ->openable()
                        ->downloadable()
                        ->maxSize(4096)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_pesanan')
                    ->label('Pesanan')
                    ->formatStateUsing(fn ($state) => '#' . $state)
                    ->sortable(),
                Tables\Columns\TextColumn::make('pesanan.user.nama')
                    ->label('Pelanggan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pesanan.total_harga')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('metode_bayar')
                    ->label('Metode'),
                Tables\Columns\ImageColumn::make('bukti_transfer')
                    ->label('Bukti')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('status_bayar')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Terverifikasi' => 'success',
                        'Ditolak' => 'danger',
                        default => 'warning',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('waktu_bayar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('id_pembayaran', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status_bayar')
                    ->label('Status')
                    ->options([
                        'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                        'Terverifikasi' => 'Terverifikasi',
                        'Ditolak' => 'Ditolak',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('verifikasi')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Pembayaran $record) => $record->status_bayar === 'Menunggu Verifikasi')
                    ->action(function (Pembayaran $record) {
                        $record->update([
                            'status_bayar' => 'Terverifikasi',
                            'waktu_bayar' => $record->waktu_bayar ?? now(),
                        ]);
                        $record->pesanan?->update(['status_pesanan' => 'Diproses']);

                        Notification::make()
                            ->title('Pembayaran terverifikasi, pesanan diproses')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Pembayaran $record) => $record->status_bayar === 'Menunggu Verifikasi')
                    ->action(function (Pembayaran $record) {
                        $record->update(['status_bayar' => 'Ditolak']);
                        $record->pesanan?->update(['status_pesanan' => 'Menunggu Pembayaran']);

                        Notification::make()
                            ->title('Pembayaran ditolak')
                            ->danger()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPembayaran::route('/'),
            'create' => Pages\CreatePembayaran::route('/create'),
            'edit' => Pages\EditPembayaran::route('/{record}/edit'),
        ];
    }
}
