<?php

namespace App\Support;

/**
 * Siuntų punkto darbo laikas.
 *
 * Saugomas formatas (drop_points.work_hours JSON):
 *   monday … sunday  – "HH:MM - HH:MM" arba "-" (nedirba)
 *   lunch            – "HH:MM - HH:MM" arba "" (pietų pertraukos nėra)
 *   mondayFriday     – išvestinė I–V santrauka seniems naudotojams (el. laiškai, SMS, išorinės integracijos)
 *
 * Senas formatas (mondayFriday / saturday / sunday, tekstas arba {from,to,closed}) skaitomas toliau.
 */
class DropPointWorkHours
{
    public const DAYS = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    public const WEEKDAYS = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

    public const DAY_LABELS = [
        'monday' => 'I',
        'tuesday' => 'II',
        'wednesday' => 'III',
        'thursday' => 'IV',
        'friday' => 'V',
        'saturday' => 'VI',
        'sunday' => 'VII',
    ];

    public const DAY_NAMES = [
        'monday' => 'Pirmadienis',
        'tuesday' => 'Antradienis',
        'wednesday' => 'Trečiadienis',
        'thursday' => 'Ketvirtadienis',
        'friday' => 'Penktadienis',
        'saturday' => 'Šeštadienis',
        'sunday' => 'Sekmadienis',
    ];

    public const CLOSED = '-';

    /**
     * Bet kurio formato reikšmę paverčia į "HH:MM - HH:MM", "-" (nedirba) arba null (nenurodyta).
     */
    public static function value(mixed $raw): ?string
    {
        if (is_array($raw)) {
            if (! empty($raw['closed'])) {
                return self::CLOSED;
            }

            $from = self::time($raw['from'] ?? null);
            $to = self::time($raw['to'] ?? null);

            return ($from && $to) ? "{$from} - {$to}" : null;
        }

        if (! is_string($raw)) {
            return null;
        }

        $raw = trim($raw);

        if ($raw === '' || $raw === '-') {
            return $raw === '' ? null : self::CLOSED;
        }

        if (preg_match('/^(\d{1,2}:\d{2})(?::\d{2})?\s*[-–]\s*(\d{1,2}:\d{2})(?::\d{2})?$/u', $raw, $m)) {
            return self::time($m[1]).' - '.self::time($m[2]);
        }

        // "08:00 - " ir pan. – neužbaigta reikšmė iš senos formos
        if (preg_match('/^[\s\-–:]*$/u', $raw) || preg_match('/^\d{1,2}:\d{2}\s*[-–]\s*$|^\s*[-–]\s*\d{1,2}:\d{2}$/u', $raw)) {
            return null;
        }

        return $raw;
    }

    /**
     * @return array<string, ?string> monday…sunday => reikšmė
     */
    public static function days(?array $workHours): array
    {
        $workHours ??= [];
        $days = [];

        foreach (self::DAYS as $day) {
            $legacyKey = in_array($day, self::WEEKDAYS, true) ? 'mondayFriday' : $day;
            $hasOwn = array_key_exists($day, $workHours) && in_array($day, self::WEEKDAYS, true);

            $days[$day] = self::value($hasOwn ? $workHours[$day] : ($workHours[$legacyKey] ?? null));
        }

        return $days;
    }

    public static function lunch(?array $workHours): ?string
    {
        $value = self::value($workHours['lunch'] ?? null);

        return $value === self::CLOSED ? null : $value;
    }

    /**
     * Sugrupuoja iš eilės einančias dienas su tuo pačiu darbo laiku.
     *
     * @return array<int, array{label: string, hours: string}>
     */
    public static function groups(?array $workHours, string $closedText = 'Nedirba', string $unknownText = 'Nenurodyta'): array
    {
        $groups = [];

        foreach (self::days($workHours) as $day => $value) {
            $last = count($groups) - 1;

            if ($last >= 0 && $groups[$last]['value'] === $value) {
                $groups[$last]['to'] = $day;

                continue;
            }

            $groups[] = ['from' => $day, 'to' => $day, 'value' => $value];
        }

        return array_map(static function (array $group) use ($closedText, $unknownText): array {
            $label = self::DAY_LABELS[$group['from']];

            if ($group['to'] !== $group['from']) {
                $label .= '–'.self::DAY_LABELS[$group['to']];
            }

            return [
                'label' => $label,
                'hours' => match ($group['value']) {
                    null => $unknownText,
                    self::CLOSED => $closedText,
                    default => $group['value'],
                },
            ];
        }, $groups);
    }

    /**
     * Tekstinė santrauka SMS žinutėms ir el. laiškams (po eilutę kiekvienai dienų grupei).
     *
     * @return array<int, string>
     */
    public static function lines(?array $workHours): array
    {
        if (empty($workHours)) {
            return [];
        }

        $lines = array_map(
            static fn (array $group): string => "{$group['label']}: {$group['hours']}",
            self::groups($workHours),
        );

        if ($lunch = self::lunch($workHours)) {
            $lines[] = "Pietų pertrauka: {$lunch}";
        }

        return $lines;
    }

    /**
     * Paruošia reikšmę saugojimui: kiekviena diena atskirai + pietų pertrauka + sena I–V santrauka.
     */
    public static function toStorage(?array $input): ?array
    {
        if ($input === null) {
            return null;
        }

        $days = self::days($input);
        $stored = [];

        foreach ($days as $day => $value) {
            $stored[$day] = $value ?? self::CLOSED;
        }

        $stored['lunch'] = self::lunch($input) ?? '';
        $stored['mondayFriday'] = self::weekdaySummary($stored);

        return $stored;
    }

    /**
     * Administravimo formos būsena: kiekvienai dienai ir pietų pertraukai {from, to, closed}.
     *
     * @return array<string, array{from: ?string, to: ?string, closed: bool}>
     */
    public static function toFormState(?array $workHours): array
    {
        $state = [];

        foreach (self::days($workHours) + ['lunch' => self::lunch($workHours)] as $key => $value) {
            $range = ($value && $value !== self::CLOSED) ? explode(' - ', $value) : [null, null];

            $state[$key] = [
                'from' => $range[0] ?? null,
                'to' => $range[1] ?? null,
                'closed' => $range[0] === null,
            ];
        }

        return $state;
    }

    /**
     * I–V santrauka senam "mondayFriday" laukui.
     */
    private static function weekdaySummary(array $days): string
    {
        $values = array_map(static fn (string $day) => $days[$day], self::WEEKDAYS);

        if (count(array_unique($values)) === 1) {
            return $values[0];
        }

        $parts = [];
        $start = 0;

        foreach ($values as $index => $value) {
            if (($values[$index + 1] ?? null) === $value) {
                continue;
            }

            $label = self::DAY_LABELS[self::WEEKDAYS[$start]];

            if ($index !== $start) {
                $label .= '–'.self::DAY_LABELS[self::WEEKDAYS[$index]];
            }

            $parts[] = $label.' '.($value === self::CLOSED ? 'nedirba' : $value);
            $start = $index + 1;
        }

        return implode(', ', $parts);
    }

    private static function time(mixed $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^(\d{1,2}):(\d{2})/', trim($value), $m)) {
            return null;
        }

        return str_pad($m[1], 2, '0', STR_PAD_LEFT).':'.$m[2];
    }
}
