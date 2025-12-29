<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CalibrationJobResource\Pages;
use App\Models\CalibrationJob;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CalibrationJobResource extends Resource
{
    protected static ?string $model = CalibrationJob::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('equipment_id')
                ->relationship('equipment', 'name')
                ->searchable()
                ->required(),

            Forms\Components\Select::make('technician_id')
                ->relationship('technician', 'first_name')
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->first_name} {$record->last_name}")
                ->label('Technician')
                ->searchable()
                ->preload(),

            Forms\Components\DateTimePicker::make('scheduled_at'),
            Forms\Components\DateTimePicker::make('completed_at'),
            Forms\Components\Select::make('status')
                ->options([
                    'scheduled' => 'Scheduled',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ])
                ->default('scheduled'),

            Forms\Components\Textarea::make('notes'),
            Forms\Components\FileUpload::make('certificate_path')->label('Certificate'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('equipment.name')->label('Equipment')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('technician.first_name')
                    ->label('Technician')
                    ->formatStateUsing(fn ($record) => $record->technician ? "{$record->technician->first_name} {$record->technician->last_name}" : 'Unassigned')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'scheduled' => 'gray',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('scheduled_at')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('completed_at')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'scheduled' => 'Scheduled',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('mark_completed')
                    ->label('Mark Completed')
                    ->icon('heroicon-o-check')
                    ->requiresConfirmation()
                    ->color('success')
                    ->action(function (CalibrationJob $record) {
                        $record->status = 'completed';
                        $record->completed_at = now();
                        $record->save();
                    })
                    ->visible(fn ($record) => $record->status !== 'completed'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCalibrationJobs::route('/'),
            'create' => Pages\CreateCalibrationJob::route('/create'),
            'edit' => Pages\EditCalibrationJob::route('/{record}/edit'),
            'view' => Pages\ViewCalibrationJob::route('/{record}/view'),
        ];
    }
}
