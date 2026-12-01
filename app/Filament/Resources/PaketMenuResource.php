<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaketMenuResource\Pages;
use App\Models\PaketMenu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaketMenuResource extends Resource
{
    protected static ?string $model = PaketMenu::class;

    protected static ?string $navigationIcon = 'heroicon-o-cake';

    protected static ?string $navigationGroup = 'Katalog';

    protected static ?string $modelLabel = 'Paket Menu';

    protected static ?string $pluralModelLabel = 'Paket Menu';

    protected static ?string $recordTitleAttribute = 'nama_paket';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Paket')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('nama_paket')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('jenis')
                        ->options([
                            'Diet' => 'Diet',
                            'Bulking' => 'Bulking',
                            'Keto' => 'Keto',
                            'Harian' => 'Harian',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('harga_per_porsi')
                        ->numeric()
                        ->prefix('Rp')
                        ->minValue(0)
                        ->required(),
                    Forms\Components\TextInput::make('stok_porsi')
                        ->numeric()
                        ->minValue(0)
                        ->suffix('porsi')
                        ->default(0)
                        ->required(),
                    Forms\Components\Textarea::make('deskripsi_isi')
                        ->label('Deskripsi Isi Menu')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('foto_menu')
                        ->label('Foto Menu')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('foto-menu')
                        ->visibility('public')
                        ->maxSize(2048)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto_menu')
                    ->label('Foto')
                    ->disk('public')
                    ->square(),
                Tables\Columns\TextColumn::make('nama_paket')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Diet' => 'success',
                        'Bulking' => 'danger',
                        'Keto' => 'warning',
                        default => 'info',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('harga_per_porsi')
                    ->label('Harga / Porsi')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('stok_porsi')
                    ->label('Stok')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state < 20 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id_paket', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('jenis')
                    ->options([
                        'Diet' => 'Diet',
                        'Bulking' => 'Bulking',
                        'Keto' => 'Keto',
                        'Harian' => 'Harian',
                    ]),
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
            'index' => Pages\ListPaketMenus::route('/'),
            'create' => Pages\CreatePaketMenu::route('/create'),
            'edit' => Pages\EditPaketMenu::route('/{record}/edit'),
        ];
    }
}
