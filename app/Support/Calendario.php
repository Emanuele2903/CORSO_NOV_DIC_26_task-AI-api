<?php

namespace App\Support;

// Le date da scrivere nelle istruzioni per il modello.
// Il modello non sa che giorno è, e sbaglia facilmente i calcoli sulle date
// (che giorno della settimana è il 4 dicembre? quando cade venerdì?).
// Per questo gli diamo le date già calcolate da PHP, invece di fargliele calcolare.
class Calendario
{
    // Restituisce, per esempio:
    //   Oggi è martedì 1 dicembre 2026 (2026-12-01).
    //   Date dei prossimi giorni:
    //   - mercoledì 2026-12-02
    //   - giovedì 2026-12-03
    //   ...
    public static function perPrompt(int $giorni = 7): string
    {
        $oggi = now()->locale('it');

        $righe = ['Oggi è ' . $oggi->isoFormat('dddd D MMMM YYYY') . ' (' . $oggi->toDateString() . ').'];
        $righe[] = 'Date dei prossimi giorni:';
        for ($i = 1; $i <= $giorni; $i++) {
            $giorno = $oggi->copy()->addDays($i);
            $righe[] = '- ' . $giorno->isoFormat('dddd') . ' ' . $giorno->toDateString();
        }

        return implode("\n", $righe);
    }
}
