<?php

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| Here you may define all of your model factories. Model factories give
| you a convenient way to create models for testing and seeding your
| database. Just tell the factory how a default model should look.
|
*/

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\User::class, function (Faker\Generator $faker) {
    static $password;

    return [
        'first_name' => $faker->name,
        'last_name' => $faker->name,
        'email' => $faker->unique()->safeEmail,
        'phone' => $faker->phoneNumber,
        'password' => $password ?: $password = bcrypt('secret'),
        'remember_token' => str_random(10),
    ];
});

$factory->define(App\Models\Organisation::class, function (Faker\Generator $faker) {

    static $reduce = 999;

    return [
        'name' => $faker->company,
        'is_active' => $faker->boolean,
        'created_at' => \Carbon\Carbon::now()->subSeconds($reduce--),
    ];
});

$factory->define(App\Models\Address::class, function (Faker\Generator $faker) {

    static $reduce = 999;
    $countryService = new App\Http\Services\CountryService();

    return [
        'address_line_1' => $faker->streetAddress,
        'address_line_2' => $faker->city,
        'suburb' => $faker->streetName,
        'postcode' => $faker->postcode,
        'state' => $faker->state,
        'country_code' => (new App\Http\Services\CountryService())
                                ->randomCountryCode(),
        'created_at' => \Carbon\Carbon::now()->subSeconds($reduce--),
    ];
});

$factory->define(App\Models\Company::class, function(Faker\Generator $faler) {
    return [
        'name' => $faker->company,
        'country' => (new App\Http\Services\CountryService())
                                ->randomCountryCode(),
        'currency' => (new App\Http\Services\CurrencyService())
                                ->randomCurrencyCode(),
        'abn' => (string) $faker->randomNumber(9, $strict = true),
        'is_active' => $faker->boolean,
    ];
});
