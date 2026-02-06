<?php

namespace App\Filament\Resources;

use App\Models\SiteSetting;
use App\Filament\Resources\SiteSettingResource\Pages;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Site Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Logo Management')
                    ->description('Upload logos for light and dark themes.')
                    ->schema([
                        Select::make('key')
                            ->options([
                                'logo_light' => 'Logo Light (for dark backgrounds)',
                                'logo_dark' => 'Logo Dark (for light backgrounds)',
                            ])
                            ->required()
                            ->unique(ignoreRecord: true),

                        FileUpload::make('value')
                            ->label('Upload Logo')
                            ->image()
                            ->directory('site-logos')
                            ->visibility('public')
                            ->required(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label('Setting Key')
                    ->searchable()
                    ->sortable(),

                ImageColumn::make('value')
                    ->label('Logo Preview')
                    ->disk('public'),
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
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}

