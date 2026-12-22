<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class BackupSetting extends Model
{
    protected $fillable = [
        'frequency', 'time', 'weekday', 'month_day', 'keep',
        'last_run_at', 'last_status', 'last_message',
    ];

    protected $casts = [
        'last_run_at' => 'datetime',
    ];

       public static function current(): self
    {
        return static::first() ?? static::create(['last_run_at' => now()])->refresh();
    }

    /** Última ocorrência programada que já deveria ter rodado. */
    public function lastScheduledOccurrence(?Carbon $now = null): ?Carbon
    {
        $now ??= now();

        if ($this->frequency === 'off') {
            return null;
        }

        [$h, $m] = array_map('intval', explode(':', $this->time));

        if ($this->frequency === 'daily') {
            $c = $now->copy()->setTime($h, $m, 0);
            return $c->greaterThan($now) ? $c->subDay() : $c;
        }

        if ($this->frequency === 'weekly') {
            $c = $now->copy()->setTime($h, $m, 0);
            $c->subDays(($now->dayOfWeek - (int) $this->weekday + 7) % 7);
            return $c->greaterThan($now) ? $c->subWeek() : $c;
        }

        if ($this->frequency === 'monthly') {
            $day = min(max((int) $this->month_day, 1), 28);
            $c = $now->copy()->startOfMonth()->day($day)->setTime($h, $m, 0);
            if ($c->greaterThan($now)) {
                $c = $now->copy()->subMonthNoOverflow()->startOfMonth()->day($day)->setTime($h, $m, 0);
            }
            return $c;
        }

        return null;
    }

    /** Chegou a hora (ou passou, com o computador desligado) e ainda não rodou? */
    public function isDue(): bool
    {
        $ocorrencia = $this->lastScheduledOccurrence();

        if (! $ocorrencia) {
            return false;
        }

        return $this->last_run_at === null || $this->last_run_at->lessThan($ocorrencia);
    }
}