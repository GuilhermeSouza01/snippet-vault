<?php

namespace Database\Factories;

use App\Models\Snippet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Snippet>
 */
class SnippetFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $language = fake()->randomElement(array_keys(Snippet::LANGUAGES));

        return [
            'user_id' => User::factory(),
            'language' => $language,
        ] + $this->snippetFor($language);
    }

    public function php(): static
    {
        return $this->state(fn () => ['language' => 'php'] + $this->snippetFor('php'));
    }

    public function javascript(): static
    {
        return $this->state(fn () => ['language' => 'javascript'] + $this->snippetFor('javascript'));
    }

    public function bash(): static
    {
        return $this->state(fn () => ['language' => 'bash'] + $this->snippetFor('bash'));
    }

    public function sql(): static
    {
        return $this->state(fn () => ['language' => 'sql'] + $this->snippetFor('sql'));
    }

    public function docker(): static
    {
        return $this->state(fn () => ['language' => 'docker'] + $this->snippetFor('docker'));
    }

    /**
     * @return array{title: string, description: string, code: string}
     */
    private function snippetFor(string $language): array
    {
        $snippets = [
            'php' => [
                [
                    'title' => 'Snippets ativos com contagem de favoritos',
                    'description' => 'Lista os snippets ativos ordenados pela quantidade de favoritos.',
                    'code' => <<<'PHP'
                        $snippets = Snippet::query()
                            ->where('active', true)
                            ->withCount('favorites')
                            ->orderByDesc('favorites_count')
                            ->limit(10)
                            ->get();
                        PHP,
                ],
                [
                    'title' => 'Agrupando coleção por linguagem',
                    'description' => 'Usa groupBy do Collection para contar itens por linguagem.',
                    'code' => <<<'PHP'
                        $counts = $snippets
                            ->groupBy('language')
                            ->map->count();

                        return $counts->all();
                        PHP,
                ],
            ],
            'javascript' => [
                [
                    'title' => 'Debounce para eventos de digitação',
                    'description' => 'Atrasa a execução da função até o usuário parar de digitar.',
                    'code' => <<<'JS'
                        function debounce(fn, delay = 300) {
                            let timer;

                            return (...args) => {
                                clearTimeout(timer);
                                timer = setTimeout(() => fn(...args), delay);
                            };
                        }
                        JS,
                ],
                [
                    'title' => 'Agrupando itens com reduce',
                    'description' => 'Agrupa uma lista de objetos por uma chave usando reduce.',
                    'code' => <<<'JS'
                        const grouped = items.reduce((acc, item) => {
                            (acc[item.category] ??= []).push(item);
                            return acc;
                        }, {});
                        JS,
                ],
            ],
            'bash' => [
                [
                    'title' => 'Backup compactado de um diretório',
                    'description' => 'Cria um arquivo .tar.gz com a data atual no nome.',
                    'code' => <<<'BASH'
                        tar -czf "backup-$(date +%F).tar.gz" ./storage/app
                        BASH,
                ],
                [
                    'title' => 'Encontrar arquivos alterados hoje',
                    'description' => 'Lista arquivos modificados nas últimas 24 horas.',
                    'code' => <<<'BASH'
                        find . -type f -mtime -1 -not -path "./vendor/*" -print
                        BASH,
                ],
            ],
            'sql' => [
                [
                    'title' => 'Top 10 clientes por faturamento',
                    'description' => 'Soma os pedidos por cliente e ordena do maior para o menor.',
                    'code' => <<<'SQL'
                        SELECT customers.name, SUM(orders.total) AS revenue
                        FROM customers
                        INNER JOIN orders ON orders.customer_id = customers.id
                        GROUP BY customers.id, customers.name
                        ORDER BY revenue DESC
                        LIMIT 10;
                        SQL,
                ],
                [
                    'title' => 'Pedidos criados nos últimos 7 dias',
                    'description' => 'Filtra pedidos recentes com o total de itens.',
                    'code' => <<<'SQL'
                        SELECT orders.id, orders.total, COUNT(order_items.id) AS items
                        FROM orders
                        LEFT JOIN order_items ON order_items.order_id = orders.id
                        WHERE orders.created_at >= NOW() - INTERVAL '7 days'
                        GROUP BY orders.id, orders.total;
                        SQL,
                ],
            ],
            'docker' => [
                [
                    'title' => 'Dockerfile multi-stage para PHP',
                    'description' => 'Compila assets com Node e copia o resultado para uma imagem PHP enxuta.',
                    'code' => <<<'DOCKER'
                        FROM node:22-alpine AS assets
                        WORKDIR /app
                        COPY package*.json ./
                        RUN npm ci && npm run build

                        FROM php:8.4-fpm-alpine
                        WORKDIR /var/www/html
                        COPY --from=assets /app/public/build ./public/build
                        COPY . .
                        DOCKER,
                ],
                [
                    'title' => 'Limpeza de recursos não utilizados',
                    'description' => 'Remove containers parados, imagens e volumes sem uso.',
                    'code' => <<<'DOCKER'
                        docker system prune -af --volumes
                        DOCKER,
                ],
            ],
        ];

        return fake()->randomElement($snippets[$language]);
    }
}
