<<<<<<< HEAD
# wbDom - Система шаблонов и DOM-манипуляций для PHP

**wbDom** — это мощная библиотека для работы с HTML шаблонами и DOM-структурами в PHP. Она предоставляет jQuery-подобный API для поиска, модификации и компиляции HTML-шаблонов с поддержкой переменных, условий и кастомных тегов.

## Основные возможности

- 🎯 **jQuery-подобный API** - интуитивные методы `find()`, `findAll()`, `findOne()`
- 📝 **Работа с переменными** - поддержка `{{variable}}` синтаксиса с точечной нотацией
- 🔄 **Условия и циклы** - встроенная поддержка `if/else` атрибутов
- 🧩 **Кастомные теги** - модульная система для создания собственных тегов
- 🔧 **DOM-манипуляции** - замена, изменение содержимого элементов
- ⚡ **Производительность** - кеширование DOM-документа для быстрой работы

## Установка

Просто подключите файл `wbdom.php`:

```php
require_once __DIR__ . '/wbdom/wbdom.php';
```

## Быстрый старт

### Пример 1: Простая компиляция шаблона

```php
<?php
require_once __DIR__ . '/wbdom/wbdom.php';

// Создаем экземпляр с шаблоном
$dom = new wbDom('<h1>Привет, {{name}}!</h1>');

// Устанавливаем переменные
$dom->variables = ['name' => 'Мир'];

// Получаем результат
echo $dom->outer();
// Вывод: <h1>Привет, Мир!</h1>
```

### Пример 2: Загрузка шаблона из файла

```php
<?php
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
echo $dom->outer();
```

### Пример 3: Загрузка шаблона из текста

```php
<?php
require_once __DIR__ . '/wbdom/wbdom.php';

$html = '<div class="card">
    <h2>{{title}}</h2>
    <p>{{description}}</p>
</div>';

$dom = new wbDom();
$dom->fromText($html);

$dom->variables = [
    'title' => 'Заголовок',
    'description' => 'Описание карточки'
];

echo $dom->outer();
```

## Работа с переменными

### Базовое использование

```php
$dom = new wbDom('<p>Имя: {{name}}, Возраст: {{age}}</p>');
$dom->variables = [
    'name' => 'Иван',
    'age' => 25
];
echo $dom->outer();
// Вывод: <p>Имя: Иван, Возраст: 25</p>
```

### Точечная нотация (вложенные массивы)

```php
$dom = new wbDom('<div>
    <h1>{{user.name}}</h1>
    <p>Email: {{user.email}}</p>
    <p>Город: {{user.address.city}}</p>
</div>');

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

echo $dom->outer();
```

### Доступ к элементам массива

```php
$dom = new wbDom('<ul>
    <li>{{colors[0]}}</li>
    <li>{{colors[1]}}</li>
    <li>{{colors[2]}}</li>
</ul>');

$dom->variables = [
    'colors' => ['Красный', 'Зеленый', 'Синий']
];

echo $dom->outer();
```

### Использование переменных в индексах

```php
$dom = new wbDom('<p>Любимый цвет: {{colors[{{favoriteColorIndex}}]}}</p>');

$dom->variables = [
    'colors' => ['Красный', 'Зеленый', 'Синий'],
    'favoriteColorIndex' => 1
];

echo $dom->outer();
// Вывод: <p>Любимый цвет: Зеленый</p>
```

### Метод vars() для установки переменных

```php
$dom = new wbDom('<p>{{user.name}} - {{user.age}} лет</p>');

// Установка переменных через метод vars()
$dom->vars('user.name', 'Иван');
$dom->vars('user.age', 30);

echo $dom->outer();
```

### Метод fetch() для добавления данных

```php
$dom = new wbDom('<p>{{name}} - {{role}}</p>');

// Добавляем данные постепенно
$dom->fetch(['name' => 'Иван']);
$dom->fetch(['role' => 'Разработчик']);

echo $dom->outer();
```

## Поиск элементов (DOM-манипуляции)

### find() - поиск коллекции элементов

```php
$dom = new wbDom('<div>
    <p class="text">Первый параграф</p>
    <p class="text">Второй параграф</p>
    <p class="text">Третий параграф</p>
</div>');

// find() возвращает WbNodeList (коллекцию элементов)
$paragraphs = $dom->find('.text');

// Можно применять операции к коллекции
foreach ($paragraphs as $p) {
    $p->setAttribute('data-index', $p->getIndex());
}
```

### findOne() - поиск первого элемента

```php
$dom = new wbDom('<div>
    <h1 id="title">Заголовок</h1>
    <p>Текст</p>
</div>');

// Находим первый элемент
$title = $dom->findOne('#title');

if ($title) {
    // Изменяем содержимое
    $title->text('Новый заголовок');
}

echo $dom->outer();
```

### findAll() - поиск всех элементов

```php
$dom = new wbDom('<ul>
    <li>Элемент 1</li>
    <li>Элемент 2</li>
    <li>Элемент 3</li>
</ul>');

// Находим все элементы li
$items = $dom->findAll('li');

foreach ($items as $index => $item) {
    $item->text("Элемент " . ($index + 1));
}
```

## Модификация элементов

### replace() - замена элемента

```php
$dom = new wbDom('<div id="content">Старое содержимое</div>');

$element = $dom->findOne('#content');

// Заменяем элемент на новый HTML
$dom->replace($element, '<section class="new-content">Новое содержимое</section>');

echo $dom->outer();
```

### html() - получение и установка HTML содержимого

Метод `html()` может использоваться для получения HTML содержимого (без параметров) или для его установки (с параметром).

**Получение HTML содержимого:**

```php
$dom = new wbDom('<div id="container"><h2>Заголовок</h2><p>Текст</p></div>');

$container = $dom->findOne('#container');

// Получаем HTML содержимое (без параметров)
$innerHtml = $container->html();
echo $innerHtml;
// Вывод: <h2>Заголовок</h2><p>Текст</p>

// Для WbNodeList объединяет HTML всех элементов
$items = $dom->find('p');
$combinedHtml = $items->html();
echo $combinedHtml;
// Вывод: <p>Текст</p>
```

**Установка HTML содержимого:**

```php
$dom = new wbDom('<div id="container"></div>');

$container = $dom->findOne('#container');

// Устанавливаем HTML содержимое (со строкой)
$container->html('<h2>Заголовок</h2><p>Текст параграфа</p>');

echo $dom->outer();
// Вывод: <div id="container"><h2>Заголовок</h2><p>Текст параграфа</p></div>
```

Метод `html()` также поддерживает установку содержимого из элементов, объектов wbDom или WbNodeList:

```php
// Установка из другого элемента
$source = $dom->findOne('#source');
$container->html($source);

// Установка из объекта wbDom
$otherDom = new wbDom('<section>Контент</section>');
$container->html($otherDom);

// Установка из WbNodeList
$items = $dom->find('.item');
$container->html($items);
```

### text() - получение и установка текстового содержимого

Метод `text()` может использоваться для получения текстового содержимого (без параметров) или для его установки (с параметром).

**Получение текстового содержимого:**

```php
$dom = new wbDom('<div id="content">Начало <strong>жирный</strong> конец</div>');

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
// Вывод: жирный
```

**Установка текстового содержимого:**

```php
$dom = new wbDom('<div id="message"></div>');

$message = $dom->findOne('#message');

// Устанавливаем текстовое содержимое (HTML будет экранирован)
$message->text('<script>alert("XSS")</script>');

echo $dom->outer();
// Вывод: <div id="message">&lt;script&gt;alert("XSS")&lt;/script&gt;</div>
```

Метод `text()` также поддерживает установку текста из элементов, объектов wbDom или WbNodeList (извлекается только текст без HTML тегов):

```php
// Установка текста из другого элемента
$source = $dom->findOne('#source');
$message->text($source); // Извлекает только текст из #source

// Установка текста из объекта wbDom
$otherDom = new wbDom('<section>Текст <strong>контента</strong></section>');
$message->text($otherDom); // Результат: "Текст контента"

// Установка текста из WbNodeList
$items = $dom->find('.item');
$message->text($items); // Объединяет текст всех элементов
```

### outer() - получение полного HTML элемента

Метод `outer()` возвращает полный HTML элемента, включая сам тег и все его атрибуты.

```php
$dom = new wbDom('<div id="container" class="box"><h2>Заголовок</h2><p>Текст</p></div>');

$container = $dom->findOne('#container');

// Получаем полный HTML элемента (включая сам тег)
$fullHtml = $container->outer();
echo $fullHtml;
// Вывод: <div id="container" class="box"><h2>Заголовок</h2><p>Текст</p></div>

// Для WbNodeList объединяет outer HTML всех элементов
$items = $dom->find('p');
$combinedOuter = $items->outer();
echo $combinedOuter;
// Вывод: <p>Текст</p>
```

**Отличие от `html()`:**
- `outer()` - возвращает полный HTML элемента **включая сам тег** и атрибуты
- `html()` - возвращает только **внутреннее содержимое** элемента (без самого тега)

```php
$dom = new wbDom('<div id="box" class="container">Контент</div>');

$box = $dom->findOne('#box');

$outerHtml = $box->outer();
// Результат: <div id="box" class="container">Контент</div>

$innerHtml = $box->html();
// Результат: Контент
```

## Условия (if/else)

wbDom имеет **нативную поддержку** атрибута `if` для любого HTML-элемента. Элемент отображается только если условие истинно.

### Атрибут if

```php
$dom = new wbDom('<div>
    <p if="{{showMessage}}">Сообщение видно</p>
    <p if="{{!showMessage}}">Сообщение скрыто</p>
</div>');

$dom->variables = ['showMessage' => true];
$dom->fetch();
echo $dom->outer();
// Вывод: <div><p>Сообщение видно</p></div>
```

### Атрибут else

```php
$dom = new wbDom('<div>
    <p if="{{isLoggedIn}}" else="Вы не авторизованы">
        Добро пожаловать, {{user.name}}!
    </p>
</div>');

$dom->variables = [
    'isLoggedIn' => false,
    'user' => ['name' => 'Иван']
];
$dom->fetch();
echo $dom->outer();
// Вывод: <div><p>Вы не авторизованы</p></div>
```

### Тег else

```php
$dom = new wbDom('<div>
    <p if="{{hasItems}}">
        У вас есть {{itemsCount}} элементов
    </p>
    <else>
        <p>Список пуст</p>
    </else>
</div>');

$dom->variables = [
    'hasItems' => false,
    'itemsCount' => 0
];
$dom->fetch();
echo $dom->outer();
```

### Сложные условия

```php
$dom = new wbDom('<div>
    <p if="{{age >= 18}}">Вы совершеннолетний</p>
    <p if="{{age < 18}}">Вы несовершеннолетний</p>
    <p if="{{role == \'admin\'}}">Вы администратор</p>
</div>');

$dom->variables = [
    'age' => 25,
    'role' => 'admin'
];
$dom->fetch();
echo $dom->outer();
```

## Циклы (foreach)

wbDom имеет **нативную поддержку** тега `<foreach>` для итерации по массивам и объектам. Циклы работают без дополнительных модулей.

### Базовое использование

```php
$dom = new wbDom('<ul>
    <foreach from="users" item="user">
        <li>{{user.name}} - {{user.email}}</li>
    </foreach>
</ul>');

$dom->variables = [
    'users' => [
        ['name' => 'Иван', 'email' => 'ivan@example.com'],
        ['name' => 'Мария', 'email' => 'maria@example.com'],
        ['name' => 'Петр', 'email' => 'petr@example.com']
    ]
];
$dom->fetch();
echo $dom->outer();
```

**Атрибуты:**
- `from` - имя переменной с массивом для итерации
- `item` - имя переменной для текущего элемента (по умолчанию: `item`)
- `key` - имя переменной для ключа/индекса (по умолчанию: `key`)

### Использование ключа в цикле

```php
$dom = new wbDom('<ul>
    <foreach from="colors" item="color" key="index">
        <li>{{index + 1}}. {{color}}</li>
    </foreach>
</ul>');

$dom->variables = [
    'colors' => ['Красный', 'Зеленый', 'Синий']
];
$dom->fetch();
echo $dom->outer();
// Вывод: <ul>
//   <li>1. Красный</li>
//   <li>2. Зеленый</li>
//   <li>3. Синий</li>
// </ul>
```

### Вложенные циклы

```php
$dom = new wbDom('<div>
    <foreach from="categories" item="category">
        <h2>{{category.name}}</h2>
        <ul>
            <foreach from="category.items" item="item">
                <li>{{item.title}}</li>
            </foreach>
        </ul>
    </foreach>
</div>');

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
echo $dom->outer();
```

### Условный рендеринг в цикле

```php
$dom = new wbDom('<ul>
    <foreach from="products" item="product">
        <li if="{{product.inStock}}">
            {{product.name}} - {{product.price}} руб.
        </li>
    </foreach>
</ul>');

$dom->variables = [
    'products' => [
        ['name' => 'Товар 1', 'price' => 100, 'inStock' => true],
        ['name' => 'Товар 2', 'price' => 200, 'inStock' => false],
        ['name' => 'Товар 3', 'price' => 300, 'inStock' => true]
    ]
];
$dom->fetch();
echo $dom->outer();
```

**Особенности:**
- Поддерживает массивы и объекты, реализующие интерфейс `Traversable`
- Локальные переменные `item` и `key` доступны только внутри цикла
- Можно использовать вложенные циклы с разными именами переменных
- Работает совместно с атрибутом `if` для условного рендеринга

## Работа с атрибутами

### Проверка наличия класса

```php
$dom = new wbDom('<div class="active item">Элемент</div>');

$element = $dom->findOne('div');

if ($dom->hasClass($element, 'active')) {
    echo "Элемент имеет класс 'active'";
}
```

### Проверка наличия атрибута

```php
$dom = new wbDom('<input type="text" id="username" required>');

$input = $dom->findOne('#username');

if ($dom->hasAttribute($input, 'required')) {
    echo "Поле обязательно для заполнения";
}
```

## Методы вывода

### outer() - полный HTML

```php
$dom = new wbDom('<div class="card">{{content}}</div>');
$dom->variables = ['content' => 'Текст карточки'];

echo $dom->outer();
// Вывод: <div class="card">Текст карточки</div>
```

### html() - алиас для outer()

```php
$dom = new wbDom('<p>{{text}}</p>');
$dom->variables = ['text' => 'Привет'];

echo $dom->html(); // То же самое что outer()
```

### inner() - внутреннее содержимое

```php
$dom = new wbDom('<div><p>Текст</p></div>');

echo $dom->inner();
// Вывод: <p>Текст</p>
```

### text() - только текст без HTML

```php
$dom = new wbDom('<div><h1>Заголовок</h1><p>Текст</p></div>');

echo $dom->text();
// Вывод: ЗаголовокТекст
```

### __toString() - автоматическое преобразование

```php
$dom = new wbDom('<p>{{name}}</p>');
$dom->variables = ['name' => 'Иван'];

// Автоматически вызывается __toString()
echo $dom;
// Вывод: <p>Иван</p>
```

## Работа с данными

### addData() - добавление данных

```php
$dom = new wbDom('<p>{{name}} - {{role}}</p>');

$dom->addData('name', 'Иван');
$dom->addData('role', 'Разработчик');

echo $dom->outer();
```

### getData() - получение всех данных

```php
$dom = new wbDom();
$dom->variables = [
    'user' => ['name' => 'Иван'],
    'settings' => ['theme' => 'dark']
];

$data = $dom->getData();
print_r($data);
```

### copyVariablesFrom() - копирование переменных

```php
$sourceDom = new wbDom();
$sourceDom->variables = ['name' => 'Иван', 'age' => 30];

$targetDom = new wbDom('<p>{{name}} - {{age}} лет</p>');
$targetDom->copyVariablesFrom($sourceDom);

echo $targetDom->outer();
```

## Кастомные теги

### Регистрация кастомного тега

```php
// Создаем класс тега
class tagMyCustom extends tagBase {
    public function getTagName() {
        return 'mycustom';
    }
    
    public function render($element, $data) {
        $attributes = $element->attrs();
        $name = $attributes['name'] ?? 'Гость';
        
        return "<div class='custom-tag'>Привет, {$name}!</div>";
    }
}

// Регистрируем тег
$dom = new wbDom();
$customTag = new tagMyCustom($dom);
$dom->registerTag('mycustom', $customTag);

// Используем в шаблоне
$dom->fromText('<mycustom name="Иван"></mycustom>');
echo $dom->outer();
```

### Автоматическая загрузка модулей

wbDom автоматически загружает модули из папок:
1. `/modules` (приоритет)
2. `/engine/modules` (fallback)

Структура модуля:
```
modules/
  mytag/
    mytag.php  (класс tagMytag extends tagBase)
```

## Математические выражения

### Базовые операции

```php
$dom = new wbDom('<p>Сумма: {{a + b}}, Произведение: {{a * b}}</p>');

$dom->variables = [
    'a' => 10,
    'b' => 5
];

echo $dom->outer();
// Вывод: <p>Сумма: 15, Произведение: 50</p>
```

### Выражения в условиях

```php
$dom = new wbDom('<p if="{{price * quantity > 1000}}">
    Общая сумма превышает 1000
</p>');

$dom->variables = [
    'price' => 150,
    'quantity' => 10
];

echo $dom->outer();
```

## Практические примеры

### Пример 1: Динамический список

```php
$template = '<ul>
    <li if="{{items}}">
        {{#each items}}
        <li>{{name}} - {{price}} руб.</li>
        {{/each}}
    </li>
    <else>
        <li>Список пуст</li>
    </else>
</ul>';

$dom = new wbDom($template);
$dom->variables = [
    'items' => [
        ['name' => 'Товар 1', 'price' => 100],
        ['name' => 'Товар 2', 'price' => 200]
    ]
];

echo $dom->outer();
```

### Пример 2: Форма с условными полями

```php
$template = '<form>
    <input type="text" name="name" placeholder="Имя" required>
    
    <div if="{{showEmail}}">
        <input type="email" name="email" placeholder="Email">
    </div>
    
    <div if="{{isCompany}}">
        <input type="text" name="company" placeholder="Название компании">
    </div>
    
    <button type="submit">Отправить</button>
</form>';

$dom = new wbDom($template);
$dom->variables = [
    'showEmail' => true,
    'isCompany' => false
];

echo $dom->outer();
```

### Пример 3: Карточка пользователя

```php
$template = '<div class="user-card">
    <img src="{{user.avatar}}" alt="{{user.name}}" if="{{user.avatar}}">
    <h2>{{user.name}}</h2>
    <p>{{user.email}}</p>
    <p if="{{user.bio}}">{{user.bio}}</p>
    <div if="{{user.isPremium}}">
        <span class="badge">Premium</span>
    </div>
</div>';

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

echo $dom->outer();
```

### Пример 4: Модификация существующего HTML

```php
// Загружаем существующий HTML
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
echo $dom->outer();
```

### Пример 5: Работа с переменными через vars()

```php
$dom = new wbDom('<div>
    <h1>{{_var.title}}</h1>
    <p>{{_var.description}}</p>
</div>');

// Используем тег variable для установки переменных
$template = '<variable 
    name="title" 
    value="Заголовок страницы"
    name="description" 
    value="Описание страницы">
</variable>';

$dom->fromText($template . $dom->getTemplate());
echo $dom->outer();
```

## Специальные переменные

### _data - доступ к переданным данным

```php
$dom = new wbDom('<p>Данные: {{_data}}</p>');

$dom->fetch(['name' => 'Иван', 'age' => 30]);
echo $dom->outer();
// Вывод: <p>Данные: {"name":"Иван","age":30}</p>
```

### _var - переменные из тега variable

```php
$template = '<variable name="message" value="Привет!"></variable>
<p>{{_var.message}}</p>';

$dom = new wbDom($template);
echo $dom->outer();
```

## Производительность

### Кеширование DOM-документа

wbDom автоматически кеширует распарсенный DOM-документ. При изменении шаблона кеш сбрасывается:

```php
$dom = new wbDom('<div>{{content}}</div>');

// Первый вызов - парсит шаблон
$dom->outer();

// Второй вызов - использует кеш
$dom->outer();

// Изменение шаблона сбрасывает кеш
$dom->fromText('<div>Новый шаблон</div>');
// Теперь снова будет парсинг
```

## Обработка ошибок

### Обработка отсутствующих файлов

```php
try {
    $dom = new wbDom();
    $dom->fromFile('несуществующий_файл.html');
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage();
}
```

### Проверка существования элементов

```php
$dom = new wbDom('<div>Контент</div>');

$element = $dom->findOne('#nonexistent');
if ($element) {
    // Элемент найден
    $element->text('Новый текст');
} else {
    // Элемент не найден
    echo "Элемент не найден";
}
```

## Интеграция с другими системами

### Использование с wbApp

```php
// Если wbDom связан с wbApp
$dom->app = $wbApp;

// Переменные синхронизируются автоматически
$dom->vars('user.name', 'Иван');
// Теперь $wbApp->variables['user']['name'] также будет 'Иван'
```

## Лучшие практики

1. **Используйте fromFile() для больших шаблонов** - это улучшает читаемость кода
2. **Кешируйте экземпляры wbDom** - если шаблон используется многократно
3. **Проверяйте существование элементов** - перед модификацией
4. **Используйте text() для пользовательского ввода** - для защиты от XSS
5. **Группируйте переменные** - используйте вложенные массивы для организации данных
6. **Используйте условия эффективно** - избегайте сложных вложенных условий

## API Reference

### Основные методы

| Метод | Описание | Возвращает |
|-------|----------|------------|
| `fromFile($path)` | Загружает шаблон из файла | `$this` |
| `fromText($content)` | Загружает шаблон из текста | `$this` |
| `find($selector)` | Находит коллекцию элементов | `WbNodeList` |
| `findOne($selector)` | Находит первый элемент | `WbElement\|null` |
| `findAll($selector)` | Находит все элементы | `array` |
| `replace($element, $replacement)` | Заменяет элемент | `bool` |
| `vars($path, $value)` | Устанавливает/получает переменную | `mixed\|$this` |
| `fetch($data)` | Добавляет данные | `$this` |
| `outer()` | Возвращает полный HTML | `string` |
| `html()` | Алиас для outer() | `string` |
| `inner()` | Возвращает внутреннее содержимое | `string` |
| `text()` | Возвращает только текст | `string` |

### Свойства

| Свойство | Тип | Описание |
|----------|-----|----------|
| `$variables` | `array` | Глобальные переменные шаблона |
| `$app` | `object\|null` | Связанный объект wbApp |

## Заключение

wbDom предоставляет мощный и гибкий инструментарий для работы с HTML-шаблонами в PHP. Благодаря jQuery-подобному API и поддержке переменных, условий и кастомных тегов, вы можете создавать динамические и интерактивные веб-приложения с минимальными усилиями.

=======
# wbdom

***
##  С чего начать?
Для того, чтобы облегчить знакомство с сервисом GitFlic и первые шаги в нём, мы подготовили несколько рекомендаций.  
Уже опытный пользователь? Отредактируйте данный **README** файл по своему усмотрению.  
Не знаете что добавить в него? Перейдите в раздел `"Что должен содержать README файл"`, в котором описаны ключевые компоненты хорошего README файла. 

## Добавьте свои файлы
Если вы решили начать разработку проекта с создания репозитория в нашем сервисе, тогда клонируйте себе данный репозиторий следующим образом:


```
git clone https://gitflic.ru/project/digiport/wbdom.git
cd wbdom
**добавьте первые файлы вашего проекта**
git add .
git commit -m "Первый коммит"
git push -u origin master
```

Уже что-то делали в проекте? В таком случае инициализируйте гит-репозиторий в корне проекта и добавьте текущий репозиторий как удалённый репозиторий:

```
cd existing_folder
git init
git remote add origin https://gitflic.ru/project/digiport/wbdom.git
git clone
**добавьте новые файлы**
git add .
git commit -m "Новый коммит"
git push -u origin master
```
***


# Что должен содержать README файл


Прежде всего, стоит понимать, что `README.md` — это краткая документация. Это первое, что видит человек, который открывает репозиторий. Поэтому здесь важно дать достаточно информации о проекте и рассказать, что он из себя представляет.
Ключевая информация, которую должен содержать README файл:

## Название и описание
Название проекта должно быть простым и понятным (чаще всего это одно слово).
Описание должно описывать основные функции проекта, включая его особенности и назначение. 
Если у вашего проекта есть альтернативные проекты, то в описании можно перечислить ключевые отличия, которые выделяют ваш проект на фоне всех остальных.

## Установка и настройка
Также в `README` файле рекомендуется перечислить необходимые инструкции для установки, 
будь то использование пакетных менеджеров (например, `Homebrew` на MacOS или `apt` на Linux), 
зависимости, которые могут понадобиться в ходе использования, а также шаги по их настройке.

## Совместная разработка
Можно добавить информацию о том, как принять участие в разработке вашего проекта, как стать непосредственным участником, правила оформления pull-requests и т.д.

## Контакты
Ссылки на внешние ресурсы, такие как документация, блог, страница проекта в социальных сетях, сообщество проекта и т.д.

## Статус проекта
В данном разделе рекомендуется указывать, на какой стадии находится проект, активно разрабатывается или находится в стадии застоя.
Если же проект готов и во всю используется, можно указывать актуальную версию, а также последние изменения, которые были сделаны с момента предыдущего релиза.

***

# Полезные ссылки

***

## Работа с проектом

- [ ] [Как создать проект](https://docs.gitflic.ru/project/project_create)
- [ ] [Как импортировать проект](https://docs.gitflic.ru/project/import_base)
- [ ] [Запросы на слияние](https://docs.gitflic.ru/project/merge_request)
- [ ] [Зеркалирование проекта](https://docs.gitflic.ru/project/mirror)
- [ ] [Импортировать проект с GitLab](https://docs.gitflic.ru/project/import)

## Команды
- [ ] [Создание команды](https://docs.gitflic.ru/team/create)
- [ ] [Обзор команды](https://docs.gitflic.ru/team/view)
- [ ] [Настройка команды](https://docs.gitflic.ru/team/settings)

## Реестр пакетов
- [ ] [Реестр пакетов](https://docs.gitflic.ru/registry/package)
- [ ] [PyPi](https://docs.gitflic.ru/registry/pypi_registry)
- [ ] [Generic](https://docs.gitflic.ru/registry/generic_registry)
- [ ] [Maven](https://docs.gitflic.ru/registry/maven_registry)
- [ ] [Docker](https://docs.gitflic.ru/registry/docker)

## Компании
- [ ] [Создание компании](https://docs.gitflic.ru/company/create)
- [ ] [Обзор компании](https://docs.gitflic.ru/company/view)
- [ ] [Тарифы и оплата](https://docs.gitflic.ru/company/price)
- [ ] [Запуск агента компании](https://docs.gitflic.ru/company/saas_runner_setup)

## CI/CD
- [ ] [Что такое GitFlic CI/CD](https://docs.gitflic.ru/cicd/introduction)
- [ ] [Задача (Job)](https://docs.gitflic.ru/cicd/job)
- [ ] [Конвейер (pipeline)](https://docs.gitflic.ru/cicd/pipeline)
- [ ] [Агенты](https://docs.gitflic.ru/cicd/agent)
- [ ] [Справочник для .yaml файла](https://docs.gitflic.ru/cicd/gitflic-ci-yaml)

## API
- [ ] [Введение в GitFlic API](https://docs.gitflic.ru/api/intro)
- [ ] [Методы для администратора](https://docs.gitflic.ru/api/admin)
- [ ] [Получение access токена](https://docs.gitflic.ru/api/access-token)


## Панель администратора
- [ ] [Панель администратора](https://docs.gitflic.ru/admin_panel/intro)
- [ ] [Панель управления](https://docs.gitflic.ru/admin_panel/dashboard)
- [ ] [Настройка LDAP](https://docs.gitflic.ru/admin_panel/ldap)
- [ ] [Ключевые настройки](https://docs.gitflic.ru/admin_panel/settings)

## Общая информация
- [ ] [Глоссарий](https://docs.gitflic.ru/common/gloss)
- [ ] [Права доступа ролей](https://docs.gitflic.ru/common/manage_roles)
- [ ] [Вебхуки](https://docs.gitflic.ru/common/webhook)
>>>>>>> ba246ec (Первый коммит)
