<?php

namespace App\Filament\Admin\Resources\UserResource\Pages; // Corregido el namespace

use App\Filament\Admin\Resources\UserResource; // Corregida la importación
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
