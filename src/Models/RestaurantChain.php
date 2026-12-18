<?php

declare(strict_types=1);

namespace App\Models;

use Faker\Factory;
use InvalidArgumentException;
use Override;

class RestaurantChain extends Company
{
    private int $numberOfLocations;

    /** @param RestaurantLocation[] $restaurantLocations */
    public function __construct(
        string $name, 
        int $foundingYear, 
        string $description, 
        string $website, 
        string $phone, 
        string $industry, 
        string $ceo, 
        bool $isPubliclyTraded, 
        string $country, 
        string $founder, 
        int $totalEmployees,
        private int $chainId,
        private array $restaurantLocations,
        private string $cuisineType,
        private bool $hasDriveThru,
        private int $yearFounded,
        private ?string $parentCompany
    ) {
        parent::__construct(
            $name,
            $foundingYear,
            $description,
            $website,
            $phone,
            $industry,
            $ceo,
            $isPubliclyTraded,
            $country,
            $founder,
            $totalEmployees
        );

        $this->numberOfLocations = count($this->restaurantLocations);
    }

    public function addRestaurantLocation(RestaurantLocation $restaurant): void
    {
        $this->restaurantLocations[] = $restaurant;
        $this->numberOfLocations = count($this->restaurantLocations);
    }

    #[Override]
    public function toArray(): array
    {
        $locationsArray = [];

        foreach ($this->restaurantLocations as $location) {
            $locationsArray[] = $location->toArray();
        }

        return array_merge(
            parent::toArray(),
            [
                'cainId' => $this->chainId,
                'restaurantLocations' => $locationsArray,
                'cuisineType' => $this->cuisineType,
                'hasDriveThru' => $this->hasDriveThru,
                'yearFounded' => $this->yearFounded,
                'parentCompany' => $this->parentCompany
            ]
        );
    }

    #[Override]
    public function toString(): string
    {
        $companyString = parent::toString();

        $locationsStrings = [];
        foreach ($this->restaurantLocations as $location) {
            $locationsStrings[] = $location->toString();
        }

        return rtrim($companyString) . "\n"
            . sprintf(
                "Chain Id: %d\n" .
                "Cuisine Type: %s\n" .
                "Number of locations: %d\n" .
                "Has drive thru: %s\n" .
                "Year founded: %d\n" .
                "Parent company: %s\n" .
                "Restaurant Locations: \n%s\n",
                $this->chainId,
                $this->cuisineType,
                $this->numberOfLocations,
                $this->hasDriveThru ? 'Yes' : 'No',
                $this->yearFounded,
                $this->parentCompany ?? 'None',
                implode("\n\n", $locationsStrings)
            );
    }

    #[Override]
    public function toHTML(): string
    {
        $companyHTML = parent::toHTML();

        $locationsHTML = '';

        foreach ($this->restaurantLocations as $location) {
            $locationsHTML .= $location->toHTML();
        }

        return sprintf(
            "
            <section class='restaurant-chain'>
                %s

                <div class='chain-information'>
                    <h3>Restaurant Chain Information</h3>

                    <p>Chain ID: %d</p>
                    <p>Cuisine Type: %s</p>
                    <p>Number of Locations: %d</p>
                    <p>Has Drive Thru: %s</p>
                    <p>Year Founded: %d</p>
                    <p>Parent Company: %s</p>
                </div>

                <div class='restaurant-locations'>
                    <h3>Restaurant Locations</h3>
                    %s
                </div>
            </section>
            ",
            $companyHTML,
            $this->chainId,
            self::escapeHTML($this->cuisineType),
            $this->numberOfLocations,
            $this->hasDriveThru ? 'Yes' : 'No',
            $this->yearFounded,
            self::escapeHTML($this->parentCompany ?? 'None'),
            $locationsHTML
        );
    }

    #[Override]
    public function toMarkdown(): string
    {
        $companyMarkdown = rtrim(parent::toMarkdown());

        $locationsMarkdown = '';

        foreach ($this->restaurantLocations as $location) {
            $locationsMarkdown .=
                rtrim($location->toMarkdown()) . "\n\n";
        }

        $hasDriveThru = $this->hasDriveThru ? 'Yes' : 'No';
        $parentCompany = $this->parentCompany ?? 'None';

        return <<<MARKDOWN
            {$companyMarkdown}

            ## Restaurant Chain Information

            - Chain ID: {$this->chainId}
            - Cuisine Type: {$this->cuisineType}
            - Number of Locations: {$this->numberOfLocations}
            - Has Drive Thru: {$hasDriveThru}
            - Year Founded: {$this->yearFounded}
            - Parent Company: {$parentCompany}

            # Restaurant Locations

            {$locationsMarkdown}
            MARKDOWN;
    }

    #[Override]
    public static function randomGenerator(
        ?int $chainEmployeeCount = null,
        float $minSalary = 200000,
        float $maxSalary = 600000,
        ?int $minZipCode = null,
        ?int $maxZipCode = null,
        ?int $locationCount = null
    ): RestaurantChain
    {
        $faker = Factory::create();

        $restaurantLocations = [];
        $locationCount ??= $faker->numberBetween(3, 10);
        $totalEmployees = 0;

        $baseEmployeeCount = null;
        $remainder = 0;
        if ($chainEmployeeCount !== null) {
            $baseEmployeeCount = intdiv($chainEmployeeCount, $locationCount);
            $remainder = $chainEmployeeCount % $locationCount;
        }
        
        for ($i = 0; $i < $locationCount; $i++) {
            $employeeCount = $baseEmployeeCount;

            if ($remainder > $i) {
                $employeeCount++;
            }

            $location = RestaurantLocation::randomGenerator(
                $employeeCount,
                $minSalary,
                $maxSalary,
                $minZipCode,
                $maxZipCode
            );

            $restaurantLocations[] = $location;

            $totalEmployees += count($location->toArray()['employees']);
        }

        $foundingYear = $faker->numberBetween(
            1900,
            (int) date('Y')
        );

        return new RestaurantChain(
            $faker->company(),
            $foundingYear,
            $faker->paragraph(),
            $faker->url(),
            $faker->phoneNumber(),
            'Food Service',
            $faker->name(),
            $faker->boolean(),
            $faker->country(),
            $faker->name(),
            $totalEmployees,
            $faker->numberBetween(1, 100000),
            $restaurantLocations,
            $faker->randomElement([
                'Italian',
                'French',
                'Japanese',
                'Chinese',
                'American',
                'Mexican'
            ]),
            $faker->boolean(),
            $faker->numberBetween($foundingYear, (int) date('Y')),
            $faker->boolean() ? $faker->company() : null
        );
    }
}