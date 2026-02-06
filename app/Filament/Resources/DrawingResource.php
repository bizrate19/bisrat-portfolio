<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DrawingResource\Pages;
use App\Models\Drawing;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
// Components
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class DrawingResource extends Resource
{
    protected static ?string $model = Drawing::class;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Artwork Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),

                        Select::make('category')
                            ->options([
                                'Pen' => 'Pen',
                                'Pencil' => 'Pencil',
                                'Paint' => 'Paint',
                            ])
                            ->required(),

                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),

                        FileUpload::make('images')
                            ->label('Images')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->appendFiles() // Helpful for adding more later
                            ->panelLayout('grid')
                            ->imageEditor() // Optional: allows you to crop
                            ->directory('drawings')
                            ->disk('public')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp']) // Explicitly allow these types
                            ->required(),

                        TextInput::make('price')
                            ->numeric()
                            ->prefix('$'),

                        DatePicker::make('created_date')
                            ->label('Date Created')
                            ->default(now()),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Fix: Correctly grab the first image from the array for the preview
                ImageColumn::make('images')
                    ->label('Preview')
                    ->stacked()
                    ->limit(3)
                    ->circular(),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pen' => 'info',
                        'Pencil' => 'success',
                        'Paint' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('created_date')
                    ->label('Date')
                    ->date('M d, Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Pen' => 'Pen',
                        'Pencil' => 'Pencil',
                        'Paint' => 'Paint',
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
            'index' => Pages\ListDrawings::route('/'),
            'create' => Pages\CreateDrawing::route('/create'),
            'edit' => Pages\EditDrawing::route('/{record}/edit'),
        ];
    }
}
