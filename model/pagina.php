<?php
class Pagina {
    public function Buscar(){
                $paginas =[
                    'inicio' => [
                        'nome' => 'Inicio',
                        'titulo' => 'Gabriel Konrad - Portfólio Profissional',
                        'sobre' => 'Meu portifólio Profissional'
                    ], 
                    'sobre' => [
                        'nome' => 'Sobre',
                        'titulo' => 'Sobre Gabriel Konrad',
                        'sobre' => 'Sou um alunoo do ensino médio com um curso técnico em informática, e estou aprendendo a programar em PHP, SQL, HTML, CSS e JavaScript.'
                    ], 
                    'projetos' => [
                        'nome' => 'Projetos',
                        'titulo' => 'Meus Projetos',
                        'sobre' => 'Aqui estão alguns dos projetos que desenvolvi durante meu aprendizado em programação.'
                    ],
                    'linguagens' => [
                        'nome' => 'Linguagens',
                        'titulo' => 'Linguagens que eu sei e uso',
                        'sobre' => 'Tenho conhecimento em várias linguagens de programação.'
                    ]
                ];
                return $paginas;
    }
}
?>