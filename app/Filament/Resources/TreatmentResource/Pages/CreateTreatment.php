<?php

namespace App\Filament\Resources\TreatmentResource\Pages;

use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\TreatmentResource;

class CreateTreatment extends CreateRecord
{
    protected static string $resource = TreatmentResource::class;
}
