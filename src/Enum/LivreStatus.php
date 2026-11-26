<?php
namespace App\Enum;

enum LivreStatus: string
{
    case DISPONIBLE = 'disponible';
    case INDISPONIBLE = 'indisponible';

    public function getLabel(): string
    {
        return match ($this) {
            self::DISPONIBLE => 'Disponible', 
            self::INDISPONIBLE => 'Indisponible',
        };
    }
}