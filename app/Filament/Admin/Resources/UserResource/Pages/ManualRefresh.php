<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ManualRefresh extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('refresh')
                ->label('Actualizar Estado')
                ->icon('heroicon-o-arrow-path')
                ->action(function () {
                    $this->resetTable();
                    $this->dispatch('notify', 'Estado actualizado correctamente');
                })
                ->color('success'),
        ];
    }

    public function refreshUsersTable(): void
    {
        $this->resetTable();
    }

    protected $listeners = [
        'users-table-refresh' => 'refreshUsersTable',
    ];
}
