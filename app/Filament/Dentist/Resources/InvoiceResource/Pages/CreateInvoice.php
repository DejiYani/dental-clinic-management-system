<?php

namespace App\Filament\Dentist\Resources\InvoiceResource\Pages;

use App\Filament\Dentist\Resources\InvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;
}
