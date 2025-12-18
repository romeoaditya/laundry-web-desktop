<?php
namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;
use Illuminate\Validation\ValidationException;
use Filament\Schemas\Schema;
use SensitiveParameter;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginCustom extends Login
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getLoginlFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getOutletFormComponent(),
                $this->getRememberFormComponent(),
            ]);
    }

    protected function getLoginlFormComponent(): Component
    {
        return TextInput::make('login')
            ->label(__('Name or Email'))
            ->required()
            ->autocomplete()
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1]);
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label(__('filament-panels::auth/pages/login.form.password.label'))
            ->password()
            ->revealable()
            ->required()
            ->autocomplete('current-password')
            ->extraInputAttributes(['tabindex' => 2]);
    }

    protected function getOutletFormComponent(): Component
    {
        return Select::make('outlet_id')
            ->label('Outlet')
            ->options(fn() => Outlet::pluck('nama', 'id')->toArray())
            ->searchable()
            ->placeholder('Pilih outlet (opsional untuk admin dan Owner)')
            ->extraInputAttributes(['tabindex' => 3]);
    }

    protected function getCredentialsFromFormData(#[SensitiveParameter] array $data): array
    {
        // VALIDASI SEBELUM RETURN CREDENTIALS
        $this->validateUserAndOutlet($data);
        
        $login_type = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        return [
            $login_type => $data['login'],
            'password' => $data['password'],
        ];
    }

    protected function validateUserAndOutlet(array $data): void
    {
        // 1. VALIDASI USER EXIST & PASSWORD BENAR
        $login_type = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $user = User::where($login_type, $data['login'])->first();

        // Debug log
        Log::info('Login attempt', [
            'login' => $data['login'],
            'user_id' => $user?->id,
            'roles' => $user?->getRoleNames(),
            'outlet_id_user' => $user?->outlet_id,
            'outlet_id_input' => $data['outlet_id'] ?? null
        ]);

        if (!$user || !Hash::check($data['password'], $user->password)) {
            $this->throwFailureValidationException();
        }

        // 2. CEK ROLE - Load roles dulu
        $roles = $user->getRoleNames()->toArray();
        
        $isCashier = in_array('kasir', $roles);
        $isAdmin = in_array('super_admin', $roles) || in_array('owner', $roles);

        Log::info('Role check', [
            'isCashier' => $isCashier,
            'isAdmin' => $isAdmin,
            'roles' => $roles
        ]);

        // 3. VALIDASI UNTUK KASIR
        if ($isCashier) {
            // Kasir harus punya outlet_id di database
            if (!$user->outlet_id) {
                Log::error('Kasir without outlet_id', ['user_id' => $user->id]);
                throw ValidationException::withMessages([
                    'data.login' => 'Kasir tidak memiliki outlet yang ter-assign. Hubungi administrator.',
                ]);
            }

            // Kasir WAJIB pilih outlet
            if (empty($data['outlet_id'])) {
                Log::error('Kasir did not select outlet', ['user_id' => $user->id]);
                throw ValidationException::withMessages([
                    'data.outlet_id' => 'Outlet harus dipilih untuk kasir.',
                ]);
            }

            // Outlet yang dipilih harus sesuai dengan outlet_id kasir
            if ((int)$user->outlet_id !== (int)$data['outlet_id']) {
                Log::error('Outlet mismatch', [
                    'user_id' => $user->id,
                    'user_outlet_id' => $user->outlet_id,
                    'selected_outlet_id' => $data['outlet_id']
                ]);
                throw ValidationException::withMessages([
                    'data.outlet_id' => 'Outlet yang dipilih tidak sesuai dengan data Anda.',
                ]);
            }

            Log::info('Kasir validation passed', ['user_id' => $user->id]);
        }
        // 4. VALIDASI UNTUK ADMIN
        elseif ($isAdmin) {
            // Admin boleh kosong outlet_id
            if (!empty($data['outlet_id'])) {
                $outletExists = Outlet::where('id', $data['outlet_id'])->exists();
                if (!$outletExists) {
                    throw ValidationException::withMessages([
                        'data.outlet_id' => 'Outlet tidak valid.',
                    ]);
                }
            }
            Log::info('Admin validation passed', ['user_id' => $user->id]);
        }
        // 5. ROLE LAIN - tidak boleh login
        else {
            Log::error('Invalid role attempting login', [
                'user_id' => $user->id,
                'roles' => $roles
            ]);
            throw ValidationException::withMessages([
                'data.login' => 'Role Anda tidak memiliki akses ke sistem ini.',
            ]);
        }
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.login' => __('filament-panels::auth/pages/login.messages.failed'),
        ]);
    }
}
