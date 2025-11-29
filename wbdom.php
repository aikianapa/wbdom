<?php

require_once(__DIR__ . '/WbParser.php');
require_once(__DIR__ . '/tagBase.php');
require_once(__DIR__ . '/tagForeach.php');
require_once(__DIR__ . '/tagIf.php');
require_once(__DIR__ . '/tagInclude.php');

class wbDom {
    public $app;
    public $variables; // переменные для шаблона
    private $template;
    private $data = [];
    private $tags = []; // Зарегистрированные теги
    private $document = null; // DOM-документ
    private $replacements = []; // Замены для метода replace()
    private $localVariables = null; // локальные переменные для setValues()
    
    // Сохраняем путь к директории wbdom при загрузке файла
    // Используем realpath для получения реального пути без симлинков
    private static $wbdomDir = null;
    
    private static function getWbdomDir() {
        if (self::$wbdomDir === null) {
            // Пробуем найти путь относительно DOCUMENT_ROOT или SCRIPT_FILENAME
            $possiblePaths = [];
            
            // 1. Через DOCUMENT_ROOT (если установлен)
            if (isset($_SERVER['DOCUMENT_ROOT']) && !empty($_SERVER['DOCUMENT_ROOT'])) {
                $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
                $possiblePaths[] = $docRoot . '/engine/wbdom';
            }
            
            // 2. Через SCRIPT_FILENAME
            if (isset($_SERVER['SCRIPT_FILENAME'])) {
                $scriptDir = dirname($_SERVER['SCRIPT_FILENAME']);
                $possiblePaths[] = $scriptDir . '/engine/wbdom';
            }
            
            // 3. Через путь к файлу класса (fallback)
            $reflection = new ReflectionClass('wbDom');
            $filePath = $reflection->getFileName();
            $realPath = realpath($filePath);
            if ($realPath === false) {
                $realPath = $filePath;
            }
            $possiblePaths[] = dirname($realPath);
            
            // Ищем первый существующий путь с модулями
            foreach ($possiblePaths as $path) {
                if (is_dir($path) && is_dir(dirname($path) . '/modules')) {
                    self::$wbdomDir = $path;
                    return self::$wbdomDir;
                }
            }
            
            // Если ничего не найдено, используем путь к файлу класса
            self::$wbdomDir = dirname($realPath);
        }
        return self::$wbdomDir;
    }
    
    function __construct($template = '') {
        $this->template = $template;
        $this->registerBuiltinTags();
        $this->loadModules();
    }
    
    /**
     * Загружает шаблон из файла
     * @param string $filePath - путь к файлу шаблона
     * @return $this
     * @throws Exception если файл не найден
     */
    public function fromFile($filePath) {
        if (!file_exists($filePath)) {
            throw new Exception("Template file not found: $filePath");
        }
        
        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new Exception("Unable to read template file: $filePath");
        }
        
        $this->template = $content;
        $this->document = null; // Сбрасываем кеш документа
        return $this;
    }
    
    /**
     * Загружает шаблон из текста
     * @param string $content - содержимое шаблона
     * @return $this
     */
    public function fromText($content) {
        $this->template = $content;
        $this->document = null; // Сбрасываем кеш документа
        return $this;
    }
    
    /**
     * Загружает шаблон из строки (алиас для fromText для обратной совместимости)
     * @param string $content - содержимое шаблона
     * @return $this
     */
    public function fromString($content) {
        return $this->fromText($content);
    }
    
    /**
     * Получает DOM-документ (парсит шаблон если еще не парсили)
     * @return WbDocument
     */
    public function getDocument() {
        if ($this->document === null) {
            $parser = new WbParser();
            $this->document = $parser->parse($this->template);
        }
        return $this->document;
    }
    
    /**
     * Находит первый элемент по селектору (аналог jQuery find)
     * @param string $selector - CSS-селектор или имя тега
     * @return WbElement|null
     */
    public function find($selector) {
        // Возвращаем коллекцию элементов, поддерживающую массовые операции
        if (!class_exists('WbNodeList')) {
            require_once(__DIR__ . '/WbNodeList.php');
        }
        $elements = $this->getDocument()->findAll($selector);
        return new WbNodeList($elements, $this);
    }

    /**
     * Находит первый элемент по селектору (аналог прежнего find)
     * @param string $selector
     * @return WbElement|null
     */
    public function findOne($selector) {
        $element = $this->getDocument()->find($selector);
        if ($element) {
            $element->setWbdom($this);
        }
        return $element;
    }
    
    /**
     * Находит все элементы по селектору (аналог jQuery find)
     * @param string $selector - CSS-селектор или имя тега
     * @return array
     */
    public function findAll($selector) {
        $elements = $this->getDocument()->findAll($selector);
        foreach ($elements as $element) {
            $element->setWbdom($this);
        }
        return $elements;
    }
    
    /**
     * Генератор для поиска элементов
     * @param string $selector - CSS-селектор или имя тега
     * @return Generator
     */
    public function findAllGenerator($selector) {
        return $this->getDocument()->findAllGenerator($selector);
    }
    
    /**
     * Заменяет элемент на переданный HTML код или DOM элемент
     * @param WbElement $element - элемент для замены
     * @param string|WbElement $replacement - HTML строка или DOM элемент для замены
     * @return bool - true если замена прошла успешно
     */
    public function replace($element, $replacement) {
        if (!$element instanceof WbElement) {
            throw new InvalidArgumentException('First parameter must be a WbElement instance');
        }
        
        // Получаем HTML строку для замены
        if (is_string($replacement)) {
            $replacementHtml = $replacement;
        } elseif ($replacement instanceof WbElement) {
            $replacementHtml = $replacement->toString();
        } elseif ($replacement instanceof wbDom) {
            $replacementHtml = $replacement->outer();
        } else {
            throw new InvalidArgumentException('Replacement must be a string, WbElement instance, or wbDom instance');
        }
        
        // Получаем HTML строку элемента для замены
        $elementHtml = $element->toString();
        
        // Сохраняем замену для применения в outer()
        $this->replacements[$elementHtml] = $replacementHtml;
        
        return true;
    }
    
    /**
     * Устанавливает внутреннее HTML содержимое элемента
     * @param WbElement $element - элемент для изменения
     * @param string $content - новое HTML содержимое
     * @return bool - true если изменение прошло успешно
     */
    public function setInnerHtml($element, $content) {
        if (!$element instanceof WbElement) {
            throw new InvalidArgumentException('First parameter must be a WbElement instance');
        }
        
        // Получаем HTML строку элемента
        $elementHtml = $element->toString();
        
        // Извлекаем открывающий и закрывающий теги
        if (preg_match('/^(<[^>]+>)(.*)(<\/[^>]+>)$/s', $elementHtml, $matches)) {
            $openTag = $matches[1];
            $closeTag = $matches[3];
            $newElementHtml = $openTag . $content . $closeTag;
        } else {
            // Если элемент самозакрывающийся, просто заменяем
            $newElementHtml = $content;
        }
        
        // Сохраняем замену для применения в outer()
        $this->replacements[$elementHtml] = $newElementHtml;
        
        return true;
    }
    
    /**
     * Устанавливает текстовое содержимое элемента
     * @param WbElement $element - элемент для изменения
     * @param string $content - новое текстовое содержимое
     * @return bool - true если изменение прошло успешно
     */
    public function setInnerText($element, $content) {
        if (!$element instanceof WbElement) {
            throw new InvalidArgumentException('First parameter must be a WbElement instance');
        }
        
        // Экранируем HTML теги в тексте
        $escapedContent = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
        
        return $this->setInnerHtml($element, $escapedContent);
    }
    
    /**
     * Проверяет наличие класса у элемента
     * @param WbElement $element - элемент для проверки
     * @param string $className - имя класса
     * @return bool
     */
    public function hasClass($element, $className) {
        if (!$element instanceof WbElement) {
            return false;
        }
        return $element->hasClass($className);
    }

    /**
     * Добавляет класс всему текущему DOM (аналог jQuery addClass для документа)
     * @param string $className - имя класса или несколько классов через пробел
     * @return $this
     */
    public function addClass($className) {
        $this->getDocument()->addClass($className);
        return $this;
    }

    /**
     * Удаляет класс из всего текущего DOM (аналог jQuery removeClass для документа)
     * @param string $className
     * @return $this
     */
    public function removeClass($className) {
        $this->getDocument()->removeClass($className);
        return $this;
    }

    /**
     * Переключает класс на всем текущем DOM (аналог jQuery toggleClass для документа)
     * @param string $className
     * @return $this
     */
    public function toggleClass($className) {
        $this->getDocument()->toggleClass($className);
        return $this;
    }

    /**
     * Получает или устанавливает атрибут для корневых элементов документа
     * Поведение аналогично jQuery attr()
     *
     * @param string $name
     * @param mixed $value
     * @return mixed|$this
     */
    public function attr($name, $value = null) {
        $document = $this->getDocument();
        if (!$document) {
            return func_num_args() === 1 ? null : $this;
        }

        if (func_num_args() === 1) {
            $values = $document->attr($name);
            if (is_array($values)) {
                if (count($values) === 0) {
                    return null;
                }
                if (count($values) === 1) {
                    return $values[0];
                }
            }
            return $values;
        }

        $document->attr($name, $value);
        return $this;
    }
    
    /**
     * Проверяет наличие атрибута у элемента
     * @param WbElement $element - элемент для проверки
     * @param string $attributeName - имя атрибута
     * @return bool
     */
    public function hasAttribute($attributeName) {
        return  $this->getDocument()->hasAttribute($attributeName);
    }
    
    /**
     * Регистрирует кастомный тег
     * @param string $tagName - имя тега
     * @param tagBase $tagInstance - экземпляр класса тега
     */
    public function registerTag($tagName, $tagInstance) {
        $this->tags[$tagName] = $tagInstance;
    }

    /**
     * Регистрирует встроенные теги wbdom
     */
    private function registerBuiltinTags() {
        $builtinClasses = [
            'tagForeach' => __DIR__ . '/tagForeach.php',
            'tagIf' => __DIR__ . '/tagIf.php',
            'tagInclude' => __DIR__ . '/tagInclude.php',
        ];

        foreach ($builtinClasses as $class => $path) {
            if (!class_exists($class) && file_exists($path)) {
                require_once $path;
            }

            if (class_exists($class)) {
                $instance = new $class($this);
                $this->registerTag($instance->getTagName(), $instance);
            }
        }
    }
    
    /**
     * Получает список зарегистрированных тегов
     * @return array
     */
    public function getRegisteredTags() {
        return array_keys($this->tags);
    }
    
    /**
     * Получает список замен
     * @return array
     */
    public function getReplacements() {
        return $this->replacements;
    }
    
    
    /**
     * Загружает модули тегов из доступных папок modules
     * Приоритет: путь приложения -> engine -> project root
     */
    private function loadModules() {
        $wbdomDir = self::getWbdomDir();
        $engineDir = dirname($wbdomDir);
        $projectRoot = dirname($engineDir);

        $modulesDirs = [];
        $seenDirs = [];

        $addModulesDir = function ($dirPath, $priority) use (&$modulesDirs, &$seenDirs) {
            if (!$dirPath) {
                return;
            }
            $dirPath = rtrim($dirPath, '/');
            if ($dirPath === '' || isset($seenDirs[$dirPath]) || !is_dir($dirPath)) {
                return;
            }
            $modulesDirs[] = [
                'path' => $dirPath,
                'priority' => $priority
            ];
            $seenDirs[$dirPath] = true;
        };

        $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        $pathApp = $_ENV['path_app'] ?? '';

        $addModulesDir($pathApp ? rtrim($pathApp, '/') . '/modules' : '', 0);
        $addModulesDir($documentRoot ? rtrim($documentRoot, '/') . '/modules' : '', 0);
        $addModulesDir($engineDir . '/modules', 10);
        $addModulesDir($projectRoot . '/modules', 20);

        if (empty($modulesDirs)) {
            return;
        }

        $allModules = [];

        foreach ($modulesDirs as $dirInfo) {
            $modulesDir = $dirInfo['path'];
            $priority = $dirInfo['priority'];

            $dirs = @scandir($modulesDir);
            if ($dirs === false) {
                continue;
            }

            foreach ($dirs as $dir) {
                if ($dir === '.' || $dir === '..' || $dir === 'tagBase.php') {
                    continue;
                }

                $modulePath = $modulesDir . '/' . $dir;
                if (!is_dir($modulePath)) {
                    continue;
                }

                $moduleFile = $modulePath . '/' . $dir . '.php';
                if (!file_exists($moduleFile)) {
                    continue;
                }

                if (!isset($allModules[$dir]) || $priority < $allModules[$dir]['priority']) {
                    $allModules[$dir] = [
                        'file' => $moduleFile,
                        'priority' => $priority,
                        'className' => 'tag' . ucfirst($dir)
                    ];
                }
            }
        }

        if (empty($allModules)) {
            return;
        }

        uasort($allModules, function ($a, $b) {
            return $a['priority'] <=> $b['priority'];
        });

        foreach ($allModules as $dir => $moduleInfo) {
            try {
                if (!file_exists($moduleInfo['file'])) {
                    continue;
                }

                require_once $moduleInfo['file'];

                if (!class_exists($moduleInfo['className']) || strpos($moduleInfo['className'], 'tag') !== 0) {
                    continue;
                }

                $tagInstance = new $moduleInfo['className']($this);
                $tagName = $tagInstance->getTagName();

                if (isset($this->tags[$tagName])) {
                    continue;
                }

                $this->tags[$tagName] = $tagInstance;
            } catch (Exception $e) {
                error_log("Error loading module {$dir}: " . $e->getMessage());
            } catch (Throwable $e) {
                error_log("Fatal error loading module {$dir}: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Устанавливает данные для шаблона (мержит с существующими)
     */
    public function fetch($data=[]) {
        if ($this->localVariables === null) {
            $this->localVariables = [];
        }
        $this->localVariables = array_merge($this->localVariables, $data);
        
        // Объединяем все данные для поиска значений
        $variables = $this->variables !== null ? $this->variables : [];
        $allData = array_merge($this->localVariables, $variables, $data);
        
        // Обрабатываем DOM-дерево: ищем теги с атрибутом name и устанавливаем атрибут value из данных
        $this->processNameAttributes($allData);
        
        return $this;
    }
    
    /**
     * Обрабатывает все теги с атрибутом name и устанавливает атрибут value из данных
     * @param array $data - данные для поиска значений
     */
    private function processNameAttributes($data) {
        $document = $this->getDocument();
        if (!$document) {
            return;
        }
        
        // Рекурсивно обрабатываем все элементы
        $this->processNameAttributesRecursive($document, $data);
    }
    
    /**
     * Рекурсивно обрабатывает элементы для установки атрибута value из данных
     * @param WbNode $node - узел для обработки
     * @param array $data - данные для поиска значений
     */
    private function processNameAttributesRecursive($node, $data) {
        if (!$node) {
            return;
        }
        
        // Обрабатываем дочерние элементы
        foreach ($node->getChildren() as $child) {
            if ($child instanceof WbElement) {
                $tagName = $child->tag();
                
                // Пропускаем кастомные теги - они обрабатываются отдельно в render()
                if (isset($this->tags[$tagName])) {
                    // Рекурсивно обрабатываем дочерние элементы кастомного тега
                    $this->processNameAttributesRecursive($child, $data);
                    continue;
                }
                
                // Проверяем наличие атрибута name (используем прямой доступ к attributes для получения актуальных значений)
                $nameAttr = isset($child->attributes['name']) ? $child->attributes['name'] : null;
                if ($nameAttr !== null && $nameAttr !== '') {
                    // Компилируем значение атрибута name (может содержать {{переменные}})
                    $compiledName = $this->compileVariables($nameAttr, $data);
                    
                    // Используем скомпилированное имя для поиска, если оно не пустое, иначе используем исходное
                    $searchName = (!empty($compiledName)) ? $compiledName : $nameAttr;
                    
                    // Ищем значение в данных с поддержкой точечной нотации
                    $value = $this->getValue($searchName, $data);
                    
                    // Если значение найдено, устанавливаем атрибут value
                    // Важно: мы НЕ изменяем атрибут name, только устанавливаем value
                    if ($value !== null) {
                        // Преобразуем значение в строку если нужно
                        if (is_array($value)) {
                            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
                        } elseif (is_bool($value)) {
                            $value = $value ? '1' : '0';
                        } else {
                            $value = (string)$value;
                        }
                        $child->setAttribute('value', $value);
                    }
                }
                
                // Рекурсивно обрабатываем дочерние элементы (только если элемент не самозакрывающийся)
                // Самозакрывающиеся теги (input, img, br и т.д.) не имеют дочерних элементов
                if (!$child->isSelfClosing) {
                    $this->processNameAttributesRecursive($child, $data);
                }
            }
        }
    }
    
    /**
     * Копирует переменные из другого объекта wbDom
     */
    public function copyVariablesFrom($sourceDom) {
        if ($sourceDom instanceof wbDom) {
            $sourceVariables = $sourceDom->getData();
            if ($sourceVariables) {
                if ($this->localVariables === null) {
                    $this->localVariables = [];
                }
                $this->localVariables = array_merge($this->localVariables, $sourceVariables);
            }
        }
        return $this;
    }
    
    /**
     * Устанавливает/получает переменную по пути
     * Использование:
     *   $dom->vars('user.name', 'John')  - установить значение
     *   $dom->vars('user.name')          - получить значение
     * 
     * @param string $path - путь к переменной через точку (например, 'user.name')
     * @param mixed $value - значение для установки (опционально)
     * @param bool $sync - синхронизировать с wbapp (по умолчанию true)
     * @return mixed - значение переменной при чтении, $this при записи
     */
    public function vars($path, $value = null, $sync = true) {
        $keys = explode('.', $path);
        
        // Если передано значение - устанавливаем
        if (func_num_args() > 1) {
            $current = &$this->variables;
            
            foreach ($keys as $i => $key) {
                // Если это последний ключ - устанавливаем значение
                if ($i === count($keys) - 1) {
                    $current[$key] = $value;
                } else {
                    // Иначе создаем промежуточный массив если его нет
                    if (!isset($current[$key]) || !is_array($current[$key])) {
                        $current[$key] = [];
                    }
                    $current = &$current[$key];
                }
            }
            
            // Синхронизируем с wbapp если он есть и не отключена синхронизация
            if ($this->app && isset($this->app->variables) && $sync) {
                $this->app->vars($path, $value, false); // false - не синхронизировать обратно
            }
            
            return $this; // Для цепочки вызовов
        }
        
        // Иначе получаем значение
        $current = $this->variables;
        
        foreach ($keys as $key) {
            if (is_array($current) && isset($current[$key])) {
                $current = $current[$key];
            } else {
                return null; // Ключ не найден
            }
        }
        
        return $current;
    }
    
    /**
     * Устанавливает шаблон
     */
    public function setTemplate($template) {
        $this->template = $template;
        return $this;
    }
    
    /**
     * Возвращает скомпилированный результат
     */
    public function outer() {
        // Рендерим из уже распарсенного документа, чтобы сохранить изменения DOM (attr, html, и т.д.)
        $document = $this->getDocument();
        
        if ($this->localVariables !== null) {
            return $this->processNode($document, $this->localVariables);
        }
        
        return $this->processNode($document, $this->variables);
    }
    
    /**
     * Компилирует шаблон с переданными переменными, не изменяя состояние объекта
     */
    public function compileWithVariables($variables) {
        // Применяем замены к исходному шаблону перед компиляцией
        $template = $this->template;
        foreach ($this->replacements as $search => $replace) {
            $template = str_replace($search, $replace, $template);
        }
        
        // Компилируем с переданными переменными
        $result = $this->compile($template, $variables);
        
        return $result;
    }
    
    /**
     * Возвращает скомпилированный HTML (алиас для outer)
     * Аналог jQuery .html()
     */
    public function html() {
        return $this->outer();
    }
    
    /**
     * Магический метод для автоматического преобразования в строку при echo
     */
    public function __toString() {
        return $this->outer();
    }
    
    /**
     * Возвращает внутреннее содержимое первого корневого элемента
     * Если в шаблоне несколько корневых элементов, возвращает результат outer()
     */
    public function inner() {
        $document = $this->getDocument();
        $children = $document->getChildren();
        if (!$children || !count($children)) {
            return '';
        }

        $elementChildren = [];
        foreach ($children as $child) {
            if ($child instanceof WbElement) {
                $elementChildren[] = $child;
            }
        }

        if (count($elementChildren) !== 1) {
            // Если несколько корневых элементов или ни одного, возвращаем полный HTML
            return $this->outer();
        }

        $data = $this->localVariables !== null ? $this->localVariables : $this->variables;
        return $this->processNode($elementChildren[0], $data);
    }
    
    /**
     * Возвращает текстовое содержимое без HTML-тегов
     * Аналог jQuery .text()
     */
    public function text() {
        $html = $this->html();
        return strip_tags($html);
    }
    
    /**
     * Основной метод компиляции шаблона
     * Использует DOM для обработки
     */
    private function compile($template, $data) {
        // Парсим шаблон в DOM-дерево
        $parser = new WbParser();
        $document = $parser->parse($template);
        
        // Обрабатываем DOM-дерево с контекстной обработкой variable тегов
        return $this->processNode($document, $data);
    }
    
    /**
     * Публичный метод для компиляции контента из модулей
     */
    public function compileContent($content, $data) {
        return $this->compile($content, $data);
    }
    
    /**
     * Рекурсивно обрабатывает узлы DOM-дерева
     */
    private function processNode($node, &$data) {
        $result = '';
        
        foreach ($node->getChildren() as $child) {
            if ($child instanceof WbElement) {
                $tagName = $child->tag();
                
                // Проверяем, есть ли обработчик для этого тега
                if (isset($this->tags[$tagName])) {
                    // Для кастомных тегов сначала проверяем глобальное условие if
                    $globalIfResult = $this->processGlobalIf($child, $data);
                    if ($globalIfResult !== null) {
                        // Глобальное условие if сработало, используем его результат
                        $result .= $globalIfResult;
                        continue;
                    }
                    
                    // Обрабатываем кастомный тег
                    // Устанавливаем связь с wbdom для поддержки DOM операций
                    $child->setWbdom($this);
                    // Передаем $data для поддержки локальных переменных из foreach
                    $renderResult = $this->tags[$tagName]->render($child, $data);
                    
                    // Применяем замены, которые могли быть сделаны в render()
                    $childHtml = $child->toString();
                    if (isset($this->replacements[$childHtml])) {
                        $result .= $this->replacements[$childHtml];
                    } else {
                        // Если render вернул пустую строку, это может означать, что элемент был заменен
                        // В этом случае не добавляем результат к $result
                        if ($renderResult !== '') {
                            $result .= $renderResult;
                        }
                    }
                } else {
                    // Проверяем, является ли это тегом модуля приложения
                    if ($this->app && method_exists($this->app, 'moduleClass')) {
                        $module = $this->app->moduleClass($tagName);
                        if ($module !== null && method_exists($module, 'show')) {
                            // Для модулей приложения проверяем глобальное условие if
                            $globalIfResult = $this->processGlobalIf($child, $data);
                            if ($globalIfResult !== null) {
                                // Глобальное условие if сработало, используем его результат
                                $result .= $globalIfResult;
                                continue;
                            }
                            
                            // Вызываем метод show() модуля и захватываем вывод
                            ob_start();
                            $module->show();
                            $moduleOutput = ob_get_clean();
                            
                            // Заменяем тег на вывод модуля
                            $result .= $moduleOutput;
                            continue;
                        }
                    }
                    
                    // Для обычных HTML тегов проверяем глобальное условие if
                    $globalIfResult = $this->processGlobalIf($child, $data);
                    if ($globalIfResult !== null) {
                        // Глобальное условие if сработало, используем его результат
                        $result .= $globalIfResult;
                        continue;
                    }
                    
                    // Если для этого элемента ранее зарегистрирована замена, применяем её и не рендерим исходный элемент
                    $childHtmlForReplace = $child->toString();
                    if (isset($this->replacements[$childHtmlForReplace])) {
                        $result .= $this->replacements[$childHtmlForReplace];
                        continue;
                    }
                    
                    // Обычный HTML-тег, обрабатываем рекурсивно
                    $result .= '<' . $tagName;
                    
                    // Добавляем атрибуты (исключая служебные if/else)
                    // Используем прямой доступ к attributes для получения актуальных значений (включая изменения через attr())
                    foreach ($child->attributes as $attrName => $attrValue) {
                        if (!in_array($attrName, ['if', 'else'])) {
                            // Компилируем переменные в атрибутах
                            $compiledAttrValue = $this->compileVariables($attrValue, $data);
                            
                            // Если значение null, false, или равно 'false', не добавляем атрибут
                            if ($compiledAttrValue === null || $compiledAttrValue === false || $compiledAttrValue === 'false') {
                                // Не добавляем атрибут
                            } elseif (($compiledAttrValue === 'true' || $compiledAttrValue === true) && $attrName !== 'value') {
                                // Добавляем атрибут без значения (только для булевых true, но не для value)
                                // Атрибут value всегда должен иметь значение, даже если это 'true'
                                $result .= ' ' . $attrName;
                            } else {
                                // Добавляем атрибут со значением (включая '1', '0', '', 'true', и любые другие значения)
                                $result .= ' ' . $attrName . '="' . htmlspecialchars($compiledAttrValue) . '"';
                            }
                        }
                    }
                    
                    if ($child->isSelfClosing) {
                        $result .= ' />';
                    } else {
                        $result .= '>';
                        
                        // Обрабатываем дочерние узлы
                        $result .= $this->processNode($child, $data);
                        
                        $result .= '</' . $tagName . '>';
                    }
                }
            } elseif ($child instanceof WbText) {
                // Обрабатываем текстовый узел с переменными
                $result .= $this->compileVariables($child->getContent(), $data);
            }
        }
        
        return $result;
    }
    
    /**
     * Компиляция переменных в тексте
     */
    private function compileVariables($text, $data) {
        // Сначала обрабатываем вложенные переменные (например, {{colors[{{favoriteColorIndex}}]}})
        $maxIterations = 100;
        $iteration = 0;
        while ($iteration < $maxIterations && preg_match('/\{\{([^\{\}]+)\{\{([^\{\}]+)\}\}([^\{\}]*)\}\}/i', $text, $matches)) {
            $iteration++;
            
            $innerVar = $matches[2];
            $innerValue = $this->getValue($innerVar, $data);
            if (is_array($innerValue)) {
                $innerValue = json_encode($innerValue, JSON_UNESCAPED_UNICODE);
            } elseif ($innerValue === null) {
                $innerValue = '';
            }
            $replaced = str_replace('{{' . $innerVar . '}}', $innerValue, $matches[0]);
            $text = str_replace($matches[0], $replaced, $text);
        }
        
        // Затем обрабатываем все обычные переменные и функции
        $pattern = '/\{\{([^\{\}]+)\}\}/i';
        $text = preg_replace_callback($pattern, function($matches) use ($data) {
            $key = trim($matches[1]);
            
            // Проверяем, является ли это вызовом функции (например, wbNewId() или func('param', 123))
            if (preg_match('/^([a-zA-Z_][a-zA-Z0-9_]*)\s*\((.*)\)\s*$/', $key, $funcMatches)) {
                $functionName = $funcMatches[1];
                $paramsStr = trim($funcMatches[2]);
                
                // Парсим параметры функции
                $params = $this->parseFunctionParams($paramsStr, $data);
                
                // Проверяем, существует ли функция
                if (function_exists($functionName)) {
                    $result = call_user_func_array($functionName, $params);
                    if (is_array($result)) {
                        $result = json_encode($result, JSON_UNESCAPED_UNICODE);
                    }
                    return $result !== null ? $result : '';
                }
                
                // Если функция не найдена, возвращаем пустую строку
                return '';
            }
            
            // Обычная переменная
            $value = $this->getValue($key, $data);
            if (is_array($value)) {
                $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            }
            return $value !== null ? $value : '';
        }, $text);
        
        return $text;
    }
    
    /**
     * Парсит параметры функции из строки
     * Поддерживает: строки в кавычках, числа, переменные, выражения
     * @param string $paramsStr - строка с параметрами (например: "'text', 123, variable")
     * @param array $data - данные для вычисления переменных
     * @return array - массив значений параметров
     */
    private function parseFunctionParams($paramsStr, $data) {
        $params = [];
        if (empty(trim($paramsStr))) {
            return $params;
        }
        
        $length = strlen($paramsStr);
        $pos = 0;
        $currentParam = '';
        $inString = false;
        $stringChar = null;
        $depth = 0; // Глубина вложенности скобок
        
        while ($pos < $length) {
            $char = $paramsStr[$pos];
            
            // Обработка строк в кавычках
            if (($char === '"' || $char === "'") && ($pos === 0 || $paramsStr[$pos - 1] !== '\\')) {
                if (!$inString) {
                    $inString = true;
                    $stringChar = $char;
                    $currentParam .= $char;
                } elseif ($char === $stringChar) {
                    $inString = false;
                    $stringChar = null;
                    $currentParam .= $char;
                } else {
                    $currentParam .= $char;
                }
            }
            // Обработка скобок (для вложенных вызовов функций)
            elseif (!$inString) {
                if ($char === '(') {
                    $depth++;
                    $currentParam .= $char;
                } elseif ($char === ')') {
                    $depth--;
                    $currentParam .= $char;
                }
                // Разделитель параметров
                elseif ($char === ',' && $depth === 0) {
                    $param = trim($currentParam);
                    if ($param !== '') {
                        $params[] = $this->parseParamValue($param, $data);
                    }
                    $currentParam = '';
                } else {
                    $currentParam .= $char;
                }
            } else {
                $currentParam .= $char;
            }
            
            $pos++;
        }
        
        // Добавляем последний параметр
        $param = trim($currentParam);
        if ($param !== '') {
            $params[] = $this->parseParamValue($param, $data);
        }
        
        return $params;
    }
    
    /**
     * Парсит значение одного параметра
     * @param string $param - строка параметра
     * @param array $data - данные для вычисления переменных
     * @return mixed - значение параметра
     */
    private function parseParamValue($param, $data) {
        $param = trim($param);
        
        // Строка в одинарных кавычках
        if (preg_match("/^'(.*)'$/", $param, $matches)) {
            return str_replace("\\'", "'", $matches[1]);
        }
        
        // Строка в двойных кавычках
        if (preg_match('/^"(.*)"$/', $param, $matches)) {
            return str_replace('\\"', '"', $matches[1]);
        }
        
        // Число (целое или с плавающей точкой)
        if (is_numeric($param)) {
            return strpos($param, '.') !== false ? (float)$param : (int)$param;
        }
        
        // Булево значение
        if (strtolower($param) === 'true') {
            return true;
        }
        if (strtolower($param) === 'false') {
            return false;
        }
        
        // null
        if (strtolower($param) === 'null') {
            return null;
        }
        
        // Выражение или переменная - вычисляем через evaluateExpression
        return $this->evaluateExpression($param, $data);
    }
    
    /**
     * Получает значение по ключу с поддержкой точечной нотации и массивов
     */
    private function getValue($key, $data) {
        $key = trim($key);
        
        
        // Специальная переменная _data - возвращает данные, переданные в setValues()
        if ($key === '_data') {
            return $data;
        }
        
        // Обработка _data.name, _data.person.age и т.д.
        if (strpos($key, '_data.') === 0) {
            $subKey = substr($key, 6); // Убираем "_data." (6 символов)
            
            // Обрабатываем dot notation напрямую в контексте $data
            if (strpos($subKey, '.') !== false) {
                $keys = explode('.', $subKey);
                $value = $data;
                
                foreach ($keys as $k) {
                    if (is_array($value) && isset($value[$k])) {
                        $value = $value[$k];
                    } else {
                        return null;
                    }
                }
                
                return $value;
            } else {
                // Простой ключ
                $result = isset($data[$subKey]) ? $data[$subKey] : null;
                return $result;
            }
        }
        
        // Проверка на доступ к массиву с ключом: colors[blue] или arr.arr1[idx]
        if (preg_match('/^([^\[]+)\[([^\]]+)\]$/', $key, $matches)) {
            $arrayKey = trim($matches[1]);
            $index = trim($matches[2]);
            
            // Вычисляем индекс (может быть выражением, переменной или константой)
            $index = $this->evaluateExpression($index, $data);
            
            $array = $this->getValue($arrayKey, $data);
            if (is_array($array) && isset($array[$index])) {
                return $array[$index];
            }
            return null;
        }
        
        // Проверка на точечную нотацию: person.age
        if (strpos($key, '.') !== false) {
            $keys = explode('.', $key);
            
            // Сначала пробуем найти в переданных данных ($data)
            $value = $data;
            $foundInData = true;
            
            foreach ($keys as $k) {
                if (is_array($value) && isset($value[$k])) {
                    $value = $value[$k];
                } else {
                    $foundInData = false;
                    break;
                }
            }
            
            if ($foundInData) {
                return $value;
            }
            
            // Если не найдено в $data, пробуем найти в локальных переменных, потом в глобальных
            if ($this->localVariables !== null) {
                $value = $this->localVariables;
                $foundInLocal = true;
                
                foreach ($keys as $k) {
                    if (is_array($value) && isset($value[$k])) {
                        $value = $value[$k];
                    } else {
                        $foundInLocal = false;
                        break;
                    }
                }
                
                if ($foundInLocal) {
                    return $value;
                }
            }
            
            // Если не найдено в локальных, пробуем в глобальных переменных
            $value = $this->variables;
            
            foreach ($keys as $k) {
                if (is_array($value) && isset($value[$k])) {
                    $value = $value[$k];
                } else {
                    return null;
                }
            }
            
            return $value;
        }
        
        // Простой ключ - сначала ищем в переданных данных, потом в локальных переменных, потом в глобальных
        if (isset($data[$key])) {
            return $data[$key];
        }
        
        // Проверяем локальные переменные если они есть
        if ($this->localVariables !== null && isset($this->localVariables[$key])) {
            return $this->localVariables[$key];
        }
        
        return isset($this->variables[$key]) ? $this->variables[$key] : null;
    }
    
    /**
     * Публичный метод getValue для доступа из модулей
     */
    public function getValuePublic($key, $data) {
        $value = $this->getValue($key, $data);
        if ($value === null) {
            $value = $this->getValue($key, $this->variables);
        }
        return $value;
    }
    
    /**
     * Вычисляет выражение (математическое или строковое)
     * Поддерживает: переменные, числа, строки, операторы +, -, *, /, %, .
     */
    public function evaluateExpressionPublic($expression, $data = []) {
        return $this->evaluateExpression($expression, $data);
    }

    private function evaluateExpression($expression, $data) {
        $expression = trim($expression);
        
        // Если это просто число, возвращаем его
        if (is_numeric($expression)) {
            return $expression;
        }
        
        // Если это строка в кавычках, возвращаем без кавычек
        if (preg_match('/^["\'](.*)["\']\s*$/', $expression, $matches)) {
            return $matches[1];
        }
        
        // Проверяем на строковую конкатенацию (точка с кавычками или переменными)
        // Например: prefix.suffix или 'key'.'_suffix'
        if (preg_match('/\./', $expression) && 
            (preg_match('/["\']/', $expression) || 
             preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*\.[a-zA-Z_][a-zA-Z0-9_]*$/', $expression))) {
            return $this->evaluateStringExpression($expression, $data);
        }
        
        // Проверяем, содержит ли выражение математические операторы
        if (preg_match('/[+*\/%\-]/', $expression)) {
            // Математическое выражение
            return $this->evaluateMathExpression($expression, $data);
        }
        
        // Иначе это переменная - получаем её значение
            $value = $this->getValue($expression, $data);
            if ($value === null) {
                $value = $this->getValue($expression, $this->variables);
            }
        return $value !== null ? $value : $expression;
    }
    
    /**
     * Вычисляет математическое выражение
     */
    private function evaluateMathExpression($expression, $data) {
        // Заменяем переменные на их значения
        $expression = preg_replace_callback('/\b([a-zA-Z_][a-zA-Z0-9_\.]*)\b/', function($matches) use ($data) {
            $varName = $matches[1];
            $value = $this->getValue($varName, $data);
            if ($value === null) {
                $value = $this->getValue($varName, $this->variables);
            }
            return $value !== null ? $value : '0';
        }, $expression);
        
        // Безопасное вычисление выражения
        try {
            // Проверяем, что выражение содержит только безопасные символы
            if (preg_match('/^[\d\+\-\*\/\%\(\)\s\.]+$/', $expression)) {
                $result = @eval('return ' . $expression . ';');
                return $result !== false ? $result : 0;
            }
        } catch (Exception $e) {
            return 0;
        }
        
        return 0;
    }
    
    /**
     * Вычисляет строковое выражение с конкатенацией
     */
    private function evaluateStringExpression($expression, $data) {
        // Заменяем переменные на их значения
        $expression = preg_replace_callback('/\b([a-zA-Z_][a-zA-Z0-9_]*)\b/', function($matches) {
            $varName = $matches[1];
            $value = $this->getValue($varName, $this->variables);
            return $value !== null ? "'" . addslashes($value) . "'" : "''";
        }, $expression);
        
        // Заменяем оператор конкатенации . на PHP оператор .
        $expression = str_replace('.', ' . ', $expression);
        
        // Безопасное вычисление
        try {
            $result = @eval('return ' . $expression . ';');
            return $result !== false ? $result : '';
        } catch (Exception $e) {
            return '';
        }
    }
    
    /**
     * Добавляет данные к существующим
     */
    public function addData($key, $value) {
        $this->variables[$key] = $value;
        return $this;
    }
    
    /**
     * Получает все данные
     */
    public function getData() {
        return $this->variables;
    }
    
    /**
     * Получает текущий шаблон
     */
    public function getTemplate() {
        return $this->template;
    }
    
    /**
     * Глобальная обработка if/else для всех тегов
     * @param WbElement $element - DOM-элемент
     * @param array $data - данные для шаблона
     * @return string|null - результат обработки или null если тег не должен рендериться
     */
    private function processGlobalIf($element, $data) {
        $attributes = $element->attrs();
        
        // Проверяем наличие атрибута if
        if (!isset($attributes['if'])) {
            return null; // Нет условия if, продолжаем обычную обработку
        }
        
        $condition = $attributes['if'];
        $isVariableTag = strtolower($element->tag()) === 'variable';
        $variableHasApi = $isVariableTag && isset($attributes['api']);
        // Используем $data вместо $this->variables для поддержки локальных переменных
        $conditionResult = $this->evaluateCondition($condition, $data);
        
        if (!$conditionResult) {
            if ($isVariableTag && $variableHasApi && isset($attributes['else'])) {
                $fallbackApi = $this->compileContent($attributes['else'], $data);
                $element->setAttribute('api', $fallbackApi);
                return null;
            }
            // Условие false - проверяем есть ли else
            if (isset($attributes['else'])) {
                $elseValue = $this->compileContent($attributes['else'], $data);
                
                // Для тега variable обрабатываем else по-особому
                if ($isVariableTag) {
                    $this->processVariableElse($element, $elseValue, $data);
                    return ''; // variable не выводит контент
                }
                
                return $elseValue;
            }
            
            // Проверяем есть ли дочерний элемент <else>
            $children = $element->getChildren();
            foreach ($children as $child) {
                if ($child instanceof WbElement && strtolower($child->tag()) === 'else') {
                    // Компилируем содержимое else
                    $elseContent = $this->processNode($child, $data);
                    
                    // Для тега variable обрабатываем else по-особому
                    if ($isVariableTag) {
                        $this->processVariableElse($element, $elseContent, $data);
                        return ''; // variable не выводит контент
                    }
                    
                    return $elseContent;
                }
            }
            
            // Нет else - тег не рендерится
            return '';
        } else {
            // Условие true - для тега variable с API передаем обработку самому тегу
            if ($isVariableTag) {
                if ($variableHasApi) {
                    return null; // Пусть tagVariable сам обработает API-вариант
                }
                $this->processVariableTrue($element, $data);
                return ''; // variable без API не выводит контент
            }
            // Для других тегов продолжаем обычную обработку
            return null;
        }
    }
    
    /**
     * Обрабатывает else для тега variable
     */
    private function processVariableElse($element, $elseValue, $data) {
        $attributes = $element->attrs();
        
        // Устанавливаем else значение для всех переменных (кроме if, else)
        foreach ($attributes as $name => $value) {
            if (in_array($name, ['if', 'else'])) {
                continue;
            }
            
            // Устанавливаем else значение с префиксом _var
            $this->vars('_var.' . $name, $elseValue);
        }
    }
    
    /**
     * Обрабатывает true для тега variable (устанавливает обычные значения)
     */
    private function processVariableTrue($element, $data) {
        $attributes = $element->attrs();
        
        // Если есть ОДНОВРЕМЕННО атрибуты 'name' И 'value', то это особый режим
        if (isset($attributes['name']) && isset($attributes['value']) && count($attributes) <= 3) {
            $varName = $attributes['name'];
            $varValue = $this->compileVariables($attributes['value'], $data);
            $this->vars('_var.' . $varName, $varValue);
        } else {
            // Иначе все атрибуты (кроме if, else) становятся переменными с префиксом _var
            foreach ($attributes as $name => $value) {
                if (in_array($name, ['if', 'else'])) {
                    continue;
                }
                
                $compiledValue = $this->compileVariables($value, $data);
                $this->vars('_var.' . $name, $compiledValue);
            }
        }
    }
    
    /**
     * Вычисляет условное выражение (глобальная функция)
     */
    private function evaluateCondition($condition, $data) {
        // Удаляем обрамляющие {{ }}
        $condition = trim($condition);
        $condition = preg_replace('/^\{\{|\}\}$/i', '', $condition);
        $condition = trim($condition);
        
        // Если пустое условие, возвращаем false
        if (empty($condition)) {
            return false;
        }
        
        // Заменяем переменные на их значения
        $condition = $this->replaceVariables($condition, $data);
        
        // Заменяем операторы сравнения на PHP-синтаксис
        $condition = str_replace('===', '==', $condition); // Сначала убираем тройные
        $condition = str_replace('!==', '!=', $condition);
        $condition = str_replace('==', '===', $condition);
        $condition = str_replace('!=', '!==', $condition);
        
        // Безопасное вычисление условия
        try {
            // Проверяем, что выражение содержит только безопасные символы
            if (preg_match('/^[\w\s\+\-\*\/\%\(\)<>=!&|\'"\.\,]+$/i', $condition)) {
                $result = @eval('return (' . $condition . ');');
                return (bool)$result;
            }
        } catch (Exception $e) {
            return false;
        }
        
        return false;
    }
    
    /**
     * Заменяет переменные в условии на их значения (глобальная функция)
     */
    private function replaceVariables($condition, $data) {
        // Сначала извлекаем строковые литералы, чтобы не заменять их содержимое
        $stringLiterals = [];
        $stringIndex = 0;
        
        // Обрабатываем одинарные кавычки
        $condition = preg_replace_callback("/'([^'\\\\]|\\\\.)*'/", function($matches) use (&$stringLiterals, &$stringIndex) {
            $placeholder = "__STRING_LITERAL_{$stringIndex}__";
            $stringLiterals[$placeholder] = $matches[0];
            $stringIndex++;
            return $placeholder;
        }, $condition);
        
        // Обрабатываем двойные кавычки
        $condition = preg_replace_callback('/"([^"\\\\]|\\\\.)*"/', function($matches) use (&$stringLiterals, &$stringIndex) {
            $placeholder = "__STRING_LITERAL_{$stringIndex}__";
            $stringLiterals[$placeholder] = $matches[0];
            $stringIndex++;
            return $placeholder;
        }, $condition);
        
        // Заменяем переменные вида: idx, person.age, arr[0], etc.
        // Исключаем плейсхолдеры строковых литералов
        $condition = preg_replace_callback('/\b([a-zA-Z_][a-zA-Z0-9_\.]*(?:\[[^\]]+\])?)\b/', function($matches) use ($data, $stringLiterals) {
            $varName = $matches[1];
            
            // Пропускаем плейсхолдеры строковых литералов
            if (strpos($varName, '__STRING_LITERAL_') === 0) {
                return $varName;
            }
            
            // Пропускаем зарезервированные слова
            $reserved = ['true', 'false', 'null', 'and', 'or', 'not'];
            if (in_array(strtolower($varName), $reserved)) {
                return $varName;
            }
            
            $value = $this->getValue($varName, $data);
            
            // Преобразуем значение в строку для вставки в условие
            if (is_null($value)) {
                return 'null';
            } elseif (is_bool($value)) {
                return $value ? 'true' : 'false';
            } elseif (is_numeric($value)) {
                return $value;
            } elseif (is_string($value)) {
                return "'" . addslashes($value) . "'";
            } elseif (is_array($value)) {
                // Массив считается истинным если не пустой
                return count($value) > 0 ? 'true' : 'false';
            } else {
                return 'null';
            }
        }, $condition);
        
        // Восстанавливаем строковые литералы
        foreach ($stringLiterals as $placeholder => $literal) {
            $condition = str_replace($placeholder, $literal, $condition);
        }
        
        return $condition;
    }
}

