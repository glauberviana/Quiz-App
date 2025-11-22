<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpa a tabela antes de popular para não duplicar se rodar 2x
        Question::truncate();

        $questions = [
            // --- LARAVEL ---
            [
                'statement' => 'Qual é o comando para iniciar o servidor de desenvolvimento do Laravel?',
                'options' => ['php artisan start', 'php artisan serve', 'php artisan run', 'laravel serve'],
                'correct_option' => 'php artisan serve'
            ],
            [
                'statement' => 'No padrão MVC utilizado pelo Laravel, o que representa o "M"?',
                'options' => ['Middleware', 'Migration', 'Model', 'Method'],
                'correct_option' => 'Model'
            ],
            [
                'statement' => 'Qual arquivo é usado para configurar variáveis de ambiente no Laravel?',
                'options' => ['config.php', '.env', 'environment.xml', 'settings.json'],
                'correct_option' => '.env'
            ],
            [
                'statement' => 'Qual gerenciador de dependências o Laravel utiliza?',
                'options' => ['NPM', 'Composer', 'Yarn', 'Pip'],
                'correct_option' => 'Composer'
            ],
            [
                'statement' => 'Qual método HTTP é geralmente usado para atualizar dados existentes em uma API REST?',
                'options' => ['GET', 'POST', 'PUT/PATCH', 'DELETE'],
                'correct_option' => 'PUT/PATCH'
            ],

            // --- VUE.JS ---
            [
                'statement' => 'Qual diretiva do Vue.js é usada para realizar "two-way data binding"?',
                'options' => ['v-bind', 'v-if', 'v-model', 'v-on'],
                'correct_option' => 'v-model'
            ],
            [
                'statement' => 'Como se chama o gerenciador de estado oficial recomendado para Vue 3?',
                'options' => ['Vuex', 'Redux', 'Pinia', 'Context API'],
                'correct_option' => 'Pinia'
            ],
            [
                'statement' => 'Qual extensão de arquivo é usada para componentes Single-File do Vue?',
                'options' => ['.js', '.vue', '.html', '.jsx'],
                'correct_option' => '.vue'
            ],
            [
                'statement' => 'O que a diretiva v-if faz?',
                'options' => ['Esconde o elemento com CSS', 'Renderiza o elemento condicionalmente no DOM', 'Cria um loop', 'Vincula um atributo'],
                'correct_option' => 'Renderiza o elemento condicionalmente no DOM'
            ],

            // --- JAVASCRIPT ---
            [
                'statement' => 'Qual palavra-chave declara uma variável que não pode ser reatribuída em JavaScript?',
                'options' => ['var', 'let', 'const', 'static'],
                'correct_option' => 'const'
            ],
            [
                'statement' => 'O que significa JSON?',
                'options' => ['JavaScript Object Notation', 'Java Standard Output Network', 'JavaScript Option Node', 'Java Source Object Network'],
                'correct_option' => 'JavaScript Object Notation'
            ],
            [
                'statement' => 'Qual método é usado para imprimir mensagens no console do navegador?',
                'options' => ['print()', 'console.log()', 'echo()', 'sys.out()'],
                'correct_option' => 'console.log()'
            ],

            // --- HTML / CSS ---
            [
                'statement' => 'Qual propriedade CSS altera a cor do texto?',
                'options' => ['text-color', 'font-color', 'color', 'background-color'],
                'correct_option' => 'color'
            ],
            [
                'statement' => 'Para que serve a tag <head> no HTML?',
                'options' => ['Para criar o cabeçalho visível do site', 'Para conter metadados e links para scripts/estilos', 'Para criar títulos grandes', 'Para o rodapé'],
                'correct_option' => 'Para conter metadados e links para scripts/estilos'
            ],
            [
                'statement' => 'Qual valor da propriedade "display" permite usar Flexbox?',
                'options' => ['grid', 'block', 'flex', 'inline-flex'],
                'correct_option' => 'flex'
            ],

            // --- GERAL / FERRAMENTAS ---
            [
                'statement' => 'O que significa a sigla API?',
                'options' => ['Application Programming Interface', 'Applied Protocol Internet', 'Application Page Interface', 'Access Protocol Integration'],
                'correct_option' => 'Application Programming Interface'
            ],
            [
                'statement' => 'Qual comando Git envia as alterações locais para um repositório remoto?',
                'options' => ['git pull', 'git commit', 'git push', 'git add'],
                'correct_option' => 'git push'
            ],
            [
                'statement' => 'Qual código de status HTTP indica sucesso ("OK")?',
                'options' => ['404', '500', '200', '301'],
                'correct_option' => '200'
            ],
            [
                'statement' => 'Em SQL, qual comando é usado para buscar dados de uma tabela?',
                'options' => ['UPDATE', 'DELETE', 'INSERT', 'SELECT'],
                'correct_option' => 'SELECT'
            ],
            [
                'statement' => 'Qual pasta do Laravel contém os arquivos públicos acessíveis (imagens, css compilado)?',
                'options' => ['/resources', '/public', '/storage', '/config'],
                'correct_option' => '/public'
            ],
        ];

        foreach ($questions as $q) {
            Question::create($q);
        }
    }
}