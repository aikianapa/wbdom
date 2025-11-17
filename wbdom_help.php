<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Документация wbDom</title>
    <style>
        body { font-family: sans-serif; }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">

    <div class="flex flex-col md:flex-row min-h-screen">
        <aside class="w-full md:w-64 bg-white border-r border-slate-200 p-6 flex-shrink-0">
            <h1 class="text-xl font-bold text-slate-900 mb-6">wbDom</h1>
            <nav id="main-nav">
                <ul class="space-y-2">
                    <li><a href="#introduction" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/introduction.svg'; ?>Введение</a></li>
                    <li><a href="#installation" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/installation.svg'; ?>Установка</a></li>
                    <li><a href="#quick-start" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/quick-start.svg'; ?>Быстрый старт</a></li>
                    <li><a href="#variables" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/variables.svg'; ?>Работа с переменными</a></li>
                    <li><a href="#dom-work" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/dom-manipulation.svg'; ?>Работа с DOM</a></li>
                    <li><a href="#conditions" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/conditions.svg'; ?>Условия</a></li>
                    <li><a href="#loops" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/loops.svg'; ?>Циклы</a></li>
                    <li><a href="#attributes" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/attributes.svg'; ?>Работа с атрибутами</a></li>
                    <li><a href="#output" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/output.svg'; ?>Методы вывода</a></li>
                    <li><a href="#custom-tags" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/custom-tags.svg'; ?>Кастомные теги</a></li>
                    <li><a href="#api-integration" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/api-integration.svg'; ?>Работа с API</a></li>
                    <li><a href="#examples" class="nav-link text-slate-600 hover:text-slate-900 font-medium block flex items-center"><?php include __DIR__ . '/assets/svg/examples.svg'; ?>Примеры</a></li>
                </ul>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10 overflow-y-auto">
            <div id="introduction" class="block">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Введение</h2>
                <p class="mb-4 text-lg text-slate-600">
                    <strong>wbDom</strong> — это мощный шаблонизатор для <strong>Server-Side Rendering (SSR)</strong> и работы с HTML шаблонами с поддержкой условий и циклов. 
                    Библиотека предоставляет jQuery-подобный API для модификации HTML-шаблонов с поддержкой 
                    переменных, условий (if/else), циклов (foreach) и кастомных тегов. Идеально подходит для создания <strong>компонентных шаблонов</strong> 
                    и реализации паттерна <strong>Template Engine</strong> в PHP-приложениях.
                </p>
                
                <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-md mb-4" role="alert">
                    <p class="font-bold mb-2">Основные возможности:</p>
                    <ul class="list-disc ml-6 space-y-1">
                        <li>🎯 jQuery-подобный API - интуитивные методы find(), findAll(), findOne() для DOM-селекторов</li>
                        <li>📝 Работа с переменными - поддержка {{variable}} синтаксиса с точечной нотацией (data binding)</li>
                        <li>🔄 Условия и циклы - встроенная поддержка if/else атрибутов (conditional rendering)</li>
                        <li>🧩 Кастомные теги - модульная система компонентов для Server-Side Rendering</li>
                        <li>🔧 DOM-манипуляции - замена, изменение содержимого элементов (template manipulation)</li>
                        <li>⚡ Производительность - кеширование DOM-документа для быстрой работы (template caching)</li>
                        <li>🌐 SSR-ready - готовые решения для Server-Side Rendering без JavaScript фреймворков</li>
                    </ul>
                </div>

                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-4" role="alert">
                    <p class="font-bold mb-2">Производительность:</p>
                    <p>wbDom автоматически кеширует распарсенный DOM-документ, что обеспечивает высокую скорость 
                    обработки шаблонов даже при многократном использовании. Оптимизирован для работы в production-окружении 
                    с поддержкой <strong>template precompilation</strong> и <strong>hot reload</strong> в режиме разработки.</p>
                </div>

                <div class="bg-purple-100 border-l-4 border-purple-500 text-purple-700 p-4 rounded-md" role="alert">
                    <p class="font-bold mb-2">Современный подход:</p>
                    <p>wbDom поддерживает <strong>компонентную архитектуру</strong>, <strong>декларативные шаблоны</strong> и 
                    <strong>Server-Side Rendering</strong> для создания масштабируемых веб-приложений на PHP.</p>
                </div>
            </div>

            <div id="installation" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Установка</h2>
                
                <div class="space-y-6">
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 p-6 rounded-lg shadow-md border-l-4 border-indigo-500">
                        <h3 class="text-2xl font-bold mb-4 text-indigo-900">Шаг 1: Клонирование репозитория</h3>
                        <p class="mb-3 text-slate-700">Клонируйте репозиторий wbDom на ваш сервер:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>git clone https://gitflic.ru/project/digiport/wbdom.git</code></div>
                        
                        <p class="mb-3 text-slate-700 mt-4">Или добавьте как подмодуль в существующий проект:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>git submodule add https://gitflic.ru/project/digiport/wbdom.git wbdom</code></div>
                    </div>

                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-lg shadow-md border-l-4 border-green-500">
                        <h3 class="text-2xl font-bold mb-4 text-green-900">Шаг 2: Подключение библиотеки</h3>
                        <p class="mb-3 text-slate-700">Подключите файл wbdom.php в начале вашего приложения:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>require_once __DIR__ . '/wbdom/wbdom.php';</code></div>
                        
                        <div class="bg-green-100 p-3 rounded mt-3">
                            <p class="text-sm font-semibold text-green-800">💡 Путь к файлу:</p>
                            <p class="text-sm text-green-700 mt-1">
                                Убедитесь, что путь к файлу соответствует структуре вашего проекта. 
                                Если вы клонировали репозиторий в корневую директорию проекта, используйте путь выше.
                            </p>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-6 rounded-lg shadow-md border-l-4 border-purple-500">
                        <h3 class="text-2xl font-bold mb-4 text-purple-900">Шаг 3: Обновление кода</h3>
                        <p class="mb-3 text-slate-700">Для обновления библиотеки до последней версии выполните:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>cd wbdom
git pull origin master</code></div>
                        
                        <p class="mb-3 text-slate-700 mt-4">Если используете подмодуль:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>git submodule update --remote wbdom</code></div>
                    </div>
                </div>
            </div>

            <div id="quick-start" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Быстрый старт</h2>
                
                <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-md mb-6">
                    <p class="text-sm text-indigo-700">
                        <strong>💡 SSR в действии:</strong> Все примеры ниже демонстрируют Server-Side Rendering - 
                        HTML генерируется на сервере PHP и отправляется клиенту уже готовым, без необходимости 
                        JavaScript для первоначального рендеринга.
                    </p>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 p-6 rounded-lg shadow-md border-l-4 border-indigo-500">
                        <h3 class="text-2xl font-bold mb-4 text-indigo-900">Пример 1: Простая компиляция шаблона</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>&lt;?php
require_once __DIR__ . '/wbdom/wbdom.php';

// Создаем экземпляр с шаблоном
$dom = new wbDom('&lt;h1&gt;Привет, {{name}}!&lt;/h1&gt;');

// Устанавливаем переменные
$dom->variables = ['name' => 'Мир'];

// Получаем результат
echo $dom->outer();
// Вывод: &lt;h1&gt;Привет, Мир!&lt;/h1&gt;</code></div>
                    </div>

                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-lg shadow-md border-l-4 border-green-500">
                        <h3 class="text-2xl font-bold mb-4 text-green-900">Пример 2: Загрузка шаблона из файла</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>&lt;?php
require_once __DIR__ . '/wbdom/wbdom.php';

// Загружаем шаблон из файла
$dom = new wbDom();
$dom->fromFile(__DIR__ . '/templates/index.html');

// Устанавливаем данные
$dom->variables = [
    'title' => 'Главная страница',
    'user' => [
        'name' => 'Иван',
        'email' => 'ivan@example.com'
    ]
];

// Компилируем и выводим
echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-6 rounded-lg shadow-md border-l-4 border-purple-500">
                        <h3 class="text-2xl font-bold mb-4 text-purple-900">Пример 3: Загрузка шаблона из текста</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-3"><code>&lt;?php
require_once __DIR__ . '/wbdom/wbdom.php';

$html = '&lt;div class="card"&gt;
    &lt;h2&gt;{{title}}&lt;/h2&gt;
    &lt;p&gt;{{description}}&lt;/p&gt;
&lt;/div&gt;';

$dom = new wbDom();
$dom->fromText($html);

$dom->variables = [
    'title' => 'Заголовок',
    'description' => 'Описание карточки'
];

echo $dom->outer();</code></div>
                    </div>
                </div>
            </div>

            <div id="variables" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Работа с переменными (Data Binding)</h2>
                
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md mb-6">
                    <p class="text-sm text-green-700">
                        <strong>💡 Data Binding:</strong> Система переменных в wbDom реализует концепцию <strong>одностороннего data binding</strong> 
                        (one-way data binding). Данные передаются из PHP в шаблон и автоматически подставляются в нужные места.
                    </p>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Базовое использование</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;p&gt;Имя: {{name}}, Возраст: {{age}}&lt;/p&gt;');
$dom->variables = [
    'name' => 'Иван',
    'age' => 25
];
echo $dom->outer();
// Вывод: &lt;p&gt;Имя: Иван, Возраст: 25&lt;/p&gt;</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Точечная нотация (вложенные массивы)</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;h1&gt;{{user.name}}&lt;/h1&gt;
    &lt;p&gt;Email: {{user.email}}&lt;/p&gt;
    &lt;p&gt;Город: {{user.address.city}}&lt;/p&gt;
&lt;/div&gt;');

$dom->variables = [
    'user' => [
        'name' => 'Иван Иванов',
        'email' => 'ivan@example.com',
        'address' => [
            'city' => 'Москва',
            'street' => 'Ленина, 1'
        ]
    ]
];

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Доступ к элементам массива</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;li&gt;{{colors[0]}}&lt;/li&gt;
    &lt;li&gt;{{colors[1]}}&lt;/li&gt;
    &lt;li&gt;{{colors[2]}}&lt;/li&gt;
&lt;/ul&gt;');

$dom->variables = [
    'colors' => ['Красный', 'Зеленый', 'Синий']
];

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Метод vars() для установки переменных</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;p&gt;{{user.name}} - {{user.age}} лет&lt;/p&gt;');

// Установка переменных через метод vars()
$dom->vars('user.name', 'Иван');
$dom->vars('user.age', 30);

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Метод fetch() для добавления данных</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;p&gt;{{name}} - {{role}}&lt;/p&gt;');

// Добавляем данные постепенно
$dom->fetch(['name' => 'Иван']);
$dom->fetch(['role' => 'Разработчик']);

echo $dom->outer();</code></div>
                    </div>
                </div>
            </div>

            <div id="dom-work" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Работа с DOM</h2>
                
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md mb-6">
                    <p class="text-sm text-blue-700">
                        <strong>💡 Работа с DOM:</strong> wbDom предоставляет полный набор методов для работы с DOM-структурой, 
                        включая поиск элементов, фильтрацию, обход дерева и модификацию элементов. Все методы совместимы с jQuery API.
                    </p>
                </div>

                <div class="mb-6">
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Содержание раздела:</h3>
                    <ul class="list-disc ml-6 space-y-2 text-slate-700">
                        <li><a href="#dom-search" class="text-blue-600 hover:text-blue-800 underline">Поиск элементов</a></li>
                        <li><a href="#dom-filtering" class="text-blue-600 hover:text-blue-800 underline">Фильтрация элементов</a></li>
                        <li><a href="#dom-traversal" class="text-blue-600 hover:text-blue-800 underline">Обход DOM-дерева</a></li>
                        <li><a href="#dom-modification" class="text-blue-600 hover:text-blue-800 underline">Модификация элементов</a></li>
                    </ul>
                </div>

                <div id="dom-search" class="mb-8">
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Поиск элементов</h3>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">find() - поиск коллекции элементов</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p class="text"&gt;Первый параграф&lt;/p&gt;
    &lt;p class="text"&gt;Второй параграф&lt;/p&gt;
    &lt;p class="text"&gt;Третий параграф&lt;/p&gt;
&lt;/div&gt;');

// find() возвращает WbNodeList (коллекцию элементов)
$paragraphs = $dom->find('.text');

// Можно применять операции к коллекции
foreach ($paragraphs as $p) {
    $p->setAttribute('data-index', $p->getIndex());
}</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">findOne() - поиск первого элемента</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;h1 id="title"&gt;Заголовок&lt;/h1&gt;
    &lt;p&gt;Текст&lt;/p&gt;
&lt;/div&gt;');

// Находим первый элемент
$title = $dom->findOne('#title');

if ($title) {
    // Изменяем содержимое
    $title->text('Новый заголовок');
}

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">findAll() - поиск всех элементов</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;li&gt;Элемент 1&lt;/li&gt;
    &lt;li&gt;Элемент 2&lt;/li&gt;
    &lt;li&gt;Элемент 3&lt;/li&gt;
&lt;/ul&gt;');

// Находим все элементы li
$items = $dom->findAll('li');

foreach ($items as $index => $item) {
    $item->text("Элемент " . ($index + 1));
}</code></div>
                    </div>
                    </div>
                </div>

                <div id="dom-filtering" class="mb-8">
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Фильтрация элементов</h3>
                
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md mb-6">
                        <p class="text-sm text-blue-700">
                            <strong>💡 Фильтрация:</strong> wbDom поддерживает полный набор методов фильтрации из jQuery API. 
                            Методы фильтрации работают с коллекциями элементов (WbNodeList) и позволяют сужать набор совпавших элементов 
                            по различным критериям.
                        </p>
                    </div>
                
                    <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">eq() - элемент по индексу</h3>
                        <p class="mb-3 text-slate-700">Сужает набор элементов до элемента с указанным индексом (отрицательные индексы отсчитываются с конца).</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;li&gt;Первый&lt;/li&gt;
    &lt;li&gt;Второй&lt;/li&gt;
    &lt;li&gt;Третий&lt;/li&gt;
&lt;/ul&gt;');

$items = $dom->find('li');
$first = $items->eq(0);  // Первый элемент
$last = $items->eq(-1); // Последний элемент

echo $first->text(); // Вывод: Первый
echo $last->text();  // Вывод: Третий</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">first() - первый элемент</h3>
                        <p class="mb-3 text-slate-700">Сужает набор элементов до первого элемента в наборе.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p class="text"&gt;Первый параграф&lt;/p&gt;
    &lt;p class="text"&gt;Второй параграф&lt;/p&gt;
&lt;/div&gt;');

$paragraphs = $dom->find('.text');
$first = $paragraphs->first();

echo $first->text(); // Вывод: Первый параграф</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">last() - последний элемент</h3>
                        <p class="mb-3 text-slate-700">Сужает набор элементов до последнего элемента в наборе.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;li&gt;Элемент 1&lt;/li&gt;
    &lt;li&gt;Элемент 2&lt;/li&gt;
    &lt;li&gt;Элемент 3&lt;/li&gt;
&lt;/ul&gt;');

$items = $dom->find('li');
$last = $items->last();

echo $last->text(); // Вывод: Элемент 3</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">filter() - фильтрация по селектору или функции</h3>
                        <p class="mb-3 text-slate-700">Сужает набор элементов до тех, которые соответствуют селектору или проходят тест функции.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p class="active"&gt;Активный&lt;/p&gt;
    &lt;p class="inactive"&gt;Неактивный&lt;/p&gt;
    &lt;p class="active"&gt;Активный 2&lt;/p&gt;
&lt;/div&gt;');

$paragraphs = $dom->find('p');

// Фильтрация по селектору
$active = $paragraphs->filter('.active');

// Фильтрация по функции
$filtered = $paragraphs->filter(function($index, $element) {
    return strpos($element->text(), 'Активный') !== false;
});

echo $active->count(); // Вывод: 2</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">not() - исключение элементов</h3>
                        <p class="mb-3 text-slate-700">Удаляет элементы из набора совпавших элементов.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p class="visible"&gt;Видимый&lt;/p&gt;
    &lt;p class="hidden"&gt;Скрытый&lt;/p&gt;
    &lt;p class="visible"&gt;Видимый 2&lt;/p&gt;
&lt;/div&gt;');

$paragraphs = $dom->find('p');
$visible = $paragraphs->not('.hidden');

echo $visible->count(); // Вывод: 2</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">has() - элементы с потомками</h3>
                        <p class="mb-3 text-slate-700">Сужает набор элементов до тех, которые имеют потомка, соответствующего селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;div class="container"&gt;
        &lt;span class="badge"&gt;Новое&lt;/span&gt;
    &lt;/div&gt;
    &lt;div class="container"&gt;
        &lt;p&gt;Текст&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;');

$containers = $dom->find('.container');
$withBadge = $containers->has('.badge');

echo $withBadge->count(); // Вывод: 1</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">is() - проверка соответствия</h3>
                        <p class="mb-3 text-slate-700">Проверяет текущий набор элементов на соответствие селектору и возвращает true, если хотя бы один элемент соответствует.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p class="text"&gt;Параграф&lt;/p&gt;
    &lt;span&gt;Спан&lt;/span&gt;
&lt;/div&gt;');

$elements = $dom->find('p, span');

if ($elements->is('.text')) {
    echo "Найден элемент с классом 'text'";
}

if ($elements->is('p')) {
    echo "Найден параграф";
}</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">even() - четные элементы</h3>
                        <p class="mb-3 text-slate-700">Сужает набор элементов до четных элементов в наборе (индексация с нуля).</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;li&gt;Элемент 0&lt;/li&gt;
    &lt;li&gt;Элемент 1&lt;/li&gt;
    &lt;li&gt;Элемент 2&lt;/li&gt;
    &lt;li&gt;Элемент 3&lt;/li&gt;
&lt;/ul&gt;');

$items = $dom->find('li');
$evenItems = $items->even(); // Элементы с индексами 0 и 2

foreach ($evenItems as $item) {
    echo $item->text() . "\n";
}
// Вывод:
// Элемент 0
// Элемент 2</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">odd() - нечетные элементы</h3>
                        <p class="mb-3 text-slate-700">Сужает набор элементов до нечетных элементов в наборе (индексация с нуля).</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;li&gt;Элемент 0&lt;/li&gt;
    &lt;li&gt;Элемент 1&lt;/li&gt;
    &lt;li&gt;Элемент 2&lt;/li&gt;
    &lt;li&gt;Элемент 3&lt;/li&gt;
&lt;/ul&gt;');

$items = $dom->find('li');
$oddItems = $items->odd(); // Элементы с индексами 1 и 3

foreach ($oddItems as $item) {
    echo $item->text() . "\n";
}
// Вывод:
// Элемент 1
// Элемент 3</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">slice() - диапазон элементов</h3>
                        <p class="mb-3 text-slate-700">Сужает набор элементов до подмножества, указанного диапазоном индексов.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;li&gt;Элемент 0&lt;/li&gt;
    &lt;li&gt;Элемент 1&lt;/li&gt;
    &lt;li&gt;Элемент 2&lt;/li&gt;
    &lt;li&gt;Элемент 3&lt;/li&gt;
    &lt;li&gt;Элемент 4&lt;/li&gt;
&lt;/ul&gt;');

$items = $dom->find('li');
$slice = $items->slice(1, 4); // Элементы с индексами 1, 2, 3

foreach ($slice as $item) {
    echo $item->text() . "\n";
}
// Вывод:
// Элемент 1
// Элемент 2
// Элемент 3</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">map() - преобразование элементов</h3>
                        <p class="mb-3 text-slate-700">Пропускает каждый элемент через функцию, создавая новый массив с возвращаемыми значениями.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;li data-price="100"&gt;Товар 1&lt;/li&gt;
    &lt;li data-price="200"&gt;Товар 2&lt;/li&gt;
    &lt;li data-price="300"&gt;Товар 3&lt;/li&gt;
&lt;/ul&gt;');

$items = $dom->find('li');
$prices = $items->map(function($index, $element) {
    return (int)$element->attr('data-price');
});

print_r($prices);
// Вывод: Array([0] => 100, [1] => 200, [2] => 300)</code></div>
                    </div>

                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="font-semibold text-green-800 mb-2">💡 Особенности:</p>
                        <ul class="list-disc ml-6 text-sm text-green-700 space-y-1">
                            <li>Все методы фильтрации возвращают новый объект WbNodeList (не изменяют исходную коллекцию)</li>
                            <li>Методы можно комбинировать в цепочки: <code>$dom->find('li')->filter('.active')->first()</code></li>
                            <li>Метод <code>filter()</code> поддерживает как CSS-селекторы, так и callback-функции</li>
                            <li>Метод <code>not()</code> может принимать селектор, элемент или callback-функцию</li>
                            <li>Метод <code>has()</code> проверяет наличие потомков, соответствующих селектору</li>
                            <li>Методы <code>even()</code> и <code>odd()</code> используют индексацию с нуля (как в jQuery)</li>
                            <li>Метод <code>slice()</code> работает аналогично PHP функции <code>array_slice()</code></li>
                        </ul>
                    </div>
                    </div>
                </div>

                <div id="dom-traversal" class="mb-8">
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Обход DOM-дерева</h3>
                
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md mb-6">
                        <p class="text-sm text-blue-700">
                            <strong>💡 Обход DOM-дерева:</strong> wbDom поддерживает полный набор методов обхода DOM-дерева из jQuery API. 
                            Эти методы позволяют перемещаться по структуре DOM, находить родительские элементы, дочерние элементы, 
                            соседние элементы и предков.
                        </p>
                    </div>
                
                    <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">children() - дочерние элементы</h3>
                        <p class="mb-3 text-slate-700">Получает прямые дочерние элементы каждого элемента в наборе, опционально отфильтрованные по селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div class="container"&gt;
    &lt;p&gt;Параграф 1&lt;/p&gt;
    &lt;span class="highlight"&gt;Спан&lt;/span&gt;
    &lt;p&gt;Параграф 2&lt;/p&gt;
&lt;/div&gt;');

$container = $dom->findOne('.container');
$children = $container->children();
// Все дочерние элементы: p, span, p

$highlighted = $container->children('.highlight');
// Только элементы с классом highlight: span

foreach ($children as $child) {
    echo $child->tag() . "\n";
}
// Вывод:
// p
// span
// p</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">parent() - родительский элемент</h3>
                        <p class="mb-3 text-slate-700">Получает родительский элемент каждого элемента в наборе, опционально отфильтрованный по селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div class="wrapper"&gt;
    &lt;div class="container"&gt;
        &lt;p id="text"&gt;Текст&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;');

$text = $dom->findOne('#text');
$parent = $text->parent();
// Родитель: div.container

$wrapper = $text->parent('.wrapper');
// Родитель с классом wrapper: null (не прямой родитель)

echo $parent->attr('class'); // Вывод: container</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">parents() - все предки</h3>
                        <p class="mb-3 text-slate-700">Получает все предки каждого элемента в наборе, опционально отфильтрованные по селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div class="wrapper"&gt;
    &lt;div class="container"&gt;
        &lt;div class="inner"&gt;
            &lt;p id="text"&gt;Текст&lt;/p&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;');

$text = $dom->findOne('#text');
$allParents = $text->parents();
// Все предки: div.inner, div.container, div.wrapper

$containerParents = $text->parents('.container');
// Только предки с классом container: div.container

foreach ($allParents as $parent) {
    echo $parent->attr('class') . "\n";
}
// Вывод:
// inner
// container
// wrapper</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">closest() - ближайший предок</h3>
                        <p class="mb-3 text-slate-700">Получает первый элемент, соответствующий селектору, при обходе вверх от текущего элемента (включая сам элемент).</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div class="wrapper"&gt;
    &lt;div class="container"&gt;
        &lt;div class="inner"&gt;
            &lt;p id="text"&gt;Текст&lt;/p&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;');

$text = $dom->findOne('#text');
$closestContainer = $text->closest('.container');
// Ближайший предок с классом container: div.container

$closestWrapper = $text->closest('.wrapper');
// Ближайший предок с классом wrapper: div.wrapper

echo $closestContainer->attr('class'); // Вывод: container</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">siblings() - соседние элементы</h3>
                        <p class="mb-3 text-slate-700">Получает все соседние элементы (братья и сестры) каждого элемента в наборе, опционально отфильтрованные по селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p&gt;Параграф 1&lt;/p&gt;
    &lt;span id="target"&gt;Целевой элемент&lt;/span&gt;
    &lt;p class="highlight"&gt;Параграф 2&lt;/p&gt;
    &lt;span&gt;Спан 2&lt;/span&gt;
&lt;/div&gt;');

$target = $dom->findOne('#target');
$allSiblings = $target->siblings();
// Все соседи: p, p.highlight, span

$highlightedSiblings = $target->siblings('.highlight');
// Только соседи с классом highlight: p.highlight

foreach ($allSiblings as $sibling) {
    echo $sibling->tag() . "\n";
}
// Вывод:
// p
// p
// span</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">next() - следующий сосед</h3>
                        <p class="mb-3 text-slate-700">Получает непосредственно следующий соседний элемент каждого элемента в наборе, опционально отфильтрованный по селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p id="first"&gt;Первый&lt;/p&gt;
    &lt;span&gt;Средний&lt;/span&gt;
    &lt;p&gt;Третий&lt;/p&gt;
&lt;/div&gt;');

$first = $dom->findOne('#first');
$next = $first->next();
// Следующий сосед: span

$nextParagraph = $first->next('p');
// Следующий сосед-параграф: p (третий)

echo $next->text(); // Вывод: Средний</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">nextAll() - все следующие соседи</h3>
                        <p class="mb-3 text-slate-700">Получает все следующие соседние элементы каждого элемента в наборе, опционально отфильтрованные по селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p id="first"&gt;Первый&lt;/p&gt;
    &lt;span&gt;Второй&lt;/span&gt;
    &lt;p&gt;Третий&lt;/p&gt;
    &lt;span&gt;Четвертый&lt;/span&gt;
&lt;/div&gt;');

$first = $dom->findOne('#first');
$allNext = $first->nextAll();
// Все следующие соседи: span, p, span

$nextParagraphs = $first->nextAll('p');
// Только следующие параграфы: p

foreach ($allNext as $sibling) {
    echo $sibling->text() . "\n";
}
// Вывод:
// Второй
// Третий
// Четвертый</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">prev() - предыдущий сосед</h3>
                        <p class="mb-3 text-slate-700">Получает непосредственно предыдущий соседний элемент каждого элемента в наборе, опционально отфильтрованный по селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p&gt;Первый&lt;/p&gt;
    &lt;span&gt;Второй&lt;/span&gt;
    &lt;p id="third"&gt;Третий&lt;/p&gt;
&lt;/div&gt;');

$third = $dom->findOne('#third');
$prev = $third->prev();
// Предыдущий сосед: span

$prevParagraph = $third->prev('p');
// Предыдущий сосед-параграф: p (первый)

echo $prev->text(); // Вывод: Второй</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">prevAll() - все предыдущие соседи</h3>
                        <p class="mb-3 text-slate-700">Получает все предыдущие соседние элементы каждого элемента в наборе, опционально отфильтрованные по селектору.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p&gt;Первый&lt;/p&gt;
    &lt;span&gt;Второй&lt;/span&gt;
    &lt;p&gt;Третий&lt;/p&gt;
    &lt;span id="fourth"&gt;Четвертый&lt;/span&gt;
&lt;/div&gt;');

$fourth = $dom->findOne('#fourth');
$allPrev = $fourth->prevAll();
// Все предыдущие соседи: p, span, p

$prevParagraphs = $fourth->prevAll('p');
// Только предыдущие параграфы: p, p

foreach ($allPrev as $sibling) {
    echo $sibling->text() . "\n";
}
// Вывод:
// Третий
// Второй
// Первый</code></div>
                    </div>

                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="font-semibold text-green-800 mb-2">💡 Особенности:</p>
                        <ul class="list-disc ml-6 text-sm text-green-700 space-y-1">
                            <li>Все методы обхода возвращают объект WbNodeList (коллекцию элементов)</li>
                            <li>Методы можно комбинировать в цепочки: <code>$dom->find('p')->parent('.container')->children()</code></li>
                            <li>Методы <code>children()</code>, <code>parent()</code>, <code>parents()</code>, <code>siblings()</code> поддерживают опциональный селектор для фильтрации</li>
                            <li>Метод <code>closest()</code> проверяет сам элемент перед обходом вверх по дереву</li>
                            <li>Методы <code>next()</code> и <code>prev()</code> возвращают только один элемент (или null)</li>
                            <li>Методы <code>nextAll()</code> и <code>prevAll()</code> возвращают все соответствующие соседние элементы</li>
                            <li>Методы работают как с отдельными элементами (WbElement), так и с коллекциями (WbNodeList)</li>
                        </ul>
                    </div>
                    </div>
                </div>

                <div id="dom-modification" class="mb-8">
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Модификация элементов</h3>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">replace() - замена элемента</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div id="content"&gt;Старое содержимое&lt;/div&gt;');

$element = $dom->findOne('#content');

// Заменяем элемент на новый HTML
$dom->replace($element, '&lt;section class="new-content"&gt;Новое содержимое&lt;/section&gt;');

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">html() - получение и установка HTML содержимого</h3>
                        
                        <p class="mb-4 text-slate-600">Метод <code class="bg-slate-100 px-2 py-1 rounded">html()</code> может использоваться для получения HTML содержимого (без параметров) или для его установки (с параметром).</p>
                        
                        <h4 class="font-semibold mb-2 text-slate-800">Получение HTML содержимого:</h4>
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div id="container"&gt;&lt;h2&gt;Заголовок&lt;/h2&gt;&lt;p&gt;Текст&lt;/p&gt;&lt;/div&gt;');

$container = $dom->findOne('#container');

// Получаем HTML содержимое (без параметров)
$innerHtml = $container->html();
echo $innerHtml;
// Вывод: &lt;h2&gt;Заголовок&lt;/h2&gt;&lt;p&gt;Текст&lt;/p&gt;

// Для WbNodeList объединяет HTML всех элементов
$items = $dom->find('p');
$combinedHtml = $items->html();
echo $combinedHtml;
// Вывод: &lt;p&gt;Текст&lt;/p&gt;</code></div>
                        
                        <h4 class="font-semibold mb-2 text-slate-800 mt-4">Установка HTML содержимого:</h4>
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div id="container"&gt;&lt;/div&gt;');

$container = $dom->findOne('#container');

// Устанавливаем HTML содержимое (со строкой)
$container->html('&lt;h2&gt;Заголовок&lt;/h2&gt;&lt;p&gt;Текст параграфа&lt;/p&gt;');

echo $dom->outer();
// Вывод: &lt;div id="container"&gt;&lt;h2&gt;Заголовок&lt;/h2&gt;&lt;p&gt;Текст параграфа&lt;/p&gt;&lt;/div&gt;</code></div>
                        
                        <p class="mt-4 text-slate-600">Метод <code class="bg-slate-100 px-2 py-1 rounded">html()</code> также поддерживает установку содержимого из элементов, объектов wbDom или WbNodeList:</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4 mt-2"><code>// Установка из другого элемента
$source = $dom->findOne('#source');
$container->html($source);

// Установка из объекта wbDom
$otherDom = new wbDom('&lt;section&gt;Контент&lt;/section&gt;');
$container->html($otherDom);

// Установка из WbNodeList
$items = $dom->find('.item');
$container->html($items);</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">text() - получение и установка текстового содержимого</h3>
                        
                        <p class="mb-4 text-slate-600">Метод <code class="bg-slate-100 px-2 py-1 rounded">text()</code> может использоваться для получения текстового содержимого (без параметров) или для его установки (с параметром).</p>
                        
                        <h4 class="font-semibold mb-2 text-slate-800">Получение текстового содержимого:</h4>
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div id="content"&gt;Начало &lt;strong&gt;жирный&lt;/strong&gt; конец&lt;/div&gt;');

$content = $dom->findOne('#content');

// Получаем текстовое содержимое (без параметров)
// Извлекает только текст, без HTML тегов
$text = $content->text();
echo $text;
// Вывод: Начало жирный конец

// Для WbNodeList объединяет текст всех элементов
$items = $dom->find('strong');
$combinedText = $items->text();
echo $combinedText;
// Вывод: жирный</code></div>
                        
                        <h4 class="font-semibold mb-2 text-slate-800 mt-4">Установка текстового содержимого:</h4>
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div id="message"&gt;&lt;/div&gt;');

$message = $dom->findOne('#message');

// Устанавливаем текстовое содержимое (HTML будет экранирован)
$message->text('&lt;script&gt;alert("XSS")&lt;/script&gt;');

echo $dom->outer();
// Вывод: &lt;div id="message"&gt;&amp;lt;script&amp;gt;alert("XSS")&amp;lt;/script&amp;gt;&lt;/div&gt;</code></div>
                        
                        <p class="mt-4 text-slate-600">Метод <code class="bg-slate-100 px-2 py-1 rounded">text()</code> также поддерживает установку текста из элементов, объектов wbDom или WbNodeList (извлекается только текст без HTML тегов):</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4 mt-2"><code>// Установка текста из другого элемента
$source = $dom->findOne('#source');
$message->text($source); // Извлекает только текст из #source

// Установка текста из объекта wbDom
$otherDom = new wbDom('&lt;section&gt;Текст &lt;strong&gt;контента&lt;/strong&gt;&lt;/section&gt;');
$message->text($otherDom); // Результат: "Текст контента"

// Установка текста из WbNodeList
$items = $dom->find('.item');
$message->text($items); // Объединяет текст всех элементов</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">outer() - получение полного HTML элемента</h3>
                        
                        <p class="mb-4 text-slate-600">Метод <code class="bg-slate-100 px-2 py-1 rounded">outer()</code> возвращает полный HTML элемента, включая сам тег и все его атрибуты.</p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div id="container" class="box"&gt;&lt;h2&gt;Заголовок&lt;/h2&gt;&lt;p&gt;Текст&lt;/p&gt;&lt;/div&gt;');

$container = $dom->findOne('#container');

// Получаем полный HTML элемента (включая сам тег)
$fullHtml = $container->outer();
echo $fullHtml;
// Вывод: &lt;div id="container" class="box"&gt;&lt;h2&gt;Заголовок&lt;/h2&gt;&lt;p&gt;Текст&lt;/p&gt;&lt;/div&gt;

// Для WbNodeList объединяет outer HTML всех элементов
$items = $dom->find('p');
$combinedOuter = $items->outer();
echo $combinedOuter;
// Вывод: &lt;p&gt;Текст&lt;/p&gt;</code></div>
                        
                        <p class="mt-4 text-slate-600"><strong>Отличие от <code class="bg-slate-100 px-2 py-1 rounded">html()</code>:</strong></p>
                        <ul class="list-disc ml-6 space-y-2 text-slate-600">
                            <li><code class="bg-slate-100 px-2 py-1 rounded">outer()</code> - возвращает полный HTML элемента <strong>включая сам тег</strong> и атрибуты</li>
                            <li><code class="bg-slate-100 px-2 py-1 rounded">html()</code> - возвращает только <strong>внутреннее содержимое</strong> элемента (без самого тега)</li>
                        </ul>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4 mt-4"><code>$dom = new wbDom('&lt;div id="box" class="container"&gt;Контент&lt;/div&gt;');

$box = $dom->findOne('#box');

$outerHtml = $box->outer();
// Результат: &lt;div id="box" class="container"&gt;Контент&lt;/div&gt;

$innerHtml = $box->html();
// Результат: Контент</code></div>
                    </div>
                    </div>
                </div>
            </div>

            <div id="conditions" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Условия (Conditional Rendering)</h2>
                
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md mb-6">
                    <p class="text-sm text-blue-700">
                        <strong>💡 Conditional Rendering:</strong> wbDom поддерживает условное отображение элементов 
                        на основе данных шаблона. Элементы рендерятся или скрываются в зависимости от значений переменных.
                    </p>
                    <p class="text-sm text-blue-700 mt-2">
                        wbDom имеет встроенную поддержку атрибута <code>if</code> для HTML-элементов 
                        и тега <code>&lt;if&gt;</code> для условного рендеринга блоков контента.
                    </p>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Атрибут if</h3>
                        <p class="mb-3 text-slate-700">
                            wbDom имеет встроенную поддержку атрибута <code>if</code> для любого HTML-элемента. 
                            Элемент отображается только если условие истинно.
                        </p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p if="{{showMessage}}"&gt;Сообщение видно&lt;/p&gt;
    &lt;p if="{{!showMessage}}"&gt;Сообщение скрыто&lt;/p&gt;
&lt;/div&gt;');

$dom->variables = ['showMessage' => true];
$dom->fetch();
echo $dom->outer();
// Вывод: &lt;div&gt;&lt;p&gt;Сообщение видно&lt;/p&gt;&lt;/div&gt;</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Тег &lt;if&gt;</h3>
                        <p class="mb-3 text-slate-700">
                            wbDom имеет встроенную поддержку тега <code>&lt;if&gt;</code> для условного рендеринга блоков контента. 
                            Тег поддерживает атрибуты <code>true</code> и <code>false</code>, а также вложенный тег <code>&lt;else&gt;</code>.
                        </p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;if true="{{isLoggedIn}}"&gt;
        &lt;p&gt;Добро пожаловать, {{user.name}}!&lt;/p&gt;
    &lt;/if&gt;
&lt;/div&gt;');

$dom->variables = [
    'isLoggedIn' => true,
    'user' => ['name' => 'Иван']
];
$dom->fetch();
echo $dom->outer();
// Вывод: &lt;div&gt;&lt;p&gt;Добро пожаловать, Иван!&lt;/p&gt;&lt;/div&gt;</code></div>
                        
                        <p class="text-sm text-slate-600 mt-3">
                            <strong>Атрибуты:</strong>
                        </p>
                        <ul class="list-disc ml-6 text-sm text-slate-600 space-y-1">
                            <li><code>true</code> - условие для отображения блока (если условие истинно)</li>
                            <li><code>false</code> - условие для отображения блока (если условие ложно)</li>
                        </ul>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Тег &lt;if&gt; с &lt;else&gt;</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;if true="{{isLoggedIn}}"&gt;
        &lt;p&gt;Добро пожаловать, {{user.name}}!&lt;/p&gt;
        &lt;else&gt;
            &lt;p&gt;Вы не авторизованы&lt;/p&gt;
        &lt;/else&gt;
    &lt;/if&gt;
&lt;/div&gt;');

$dom->variables = [
    'isLoggedIn' => false,
    'user' => ['name' => 'Иван']
];
$dom->fetch();
echo $dom->outer();
// Вывод: &lt;div&gt;&lt;p&gt;Вы не авторизованы&lt;/p&gt;&lt;/div&gt;</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Использование атрибута false</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;if false="{{isGuest}}"&gt;
        &lt;p&gt;Контент для авторизованных пользователей&lt;/p&gt;
        &lt;else&gt;
            &lt;p&gt;Пожалуйста, войдите в систему&lt;/p&gt;
        &lt;/else&gt;
    &lt;/if&gt;
&lt;/div&gt;');

$dom->variables = ['isGuest' => true];
$dom->fetch();
echo $dom->outer();
// Вывод: &lt;div&gt;&lt;p&gt;Пожалуйста, войдите в систему&lt;/p&gt;&lt;/div&gt;</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Атрибут else</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p if="{{isLoggedIn}}" else="Вы не авторизованы"&gt;
        Добро пожаловать, {{user.name}}!
    &lt;/p&gt;
&lt;/div&gt;');

$dom->variables = [
    'isLoggedIn' => false,
    'user' => ['name' => 'Иван']
];
$dom->fetch();
echo $dom->outer();
// Вывод: &lt;div&gt;&lt;p&gt;Вы не авторизованы&lt;/p&gt;&lt;/div&gt;</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Сложные условия</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;p if="{{age >= 18}}"&gt;Вы совершеннолетний&lt;/p&gt;
    &lt;p if="{{age < 18}}"&gt;Вы несовершеннолетний&lt;/p&gt;
    &lt;p if="{{role == \'admin\'}}"&gt;Вы администратор&lt;/p&gt;
&lt;/div&gt;');

$dom->variables = [
    'age' => 25,
    'role' => 'admin'
];
$dom->fetch();
echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="font-semibold text-green-800 mb-2">💡 Особенности:</p>
                        <ul class="list-disc ml-6 text-sm text-green-700 space-y-1">
                            <li>Атрибут <code>if</code> работает на любом HTML-элементе</li>
                            <li>Тег <code>&lt;if&gt;</code> поддерживает атрибуты <code>true</code> и <code>false</code></li>
                            <li>Можно использовать вложенный тег <code>&lt;else&gt;</code> внутри <code>&lt;if&gt;</code></li>
                            <li>Поддерживаются сложные условия с операторами сравнения (<code>==</code>, <code>!=</code>, <code>&gt;=</code>, <code>&lt;</code> и т.д.)</li>
                            <li>Работает с переменными, включая строковые литералы в кавычках</li>
                            <li>Встроенная поддержка - не требует дополнительных модулей</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="loops" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Циклы (Loops)</h2>
                
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md mb-6">
                    <p class="text-sm text-blue-700">
                        <strong>💡 Циклы:</strong> wbDom имеет встроенную поддержку тега <code>&lt;foreach&gt;</code> 
                        для итерации по массивам и объектам. Циклы работают без дополнительных модулей.
                    </p>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Базовое использование foreach</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;foreach from="users" item="user"&gt;
        &lt;li&gt;{{user.name}} - {{user.email}}&lt;/li&gt;
    &lt;/foreach&gt;
&lt;/ul&gt;');

$dom->variables = [
    'users' => [
        ['name' => 'Иван', 'email' => 'ivan@example.com'],
        ['name' => 'Мария', 'email' => 'maria@example.com'],
        ['name' => 'Петр', 'email' => 'petr@example.com']
    ]
];
$dom->fetch();
echo $dom->outer();</code></div>
                        
                        <p class="text-sm text-slate-600 mt-3">
                            <strong>Атрибуты:</strong>
                        </p>
                        <ul class="list-disc ml-6 text-sm text-slate-600 space-y-1">
                            <li><code>from</code> - имя переменной с массивом для итерации</li>
                            <li><code>item</code> - имя переменной для текущего элемента (по умолчанию: <code>item</code>)</li>
                            <li><code>key</code> - имя переменной для ключа/индекса (по умолчанию: <code>key</code>)</li>
                        </ul>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Использование ключа в цикле</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;foreach from="colors" item="color" key="index"&gt;
        &lt;li&gt;{{index + 1}}. {{color}}&lt;/li&gt;
    &lt;/foreach&gt;
&lt;/ul&gt;');

$dom->variables = [
    'colors' => ['Красный', 'Зеленый', 'Синий']
];
$dom->fetch();
echo $dom->outer();
// Вывод: &lt;ul&gt;
//   &lt;li&gt;1. Красный&lt;/li&gt;
//   &lt;li&gt;2. Зеленый&lt;/li&gt;
//   &lt;li&gt;3. Синий&lt;/li&gt;
// &lt;/ul&gt;</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Вложенные циклы</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;
    &lt;foreach from="categories" item="category"&gt;
        &lt;h2&gt;{{category.name}}&lt;/h2&gt;
        &lt;ul&gt;
            &lt;foreach from="category.items" item="item"&gt;
                &lt;li&gt;{{item.title}}&lt;/li&gt;
            &lt;/foreach&gt;
        &lt;/ul&gt;
    &lt;/foreach&gt;
&lt;/div&gt;');

$dom->variables = [
    'categories' => [
        [
            'name' => 'Категория 1',
            'items' => [['title' => 'Товар 1'], ['title' => 'Товар 2']]
        ],
        [
            'name' => 'Категория 2',
            'items' => [['title' => 'Товар 3']]
        ]
    ]
];
$dom->fetch();
echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Условный рендеринг в цикле</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;ul&gt;
    &lt;foreach from="products" item="product"&gt;
        &lt;li if="{{product.inStock}}"&gt;
            {{product.name}} - {{product.price}} руб.
        &lt;/li&gt;
    &lt;/foreach&gt;
&lt;/ul&gt;');

$dom->variables = [
    'products' => [
        ['name' => 'Товар 1', 'price' => 100, 'inStock' => true],
        ['name' => 'Товар 2', 'price' => 200, 'inStock' => false],
        ['name' => 'Товар 3', 'price' => 300, 'inStock' => true]
    ]
];
$dom->fetch();
echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="font-semibold text-green-800 mb-2">💡 Особенности:</p>
                        <ul class="list-disc ml-6 text-sm text-green-700 space-y-1">
                            <li>Поддерживает массивы и объекты, реализующие интерфейс <code>Traversable</code></li>
                            <li>Локальные переменные <code>item</code> и <code>key</code> доступны только внутри цикла</li>
                            <li>Можно использовать вложенные циклы с разными именами переменных</li>
                            <li>Работает совместно с атрибутом <code>if</code> для условного рендеринга</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="attributes" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Работа с атрибутами</h2>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Проверка наличия класса</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div class="active item"&gt;Элемент&lt;/div&gt;');

$element = $dom->findOne('div');

if ($dom->hasClass($element, 'active')) {
    echo "Элемент имеет класс 'active'";
}</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Проверка наличия атрибута</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;input type="text" id="username" required&gt;');

$input = $dom->findOne('#username');

if ($dom->hasAttribute($input, 'required')) {
    echo "Поле обязательно для заполнения";
}</code></div>
                    </div>
                </div>
            </div>

            <div id="output" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Методы вывода</h2>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">outer() - полный HTML</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div class="card"&gt;{{content}}&lt;/div&gt;');
$dom->variables = ['content' => 'Текст карточки'];

echo $dom->outer();
// Вывод: &lt;div class="card"&gt;Текст карточки&lt;/div&gt;</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">html() - алиас для outer()</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;p&gt;{{text}}&lt;/p&gt;');
$dom->variables = ['text' => 'Привет'];

echo $dom->html(); // То же самое что outer()</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">inner() - внутреннее содержимое</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;&lt;p&gt;Текст&lt;/p&gt;&lt;/div&gt;');

echo $dom->inner();
// Вывод: &lt;p&gt;Текст&lt;/p&gt;</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">text() - только текст без HTML</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;div&gt;&lt;h1&gt;Заголовок&lt;/h1&gt;&lt;p&gt;Текст&lt;/p&gt;&lt;/div&gt;');

echo $dom->text();
// Вывод: ЗаголовокТекст</code></div>
                    </div>
                </div>
            </div>

            <div id="custom-tags" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Кастомные теги (Server Components)</h2>
                
                <div class="bg-purple-50 border-l-4 border-purple-500 p-4 rounded-md mb-6">
                    <p class="text-sm text-purple-700">
                        <strong>💡 Server Components:</strong> Кастомные теги в wbDom — это переиспользуемые компоненты для 
                        <strong>Server-Side Rendering</strong>. Они рендерятся на сервере PHP и возвращают готовый HTML, 
                        что обеспечивает быструю загрузку страниц и SEO-оптимизацию.
                    </p>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Регистрация кастомного тега</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>// Создаем класс тега (Server Component)
class tagMyCustom extends tagBase {
    public function getTagName() {
        return 'mycustom';
    }
    
    // Метод render() возвращает готовый HTML
    public function render($element, $data) {
        $attributes = $element->attrs();
        $name = $attributes['name'] ?? 'Гость';
        
        // Возвращаем готовый HTML для Server-Side Rendering
        return "&lt;div class='custom-tag'&gt;Привет, {$name}!&lt;/div&gt;";
    }
}

// Регистрируем тег
$dom = new wbDom();
$customTag = new tagMyCustom($dom);
$dom->registerTag('mycustom', $customTag);

// Используем в шаблоне
$dom->fromText('&lt;mycustom name="Иван"&gt;&lt;/mycustom&gt;');
echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Композиция компонентов</h3>
                        <p class="mb-4 text-slate-700">
                            Компоненты можно вкладывать друг в друга и передавать данные через атрибуты (props):
                        </p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>// Компонент Card
class tagCard extends tagBase {
    public function getTagName() { return 'card'; }
    
    public function render($element, $data) {
        $title = $element->attrs()['title'] ?? '';
        $content = $element->inner(); // Получаем содержимое (children)
        
        return "&lt;div class='card'&gt;
            &lt;h3&gt;{$title}&lt;/h3&gt;
            &lt;div class='content'&gt;{$content}&lt;/div&gt;
        &lt;/div&gt;";
    }
}

// Использование с вложенными компонентами
$dom->fromText('&lt;card title="Заголовок"&gt;
    &lt;mycustom name="Иван"&gt;&lt;/mycustom&gt;
&lt;/card&gt;');</code></div>
                    </div>

                    <div class="bg-purple-100 p-4 rounded">
                        <p class="font-semibold text-purple-800 mb-2">💡 Преимущества Server Components:</p>
                        <ul class="list-disc ml-6 text-sm text-purple-700 space-y-1">
                            <li><strong>Чистый PHP</strong> - без необходимости Node.js или сборщиков</li>
                            <li><strong>Мгновенный рендеринг</strong> - HTML генерируется на сервере без задержек</li>
                            <li><strong>SEO-friendly</strong> - поисковые системы получают готовый HTML</li>
                            <li><strong>Производительность</strong> - меньше нагрузки на клиент, быстрая загрузка страниц</li>
                            <li><strong>Простота</strong> - знакомый синтаксис PHP без сложных инструментов сборки</li>
                        </ul>
                    </div>

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <p class="font-semibold text-blue-800 mb-2">Автоматическая загрузка модулей:</p>
                        <p class="text-sm text-blue-700">
                            wbDom автоматически загружает модули из папок:
                        </p>
                        <ol class="text-sm text-blue-700 ml-4 mt-2 list-decimal">
                            <li><code>/modules</code> (приоритет)</li>
                            <li><code>/engine/modules</code> (fallback)</li>
                        </ol>
                        <p class="text-sm text-blue-700 mt-2">
                            Структура модуля: <code>modules/mytag/mytag.php</code> (класс tagMytag extends tagBase)
                        </p>
                    </div>
                </div>
            </div>

            <div id="api-integration" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Работа с API на уровне шаблонов</h2>
                
                <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-md mb-6">
                    <p class="text-sm text-indigo-700">
                        <strong>💡 API Integration:</strong> wbDom позволяет получать данные из API напрямую в шаблонах. 
                        Это может быть как внутренний API вашего приложения, так и внешние REST API. Данные загружаются 
                        на сервере во время рендеринга шаблона, что обеспечивает <strong>Server-Side Data Fetching</strong>.
                    </p>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 1: Загрузка данных из внутреннего API</h3>
                        <p class="mb-4 text-slate-700">
                            Используйте класс <code>Api</code> для получения данных из вашего внутреннего API:
                        </p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>&lt;?php
require_once __DIR__ . '/wbdom/wbdom.php';
require_once __DIR__ . '/api/api.php';

// Создаем экземпляр API
$api = new Api();

// Получаем данные из API
$users = $api->list(['@table' => 'users', '@limit' => 10]);

// Создаем шаблон
$template = '&lt;div class="users-list"&gt;
    &lt;h2&gt;Список пользователей&lt;/h2&gt;
    {{#users}}
    &lt;div class="user-item"&gt;
        &lt;h3&gt;{{name}}&lt;/h3&gt;
        &lt;p&gt;{{email}}&lt;/p&gt;
    &lt;/div&gt;
    {{/users}}
&lt;/div&gt;';

$dom = new wbDom($template);
$dom->variables = ['users' => $users];

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 2: Кастомный тег для работы с API</h3>
                        <p class="mb-4 text-slate-700">
                            Создайте кастомный тег, который автоматически загружает данные из API:
                        </p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>// Кастомный тег для загрузки данных из API
class tagApiData extends tagBase {
    public function getTagName() {
        return 'apidata';
    }
    
    public function render($element, $data) {
        $attrs = $element->attrs();
        $table = $attrs['table'] ?? null;
        $id = $attrs['id'] ?? null;
        
        if (!$table) {
            return '&lt;div class="error"&gt;Не указана таблица&lt;/div&gt;';
        }
        
        // Загружаем данные из API
        require_once __DIR__ . '/../api/api.php';
        $api = new Api();
        
        if ($id) {
            // Получаем одну запись
            $item = $api->read(['@table' => $table, 'id' => $id]);
            $items = $item ? [$item] : [];
        } else {
            // Получаем список записей
            $items = $api->list(['@table' => $table, '@limit' => 10]);
        }
        
        // Рендерим шаблон с данными
        $template = $element->inner();
        $dom = new wbDom($template);
        $dom->variables = ['items' => $items];
        
        return $dom->outer();
    }
}

// Регистрируем тег
$dom = new wbDom();
$dom->registerTag('apidata', new tagApiData($dom));

// Используем в шаблоне
$dom->fromText('&lt;apidata table="users"&gt;
    {{#items}}
    &lt;div class="user"&gt;{{name}} - {{email}}&lt;/div&gt;
    {{/items}}
&lt;/apidata&gt;');

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 3: Загрузка данных из внешнего REST API</h3>
                        <p class="mb-4 text-slate-700">
                            Используйте <code>file_get_contents()</code> или <code>curl</code> для загрузки данных из внешних API:
                        </p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>&lt;?php
require_once __DIR__ . '/wbdom/wbdom.php';

// Загружаем данные из внешнего API
$apiUrl = 'https://api.example.com/users';
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Content-Type: application/json'
    ]
]);

$response = file_get_contents($apiUrl, false, $context);
$users = json_decode($response, true);

// Используем данные в шаблоне
$template = '&lt;div class="users"&gt;
    {{#users}}
    &lt;div class="user-card"&gt;
        &lt;h3&gt;{{name}}&lt;/h3&gt;
        &lt;p&gt;{{email}}&lt;/p&gt;
    &lt;/div&gt;
    {{/users}}
&lt;/div&gt;';

$dom = new wbDom($template);
$dom->variables = ['users' => $users ?? []];

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 4: Кастомный тег для внешнего API</h3>
                        <p class="mb-4 text-slate-700">
                            Создайте переиспользуемый компонент для работы с внешними API:
                        </p>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>// Кастомный тег для внешнего API
class tagExternalApi extends tagBase {
    public function getTagName() {
        return 'external-api';
    }
    
    public function render($element, $data) {
        $attrs = $element->attrs();
        $url = $attrs['url'] ?? '';
        $method = $attrs['method'] ?? 'GET';
        
        if (!$url) {
            return '&lt;div class="error"&gt;Не указан URL API&lt;/div&gt;';
        }
        
        // Выполняем HTTP-запрос
        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'header' => 'Content-Type: application/json'
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        if ($response === false) {
            return '&lt;div class="error"&gt;Ошибка загрузки данных&lt;/div&gt;';
        }
        
        $apiData = json_decode($response, true);
        
        // Рендерим шаблон с данными
        $template = $element->inner();
        $dom = new wbDom($template);
        $dom->variables = ['data' => $apiData ?? []];
        
        return $dom->outer();
    }
}

// Использование
$dom = new wbDom();
$dom->registerTag('external-api', new tagExternalApi($dom));

$dom->fromText('&lt;external-api url="https://api.example.com/posts"&gt;
    {{#data}}
    &lt;article&gt;
        &lt;h2&gt;{{title}}&lt;/h2&gt;
        &lt;p&gt;{{body}}&lt;/p&gt;
    &lt;/article&gt;
    {{/data}}
&lt;/external-api&gt;');

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                        <p class="font-semibold text-green-800 mb-2">💡 Преимущества Server-Side Data Fetching:</p>
                        <ul class="list-disc ml-6 text-sm text-green-700 space-y-1">
                            <li><strong>Быстрая загрузка</strong> - данные загружаются на сервере до отправки HTML клиенту</li>
                            <li><strong>SEO-оптимизация</strong> - поисковые системы видят полный контент</li>
                            <li><strong>Кеширование</strong> - можно кешировать результаты API-запросов</li>
                            <li><strong>Безопасность</strong> - API ключи и токены остаются на сервере</li>
                            <li><strong>Производительность</strong> - меньше запросов от клиента, меньше нагрузка</li>
                        </ul>
                    </div>

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <p class="font-semibold text-blue-800 mb-2">⚠️ Рекомендации:</p>
                        <ul class="list-disc ml-6 text-sm text-blue-700 space-y-1">
                            <li>Используйте кеширование для часто запрашиваемых данных</li>
                            <li>Обрабатывайте ошибки API-запросов</li>
                            <li>Ограничивайте количество параллельных запросов</li>
                            <li>Используйте таймауты для внешних API</li>
                            <li>Логируйте ошибки для отладки</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="examples" class="hidden">
                <h2 class="text-3xl font-bold mb-4 text-slate-900">Практические примеры</h2>
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 1: Карточка пользователя</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$template = '&lt;div class="user-card"&gt;
    &lt;img src="{{user.avatar}}" alt="{{user.name}}" if="{{user.avatar}}"&gt;
    &lt;h2&gt;{{user.name}}&lt;/h2&gt;
    &lt;p&gt;{{user.email}}&lt;/p&gt;
    &lt;p if="{{user.bio}}"&gt;{{user.bio}}&lt;/p&gt;
    &lt;div if="{{user.isPremium}}"&gt;
        &lt;span class="badge"&gt;Premium&lt;/span&gt;
    &lt;/div&gt;
&lt;/div&gt;';

$dom = new wbDom($template);
$dom->variables = [
    'user' => [
        'name' => 'Иван Иванов',
        'email' => 'ivan@example.com',
        'avatar' => '/images/avatar.jpg',
        'bio' => 'Разработчик PHP',
        'isPremium' => true
    ]
];

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 2: Модификация существующего HTML</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>// Загружаем существующий HTML
$html = file_get_contents('template.html');
$dom = new wbDom($html);

// Находим элементы и модифицируем их
$title = $dom->findOne('h1');
if ($title) {
    $title->text('Новый заголовок');
}

$links = $dom->findAll('a');
foreach ($links as $link) {
    $href = $link->getAttribute('href');
    if ($href) {
        $link->setAttribute('target', '_blank');
    }
}

// Выводим модифицированный HTML
echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 3: Форма с условными полями</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$template = '&lt;form&gt;
    &lt;input type="text" name="name" placeholder="Имя" required&gt;
    
    &lt;div if="{{showEmail}}"&gt;
        &lt;input type="email" name="email" placeholder="Email"&gt;
    &lt;/div&gt;
    
    &lt;div if="{{isCompany}}"&gt;
        &lt;input type="text" name="company" placeholder="Название компании"&gt;
    &lt;/div&gt;
    
    &lt;button type="submit"&gt;Отправить&lt;/button&gt;
&lt;/form&gt;';

$dom = new wbDom($template);
$dom->variables = [
    'showEmail' => true,
    'isCompany' => false
];

echo $dom->outer();</code></div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md border border-slate-200">
                        <h3 class="text-xl font-bold mb-4 text-slate-900">Пример 4: Математические выражения</h3>
                        
                        <div class="bg-slate-800 text-slate-200 p-4 rounded-lg relative whitespace-pre-wrap break-all font-mono group mb-4"><code>$dom = new wbDom('&lt;p&gt;Сумма: {{a + b}}, Произведение: {{a * b}}&lt;/p&gt;');

$dom->variables = [
    'a' => 10,
    'b' => 5
];

echo $dom->outer();
// Вывод: &lt;p&gt;Сумма: 15, Произведение: 50&lt;/p&gt;</code></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Навигация между разделами
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const sections = document.querySelectorAll('[id^="introduction"], [id^="installation"], [id^="quick-start"], [id^="variables"], [id^="dom-work"], [id^="conditions"], [id^="loops"], [id^="attributes"], [id^="output"], [id^="custom-tags"], [id^="api-integration"], [id^="examples"]');
            
            function showSection(sectionId) {
                // Скрываем все разделы
                sections.forEach(section => {
                    section.classList.add('hidden');
                    section.classList.remove('block');
                });
                
                // Убираем активный стиль у всех ссылок
                navLinks.forEach(nl => nl.classList.remove('text-indigo-600', 'font-bold'));
                
                // Показываем целевой раздел
                const targetSection = document.getElementById(sectionId);
                if (targetSection) {
                    targetSection.classList.remove('hidden');
                    targetSection.classList.add('block');
                    
                    // Устанавливаем активный стиль для ссылки
                    const targetLink = document.querySelector(`a[href="#${sectionId}"]`);
                    if (targetLink) {
                        targetLink.classList.add('text-indigo-600', 'font-bold');
                    }
                    
                    // Прокручиваем к секции
                    setTimeout(() => {
                        targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 100);
                }
            }
            
            // Показываем первый раздел по умолчанию, если нет хэша
            if (!window.location.hash) {
                if (sections.length > 0) {
                    showSection(sections[0].id);
                }
            }
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    window.location.hash = targetId;
                    showSection(targetId);
                });
            });
            
            // Обработка хэша в URL при загрузке страницы
            function handleHash() {
                const hash = window.location.hash.substring(1);
                if (hash) {
                    showSection(hash);
                } else if (sections.length > 0) {
                    showSection(sections[0].id);
                }
            }
            
            // Обработка изменения хэша (при перезагрузке или изменении вручную)
            window.addEventListener('hashchange', handleHash);
            
            // Обработка хэша при загрузке страницы
            handleHash();
        });
    </script>
</body>
</html>

