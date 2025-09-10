<?php

namespace App\Filament\Admin\Resources\UserResource\RelationManagers;

use App\Models\UserPermissionGrant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Builder;

class PermissionGrantsRelationManager extends RelationManager
{
    protected static string $relationship = 'permissionGrants';

    protected static ?string $title = 'Permisos temporales';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('permission_id')
                    ->label('Permiso')
                    ->options(fn () => Permission::query()->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\DateTimePicker::make('expires_at')
                    ->label('Expira el')
                    ->seconds(false)
                    ->minDate(now())
                    ->helperText('Si se deja vacío, el permiso no expirará automáticamente.')
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('permission.name')
                    ->label('Permiso')
                    ->searchable(),
                Tables\Columns\TextColumn::make('expires_at')
                    ->label('Expira')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('revoked_at')
                    ->label('Revocado')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Asignado')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Asignar permiso')
                    ->using(function (array $data, RelationManager $livewire): UserPermissionGrant {
                        $user = $livewire->getOwnerRecord();
                        $grant = $user->permissionGrants()->create($data);
                        // Conceder permiso inmediatamente
                        try {
                            $user->givePermissionTo(Permission::find($data['permission_id'])->name);
                        } catch (\Throwable $e) {
                            // ignorar si ya lo tiene
                        }
                        return $grant;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editar')
                    ->mutateFormDataUsing(function (array $data): array {
                        // Mantener datos tal cual
                        return $data;
                    }),
                Tables\Actions\Action::make('revocar')
                    ->label('Revocar ahora')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (UserPermissionGrant $record) {
                        $user = $this->getOwnerRecord();
                        try {
                            $user->revokePermissionTo($record->permission->name);
                        } catch (\Throwable $e) {
                            // ignorar si ya no lo tiene
                        }
                        $record->update(['revoked_at' => now()]);
                    })
                    ->visible(fn (UserPermissionGrant $record) => is_null($record->revoked_at)),
                Tables\Actions\DeleteAction::make()
                    ->after(function (UserPermissionGrant $record) {
                        $user = $this->getOwnerRecord();
                        // Intentar revocar también al eliminar
                        try {
                            $user->revokePermissionTo($record->permission->name);
                        } catch (\Throwable $e) {
                            // ignorar
                        }
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
