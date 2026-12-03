<?php
class Matricula{
        
        private Aluno $aluno;
        private $plano;
        private $meses;
        private $modalidades;

        
        public function __construct(Aluno $aluno, $plano, $meses, $modalidades)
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
            if ($this->plano == 'basico') {
                return 100.00;
            } elseif ($this->plano == 'plus') {
                return 180.00;
            } else{
                return 250.00;
            }
        }

        public function calcularValorModalidade($modalidade)
        {
            if ($modalidade == 'funcional') {
                return 50;
            } elseif ($modalidade == 'natação') {
                return 60;
            } else{
                return 40;
            } 
        }

        public function calcularMensalidade(){
            $total= $this->calcularValorPlano();
            foreach ($this->modalidades as $modalidade) {
                $total += $this->calcularValorModalidade($modalidade);
            }
            return $total;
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