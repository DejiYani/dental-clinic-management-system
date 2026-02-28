<?php

namespace App\Filament\Dentist\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Invoice;
use Filament\Forms\Form;
use App\Models\ClinicInfo;
use Filament\Tables\Table;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\Summarizers\Sum;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Grouping\Group as GroupingGroup;
use App\Filament\Dentist\Resources\InvoiceResource\Pages;
use App\Filament\Dentist\Resources\InvoiceResource\RelationManagers;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';

    protected static ?string $navigationGroup = 'Billings and Payment';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_no')
                    ->label('Invoice no.'),
                TextColumn::make('grand_total')
                    ->money('PHP')
                    ->sortable()
                    ->summarize([
                        Sum::make()
                            ->label('Overall Sum')
                            ->money('PHP'),
                    ]),
                TextColumn::make('payment_amount')
                    ->label('Paid amount')
                    ->money('PHP')
                    ->sortable(),
                TextColumn::make('discount')
                    ->suffix('%')
                    ->default('0')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('payment_method')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Cash' => 'primary',
                        'G-Cash' => 'info',
                        'Credit Card' => 'danger',
                    }),
                TextColumn::make('payment_date')
                    ->sortable()
                    ->date(),
                ColumnGroup::make('Record reference', [
                    TextColumn::make('treatment_record.treatment_record_no')
                        ->label('Record no.'),
                    TextColumn::make('treatment_record.patient.patient_name')
                        ->searchable(),
                ]),
                TextColumn::make('processed_by')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('payment_method')
                    ->multiple()
                    ->options([
                        'Cash' => 'Cash',
                        'G-Cash' => 'G-Cash',
                        'Credit Card' => 'Credit Card',
                    ]),
                Filter::make('payment_date_range')
                    ->form([
                        DatePicker::make('payment_date_from')->label('Payment date from'),
                        DatePicker::make('payment_date_until')->label('Payment date until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['payment_date_from'], fn($q, $date) => $q->whereDate('payment_date', '>=', $date))
                            ->when($data['payment_date_until'], fn($q, $date) => $q->whereDate('payment_date', '<=', $date));
                    }),
            ])
            ->actions([
                ActionGroup::make([
                    Action::make('view_treatment_record')
                        ->label('View Record no.')
                        ->icon('heroicon-o-arrow-top-right-on-square')
                        ->url(fn($record) => route('filament.dentist.resources.treatment-records.view', [
                            'record' => $record->treatment_record_id,
                        ]))
                        ->openUrlInNewTab(),
                    Action::make('generate_pdf')
                        ->label('Download invoice')
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function ($record) {
                            $invoice = $record->load([
                                'patient',
                                'treatment_record.items.treatment'
                            ]);

                            $clinic = ClinicInfo::first();

                            $pdf = Pdf::loadView('pdf.invoice', [
                                'invoice' => $invoice,
                                'clinic' => $clinic,
                            ]);

                            // $pdf = Pdf::loadView('pdf.invoice', compact('invoice'));

                            return response()->streamDownload(
                                fn() => print($pdf->output()),
                                'Invoice-' . $invoice->invoice_no . '.pdf'
                            );
                        }),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                $query->whereHas('treatment_record', function ($query) {
                    $query->where('dentist_id', auth()->user()->dentist->id);
                });
            })
            ->heading('Invoice Records')
            ->description('List of appointment invoice records.')
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->groups([
                GroupingGroup::make('payment_method')
                    ->label('Payment method')
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            // 'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
