<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;
    protected static ?string $navigationIcon = 'heroicon-o-folder-open';
    protected static ?string $navigationGroup = 'Content Management';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->required()
                ->maxLength(200)
                ->columnSpanFull(),
            Forms\Components\Textarea::make('description')
                ->required()
                ->rows(4)
                ->columnSpanFull(),
            Forms\Components\Select::make('category')
                ->required()
                ->options([
                    'Web App' => 'Web App',
                    'Mobile'  => 'Mobile',
                    'AI'      => 'AI',
                    'Cloud'   => 'Cloud',
                ]),
            Forms\Components\TextInput::make('link')
                ->url()
                ->nullable()
                ->label('Project URL'),
            Forms\Components\TextInput::make('image_url')
                ->label('Image URL')
                ->helperText('Enter an external URL (https://...) or upload via storage. For seeded data, use Unsplash URLs.')
                ->columnSpanFull(),
            Forms\Components\TextInput::make('order')
                ->numeric()
                ->default(0),
            Forms\Components\Toggle::make('is_active')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order')->sortable()->label('#'),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable()->limit(40),
                Tables\Columns\BadgeColumn::make('category')
                    ->colors([
                        'primary' => 'Web App',
                        'success' => 'AI',
                        'warning' => 'Mobile',
                        'info'    => 'Cloud',
                    ]),
                Tables\Columns\IconColumn::make('is_active')->boolean()->label('Active'),
                Tables\Columns\TextColumn::make('updated_at')->date()->sortable(),
            ])
            ->defaultSort('order')
            ->reorderable('order')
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
            'index'  => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit'   => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
