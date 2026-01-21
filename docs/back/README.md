# 🔧 Backend - FlyQuest

## Visão Geral

Backend robusto desenvolvido com **Laravel Lumen 10**, seguindo princípios **SOLID** e padrões **REST**.

## 🏗️ Arquitetura

### Estrutura de Diretórios

```
app/
├── Console/
│   └── Kernel.php              # Console commands
├── Exceptions/
│   └── Handler.php             # Exception handling
├── Http/
│   ├── Controllers/
│   │   ├── Controller.php      # Base controller
│   │   ├── AreaController.php  # Gestão de áreas
│   │   └── ParecerController.php # Gestão de pareceres
│   └── Middleware/
│       ├── Authenticate.php    # Autenticação
│       └── CorsMiddleware.php  # CORS headers
└── Models/
    ├── User.php                # Modelo de usuário
    ├── Area.php                # Modelo de área
    └── Parecer.php             # Modelo de parecer

bootstrap/
└── app.php                     # Inicialização Lumen

config/
└── database.php                # Configuração de banco

database/
├── migrations/                 # Migrações
│   ├── 2024_01_01_000001_create_users_table.php
│   ├── 2024_01_01_000002_create_areas_table.php
│   └── 2024_01_01_000003_create_pareceres_table.php
└── init.sql                    # Dados iniciais

routes/
├── api.php                     # Rotas API
└── web.php                     # Rotas Web
```

## 🎯 Padrões de Projeto Implementados

### 1. **MVC (Model-View-Controller)**

#### **Model** - Eloquent ORM

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'areas';

    protected $fillable = [
        'nome', 'tipo', 'geojson', 'cor_exibicao', 'descricao'
    ];

    protected $casts = [
        'geojson' => 'array', // Converte automaticamente
    ];

    public function pareceres()
    {
        return $this->hasMany(Parecer::class);
    }
}
```

#### **Controller** - Lógica de Negócio

```php
namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::all();
        return response()->json($areas);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nome' => 'required|string|max:255',
            'tipo' => 'required|in:restricao,seguranca,zona',
            'geojson' => 'required',
        ]);

        $area = Area::create($request->all());
        return response()->json($area, 201);
    }
}
```

#### **View** - Blade Templates

```php
// resources/views/app.blade.php
// SPA que consome a API
```

### 2. **Repository Pattern (Implícito com Eloquent)**

Eloquent já implementa Repository Pattern:

```php
// Eloquent como Repository
$areas = Area::where('tipo', 'restricao')->get();
$area = Area::find($id);
$area = Area::create($data);
```

### 3. **Dependency Injection**

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParecerController extends Controller
{
    // Lumen injeta automaticamente
    public function store(Request $request)
    {
        // $request é injetado
    }
}
```

### 4. **Middleware Pattern**

```php
// app/Http/Middleware/CorsMiddleware.php
namespace App\Http\Middleware;

use Closure;

class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $response->header('Access-Control-Allow-Origin', '*')
                 ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE')
                 ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');

        return $response;
    }
}
```

Registro no bootstrap:

```php
// bootstrap/app.php
$app->middleware([
    App\Http\Middleware\CorsMiddleware::class,
]);
```

### 5. **Active Record Pattern (Eloquent)**

```php
// Criar
$area = new Area();
$area->nome = 'Nova Área';
$area->save();

// Buscar
$area = Area::find(1);

// Atualizar
$area->nome = 'Área Atualizada';
$area->save();

// Deletar
$area->delete();
```

### 6. **Observer Pattern (Eloquent Events)**

```php
class Area extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($area) {
            // Executa antes de criar
            $area->geojson = json_encode($area->geojson);
        });

        static::created(function ($area) {
            // Executa após criar
            \Log::info("Área criada: {$area->nome}");
        });
    }
}
```

### 7. **Factory Pattern (Database Factories)**

```php
// database/factories/AreaFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AreaFactory extends Factory
{
    public function definition()
    {
        return [
            'nome' => $this->faker->city(),
            'tipo' => $this->faker->randomElement(['restricao', 'seguranca', 'zona']),
            'geojson' => json_encode([
                'type' => 'Polygon',
                'coordinates' => [/* ... */]
            ]),
            'cor_exibicao' => $this->faker->hexColor(),
        ];
    }
}
```

### 8. **Strategy Pattern (Validation)**

```php
class AreaController extends Controller
{
    protected function validationRules()
    {
        return [
            'nome' => 'required|string|max:255',
            'tipo' => 'required|in:restricao,seguranca,zona',
            'geojson' => 'required',
            'cor_exibicao' => 'nullable|string|max:7',
        ];
    }

    public function store(Request $request)
    {
        $this->validate($request, $this->validationRules());
        // ...
    }
}
```

## 📐 Princípios SOLID

### **S** - Single Responsibility Principle

Cada classe tem uma única responsabilidade:

```php
// ✅ Correto - Uma responsabilidade
class AreaController extends Controller
{
    // Apenas gerencia requisições HTTP de áreas
}

class Area extends Model
{
    // Apenas representa o modelo de dados
}
```

### **O** - Open/Closed Principle

Aberto para extensão, fechado para modificação:

```php
// Extensão via herança
class BaseController extends Controller
{
    protected function jsonResponse($data, $status = 200)
    {
        return response()->json($data, $status);
    }
}

class AreaController extends BaseController
{
    public function index()
    {
        return $this->jsonResponse(Area::all());
    }
}
```

### **L** - Liskov Substitution Principle

Subclasses podem substituir classes base:

```php
// Todos os controllers podem ser usados como Controller
$controller = new AreaController();
$controller = new ParecerController();
// Ambos implementam métodos padrão
```

### **I** - Interface Segregation Principle

Interfaces específicas:

```php
interface Validatable
{
    public function validate(Request $request);
}

interface Transformable
{
    public function transform($data);
}
```

### **D** - Dependency Inversion Principle

Dependa de abstrações:

```php
// Depende da interface Request, não implementação
public function store(Request $request)
{
    // ...
}
```

## 🔄 Camadas da Aplicação

### 1. **Routes (Rotas)**

```php
// routes/api.php
$router->group(['prefix' => 'api'], function () use ($router) {
    $router->get('/areas', 'AreaController@index');
    $router->post('/areas', 'AreaController@store');
    $router->get('/areas/{id}', 'AreaController@show');
    $router->put('/areas/{id}', 'AreaController@update');
    $router->delete('/areas/{id}', 'AreaController@destroy');
});
```

### 2. **Middleware**

```php
// Validação, autenticação, CORS
$app->middleware([
    App\Http\Middleware\CorsMiddleware::class,
]);

$app->routeMiddleware([
    'auth' => App\Http\Middleware\Authenticate::class,
]);
```

### 3. **Controllers**

```php
// Recebe request, processa, retorna response
public function store(Request $request)
{
    $this->validate($request, $rules);
    $area = Area::create($request->all());
    return response()->json($area, 201);
}
```

### 4. **Models**

```php
// Representa entidade do banco
class Area extends Model
{
    protected $fillable = ['nome', 'tipo', 'geojson'];

    public function pareceres()
    {
        return $this->hasMany(Parecer::class);
    }
}
```

### 5. **Database**

```php
// Eloquent Query Builder
Area::where('tipo', 'restricao')
    ->orderBy('created_at', 'desc')
    ->get();
```

## 🛡️ Segurança

### 1. **Validação de Entrada**

```php
$this->validate($request, [
    'nome' => 'required|string|max:255',
    'tipo' => 'required|in:restricao,seguranca,zona',
    'geojson' => 'required|json',
]);
```

### 2. **Mass Assignment Protection**

```php
class Area extends Model
{
    // Apenas estes campos podem ser preenchidos em massa
    protected $fillable = [
        'nome', 'tipo', 'geojson', 'cor_exibicao', 'descricao'
    ];

    // Protege contra atribuição maliciosa
}
```

### 3. **SQL Injection Protection**

```php
// Eloquent usa prepared statements
Area::where('nome', $userInput)->get(); // ✅ Seguro
```

### 4. **CORS Configuration**

```php
class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $response->header('Access-Control-Allow-Origin', '*')
                 ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE')
                 ->header('Access-Control-Allow-Headers', 'Content-Type');

        return $response;
    }
}
```

## 📊 Relacionamentos Eloquent

### **One to Many**

```php
// User tem muitos Pareceres
class User extends Model
{
    public function pareceres()
    {
        return $this->hasMany(Parecer::class);
    }
}

// Parecer pertence a um User
class Parecer extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

// Uso
$user = User::find(1);
$pareceres = $user->pareceres; // Lazy loading
$pareceres = $user->pareceres()->where('status', 'aprovado')->get();
```

### **Eager Loading (Otimização N+1)**

```php
// ❌ N+1 Problem
$pareceres = Parecer::all();
foreach ($pareceres as $parecer) {
    echo $parecer->user->nome; // Query adicional por parecer
}

// ✅ Solução - Eager Loading
$pareceres = Parecer::with('user')->all();
foreach ($pareceres as $parecer) {
    echo $parecer->user->nome; // Sem queries adicionais
}
```

## 🔍 Query Builder Eloquent

### Operações Comuns

```php
// SELECT * FROM areas
Area::all();

// SELECT * FROM areas WHERE tipo = 'restricao'
Area::where('tipo', 'restricao')->get();

// SELECT * FROM areas WHERE nome LIKE '%zona%'
Area::where('nome', 'like', '%zona%')->get();

// SELECT * FROM areas ORDER BY created_at DESC LIMIT 10
Area::orderBy('created_at', 'desc')->limit(10)->get();

// JOIN
Parecer::join('areas', 'pareceres.area_id', '=', 'areas.id')
    ->select('pareceres.*', 'areas.nome as area_nome')
    ->get();
```

## 🎯 RESTful API Design

### Convenções REST

| Método HTTP | Rota              | Ação         | Controller     |
| ----------- | ----------------- | ------------ | -------------- |
| GET         | `/api/areas`      | Listar todas | `index()`      |
| POST        | `/api/areas`      | Criar nova   | `store()`      |
| GET         | `/api/areas/{id}` | Mostrar uma  | `show($id)`    |
| PUT         | `/api/areas/{id}` | Atualizar    | `update($id)`  |
| DELETE      | `/api/areas/{id}` | Deletar      | `destroy($id)` |

### Respostas HTTP

```php
// 200 OK - Sucesso
return response()->json($area, 200);

// 201 Created - Criado
return response()->json($area, 201);

// 404 Not Found - Não encontrado
return response()->json(['error' => 'Not Found'], 404);

// 422 Unprocessable Entity - Validação falhou
return response()->json(['errors' => $errors], 422);

// 500 Internal Server Error - Erro servidor
return response()->json(['error' => 'Server Error'], 500);
```

## 🗄️ Migrations (Versionamento de Banco)

### Estrutura de Migration

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->enum('tipo', ['restricao', 'seguranca', 'zona']);
            $table->text('geojson');
            $table->string('cor_exibicao', 7)->default('#FF0000');
            $table->text('descricao')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
```

### Comandos

```bash
# Executar migrations
php artisan migrate

# Reverter última migration
php artisan migrate:rollback

# Resetar e executar novamente
php artisan migrate:fresh

# Com dados de teste
php artisan migrate:fresh --seed
```

## 📝 Convenções de Código

### Nomenclatura

```php
// Classes: PascalCase
class AreaController {}

// Métodos: camelCase
public function showArea() {}

// Variáveis: camelCase
$areasList = [];

// Constantes: UPPER_CASE
const MAX_AREAS = 100;
```

### Organização de Métodos

```php
class AreaController extends Controller
{
    // 1. Propriedades
    protected $rules = [];

    // 2. Constructor
    public function __construct() {}

    // 3. CRUD Methods
    public function index() {}
    public function store(Request $request) {}
    public function show($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}

    // 4. Helper Methods (protected/private)
    protected function validateArea(Request $request) {}
}
```

## 🔧 Configuração e Environment

### .env File

```env
APP_NAME=FlyQuest
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080

DB_CONNECTION=sqlite
DB_DATABASE=./database/sarpas.db
```

### Acesso a Configurações

```php
// Ler do .env
$appName = env('APP_NAME', 'FlyQuest');
$debug = env('APP_DEBUG', false);
```

## 🚀 Performance

### Caching

```php
// Cache de queries
$areas = Cache::remember('all_areas', 3600, function () {
    return Area::all();
});
```

### Database Indexing

```php
Schema::create('areas', function (Blueprint $table) {
    $table->id();
    $table->string('nome');

    // Índices para melhorar performance
    $table->index('nome');
    $table->index('tipo');
});
```

## 📚 Conclusão

O backend foi construído seguindo:

- ✅ **Padrões de Projeto**: MVC, Repository, Observer, Factory
- ✅ **Princípios SOLID**: Código limpo e manutenível
- ✅ **RESTful API**: Convenções HTTP padrão
- ✅ **Segurança**: Validação, sanitização, proteção SQL Injection
- ✅ **Performance**: Eager loading, indexação, caching
- ✅ **Escalabilidade**: Arquitetura modular

---

**Desenvolvido com ❤️ pela equipe FlyQuest**
