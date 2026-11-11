<?php
class Matricula{
        
        private $aluno;
        private string $plano;
        private int $meses;
        private array $modalidades;

        
        public function __construct($aluno, $plano, $meses, $modalidades)
        {
            $this->aluno = $aluno;
            $this->plano = $plano;
            $this->meses = $meses;
            $this->modalidades = $modalidades;
        }

        public function getAluno(){
            return $this->aluno;
        }

        public function getPlano(){
            return $this->plano;
        }

        public function getMeses(){
            return $this->meses;
        }

        public function getModalidades(){
            return $this->modalidades;
        }
        public function calcularValorPlano()
        {
            if ($this->plano == 'basico' || $this->plano == 'básico') {
                return 100.00;
            } elseif ($this->plano == 'vip') {
                return 180.00;
            } elseif ($this->plano == 'premium') {
                return 250.00;
            } else {
                return 0.00;
            }
        }

        public function calcularValorModalidade($modalidade)
        {
            if ($modalidade == 'futebol') {
                return 40.00;
            } elseif ($modalidade == 'natação' || $modalidade == 'natacao') {
                return 60.00;
            } elseif ($modalidade == 'musculação' || $modalidade == 'musculacao') {
                return 30.00;
            } elseif ($modalidade == 'pilates') {
                return 50.00;
            } else {
                return 0.00;
            }
        }

        public function calcularMensalidade(){
            $valorPlano = $this->calcularValorPlano();
            $somaModalidades = 0.00;

            foreach ($this->modalidades as $modalidade) {
                $somaModalidades += $this->calcularValorModalidade($modalidade);
            }

            return $valorPlano + $somaModalidades;
        }

        public function calcularPercentualDesconto(){
            if ($this->meses >= 12) {
                return 20; 
            } elseif ($this->meses >= 6) {
                return 10; 
            }

            return 0; 
        }

        public function calcularSubtotal(){
            return $this->calcularMensalidade() * $this->meses;
        }

        public function calcularDesconto(){
            $percentual = $this->calcularPercentualDesconto();
            return $this->calcularSubtotal() * ($percentual / 100);
        }

        public function calcularTotal(){
            return $this->calcularSubtotal() - $this->calcularDesconto();
        }
    }
?>