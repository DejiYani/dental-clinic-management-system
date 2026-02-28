<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use App\Models\ClinicInfo;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Concerns\InteractsWithForms;

class ClinicSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Clinic Settings';

    protected static ?string $navigationGroup = 'Systems Management';

    protected static ?string $title = 'Clinic Settings';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.clinic-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $clinicInfo = ClinicInfo::first();

        if ($clinicInfo) {
            $this->form->fill($clinicInfo->toArray());
        } else {
            $this->form->fill();
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Clinic Information')
                    ->schema([
                        TextInput::make('clinic_name')
                            ->required()
                            ->placeholder('Enter clinic name'),

                        TextInput::make('clinic_address')
                            ->required()
                            ->placeholder('Enter clinic address'),

                        TextInput::make('contact_no')
                            ->label('Contact number')
                            ->required()
                            ->placeholder('Enter clinic contact no.'),

                        TextInput::make('clinic_email')
                            ->label('Clinic email')
                            ->required()
                            ->email()
                            ->placeholder('Enter clinic email address'),
                    ])->columns(1)
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $clinicInfo = ClinicInfo::first();

        if ($clinicInfo) {
            $clinicInfo->update($data);
        } else {
            ClinicInfo::create($data);
        }

        Notification::make()
            ->success()
            ->title('Clinic settings saved!')
            ->body('Your clinic information has been updated successfully.')
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Changes')
                ->submit('save'),
        ];
    }
}
