<?php
class Pagina {
    public function Buscar(string $Nome){
                $paginas =[
                    'inicio' => [
                        'nome' => 'Inicio',
                        'titulo' => 'Portfólio Profissional',
                        'sobre' => 'Lorem epsteing'
                    ], 
                    'sobre' => [
                        'nome' => 'Sobre',
                        'titulo' => 'Sobre Gabriel Konrad',
                        'sobre' => 'Lorem epsteing'
                    ], 
                    'projetos' => [
                        'nome' => 'Projetos',
                        'titulo' => 'Meus Projetos',
                        'sobre' => 'Lorem epsteing'
                    ],
                    'linguagens' => [
                        'nome' => 'Linguagens',
                        'titulo' => 'Linguagens que eu sei e uso',
                        'sobre' => 'Lorem epsteing'
                    ]
                ];
                return $paginas[$Nome];
    }
}
?>