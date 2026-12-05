<?php

declare(strict_types=1);

final class CuestionarioControlador
{
    public function recogerRespuestas(array $datos): array
    {
        $respuestas = [];
        foreach (Cuestionario::PREGUNTAS as $campo => $pregunta) {
            $valor = $datos[$campo] ?? null;
            if (is_string($valor) && isset($pregunta['opciones'][$valor])) {
                $respuestas[$campo] = $valor;
            }
        }

        return $respuestas;
    }
}
