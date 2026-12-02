<?php

namespace App\Enum;

enum LangueEnum: string
{
    case FRANCAIS = 'Français';
    case ANGLAIS = 'Anglais';
    case ESPAGNOL = 'Espagnol';
    case ALLEMAND = 'Allemand';
    case ARABE = 'Arabe';
    case BENGALI = 'Bengali';
    case CHINOIS = 'Chinois';
    case HINDI = 'Hindi';
    case ITALIEN = 'Italien';
    case JAPONAIS = 'Japonais';
    case COREEN = 'Coréen';
    case NEERLANDAIS = 'Néerlandais';
    case PORTUGAIS = 'Portugais';
    case RUSSE = 'Russe';
    case TURC = 'Turc';

    public function getLabel(): string
    {
        return match ($this) {
            self::FRANCAIS => 'Français',
            self::ANGLAIS => 'Anglais',
            self::ESPAGNOL => 'Espagnol',
            self::ALLEMAND => 'Allemand',
            self::ARABE => 'Arabe',
            self::BENGALI => 'Bengali',
            self::CHINOIS => 'Chinois',
            self::HINDI => 'Hindi',
            self::ITALIEN => 'Italien',
            self::JAPONAIS => 'Japonais',
            self::COREEN => 'Coréen',
            self::NEERLANDAIS => 'Néerlandais',
            self::PORTUGAIS => 'Portugais',
            self::RUSSE => 'Russe',
            self::TURC => 'Turc',
        };
    }
}