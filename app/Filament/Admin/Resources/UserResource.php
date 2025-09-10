<?php

namespace App\Filament\Admin\Resources; // Corregido el namespace

use App\Filament\Admin\Resources\UserResource\Pages; // Corregida la importación
use App\Filament\Admin\Resources\UserResource\RelationManagers; // Corregida la importación
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash; // Añadido para hashear la contraseña
use Filament\Notifications\Notification;
use App\Events\UserTableShouldRefresh;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users'; // Cambiado a un icono más relevante

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->maxLength(255),
                Forms\Components\Toggle::make('is_active')
                    ->label('Activo')
                    ->default(true),
                Forms\Components\Select::make('roles')
                    ->label('Roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->helperText('Asigna uno o varios roles a este usuario.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TagsColumn::make('roles.name')
                    ->label('Roles')
                    ->limitList(3)
                    ->separator(', '),
                Tables\Columns\TextColumn::make('online_status')
                    ->label('Estado')
                    ->html()
                    ->state(function (User $record): string {
                        $laravelStatus = $record->is_online_laravel 
                            ? '<span class="text-green-500" title="En línea en la aplicación">●</span>'
                            : '<span class="text-gray-400" title="Desconectado de la aplicación">○</span>';
                            
                        $filamentStatus = $record->is_online_filament 
                            ? ' <span class="text-yellow-500" title="En línea en el panel de administración">●</span>'
                            : ' <span class="text-gray-400" title="Desconectado del panel de administración">○</span>';
                            
                        return $laravelStatus . $filamentStatus;
                    }),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean(),
                Tables\Columns\TextColumn::make('last_seen_at')
                    ->label('Última vez')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            // Desactivar polling para evitar errores CSRF
            // ->poll('10s')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('toggle_active')
                    ->label(fn (User $record): string => $record->is_active ? 'Suspender' : 'Activar')
                    ->icon(fn (User $record): string => $record->is_active ? 'heroicon-o-user-minus' : 'heroicon-o-user-plus')
                    ->color(fn (User $record): string => $record->is_active ? 'danger' : 'success')
                    ->action(function (User $record) {
                        if ($record->id === auth()->id()) {
                            Notification::make()
                                ->title('No puedes desactivar tu propio usuario')
                                ->danger()
                                ->send();
                            return;
                        }
                        
                        $newStatus = !$record->is_active;
                        
                        // Preparar los datos a actualizar
                        $updateData = ['is_active' => $newStatus];
                        
                        if ($newStatus) {
                            // Si estamos activando el usuario y no tiene email verificado, verificarlo automáticamente
                            if (is_null($record->email_verified_at)) {
                                $updateData['email_verified_at'] = now();
                            }
                        } else {
                            // Si estamos suspendiendo el usuario, quitar la verificación de email
                            $updateData['email_verified_at'] = null;
                        }
                        
                        // Usar DB directamente para evitar el Observer
                        \DB::table('users')
                            ->where('id', $record->id)
                            ->update($updateData);
                        
                        // Refrescar el modelo
                        $record->refresh();
                        
                        $message = $newStatus ? 'Usuario activado correctamente' : 'Usuario suspendido correctamente';
                        if ($newStatus && isset($updateData['email_verified_at'])) {
                            $message .= ' y email verificado automáticamente';
                        } elseif (!$newStatus) {
                            $message .= ' y verificación de email removida';
                        }
                        
                        Notification::make()
                            ->title($message)
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => $record->is_active ? 'Suspender usuario' : 'Activar usuario')
                    ->modalDescription(fn (User $record): string => $record->is_active 
                        ? '¿Estás seguro de que deseas suspender a este usuario?'
                        : '¿Estás seguro de que deseas activar este usuario?')
                    ->disabled(fn (User $record): bool => $record->id === auth()->id())
                    ->tooltip(fn (User $record): ?string => $record->id === auth()->id() ? 'No puedes desactivar tu propio usuario' : null)
                    // Disparar evento Livewire local para refrescar datos sin recargar la página
                    ->after(function ($livewire) {
                        $livewire->dispatch('users-table-refresh');
                    }),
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
            RelationManagers\PermissionGrantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
