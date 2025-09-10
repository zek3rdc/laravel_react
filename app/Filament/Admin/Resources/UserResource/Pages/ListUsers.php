<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    // Escuchar un evento Livewire local para refrescar solo la tabla
    protected $listeners = [
        'users-table-refresh' => 'refreshUsersTable',
    ];

    public function refreshUsersTable(): void
    {
        // Refresca el estado de la tabla sin recargar la página
        $this->resetTable();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function refreshTable(): void
    {
        $this->resetTable();
    }
}
