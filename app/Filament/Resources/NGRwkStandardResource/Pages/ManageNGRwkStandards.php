<?php
// app/Filament/Resources/NGRwkStandardResource/Pages/ManageNGRwkStandards.php
 
namespace App\Filament\Resources\NGRwkStandardResource\Pages;
 
use App\Filament\Resources\NGRwkStandardResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
 
class ManageNGRwkStandards extends ManageRecords
{
    protected static string $resource = NGRwkStandardResource::class;
 
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('New Standard'),
        ];
    }
}
 