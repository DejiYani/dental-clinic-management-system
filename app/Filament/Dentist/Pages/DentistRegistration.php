<?php

namespace App\Filament\Dentist\Pages;

use App\Models\Dentist;
use Illuminate\Database\Eloquent\Model;
use Filament\Pages\Auth\Register as BaseRegister;

class DentistRegistration extends BaseRegister
{
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    protected function handleRegistration(array $data): Model
    {
        $data['role'] = 'Dentist';
        // Create the user first
        $user = parent::handleRegistration($data);

        // Create the dentist record linked to the user
        Dentist::create([
            'user_id' => $user->id,
        ]);

        return $user;
    }
}
