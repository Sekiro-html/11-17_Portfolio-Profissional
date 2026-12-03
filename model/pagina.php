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
                        'sobre' => 'Aqui estão alguns dos projetos que desenvolvi durante meu aprendizado em programação.',
                        'repositorios' => [
                            [
                                'nomerepo' => '03-17-Site-de-Pascoa',
                                'README' => null,
                                'link' => 'https://github.com/Sekiro-html/03-17-Site-de-Pascoa',
                                'linguagens' => [
                                    'javascript' => 72.1,
                                    'CSS' => 23,
                                    'HTML' => 4.9
                                ]
                            ],
                            [
                                'nomerepo' => '04-24_TabelaPeriodica',
                                'README' => '',
                                'link' => 'https://github.com/Sekiro-html/04-24_TabelaPeriodica',
                                'linguagens' => [
                                    'javascript' => 94.6,
                                    'CSS' => 0.8,
                                    'HTML' => 4.6
                                ]
                            ],
                            [
                                'nomerepo' => 'Projeto-Empresa26',
                                'README' => 'Primeiro projeto de front+back+banco',
                                'link' => 'https://github.com/Sekiro-html/Projeto-Empresa26',
                                'linguagens' => [
                                    'javascript' => 0.2,
                                    'CSS' => 34.8,
                                    'PHP' => 65
                                ]
                            ]
                        ]
                    ],
                    'linguagens' => [
                        'nome' => 'Linguagens',
                        'titulo' => 'Linguagens que eu sei e uso',
                        'sobre' => 'Tenho conhecimento em várias linguagens de programação aqui as linguagens que aprendi e estou aprendendo mais.',
                        'linguagens' => [
                            [
                                'nome' => 'HTML',
                                'img' => './assets/IMG/HTML.png'
                            ],
                            [
                                'nome' => 'CSS',
                                'img' => './assets/IMG/CSS.png'
                            ],
                            [
                                'nome' => 'JS',
                                'img' => './assets/IMG/JS.png'
                            ],
                            [
                                'nome' => 'PHP',
                                'img' => './assets/IMG/PHP.png'
                            ],
                        ]
                    ]
                ];
                return $paginas;
    }
}
?>