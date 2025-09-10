<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\Widget;

class RefreshButton extends Widget
{
    protected static string $view = 'filament.admin.refresh-button';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = -1;
}
