<?php

namespace App\Filament\Receptionist\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Exceptions\Halt;

class EditReceptionistInfo extends Page implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static string $view = 'filament.receptionist.pages.edit-receptionist-info';

    protected static ?string $navigationLabel = 'Edit Profile';

    public function getTitle(): string
    {
        return 'Edit Profile';
    }

    public function mount(): void
    {
        $this->form->fill(auth()->user()->receptionist->attributesToArray());
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save'),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('My Information')
                    ->schema([
                        TextInput::make('phone_no')
                            ->label('Phone no.')
                            ->required()
                            ->placeholder('Enter phone no.')
                            ->inlineLabel(),
                        TextInput::make('address')
                            ->required()
                            ->placeholder('Enter address')
                            ->inlineLabel(),
                    ])->columns(1)
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            auth()->user()->receptionist->update($data);
        } catch (Halt $exception) {
            return;
        }

        Notification::make()
            ->success()
            ->title(__('filament-panels::resources/pages/edit-record.notifications.saved.title'))
            ->send();
    }
}
