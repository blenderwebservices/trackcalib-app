<?php

namespace App\Filament\Resources\CalibrationJobResource\Pages;

use App\Filament\Resources\CalibrationJobResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCalibrationJobs extends ListRecords
{
    protected static string $resource = CalibrationJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
