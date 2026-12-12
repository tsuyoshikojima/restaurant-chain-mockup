<?php

declare(strict_types=1);

namespace App\Models;

use App\Interfaces\FileConvertible;
use DateTimeImmutable;
use Faker\Factory;
use Override;

class User implements FileConvertible
{
    private string $hashedPassword;

    public function __construct(
        private int $id,
        private string $firstName,
        private string $lastName,
        private string $email,
        string $password,
        private string $phoneNumber,
        private string $address,
        private DateTimeImmutable $birthDate,
        private DateTimeImmutable $membershipExpirationDate,
        private string $role
    ) {
        $this->hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->hashedPassword);
    }

    public function updateProfile(
        string $address,
        string $phoneNumber
    ): void {
        $this->address = $address;
        $this->phoneNumber = $phoneNumber;
    }

    public function renewMembership(
        DateTimeImmutable $expirationDate
    ): void {
        $this->membershipExpirationDate = $expirationDate;
    }

    public function changePassword(string $newPassword): void
    {
        $this->hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );
    }

    public function hasMembershipExpired(): bool
    {
        return $this->membershipExpirationDate <= new DateTimeImmutable();
    }

    public function isActive(): bool
    {
        return !$this->hasMembershipExpired();
    }

    #[Override]
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'phoneNumber' => $this->phoneNumber,
            'address' => $this->address,
            'birthDate' => $this->birthDate->format('Y-m-d'),
            'membershipExpirationDate' =>
                $this->membershipExpirationDate->format('Y-m-d'),
            'isActive' => $this->isActive(),
            'role' => $this->role
        ];
    }

    #[Override]
    public function toString(): string
    {
        return sprintf(
            "User ID: %d\n" .
            "Name: %s %s\n" .
            "Email: %s\n" .
            "Phone Number: %s\n" .
            "Address: %s\n" .
            "Birth Date: %s\n" .
            "Membership Expiration Date: %s\n" .
            "Is Active: %s\n" .
            "Role: %s\n",
            $this->id,
            $this->firstName,
            $this->lastName,
            $this->email,
            $this->phoneNumber,
            $this->address,
            $this->birthDate->format('Y-m-d'),
            $this->membershipExpirationDate->format('Y-m-d'),
            $this->isActive() ? 'Yes' : 'No',
            $this->role
        );
    }

    #[Override]
    public function toHTML(): string
    {
        return sprintf(
            "
            <div class='user-information'>
                <h3>%s %s</h3>
                <p>User ID: %d</p>
                <p>Email: %s</p>
                <p>Phone Number: %s</p>
                <p>Address: %s</p>
                <p>Birth Date: %s</p>
                <p>Membership Expiration Date: %s</p>
                <p>Is Active: %s</p>
                <p>Role: %s</p>
            </div>
            ",
            self::escapeHTML($this->firstName),
            self::escapeHTML($this->lastName),
            $this->id,
            self::escapeHTML($this->email),
            self::escapeHTML($this->phoneNumber),
            self::escapeHTML($this->address),
            $this->birthDate->format('Y-m-d'),
            $this->membershipExpirationDate->format('Y-m-d'),
            $this->isActive() ? 'Yes' : 'No',
            self::escapeHTML($this->role)
        );
    }

    #[Override]
    public function toMarkdown(): string
    {
        $birthDate = $this->birthDate->format('Y-m-d');
        $expirationDate = $this->membershipExpirationDate->format('Y-m-d');
        $isActive = $this->isActive() ? 'Yes' : 'No';

        return <<<MARKDOWN
            ## User: {$this->firstName} {$this->lastName}

            - User ID: {$this->id}
            - Email: {$this->email}
            - Phone Number: {$this->phoneNumber}
            - Address: {$this->address}
            - Birth Date: {$birthDate}
            - Membership Expiration Date: {$expirationDate}
            - Is Active: {$isActive}
            - Role: {$this->role}

            MARKDOWN;
    }

    protected static function escapeHTML(string $value): string
    {
        return htmlspecialchars(
            $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    public static function randomGenerator(): User
    {
        $faker = Factory::create();

        return new User(
            $faker->numberBetween(1, 100000),
            $faker->firstName(),
            $faker->lastName(),
            $faker->email(),
            $faker->password(),
            $faker->phoneNumber(),
            $faker->address(),
            DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-65 years', '-18 years')
            ),
            DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-1 year', '+2 years')
            ),
            $faker->randomElement(['user', 'admin'])
        );
    }
}