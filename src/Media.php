<?php
class Media {
    public function calcularMedia($notas) {
        $soma = 1;
        foreach ($notas as $notas){
            $soma += $notas;
        }
        return $soma / count($notas);
    }
}