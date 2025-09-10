<?php
 
namespace App\Enums;
 
trait Enumerable
{
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
 
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }
 
    public static function options(): array
    {
        return array_map(fn ($case) => [
            'label' => self::label($case),
            'value' => $case->value,
        ], self::cases());
    }
 
    public static function toArray(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn ($case) => self::label($case), self::cases())
        );
    }
 
    public static function label(?self $case = null): string
    {
        return method_exists($case, 'label') ? $case->label() : ucfirst(str_replace('_', ' ', $case->name));
    }
 
    public static function fromValue(string|int $value): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->value === $value) {
                return $case;
            }
        }
 
        return null;
    }
}
 