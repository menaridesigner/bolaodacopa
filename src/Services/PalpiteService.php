<?php

namespace App\Services;

class PalpiteService {
    /**
     * Verifica se o usuário ainda pode palpitar em um jogo.
     * Regra: Até 5 minutos antes do início da partida.
     */
    public static function podePalpitar(int $jogoId): bool {
        $jogo = \App\Models\Jogo::findById($jogoId);
        if (!$jogo) return false;

        $tz = new \DateTimeZone('America/Sao_Paulo');
        // O banco de dados armazena como texto, criamos o DateTime baseado nele
        $dataJogo = new \DateTime($jogo['data_hora'], $tz);
        $agora = new \DateTime('now', $tz);
        
        // Fechamento 5 minutos antes
        $limite = clone $dataJogo;
        $limite->modify('-5 minutes');

        return $agora < $limite;
    }

    /**
     * Retorna os segundos restantes para o fechamento (Início - 5 min - Agora)
     */
    public static function segundosRestantes(string $dataHora): int {
        $tz = new \DateTimeZone('America/Sao_Paulo');
        $dataJogo = new \DateTime($dataHora, $tz);
        $agora = new \DateTime('now', $tz);
        
        // O limite é 5 minutos antes do início
        $limite = clone $dataJogo;
        $limite->modify('-5 minutes');
        
        $diff = $limite->getTimestamp() - $agora->getTimestamp();

        return max(0, $diff);
    }
}
