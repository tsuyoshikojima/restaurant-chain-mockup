<?php

declare(strict_types=1);

namespace App\Models;

use App\Interfaces\FileConvertible;
use Override;
use Faker\Factory;

class Company implements FileConvertible
{
    public function __construct(
        private string $name,
        private int $foundingYear,
        private string $description,
        private string $website,
        private string $phone,
        private string $industry,
        private string $ceo,
        private bool $isPubliclyTraded,
        private string $country,
        private string $founder,
        private int $totalEmployees
    ) {
    }

    #[Override]
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'foundingYear' => $this->foundingYear,
            'description' => $this->description,
            'website' => $this->website,
            'phone' => $this->phone,
            'industry' => $this->industry,
            'ceo' => $this->ceo,
            'isPubliclyTraded' => $this->isPubliclyTraded,
            'country' => $this->country,
            'founder' => $this->founder,
            'totalEmployees' => $this->totalEmployees
        ];
    }

    #[Override]
    public function toString(): string
    {
        $result = '';

        foreach ($this->toArray() as $key => $value) {
            $value = self::formatValue($value);
            $result .= "$key: $value\n";
        }

        return $result;
    }

    #[Override]
    public function toHTML(): string
    {
        return sprintf(
            "
            <div class='company-information'>
                <p>Company Name: %s</p>
                <p>Founding Year: %d</p>
                <p>Description: %s</p>
                <p>Website: %s</p>
                <p>Phone: %s</p>
                <p>Industry: %s</p>
                <p>CEO: %s</p>
                <p>Publicly Traded: %s</p>
                <p>Country: %s</p>
                <p>Founder: %s</p>
                <p>Total Employees: %d</p>
            </div>
            ",
            self::escapeHTML($this->name),
            $this->foundingYear,
            self::escapeHTML($this->description),
            self::escapeHTML($this->website),
            self::escapeHTML($this->phone),
            self::escapeHTML($this->industry),
            self::escapeHTML($this->ceo),
            self::formatValue($this->isPubliclyTraded),
            self::escapeHTML($this->country),
            self::escapeHTML($this->founder),
            $this->totalEmployees
        );
    }

    #[Override]
    public function toMarkdown(): string
    {
        $result = "## Company: {$this->name}\n\n";

        foreach ($this->toArray() as $key => $value) {
            $value = self::formatValue($value);
            $result .= "- $key: $value\n";
        }

        return $result;
    }

    private static function formatValue(
        string|int|bool $value
    ): string {
        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        return (string) $value;
    }

    private static function escapeHTML(string $value): string
    {
        return htmlspecialchars(
            $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    public static function randomGenerator(): Company
    {
        $faker = Factory::create();

        return new Company(
            $faker->company(),
            $faker->numberBetween(1900, (int) date('Y')),
            $faker->paragraph(),
            $faker->url(),
            $faker->phoneNumber(),
            'Food Service',
            $faker->name(),
            $faker->boolean(),
            $faker->country(),
            $faker->name(),
            $faker->numberBetween(10, 10000)
        );
    }
}