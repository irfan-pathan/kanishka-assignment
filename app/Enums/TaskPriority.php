<?php

namespace App\Enums;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Urgent = 'urgent';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Low => 'bg-gray-50 text-gray-600 ring-gray-200',
            self::Medium => 'bg-sky-50 text-sky-700 ring-sky-200',
            self::High => 'bg-orange-50 text-orange-700 ring-orange-200',
            self::Urgent => 'bg-red-50 text-red-700 ring-red-200',
        };
    }
}
