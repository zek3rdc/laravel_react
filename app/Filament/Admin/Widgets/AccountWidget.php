<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\Widget;
use Filament\Support\Color;

class AccountWidget extends Widget
{
    protected static string $view = 'filament.widgets.account-widget';

    protected static ?int $sort = -3;

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'user' => \Filament\Facades\Filament::auth()->user(),
        ];
    }
}
