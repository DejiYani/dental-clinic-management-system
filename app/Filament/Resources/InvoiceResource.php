<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Invoice;
use Filament\Forms\Form;
use App\Models\ClinicInfo;
use Filament\Tables\Table;
use App\Models\TreatmentRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\ToggleButtons;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\Summarizers\Average;
use App\Filament\Resources\InvoiceResource\Pages;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Grouping\Group as GroupingGroup;
use App\Filament\Resources\InvoiceResource\RelationManagers;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';

    protected static ?string $navigationGroup = 'Billings and Payment';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Invoice Details')
                    ->schema([

                        // Hidden::make('treatment_record_id')
                        //     ->default(fn() => request()->query('treatment_record_id')),

                        // TextInput::make('invoice_no')
                        //     ->label('Invoice no.')
                        //     ->columnSpan(6)
                        //     ->default(function () {
                        //         $today = now()->format('Ymd'); // e.g., 20251029

                        //         // Get the latest invoice created today
                        //         $latestInvoice = \App\Models\Invoice::whereDate('created_at', today())
                        //             ->latest('id')
                        //             ->first();

                        //         // Increment the last sequence number
                        //         $nextNumber = 1;
                        //         if ($latestInvoice && preg_match('/-(\d+)$/', $latestInvoice->invoice_no, $matches)) {
                        //             $nextNumber = intval($matches[1]) + 1;
                        //         }

                        //         // Final format: YYYYMMDD-XX
                        //         return 'INV-' . $today . '-' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
                        //     })
                        //     ->disabled()
                        //     ->dehydrated(true),
                        // DateTimePicker::make('payment_date')
                        //     ->required()
                        //     ->disabled()
                        //     ->dehydrated()
                        //     ->columnSpan(6)
                        //     ->default(now()),
                        // TextInput::make('treatment_record_no')
                        //     ->label('From Record no.')
                        //     ->disabled()
                        //     ->columnSpan(4)
                        //     ->default(function () {
                        //         $treatmentRecordId = request()->query('treatment_record_id');

                        //         if ($treatmentRecordId) {
                        //             $record = TreatmentRecord::find($treatmentRecordId);
                        //             return $record?->treatment_record_no ?? 'N/A';
                        //         }

                        //         return 'N/A';
                        //     }),
                        // TextInput::make('patient_name')
                        //     ->label('Patient name')
                        //     ->disabled()
                        //     ->columnSpan(4)
                        //     ->default(function () {
                        //         $treatmentRecordId = request()->query('treatment_record_id');
                        //         if ($treatmentRecordId) {
                        //             $treatmentRecord = TreatmentRecord::with('patient')->find($treatmentRecordId);
                        //             return $treatmentRecord?->patient?->patient_name;
                        //         }
                        //         return null;
                        //     }),
                        // TextInput::make('grand_total')
                        //     ->columnSpan(4)
                        //     ->label('Grand Total')
                        //     ->prefix('PHP')
                        //     ->disabled() // prevent editing
                        //     ->dehydrated() // ensures value still saves if needed
                        //     ->afterStateHydrated(function (TextInput $component, $state, $record) {
                        //         // when editing existing record
                        //         if ($record && $record->treatment_record_id) {
                        //             $component->state(
                        //                 TreatmentRecord::find($record->treatment_record_id)?->grand_total
                        //             );
                        //         }
                        //         // when creating new record from query param
                        //         elseif (request()->has('treatment_record_id')) {
                        //             $component->state(
                        //                 TreatmentRecord::find(request()->query('treatment_record_id'))?->grand_total
                        //             );
                        //         }
                        //     }),
                        // TextInput::make('payment_amount')
                        //     ->prefix('PHP')
                        //     ->columnSpan(4)
                        //     ->placeholder('0.00')
                        //     ->numeric(),
                        // Select::make('payment_method')
                        //     ->required()
                        //     ->columnSpan(4)
                        //     ->default('Cash')
                        //     ->placeholder('Select payment method')
                        //     ->options([
                        //         'Cash' => 'Cash',
                        //         'G-Cash' => 'G-Cash',
                        //         'Credit Card' => 'Credit Card',
                        //     ]),

                        // Hidden::make('processed_by')
                        //     ->default(fn() => Auth::user()?->name),

                    ])->columns(12)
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
                    DeleteAction::make()
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title('Invoice deleted!')
                                ->body('The invoice has been deleted successfully.')
                        ),
                    Action::make('view_treatment_record')
                        ->label('View Record no.')
                        ->icon('heroicon-o-arrow-top-right-on-square')
                        ->url(fn($record) => route('filament.admin.resources.treatment-records.view', [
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
            ->recordUrl(null)
            ->heading('Invoice Records')
            ->description('List of appointment invoice records.')
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->groups([
                GroupingGroup::make('payment_method')
                    ->label('Payment method')
                    ->collapsible(),
            ])
        ;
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
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
