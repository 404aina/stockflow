<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('stockflow:create-user', function () {

    // Step 1: Ask for account information
    $name = $this->ask('Enter your name');

    $email = strtolower(trim(
        $this->ask('Enter your email address') ?? ''
    ));

    // Step 2: Select the account role
    $role = $this->choice(
        'Select account role',
        ['admin', 'demo'],
        1
    );

    // Step 3: Ask for the password privately
    $password = $this->secret('Enter your password', false);

    $confirmation = $this->secret('Confirm your password', false);

    // Step 4: Validate the information
    $validator = Validator::make([
        'name' => $name,
        'email' => $email,
        'role' => $role,
        'password' => $password,
        'password_confirmation' => $confirmation,
    ], [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'role' => ['required', 'in:admin,demo'],
        'password' => ['required', 'string', 'min:12', 'confirmed'],
    ]);

    if ($validator->fails()) {

        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    // Step 5: Create the account
    $user = new User();

    $user->name = $name;
    $user->email = $email;
    $user->password = $password;
    $user->role = $role;

    $user->save();

    // Step 6: Display confirmation
    $this->info('Account created successfully.');

    $this->table(
        ['Name', 'Email', 'Role'],
        [
            [$user->name, $user->email, $user->role],
        ]
    );

    return 0;

})->purpose('Create a StockFlow user account');