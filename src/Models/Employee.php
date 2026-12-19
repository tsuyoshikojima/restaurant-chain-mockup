<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;
use Faker\Factory;
use Override;

class Employee extends User
{
    /** @param string[] $awards */
    public function __construct(
        int $id, 
        string $firstName, 
        string $lastName, 
        string $email, 
        string $password, 
        string $phoneNumber, 
        string $address, 
        DateTimeImmutable $birthDate, 
        DateTimeImmutable $membershipExpirationDate, 
        string $role,
        private string $jobTitle,
        private float $salary,
        private DateTimeImmutable $startDate,
        private array $awards
    ) {
        parent::__construct(
            $id, 
            $firstName, 
            $lastName,
            $email, 
            $password, 
            $phoneNumber, 
            $address, 
            $birthDate, 
            $membershipExpirationDate,
            $role
        ); 
    }

    #[Override]
    public function toArray(): array
    {
        return array_merge(
            parent::toArray(),
            [
                'jobTitle' => $this->jobTitle,
                'salary' => $this->salary,
                'startDate' => $this->startDate->format('Y-m-d'),
                'awards' => $this->awards
            ]
        );
    }

    #[Override]
    public function toString(): string
    {
        return parent::toString() . sprintf(
            "Job Title: %s\n" .
            "Salary: %.2f\n" .
            "Start Date: %s\n" .
            "Awards: %s\n",
            $this->jobTitle,
            $this->salary,
            $this->startDate->format('Y-m-d'),
            implode(', ', $this->awards)
        );
    }

    #[Override]
    public function toHTML(): string
    {
        return sprintf(
            "
            <div class='employee-information'>
                %s
                <div class='employee-details'>
                    <p>Job Title: %s</p>
                    <p>Salary: %.2f</p>
                    <p>Start Date: %s</p>
                    <p>Awards: %s</p>
                </div>
            </div>
            ",
            parent::toHTML(),
            self::escapeHTML($this->jobTitle),
            $this->salary,
            $this->startDate->format('Y-m-d'),
            self::escapeHTML(implode(', ', $this->awards))
        );
    }

    #[Override]
    public function toMarkdown(): string
    {
        $startDate = $this->startDate->format('Y-m-d');
        $awards = implode(', ', $this->awards);
        $salary = number_format($this->salary, 2);

        return rtrim(parent::toMarkdown()) . "\n" .
            <<<MARKDOWN
            - Job Title: {$this->jobTitle}
            - Salary: {$salary}
            - Start Date: {$startDate}
            - Awards: {$awards}
            MARKDOWN;
    }

    #[Override]
    public static function randomGenerator(
        float $minSalary = 200000,
        float $maxSalary = 600000
    ): Employee
    {
        $faker = Factory::create();

        $birthDate = DateTimeImmutable::createFromMutable(
            $faker->dateTimeBetween('-65 years', '-18 years')
        );

        $startDate = DateTimeImmutable::createFromMutable(
            $faker->dateTimeBetween(
                $birthDate->modify('+18 years')->format('Y-m-d H:i:s'),
                'now'
            )
        );

        return new Employee(
            $faker->numberBetween(1, 100000),
            $faker->firstName(),
            $faker->lastName(),
            $faker->email(),
            $faker->password(),
            $faker->phoneNumber(),
            $faker->address(),
            $birthDate,
            DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-1 year', '+2 years')
            ),
            'employee',
            $faker->randomElement([
                'Manager',
                'Chef',
                'Cashier',
                'Server'
            ]),
            $faker->randomFloat(2, $minSalary, $maxSalary),
            $startDate,
            $faker->randomElements(
                [
                    'Employee of the Month',
                    'Best Customer Service',
                    'Outstanding Performance',
                    'Best Team Player'
                ],
                $faker->numberBetween(0, 4)
            )
        );
    }
}