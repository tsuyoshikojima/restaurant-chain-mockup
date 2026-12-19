<?php

declare(strict_types=1);

namespace App\Models;

use App\Interfaces\FileConvertible;
use Faker\Factory;
use Override;

class RestaurantLocation implements FileConvertible
{
    /** @param Employee[] $employees */
    public function __construct(
        private string $name,
        private string $address,
        private string $city,
        private string $state,
        private string $zipCode,
        private array $employees,
        private bool $isOpen
    ) {
    }

    #[Override]
    public function toArray(): array
    {
        $employeesArray = [];

        foreach ($this->employees as $employee) {
            $employeesArray[] = $employee->toArray();
        }

        return [
            'name' => $this->name,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'zipCode' => $this->zipCode,
            'employees' => $employeesArray,
            'isOpen' => $this->isOpen
        ];
    }

    #[Override]
    public function toString(): string
    {
        $employeesArray = [];

        foreach ($this->employees as $employee) {
            $employeesArray[] = $employee->toString();
        }

        return sprintf(
            "Name: %s\n" .
            "Address: %s\n" .
            "City: %s\n" .
            "State: %s\n" .
            "Zip code: %s\n" .
            "Is open: %s\n" .
            "Employees: \n%s\n",
            $this->name,
            $this->address,
            $this->city,
            $this->state,
            $this->zipCode,
            $this->isOpen ? 'Yes' : 'No',
            implode("\n", $employeesArray)
        );
    }

    #[Override]
    public function toHTML(): string
    {
        $employeesHTML = '';

        foreach ($this->employees as $employee) {
            $employeesHTML .= $employee->toHTML();
        }

        return sprintf(
            "
            <details class='restaurant-location'>
                <summary>%s</summary>

                <div class='location-information'>
                    <p>Name: %s</p>
                    <p>Address: %s</p>
                    <p>City: %s</p>
                    <p>State: %s</p>
                    <p>Zip Code: %s</p>
                    <p>Status: %s</p>
                </div>

                <div class='employee-list'>
                    <h4>Employees:</h4>
                    %s
                </div>
            </details>
            ",
            self::escapeHTML($this->name),
            self::escapeHTML($this->name),
            self::escapeHTML($this->address),
            self::escapeHTML($this->city),
            self::escapeHTML($this->state),
            self::escapeHTML($this->zipCode),
            $this->isOpen ? 'Open' : 'Closed',
            $employeesHTML
        );
    }

    #[Override]
    public function toMarkdown(): string
    {
        $employeesMarkdown = "";
        foreach ($this->employees as $employee) {
            $employeesMarkdown .= $employee->toMarkdown() . "\n\n";
        }

        $isOpen = $this->isOpen ? 'Yes' : 'No';

        return <<<MARKDOWN
            ## Restaurant Location: {$this->name}

            - Address: {$this->address}
            - City: {$this->city}
            - State: {$this->state}
            - Zip code: {$this->zipCode}
            - Is open: {$isOpen}

            ### Employees

            {$employeesMarkdown}
            MARKDOWN;
    }

    public static function randomGenerator(
        ?int $employeeCount = null,
        float $minSalary = 200000,
        float $maxSalary = 600000,
        ?int $minZipCode = null,
        ?int $maxZipCode = null
    ): RestaurantLocation
    {
        $faker = Factory::create();

        $employeesArray = [];
        $employeeCount ??= $faker->numberBetween(3, 10);

        for ($i = 0; $i < $employeeCount; $i++) {
            $employeesArray[] = Employee::randomGenerator($minSalary, $maxSalary);
        }

        if ($minZipCode !== null && $maxZipCode !== null) {
            $postCode = sprintf("%05d", $faker->numberBetween($minZipCode, $maxZipCode));
        }

        return new RestaurantLocation(
            $faker->company(),
            $faker->streetAddress(),
            $faker->city(),
            $faker->state(),
            $postCode ?? $faker->postcode(),
            $employeesArray,
            $faker->boolean()
        );
    }

    private static function escapeHTML(string $value): string
    {
        return htmlspecialchars(
            $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }
}