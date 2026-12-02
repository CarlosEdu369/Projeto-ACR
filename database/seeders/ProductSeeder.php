<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productsByCategory = [
            'mesas' => [
                ['name' => 'Mesa de Jantar Aurora', 'slug' => 'mesa-de-jantar-aurora', 'description' => 'Mesa de jantar em madeira de carvalho, pensada para reunir a família à volta da mesa.', 'price' => 699.90, 'is_featured' => true],
                ['name' => 'Mesa Redonda Íris', 'slug' => 'mesa-redonda-iris', 'description' => 'Mesa redonda de linhas suaves, ideal para refeições descontraídas e espaços acolhedores.', 'price' => 449.90, 'is_featured' => false],
                ['name' => 'Mesa de Centro Nórdica', 'slug' => 'mesa-de-centro-nordica', 'description' => 'Mesa de centro compacta com acabamento natural e espaço para os essenciais da sala.', 'price' => 189.90, 'is_featured' => false],
                ['name' => 'Mesa Lateral Raiz', 'slug' => 'mesa-lateral-raiz', 'description' => 'Mesa lateral versátil para apoiar um livro, uma bebida ou o candeeiro de leitura.', 'price' => 129.90, 'is_featured' => false],
            ],
            'cadeiras' => [
                ['name' => 'Cadeira de Jantar Oliva', 'slug' => 'cadeira-de-jantar-oliva', 'description' => 'Cadeira confortável com estrutura em madeira e assento acolchoado em tecido neutro.', 'price' => 149.90, 'is_featured' => true],
                ['name' => 'Poltrona Serena', 'slug' => 'poltrona-serena', 'description' => 'Poltrona envolvente para criar um recanto de leitura e descanso.', 'price' => 399.90, 'is_featured' => false],
                ['name' => 'Cadeira de Escritório Lume', 'slug' => 'cadeira-de-escritorio-lume', 'description' => 'Cadeira de linhas simples com apoio confortável para trabalhar em casa.', 'price' => 229.90, 'is_featured' => false],
                ['name' => 'Banco Alto Linha', 'slug' => 'banco-alto-linha', 'description' => 'Banco alto com apoio para os pés, perfeito para balcões e ilhas de cozinha.', 'price' => 119.90, 'is_featured' => false],
            ],
            'sofas' => [
                ['name' => 'Sofá Modular Brisa', 'slug' => 'sofa-modular-brisa', 'description' => 'Sofá modular de tecido macio que se adapta a diferentes salas e momentos.', 'price' => 1299.90, 'is_featured' => true],
                ['name' => 'Sofá de Três Lugares Horizonte', 'slug' => 'sofa-tres-lugares-horizonte', 'description' => 'Sofá espaçoso com linhas intemporais e almofadas confortáveis.', 'price' => 1599.90, 'is_featured' => false],
                ['name' => 'Sofá-Cama Refúgio', 'slug' => 'sofa-cama-refugio', 'description' => 'Sofá-cama funcional para receber visitas sem abdicar do conforto diário.', 'price' => 899.90, 'is_featured' => false],
                ['name' => 'Chaise Longue Nuvem', 'slug' => 'chaise-longue-nuvem', 'description' => 'Chaise longue confortável para estender as pernas e aproveitar o tempo em casa.', 'price' => 1199.90, 'is_featured' => false],
            ],
            'camas' => [
                ['name' => 'Cama de Casal Alba', 'slug' => 'cama-de-casal-alba', 'description' => 'Cama de casal em madeira com desenho simples e presença acolhedora.', 'price' => 799.90, 'is_featured' => true],
                ['name' => 'Cama Estofada Ninho', 'slug' => 'cama-estofada-ninho', 'description' => 'Cama estofada com cabeceira macia para noites tranquilas e manhãs sem pressa.', 'price' => 999.90, 'is_featured' => false],
                ['name' => 'Cama Individual Pinho', 'slug' => 'cama-individual-pinho', 'description' => 'Cama individual resistente em madeira, adequada para quartos de todas as idades.', 'price' => 499.90, 'is_featured' => false],
                ['name' => 'Estrado Essencial', 'slug' => 'estrado-essencial', 'description' => 'Estrado de suporte firme e ventilado para completar a sua cama.', 'price' => 269.90, 'is_featured' => false],
            ],
            'arrumacao' => [
                ['name' => 'Aparador Raiz', 'slug' => 'aparador-raiz', 'description' => 'Aparador espaçoso para organizar a sala de jantar com um toque natural.', 'price' => 599.90, 'is_featured' => true],
                ['name' => 'Estante Modular Linha', 'slug' => 'estante-modular-linha', 'description' => 'Estante modular para livros, plantas e objetos que contam a sua história.', 'price' => 449.90, 'is_featured' => false],
                ['name' => 'Cómoda Sereno', 'slug' => 'comoda-sereno', 'description' => 'Cómoda de gavetas amplas para manter o quarto organizado.', 'price' => 499.90, 'is_featured' => false],
                ['name' => 'Mesa de Cabeceira Bruma', 'slug' => 'mesa-de-cabeceira-bruma', 'description' => 'Mesa de cabeceira compacta com arrumação prática para o dia a dia.', 'price' => 179.90, 'is_featured' => false],
            ],
            'iluminacao' => [
                ['name' => 'Candeeiro de Pé Luar', 'slug' => 'candeeiro-de-pe-luar', 'description' => 'Candeeiro de pé com luz suave para criar um ambiente acolhedor na sala.', 'price' => 159.90, 'is_featured' => true],
                ['name' => 'Candeeiro de Mesa Areia', 'slug' => 'candeeiro-de-mesa-areia', 'description' => 'Candeeiro de mesa discreto para mesas de cabeceira e recantos de leitura.', 'price' => 89.90, 'is_featured' => false],
                ['name' => 'Candeeiro Suspenso Nórdico', 'slug' => 'candeeiro-suspenso-nordico', 'description' => 'Candeeiro suspenso de linhas limpas para iluminar a mesa de jantar.', 'price' => 219.90, 'is_featured' => false],
                ['name' => 'Aplique de Parede Brisa', 'slug' => 'aplique-de-parede-brisa', 'description' => 'Aplique de parede compacto para uma iluminação confortável e indireta.', 'price' => 69.90, 'is_featured' => false],
            ],
        ];

        foreach ($productsByCategory as $categorySlug => $products) {
            $category = Category::query()->where('slug', $categorySlug)->first();

            if ($category === null) {
                continue;
            }

            $activeProductsCount = Product::query()
                ->where('category_id', $category->id)
                ->where('is_active', true)
                ->count();

            foreach ($products as $productData) {
                if ($activeProductsCount >= 4) {
                    break;
                }

                $product = Product::query()->firstOrCreate(
                    ['slug' => $productData['slug']],
                    [
                        'category_id' => $category->id,
                        'name' => $productData['name'],
                        'description' => $productData['description'],
                        'price' => $productData['price'],
                        'stock' => 10,
                        'is_active' => true,
                        'is_featured' => $productData['is_featured'],
                    ],
                );

                if ($product->wasRecentlyCreated && $product->is_active) {
                    $activeProductsCount++;
                }
            }
        }
    }
}
