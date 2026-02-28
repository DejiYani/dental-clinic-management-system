<?php

namespace App\Filament\Receptionist\Pages;

use App\Models\Receptionist;
use Illuminate\Database\Eloquent\Model;
use Filament\Pages\Auth\Register as BaseRegister;

class ReceptionistRegistration extends BaseRegister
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
        $data['role'] = 'Receptionist';
        // Create the user first
        $user = parent::handleRegistration($data);

        // Create the dentist record linked to the user
        Receptionist::create([
            'user_id' => $user->id,
        ]);

        return $user;
    }
}
