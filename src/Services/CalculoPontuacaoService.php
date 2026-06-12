<?php

namespace App\Services;

class CalculoPontuacaoService {
    public static function calcular(int $golsA, int $golsB, int $palpiteA, int $palpiteB): int {
        $vencedorReal = $golsA <=> $golsB;
        $vencedorPalpite = $palpiteA <=> $palpiteB;
        $placarExato = ($golsA === $palpiteA && $golsB === $palpiteB);

        // Se acertou o placar exato (seja vitória ou empate)
        if ($placarExato) {
            return 20; // 10 (base) + 10 (extra)
        }

        // Se acertou apenas o vencedor ou apenas o empate
        if ($vencedorReal === $vencedorPalpite) {
            return 10;
        }

        // Errou o vencedor/resultado
        return -2;
    }
}
