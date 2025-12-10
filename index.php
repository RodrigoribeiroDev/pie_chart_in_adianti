<?php

class ProjetoForm extends TPage
{
    function __construct()
    {
        parent::__construct();

        // Carrega um arquivo HTML que contém o código do gráfico Google Charts.
        // O THtmlRenderer permite inserir variáveis dentro do template HTML
        // usando seções nomeadas no próprio arquivo.
        $html = new THtmlRenderer('app/resources/google_pie_chart.html');

        // Criação do array que contém os dados do gráfico.
        // A primeira linha define o cabeçalho (nome das colunas).
        $data = [];
        $data[] = ['pessoa', 'valor']; // Cabeçalho da tabela de dados.

        // As linhas seguintes representam cada item que será exibido no gráfico.
        $data[] = ['João', 20];
        $data[] = ['Maria', 30];
        $data[] = ['José', 10];
        $data[] = ['Pedro', 40];

        // Aqui a seção "main" dentro do arquivo google_pie_chart.html será preenchida.
        // Cada chave do array abaixo corresponde a uma variável que o HTML utiliza.
        // - data: JSON com os dados do gráfico.
        // - width e height: dimensões do gráfico.
        // - title: título mostrado no gráfico.
        // - uniqid: usado para gerar um ID único para o gráfico (evita conflito com outros gráficos).
        $html->enableSection('main', [
            'data'   => json_encode($data), // Converte o array PHP para JSON.
            'width'  => '100%',             // Largura do gráfico.
            'height' => '300px',            // Altura do gráfico.
            'title'  => 'Graphic',          // Título exibido no gráfico.
            'uniqid' => uniqid()            // Gera um identificador único.
        ]);

        // Adiciona o conteúdo renderizado à página.
        // O TPage permite que qualquer componente visual seja incluído.
        $this->add($html);
    }
}
