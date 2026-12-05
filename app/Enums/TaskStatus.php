<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Testing = 'testing';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InProgress => 'In Progress',
            self::Testing => 'Testing',
            self::Completed => 'Completed',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-slate-100 text-slate-700 ring-slate-300',
            self::InProgress => 'bg-blue-50 text-blue-700 ring-blue-300',
            self::Testing => 'bg-amber-50 text-amber-800 ring-amber-300',
            self::Completed => 'bg-emerald-50 text-emerald-700 ring-emerald-300',
        };
    }

    // Admin can move a task to any status.
    // Employee moves one step forward, or back from Testing to In Progress.
    // Only admin can mark a task as Completed.
    public function allowedTransitionsFor(bool $isAdmin): array
    {
        if ($isAdmin) {
            return array_values(array_filter(self::cases(), fn ($status) => $status !== $this));
        }

        return match ($this) {
            self::Pending => [self::InProgress],
            self::InProgress => [self::Testing],
            self::Testing => [self::InProgress],
            self::Completed => [],
        };
    }
}
