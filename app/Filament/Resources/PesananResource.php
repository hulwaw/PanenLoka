<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PesananResource\Pages;
use App\Filament\Resources\PesananResource\RelationManagers;
use App\Models\Pesanan;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PesananResource extends Resource
{
    protected static ?string $model = Pesanan::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Pesanan';

    protected static ?int $navigationSort = 1;

    public const STATUS = [
        'Menunggu Pembayaran' => 'Menunggu Pembayaran',
        'Menunggu Verifikasi' => 'Menunggu Verifikasi',
        'Diproses' => 'Diproses',
        'Dikirim' => 'Dikirim',
        'Selesai' => 'Selesai',
        'Dibatalkan' => 'Dibatalkan',
    ];

    public static function statusColor(string $state): string
    {
        return match ($state) {
            'Menunggu Pembayaran' => 'gray',
            'Menunggu Verifikasi' => 'warning',
            'Diproses' => 'info',
            'Dikirim' => 'primary',
            'Selesai' => 'success',
            'Dibatalkan' => 'danger',
            default => 'gray',
        };
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Pesanan')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('id_user')
                        ->label('Pelanggan')
                        ->relationship('user', 'nama')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(
                            fn ($state, Set $set) => $set('alamat_kirim', User::find($state)?->alamat)
                        ),
                    Forms\Components\DatePicker::make('tanggal_pesan')
                        ->default(now())
                        ->required(),
                    Forms\Components\TextInput::make('alamat_kirim')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('total_harga')
                        ->numeric()
                        ->prefix('Rp')
                        ->default(0)
                        ->disabled()
                        ->dehydrated(false)
                        ->helperText('Dihitung otomatis dari detail pesanan.'),
                    Forms\Components\Select::make('status_pesanan')
                        ->options(self::STATUS)
                        ->default('Menunggu Pembayaran')
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_pesanan')
                    ->label('No.')
                    ->formatStateUsing(fn ($state) => '#' . $state)
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.nama')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_pesan')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_harga')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('status_pesanan')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => self::statusColor($state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('pembayaran.status_bayar')
                    ->label('Pembayaran')
                    ->badge()
                    ->placeholder('Belum ada')
                    ->color(fn (?string $state): string => match ($state) {
                        'Terverifikasi' => 'success',
                        'Ditolak' => 'danger',
                        'Menunggu Verifikasi' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('id_pesanan', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status_pesanan')
                    ->label('Status')
                    ->options(self::STATUS),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DetailPesananRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPesanan::route('/'),
            'create' => Pages\CreatePesanan::route('/create'),
            'edit' => Pages\EditPesanan::route('/{record}/edit'),
        ];
    }
}
