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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class DrawingResource extends Resource
{
    protected static ?string $model = Drawing::class;

    // Changes the icon in the Admin Sidebar
    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Image Preview
                Tables\Columns\ImageColumn::make('image')
                    ->label('Artwork')
                    ->square()
                    ->disk('public'),

                // 2. Title Column
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // 3. Category Badge
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pen' => 'info',
                        'Pencil' => 'success',
                        'Paint' => 'warning',
                        default => 'gray',
                    }),

                // 4. Description (Shortened)
                Tables\Columns\TextColumn::make('description')
                    ->limit(30)
                    ->color('gray'),

                // 5. Date Column
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->dateTime('M d, Y')
                    ->sortable(),
            ])
            ->filters([
                // Allows you to filter by category in the Admin Dashboard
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
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc'); // Newest art first
    }

    // ... (Keep the rest of your file including form() and getPages() as they are)
}
