<?php

namespace App\Factory;

use App\Entity\Auteur;
use App\Enum\NationaliteEnum;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Auteur>
 */
final class AuteurFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return Auteur::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return function (): array {
            $dateNaissance = \DateTimeImmutable::createFromMutable(
                self::faker()->dateTimeBetween('-30 years', '-1 day')
            );

            return [
                'date_naissance' => $dateNaissance,
                'date_deces' => \DateTimeImmutable::createFromMutable(
                    self::faker()->dateTimeBetween(
                        $dateNaissance->modify('+1 second')->format('Y-m-d H:i:s'),
                        'now'
                    )
                ),
                'nationalite' => self::faker()->randomElement(NationaliteEnum::cases()),
                'nomPrenom' => self::faker()->firstName().' '.self::faker()->lastName(),
                // 'livres' => LivreFactory::new()->many(self::faker()->numberBetween(1, 3))
            ];
        };
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Auteur $auteur): void {})
        ;
    }
}
