<?php

namespace App\Filament\Admin\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Resources\Pages;
use Filament\Tables;
use Filament\Tables\Table;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationGroup = 'Seguridad';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\Select::make('roles')
                    ->label('Asignado a roles')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->options(fn () => Role::query()->pluck('name', 'name'))
                    ->afterStateUpdated(function ($state, Permission $record) {
                        if ($record) {
                            $record->syncRoles($state ?? []);
                        }
                    })
                    ->helperText('Selecciona roles que tendrán este permiso.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                Tables\Columns\BadgeColumn::make('roles_count')
                    ->counts('roles')
                    ->label('Roles'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\PermissionResource\Pages\ListPermissions::route('/'),
            'create' => \App\Filament\Admin\Resources\PermissionResource\Pages\CreatePermission::route('/create'),
            'edit' => \App\Filament\Admin\Resources\PermissionResource\Pages\EditPermission::route('/{record}/edit'),
        ];
    }
}
