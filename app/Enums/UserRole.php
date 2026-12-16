<?php

namespace App\Enums;

enum UserRole: string
{
    case Reader = 'reader';
    case Editor = 'editor';
    case Admin = 'admin';

    /**
     * Get the human-readable name of the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Reader => 'Reader',
            self::Editor => 'Editor',
            self::Admin => 'Admin',
        };
    }

    /**
     * Determine whether the role may add and edit recipes.
     */
    public function canManageRecipes(): bool
    {
        return $this === self::Editor || $this === self::Admin;
    }
}
