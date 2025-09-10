<?php

namespace App\Filament\Admin\Resources\UserResource\Pages; // Corregido el namespace

use App\Filament\Admin\Resources\UserResource; // Corregida la importación
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
