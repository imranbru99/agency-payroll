<?php

namespace App\Filament\Books;

use App\Filament\Books\AgencyPayrollRecordResource\Pages;
use App\Models\AgencyPayrollRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AgencyPayrollRecordResource extends Resource
{
    protected static ?string $model = AgencyPayrollRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Agency Payroll';

    protected static ?string $modelLabel = 'Agency Payroll';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('pay_period')->label('Pay period')->required()->maxLength(180),
                Forms\Components\TextInput::make('worker_name')->label('Worker')->required()->maxLength(180),
                Forms\Components\TextInput::make('deduction_amt')->label('Deductions')->numeric(),
                Forms\Components\Toggle::make('billable')->label('Billable'),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pay_period')->label('Pay period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('worker_name')->label('Worker')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('deduction_amt')->label('Deductions')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('billable')->label('Billable')->boolean(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
