<?php

namespace App\Factory;

use App\Entity\Livre;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;
use App\Repository\LivreRepository;
use App\Enum\LivreStatus;
use App\Enum\CategorieEnum;

/**
 * @extends PersistentObjectFactory<Livre>
 */
final class LivreFactory extends PersistentObjectFactory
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
        return Livre::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'dateEdition' => \DateTimeImmutable::createFromMutable(
                self::faker()->dateTimeBetween('-20 years', 'now')
            ),
            'numeroISBN' => self::faker()->isbn13(),
            'statut' => self::faker()->randomElement(LivreStatus::cases()),
            'etat' => self::faker()->randomElement(["Neuf","Bon état","État moyen","Mauvais état","Abîmé"]),
            'image' => self::faker()->imageUrl(400, 600, 'couverture', true),
            'nombre_pages' => self::faker()->numberBetween(50, 2000),
            'prix' => self::faker()->numberBetween(2000, 10000),
            'synopsis' => self::faker()->paragraph(25),
            'titre' => self::faker()->sentence(3),
            'categorie' => self::faker()->randomElement(CategorieEnum::cases()),
            'quantite' => self::faker()->numberBetween(0, 100),
            'editeur' => EditeurFactory::new(),
            'auteurs' => AuteurFactory::new()->many(self::faker()->numberBetween(1, 3)),
            'createdBy' => UtilisateurFactory::random(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Livre $livre): void {})
        ;
    }
}
