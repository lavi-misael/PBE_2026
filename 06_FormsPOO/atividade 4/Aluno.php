<?php
    class Aluno{
        
        private string $nome;
        private float $peso;
        private float $altura;

        public function __construct($nome, $peso, $altura) 
        {
            $this->nome = $nome;
            $this->peso = $peso;
            $this->altura = $altura;
        }

        public function getNome(){
            return $this->nome;
        }

        public function calcularIMC(){
            if ($this->altura <= 0) {
                return 0;
            }
            
            return $this->peso / ($this->altura ** 2);
        }

        public function classificarIMC(){
            $imc = $this->calcularIMC();

            if ($imc < 18.5) {
                return "Abaixo do peso";
            } elseif ($imc < 25) {
                return "Peso normal";
            } elseif ($imc < 30) {
                return "Sobrepeso";
            } elseif ($imc < 35) {
                return "Obesidade Grau 1";
            } elseif ($imc < 40) {
                return "Obesidade Grau 2";
            } else {
                return "Obesidade Grau 3";
            }
        }
    }
?>