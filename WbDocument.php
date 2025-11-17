<?php

if (!class_exists('WbNode', false)) {
    require_once(__DIR__ . '/WbNode.php');
}
if (!class_exists('WbElement', false)) {
    require_once(__DIR__ . '/WbElement.php');
}
if (!class_exists('WbText', false)) {
    require_once(__DIR__ . '/WbText.php');
}
if (!class_exists('WbSelector', false)) {
    require_once(__DIR__ . '/WbSelector.php');
}

/**
 * Корневой документ DOM-дерева
 */
class WbDocument extends WbNode {
    
    /**
     * Добавляет дочерний элемент (алиас для addChild для совместимости)
     */
    public function appendChild($child) {
        $this->addChild($child);
    }
    
    /**
     * Возвращает тип узла
     */
    public function getNodeType() {
        return 'document';
    }
    
    /**
     * Преобразует документ в строку
     */
    public function toString() {
        $result = '';
        foreach ($this->children as $child) {
            $result .= $child->toString();
        }
        return $result;
    }
    
    /**
     * Генератор для поиска элементов по имени тега (эффективен для больших деревьев)
     */
    public function getElementsByTagNameGenerator($tagName) {
        foreach ($this->descendants() as $node) {
            if ($node instanceof WbElement && $node->is($tagName)) {
                yield $node;
            }
        }
    }
    
    /**
     * Находит все элементы по имени тега (возвращает массив)
     */
    public function getElementsByTagName($tagName) {
        return iterator_to_array($this->getElementsByTagNameGenerator($tagName), false);
    }
    
    /**
     * Генератор для обхода всех узлов дерева
     */
    public function walkGenerator() {
        yield from $this->descendants();
    }
    
    /**
     * Обходит дерево с callback-функцией
     */
    public function walk($callback, $node = null) {
        if ($node === null) {
            foreach ($this->descendants() as $descendant) {
                $callback($descendant);
            }
        } else {
            // Обратная совместимость
            foreach ($node->descendants() as $descendant) {
                $callback($descendant);
            }
        }
    }
    
    // ============ jQuery-подобные методы ============
    
    /**
     * Находит первый элемент по имени тега или CSS-селектору (аналог jQuery find)
     * Поддерживает: 'div', '#id', '.class', 'div.class', '#id > .class', и т.д.
     */
    public function find($selector) {
        // Проверяем, является ли это простым именем тега
        if (preg_match('/^[a-z][a-z0-9]*$/i', $selector)) {
            // Простой поиск по имени тега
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
        
        // CSS-селектор
        return WbSelector::findOne($selector, $this);
    }
    
    /**
     * Генератор для поиска элементов по CSS-селектору
     */
    public function findAllGenerator($selector) {
        // Проверяем, является ли это простым именем тега
        if (preg_match('/^[a-z][a-z0-9]*$/i', $selector)) {
            yield from $this->getElementsByTagNameGenerator($selector);
        } else {
            // CSS-селектор
            foreach (WbSelector::find($selector, $this) as $element) {
                yield $element;
            }
        }
    }
    
    /**
     * Находит все элементы по имени тега или CSS-селектору (аналог jQuery find)
     * Поддерживает: 'div', '.class', '[attr]', 'div > p', и т.д.
     */
    public function findAll($selector) {
        return iterator_to_array($this->findAllGenerator($selector), false);
    }
    
    /**
     * Итерация по всем элементам (аналог jQuery each)
     */
    public function each($callback) {
        foreach ($this->children as $index => $child) {
            $callback($child, $index);
        }
        return $this;
    }
    
    /**
     * Фильтрация элементов (аналог jQuery filter)
     */
    public function filter($callback) {
        $filtered = [];
        $this->walk(function($node) use ($callback, &$filtered) {
            if ($callback($node)) {
                $filtered[] = $node;
            }
        });
        return $filtered;
    }
    
    /**
     * Поиск элемента по ID (аналог jQuery #id)
     */
    public function getElementById($id) {
        $result = null;
        $this->walk(function($node) use ($id, &$result) {
            if ($node instanceof WbElement && $node->getAttribute('id') === $id) {
                $result = $node;
            }
        });
        return $result;
    }
    
    /**
     * Поиск элементов по классу (аналог jQuery .class)
     */
    public function getElementsByClassName($className) {
        $result = [];
        $this->walk(function($node) use ($className, &$result) {
            if ($node instanceof WbElement && $node->hasClass($className)) {
                $result[] = $node;
            }
        });
        return $result;
    }
    
    /**
     * Поиск элемента по атрибуту (аналог jQuery [attr=value])
     */
    public function findByAttribute($attrName, $attrValue = null) {
        $result = [];
        $this->walk(function($node) use ($attrName, $attrValue, &$result) {
            if ($node instanceof WbElement) {
                if ($attrValue === null && $node->hasAttribute($attrName)) {
                    $result[] = $node;
                } elseif ($node->getAttribute($attrName) === $attrValue) {
                    $result[] = $node;
                }
            }
        });
        return $result;
    }
}

