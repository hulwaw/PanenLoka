<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResepResource\Pages;
use App\Models\Resep;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ResepResource extends Resource
{
    protected static ?string $model = Resep::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Katalog';

    protected static ?string $modelLabel = 'Resep';

    protected static ?string $pluralModelLabel = 'Resep';

    protected static ?string $recordTitleAttribute = 'judul_resep';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Detail Resep')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('id_paket')
                        ->label('Paket Menu')
                        ->relationship('paket', 'nama_paket')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->unique(table: 'resep', column: 'id_paket', ignoreRecord: true)
                        ->helperText('Satu paket menu hanya boleh memiliki satu resep.'),
                    Forms\Components\TextInput::make('judul_resep')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('estimasi_waktu')
                        ->placeholder('Contoh: 35 menit')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('durasi_timer_detik')
                        ->label('Durasi Timer')
                        ->numeric()
                        ->minValue(0)
                        ->suffix('detik')
                        ->required(),
                    Forms\Components\Textarea::make('langkah_masak')
                        ->rows(8)
                        ->required()
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('paket.nama_paket')
                    ->label('Paket Menu')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('judul_resep')
                    ->searchable(),
                Tables\Columns\TextColumn::make('estimasi_waktu')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('durasi_timer_detik')
                    ->label('Timer')
                    ->formatStateUsing(fn ($state) => floor($state / 60) . ' menit')
                    ->sortable(),
            ])
            ->defaultSort('id_resep', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('id_paket')
                    ->label('Paket Menu')
                    ->relationship('paket', 'nama_paket'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReseps::route('/'),
            'create' => Pages\CreateResep::route('/create'),
            'edit' => Pages\EditResep::route('/{record}/edit'),
        ];
    }
}
