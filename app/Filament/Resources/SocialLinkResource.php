<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialLinkResource\Pages;
use App\Models\SocialLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// Component Imports
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;

    protected static ?string $navigationIcon = 'heroicon-o-share';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Using Section instead of deprecated Card
                Section::make('Platform Configuration')
                    ->description('Set up your social link and paste the SVG icon code.')
                    ->schema([
                        TextInput::make('platform')
                            ->required()
                            ->placeholder('e.g., Telegram'),

                        TextInput::make('url')
                            ->label('Profile URL')
                            ->url()
                            ->required()
                            ->placeholder('https://...'),

                        // Added the icon field back as requested
                        Textarea::make('icon')
                            ->label('SVG Icon Code')
                            ->helperText('Paste the <svg>...</svg> code here')
                            ->required()
                            ->rows(5),

                        Toggle::make('is_active')
                            ->label('Visible on Website')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('platform')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('url')
                    ->limit(30),

                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Status'),

                TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                // These allow you to Modify and Delete
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->reorderable('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSocialLinks::route('/'),
            'create' => Pages\CreateSocialLink::route('/create'),
            'edit' => Pages\EditSocialLink::route('/{record}/edit'),
        ];
    }
}
