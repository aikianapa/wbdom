<?php

if (!class_exists('WbNode', false)) {
    require_once(__DIR__ . '/WbNode.php');
}

/**
 * Узел-элемент (тег с атрибутами)
 */
class WbElement extends WbNode {
    public $tagName;
    public $attributes = [];
    public $isSelfClosing = false;
    private $wbdom = null; // Ссылка на wbdom для методов замены
    public $app = null; // Ссылка на app для доступа к контексту приложения
    
    public function __construct($tagName) {
        $this->tagName = strtolower($tagName);
    }
    
    /**
     * Устанавливает ссылку на wbdom
     */
    public function setWbdom($wbdom) {
        $this->wbdom = $wbdom;
        $this->app = &$wbdom->app; // Устанавливаем ссылку на app
    }
    
    /**
     * Получает ссылку на wbdom
     */
    public function wbdom() {
        return $this->wbdom;
    }
    
    /**
     * Получает ссылку на wbdom (алиас для обратной совместимости)
     */
    public function getWbdom() {
        return $this->wbdom();
    }
    
    /**
     * Возвращает root элемент документа
     * @return WbDocument|null - root элемент или null если wbdom не установлен
     */
    public function root() {
        if (!$this->wbdom) {
            return null;
        }
        return $this->wbdom->getDocument();
    }
    
    /**
     * Заменяет текущий элемент на переданный HTML код, DOM элемент или wbDom объект
     * @param string|WbElement|wbDom $replacement - HTML строка, DOM элемент или wbDom объект для замены
     * @return bool - true если замена прошла успешно
     */
    public function replace($replacement) {
        if (!$this->wbdom) {
            throw new RuntimeException('Element is not associated with wbdom instance');
        }
        
        return $this->wbdom->replace($this, $replacement);
    }
    
    
    
    /**
     * Устанавливает атрибут
     */
    public function setAttribute($name, $value) {
        $this->attributes[$name] = $value;
    }
    
    /**
     * Получает или устанавливает значение атрибута (аналог jQuery attr)
     * attr('name') - получить
     * attr('name', 'value') - установить
     */
    public function attr($name, $value = null) {
        if (func_num_args() === 1) {
            // Получаем значение
            return isset($this->attributes[$name]) ? $this->attributes[$name] : null;
        } else {
            // Устанавливаем значение
            $this->setAttribute($name, $value);
            return $this;
        }
    }
    
    /**
     * Получает значение атрибута (алиас для обратной совместимости)
     */
    public function getAttribute($name, $default = null) {
        return $this->attr($name, $default);
    }
    
    /**
     * Проверяет наличие атрибута
     */
    public function hasAttribute($name) {
        return isset($this->attributes[$name]);
    }
    
    /**
     * Получает все атрибуты
     */
    public function attrs() {
        return $this->attributes;
    }
    
    /**
     * Получает все атрибуты (алиас для обратной совместимости)
     */
    public function getAttributes() {
        return $this->attrs();
    }
    
    /**
     * Возвращает имя тега
     */
    public function tag() {
        return $this->tagName;
    }
    
    /**
     * Возвращает имя тега (алиас для обратной совместимости)
     */
    public function getTagName() {
        return $this->tag();
    }
    
    /**
     * Проверяет, является ли элемент определенным тегом
     */
    public function is($tagName) {
        return $this->tagName === strtolower($tagName);
    }
    
    /**
     * Возвращает тип узла
     */
    public function type() {
        return 'element';
    }
    
    /**
     * Возвращает тип узла (алиас для обратной совместимости)
     */
    public function getNodeType() {
        return $this->type();
    }
    
    /**
     * Преобразует элемент в строку (для отладки)
     */
    public function toString() {
        $attrs = '';
        foreach ($this->attributes as $name => $value) {
            $attrs .= " $name=\"$value\"";
        }
        
        if ($this->isSelfClosing) {
            return "<{$this->tagName}$attrs />";
        }
        
        $content = '';
        foreach ($this->children as $child) {
            $content .= $child->toString();
        }
        
        return "<{$this->tagName}$attrs>$content</{$this->tagName}>";
    }
    
    /**
     * Возвращает HTML-представление элемента (алиас для toString)
     */
    public function outer() {
        return $this->toString();
    }
    
    /**
     * Магический метод для автоматического преобразования в строку при echo
     */
    public function __toString() {
        return $this->outer();
    }
    
    /**
     * Возвращает только внутреннее содержимое элемента (без самого тега)
     */
    public function inner() {
        return $this->getInnerContent();
    }
    
    /**
     * Возвращает HTML содержимое элемента (аналог jQuery .html())
     * @param string|null $content - если передан, устанавливает HTML содержимое
     * @return string|bool - HTML содержимое или результат установки
     */
    public function html($content = null) {
        if ($content !== null) {
            // Устанавливаем HTML содержимое
            if (!$this->wbdom) {
                throw new RuntimeException('Element is not associated with wbdom instance');
            }
            return $this->wbdom->setInnerHtml($this, $content);
        }
        
        // Получаем HTML содержимое
        return $this->getInnerContent();
    }
    
    /**
     * Добавляет дочерний элемент (алиас для addChild для совместимости)
     */
    public function appendChild($child) {
        $this->addChild($child);
    }
    
    /**
     * Добавляет дочерний элемент (аналог jQuery .append())
     * @param WbNode|string $content - элемент или HTML-строка
     * @return $this
     */
    public function append($content) {
        if (is_string($content)) {
            // Если строка, парсим как HTML и добавляем
            if (!class_exists('WbParser')) {
                require_once(__DIR__ . '/WbParser.php');
            }
            $parser = new WbParser();
            $doc = $parser->parse($content);
            foreach ($doc->getChildren() as $child) {
                // Отсоединяем от старого родителя
                if ($child->getParent()) {
                    $child->getParent()->removeChild($child);
                }
                $this->addChild($child);
            }
        } else {
            // Если узел, отсоединяем от старого родителя и добавляем
            if ($content->getParent()) {
                $content->getParent()->removeChild($content);
            }
            $this->addChild($content);
        }
        return $this;
    }
    
    /**
     * Вставляет дочерний элемент в начало (аналог jQuery .prepend())
     * @param WbNode|string $content - элемент или HTML-строка
     * @return $this
     */
    public function prepend($content) {
        if (is_string($content)) {
            // Если строка, парсим как HTML
            if (!class_exists('WbParser')) {
                require_once(__DIR__ . '/WbParser.php');
            }
            $parser = new WbParser();
            $doc = $parser->parse($content);
            $children = $doc->getChildren();
            // Добавляем в обратном порядке, чтобы сохранить последовательность
            for ($i = count($children) - 1; $i >= 0; $i--) {
                $child = $children[$i];
                // Отсоединяем от старого родителя
                if ($child->getParent()) {
                    $child->getParent()->removeChild($child);
                }
                // Вставляем в начало
                array_unshift($this->children, $child);
                $child->setParent($this);
            }
        } else {
            // Если узел, отсоединяем от старого родителя и вставляем в начало
            if ($content->getParent()) {
                $content->getParent()->removeChild($content);
            }
            array_unshift($this->children, $content);
            $content->setParent($this);
        }
        return $this;
    }
    
    /**
     * Вставляет элемент ПЕРЕД текущим (аналог jQuery .before())
     * @param WbNode|string $content - элемент или HTML-строка
     * @return $this
     */
    public function before($content) {
        $parent = $this->getParent();
        if (!$parent) {
            return $this; // Нет родителя - некуда вставлять
        }
        
        if (is_string($content)) {
            // Если строка, парсим как HTML
            if (!class_exists('WbParser')) {
                require_once(__DIR__ . '/WbParser.php');
            }
            $parser = new WbParser();
            $doc = $parser->parse($content);
            $children = $doc->getChildren();
            
            // Находим индекс текущего элемента
            $siblings = $parent->getChildren();
            $index = array_search($this, $siblings, true);
            
            if ($index !== false) {
                // Вставляем элементы перед текущим
                foreach ($children as $child) {
                    if ($child->getParent()) {
                        $child->getParent()->removeChild($child);
                    }
                    array_splice($parent->children, $index, 0, [$child]);
                    $child->setParent($parent);
                    $index++; // Увеличиваем индекс для следующего элемента
                }
            }
        } else {
            // Если узел
            if ($content->getParent()) {
                $content->getParent()->removeChild($content);
            }
            
            $siblings = $parent->getChildren();
            $index = array_search($this, $siblings, true);
            
            if ($index !== false) {
                array_splice($parent->children, $index, 0, [$content]);
                $content->setParent($parent);
            }
        }
        
        return $this;
    }
    
    /**
     * Вставляет элемент ПОСЛЕ текущего (аналог jQuery .after())
     * @param WbNode|string $content - элемент или HTML-строка
     * @return $this
     */
    public function after($content) {
        $parent = $this->getParent();
        if (!$parent) {
            return $this; // Нет родителя - некуда вставлять
        }
        
        if (is_string($content)) {
            // Если строка, парсим как HTML
            if (!class_exists('WbParser')) {
                require_once(__DIR__ . '/WbParser.php');
            }
            $parser = new WbParser();
            $doc = $parser->parse($content);
            $children = $doc->getChildren();
            
            // Находим индекс текущего элемента
            $siblings = $parent->getChildren();
            $index = array_search($this, $siblings, true);
            
            if ($index !== false) {
                // Вставляем элементы после текущего (в обратном порядке)
                for ($i = count($children) - 1; $i >= 0; $i--) {
                    $child = $children[$i];
                    if ($child->getParent()) {
                        $child->getParent()->removeChild($child);
                    }
                    array_splice($parent->children, $index + 1, 0, [$child]);
                    $child->setParent($parent);
                }
            }
        } else {
            // Если узел
            if ($content->getParent()) {
                $content->getParent()->removeChild($content);
            }
            
            $siblings = $parent->getChildren();
            $index = array_search($this, $siblings, true);
            
            if ($index !== false) {
                array_splice($parent->children, $index + 1, 0, [$content]);
                $content->setParent($parent);
            }
        }
        
        return $this;
    }
    
    /**
     * Получает внутреннее содержимое как строку
     */
    public function getInnerContent() {
        $content = '';
        foreach ($this->children as $child) {
            $content .= $child->toString();
        }
        return $content;
    }
    
    // ============ jQuery-подобные методы ============
    
    /**
     * Находит первый дочерний элемент по имени тега или CSS-селектору (аналог jQuery find)
     * Поддерживает: 'div', '.class', '#id', 'div > p', и т.д.
     */
    public function find($selector) {
        // Проверяем, является ли это простым именем тега
        if (preg_match('/^[a-z][a-z0-9]*$/i', $selector)) {
            foreach ($this->children as $child) {
                if ($child instanceof WbElement && $child->is($selector)) {
                    return $child;
                }
                
                if ($child->hasChildren()) {
                    $result = $child->find($selector);
                    if ($result !== null) {
                        return $result;
                    }
                }
            }
            return null;
        }
        
        // CSS-селектор - загружаем класс если не загружен
        if (!class_exists('WbSelector')) {
            require_once(__DIR__ . '/WbSelector.php');
        }
        
        return WbSelector::findOne($selector, $this);
    }
    
    /**
     * Генератор для поиска элементов по селектору
     */
    public function findAllGenerator($selector) {
        // Проверяем, является ли это простым именем тега
        if (preg_match('/^[a-z][a-z0-9]*$/i', $selector)) {
            foreach ($this->descendants() as $node) {
                if ($node instanceof WbElement && $node->is($selector)) {
                    yield $node;
                }
            }
        } else {
            // CSS-селектор
            if (!class_exists('WbSelector')) {
                require_once(__DIR__ . '/WbSelector.php');
            }
            
            foreach (WbSelector::find($selector, $this) as $element) {
                yield $element;
            }
        }
    }
    
    /**
     * Находит все дочерние элементы по имени тега или CSS-селектору (аналог jQuery find)
     * Поддерживает: 'div', '.class', '[attr]', 'div > p', и т.д.
     */
    public function findAll($selector) {
        return iterator_to_array($this->findAllGenerator($selector), false);
    }
    
    /**
     * Получает родительский элемент (аналог jQuery parent)
     */
    public function parent() {
        return $this->parent;
    }
    
    /**
     * Получает всех детей-элементов (аналог jQuery children)
     */
    public function children() {
        return array_filter($this->children, function($child) {
            return $child instanceof WbElement;
        });
    }
    
    /**
     * Получает или устанавливает текстовое содержимое (аналог jQuery text)
     * @param string|null $content - если передан, устанавливает текстовое содержимое
     * @return string|bool - текстовое содержимое или результат установки
     */
    public function text($content = null) {
        if ($content !== null) {
            // Устанавливаем текстовое содержимое
            if (!$this->wbdom) {
                throw new RuntimeException('Element is not associated with wbdom instance');
            }
            return $this->wbdom->setInnerText($this, $content);
        }
        
        // Получаем текстовое содержимое
        $text = '';
        foreach ($this->children as $child) {
            if ($child instanceof WbText) {
                $text .= $child->getContent();
            } elseif ($child instanceof WbElement) {
                $text .= $child->text();
            }
        }
        return $text;
    }
    
    /**
     * Проверяет наличие класса (аналог jQuery hasClass)
     */
    public function hasClass($className) {
        $classAttr = $this->attr('class') ?: '';
        $classes = explode(' ', $classAttr);
        return in_array($className, $classes);
    }
    
    /**
     * Добавляет класс (аналог jQuery addClass)
     */
    public function addClass($className) {
        $classAttr = $this->attr('class') ?: '';
        $classes = array_filter(explode(' ', $classAttr));
        
        if (!in_array($className, $classes)) {
            $classes[] = $className;
            $this->setAttribute('class', implode(' ', $classes));
        }
        
        return $this;
    }
    
    /**
     * Удаляет класс (аналог jQuery removeClass)
     */
    public function removeClass($className) {
        $classAttr = $this->attr('class') ?: '';
        $classes = array_filter(explode(' ', $classAttr));
        
        $classes = array_filter($classes, function($cls) use ($className) {
            return $cls !== $className;
        });
        
        $this->setAttribute('class', implode(' ', $classes));
        return $this;
    }
    
    /**
     * Переключает класс (аналог jQuery toggleClass)
     */
    public function toggleClass($className) {
        if ($this->hasClass($className)) {
            $this->removeClass($className);
        } else {
            $this->addClass($className);
        }
        return $this;
    }
    
    
    /**
     * Удаляет атрибут (аналог jQuery removeAttr)
     */
    public function removeAttr($name) {
        unset($this->attributes[$name]);
        return $this;
    }
    
    /**
     * Получает данные-атрибут (аналог jQuery data)
     */
    public function data($key, $value = null) {
        $dataKey = 'data-' . $key;
        return $this->attr($dataKey, $value);
    }
}

