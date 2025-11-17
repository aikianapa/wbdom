<?php

if (!class_exists('WbElement', false)) {
    require_once(__DIR__ . '/WbElement.php');
}

/**
 * Парсер и обработчик CSS-селекторов для WbDOM
 * Поддерживает: #id, .class, tag, *, [attr], [attr=value], >, пробел, +, ~
 */
class WbSelector {
    
    /**
     * Находит элементы по CSS-селектору
     */
    public static function find($selector, $context) {
        $selector = trim($selector);
        
        // Поддержка группировки селекторов через запятую: a, b, c
        $groups = self::splitGroupedSelectors($selector);
        $finalResults = [];
        $seen = [];
        
        foreach ($groups as $group) {
            $group = trim($group);
            if ($group === '') { continue; }
            
            // Парсим селектор группы
            $parts = self::parseSelector($group);
            
            // Начинаем поиск от контекста
            $results = [$context];
            
            foreach ($parts as $part) {
                $newResults = [];
                foreach ($results as $node) {
                    $found = self::findByPart($part, $node);
                    $newResults = array_merge($newResults, $found);
                }
                $results = $newResults;
            }
            
            // Добавляем результаты группы с дедупликацией
            foreach ($results as $el) {
                if ($el instanceof WbElement) {
                    $hash = spl_object_hash($el);
                    if (!isset($seen[$hash])) {
                        $seen[$hash] = true;
                        $finalResults[] = $el;
                    }
                }
            }
        }
        
        return $finalResults;
    }
    
    /**
     * Проверяет, соответствует ли элемент селектору
     * @param WbElement $element
     * @param string $selector
     * @return bool
     */
    public static function matches($element, $selector) {
        return self::matchesSelector($element, $selector);
    }
    
    /**
     * Находит первый элемент по CSS-селектору
     */
    public static function findOne($selector, $context) {
        $results = self::find($selector, $context);
        return !empty($results) ? $results[0] : null;
    }
    
    /**
     * Парсит CSS-селектор на части
     */
    private static function parseSelector($selector) {
        $parts = [];
        $current = '';
        $combinator = ' '; // По умолчанию - потомок
        
        $length = strlen($selector);
        $i = 0;
        $parenDepth = 0; // глубина скобок () — важно для :nth-child(2n+1)
        
        while ($i < $length) {
            $char = $selector[$i];
            
            // Учет круглых скобок для псевдоселекторов
            if ($char === '(') {
                $parenDepth++;
                $current .= $char;
                $i++;
                continue;
            }
            if ($char === ')') {
                if ($parenDepth > 0) { $parenDepth--; }
                $current .= $char;
                $i++;
                continue;
            }
            
            // Комбинаторы (только вне скобок)
            if ($parenDepth === 0 && ($char === '>' || $char === '+' || $char === '~')) {
                if ($current !== '') {
                    $parts[] = [
                        'selector' => trim($current),
                        'combinator' => $combinator
                    ];
                    $current = '';
                }
                $combinator = $char;
                $i++;
                // Пропускаем пробелы после комбинатора
                while ($i < $length && $selector[$i] === ' ') {
                    $i++;
                }
                continue;
            }
            
            // Пробел как комбинатор (потомок) — только вне скобок
            if ($parenDepth === 0 && $char === ' ') {
                if ($current !== '') {
                    $parts[] = [
                        'selector' => trim($current),
                        'combinator' => $combinator
                    ];
                    $current = '';
                    $combinator = ' ';
                }
                $i++;
                // Пропускаем множественные пробелы
                while ($i < $length && $selector[$i] === ' ') {
                    $i++;
                }
                continue;
            }
            
            // Атрибуты в квадратных скобках: копируем целиком до закрытия
            if ($char === '[') {
                $end = strpos($selector, ']', $i);
                if ($end !== false) {
                    $current .= substr($selector, $i, $end - $i + 1);
                    $i = $end + 1;
                    continue;
                }
            }
            
            $current .= $char;
            $i++;
        }
        
        // Добавляем последнюю часть
        if ($current !== '') {
            $parts[] = [
                'selector' => trim($current),
                'combinator' => $combinator
            ];
        }
        
        return $parts;
    }

    /**
     * Разбивает строку селекторов по запятым верхнего уровня (вне [] и ())
     */
    private static function splitGroupedSelectors($selector) {
        $groups = [];
        $current = '';
        $len = strlen($selector);
        $brackets = 0;
        $parens = 0;
        for ($i = 0; $i < $len; $i++) {
            $ch = $selector[$i];
            if ($ch === '[') {
                $brackets++;
                $current .= $ch;
                continue;
            }
            if ($ch === ']') {
                if ($brackets > 0) { $brackets--; }
                $current .= $ch;
                continue;
            }
            if ($ch === '(') {
                $parens++;
                $current .= $ch;
                continue;
            }
            if ($ch === ')') {
                if ($parens > 0) { $parens--; }
                $current .= $ch;
                continue;
            }
            if ($ch === ',' && $brackets === 0 && $parens === 0) {
                $groups[] = $current;
                $current = '';
                continue;
            }
            $current .= $ch;
        }
        if ($current !== '') {
            $groups[] = $current;
        }
        return $groups;
    }
    
    /**
     * Находит элементы по одной части селектора
     */
    private static function findByPart($part, $context) {
        $selector = $part['selector'];
        $combinator = $part['combinator'];
        
        $candidates = [];
        
        // Определяем множество кандидатов в зависимости от комбинатора
        switch ($combinator) {
            case ' ': // Потомки
                $candidates = self::getAllDescendants($context);
                break;
                
            case '>': // Прямые дети
                $candidates = self::getDirectChildren($context);
                break;
                
            case '+': // Следующий сосед
                $candidates = self::getNextSibling($context);
                break;
                
            case '~': // Все следующие соседи
                $candidates = self::getFollowingSiblings($context);
                break;
        }
        
        // Фильтруем кандидатов по селектору
        return self::filterBySelector($candidates, $selector);
    }
    
    /**
     * Фильтрует элементы по простому селектору
     */
    private static function filterBySelector($elements, $selector) {
        // Поддержка jQuery-псевдо: :eq(n), :odd, :even, :nth-child(expr)
        $eqIndex = null;
        if (preg_match('/:eq\(([-]?\d+)\)/i', $selector, $m)) {
            $eqIndex = intval($m[1]);
            $selector = trim(preg_replace('/:eq\(([-]?\d+)\)/i', '', $selector));
        }
        $applyOdd = false;
        $applyEven = false;
        if (preg_match('/:odd\b/i', $selector)) {
            $applyOdd = true;
            $selector = trim(preg_replace('/:odd\b/i', '', $selector));
        }
        if (preg_match('/:even\b/i', $selector)) {
            $applyEven = true;
            $selector = trim(preg_replace('/:even\b/i', '', $selector));
        }
        $nthExpr = null;
        if (preg_match('/:nth-child\(([^\)]+)\)/i', $selector, $m)) {
            $nthExpr = trim($m[1]);
            $selector = trim(preg_replace('/:nth-child\([^\)]+\)/i', '', $selector));
        }

        $filtered = [];
        foreach ($elements as $element) {
            if (!($element instanceof WbElement)) {
                continue;
            }
            if (self::matchesSelector($element, $selector)) {
                $filtered[] = $element;
            }
        }

        // :nth-child(expr) — фильтрация по позиции среди детей (1-based)
        if ($nthExpr !== null) {
            $tmp = [];
            foreach ($filtered as $el) {
                if (self::elementMatchesNthChild($el, $nthExpr)) {
                    $tmp[] = $el;
                }
            }
            $filtered = $tmp;
        }

        // :odd / :even — фильтрация по индексу в текущем наборе (0-based, jQuery)
        if ($applyOdd || $applyEven) {
            $tmp = [];
            foreach ($filtered as $i => $el) {
                if ($applyOdd && ($i % 2) === 1) {
                    $tmp[] = $el;
                } elseif ($applyEven && ($i % 2) === 0) {
                    $tmp[] = $el;
                }
            }
            $filtered = $tmp;
        }

        // :eq(n) — берём конкретный индекс из текущего набора
        if ($eqIndex !== null) {
            $count = count($filtered);
            if ($eqIndex < 0) {
                $eqIndex = $count + $eqIndex; // -1 => последний
            }
            if ($eqIndex >= 0 && $eqIndex < $count) {
                return [$filtered[$eqIndex]];
            }
            return [];
        }

        return $filtered;
    }

    /**
     * Проверяет соответствие :nth-child(expr)
     */
    private static function elementMatchesNthChild($element, $expr) {
        if (!($element instanceof WbElement)) { return false; }
        $parent = $element->parent();
        if (!$parent) { return false; }
        $children = $parent->children(); // только элементы
        $index = 0;
        foreach ($children as $idx => $child) {
            if ($child === $element) {
                $index = $idx + 1; // 1-based
                break;
            }
        }
        if ($index === 0) { return false; }

        $expr = strtolower(trim($expr));
        if ($expr === 'odd') { return $index % 2 === 1; }
        if ($expr === 'even') { return $index % 2 === 0; }

        // Простое число
        if (preg_match('/^[-+]?\d+$/', $expr)) {
            return $index === intval($expr);
        }

        // Формула an+b
        if (preg_match('/^\s*([+-]?\d*)n\s*(?:([+-])\s*(\d+))?\s*$/', $expr, $m)) {
            $aStr = $m[1];
            $sign = isset($m[2]) ? $m[2] : '+';
            $bStr = isset($m[3]) ? $m[3] : '0';

            if ($aStr === '' || $aStr === '+') { $a = 1; }
            elseif ($aStr === '-') { $a = -1; }
            else { $a = intval($aStr); }

            $b = intval(($sign === '-') ? ('-' . $bStr) : $bStr);

            if ($a === 0) { return $index === $b; }

            // Проверяем существование целого n >= 0: index = a*n + b
            $diff = $index - $b;
            if (($a > 0 && $diff < 0) || ($a < 0 && $diff > 0)) { return false; }
            // Приведем к положительному a для удобства
            if ($a < 0) { $a = -$a; $diff = -$diff; }
            return $diff % $a === 0;
        }

        return false;
    }
    
    /**
     * Проверяет, соответствует ли элемент селектору
     */
    private static function matchesSelector($element, $selector) {
        // Универсальный селектор
        if ($selector === '*') {
            return true;
        }
        
        // ID селектор: #myid
        if (preg_match('/^#([\w\-]+)/', $selector, $matches)) {
            $id = $matches[1];
            $rest = substr($selector, strlen($matches[0]));
            
            if ($element->getAttribute('id') !== $id) {
                return false;
            }
            
            if ($rest) {
                return self::matchesSelector($element, $rest);
            }
            return true;
        }
        
        // Класс селектор: .myclass
        if (preg_match('/^\.([\w\-]+)/', $selector, $matches)) {
            $class = $matches[1];
            $rest = substr($selector, strlen($matches[0]));
            
            if (!$element->hasClass($class)) {
                return false;
            }
            
            if ($rest) {
                return self::matchesSelector($element, $rest);
            }
            return true;
        }
        
        // Атрибут селектор: [attr] или [attr=value]
        if (preg_match('/^\[([^\]]+)\]/', $selector, $matches)) {
            $attrExpression = $matches[1];
            $rest = substr($selector, strlen($matches[0]));
            
            if (!self::matchesAttribute($element, $attrExpression)) {
                return false;
            }
            
            if ($rest) {
                return self::matchesSelector($element, $rest);
            }
            return true;
        }
        
        // Тег: div, p, span и т.д.
        if (preg_match('/^([\w\-]+)/', $selector, $matches)) {
            $tag = $matches[1];
            $rest = substr($selector, strlen($matches[0]));
            
            if (!$element->is($tag)) {
                return false;
            }
            
            if ($rest) {
                return self::matchesSelector($element, $rest);
            }
            return true;
        }
        
        return false;
    }
    
    /**
     * Проверяет соответствие атрибута
     */
    private static function matchesAttribute($element, $expression) {
        // [attr=value]
        if (preg_match('/^([\w\-]+)=(["\']?)([^"\']*)\\2$/', $expression, $matches)) {
            $attr = $matches[1];
            $value = $matches[3];
            return $element->getAttribute($attr) === $value;
        }
        
        // [attr*=value] - содержит
        if (preg_match('/^([\w\-]+)\*=(["\']?)([^"\']*)\\2$/', $expression, $matches)) {
            $attr = $matches[1];
            $value = $matches[3];
            $attrValue = $element->getAttribute($attr);
            return $attrValue !== null && strpos($attrValue, $value) !== false;
        }
        
        // [attr^=value] - начинается с
        if (preg_match('/^([\w\-]+)\^=(["\']?)([^"\']*)\\2$/', $expression, $matches)) {
            $attr = $matches[1];
            $value = $matches[3];
            $attrValue = $element->getAttribute($attr);
            return $attrValue !== null && strpos($attrValue, $value) === 0;
        }
        
        // [attr$=value] - заканчивается на
        if (preg_match('/^([\w\-]+)\$=(["\']?)([^"\']*)\\2$/', $expression, $matches)) {
            $attr = $matches[1];
            $value = $matches[3];
            $attrValue = $element->getAttribute($attr);
            return $attrValue !== null && substr($attrValue, -strlen($value)) === $value;
        }
        
        // [attr] - просто наличие
        if (preg_match('/^([\w\-]+)$/', $expression, $matches)) {
            $attr = $matches[1];
            return $element->hasAttribute($attr);
        }
        
        return false;
    }
    
    /**
     * Получает всех потомков
     */
    private static function getAllDescendants($node) {
        $descendants = [];
        
        if (!$node->hasChildren()) {
            return $descendants;
        }
        
        foreach ($node->getChildren() as $child) {
            if ($child instanceof WbElement) {
                $descendants[] = $child;
            }
            
            if ($child->hasChildren()) {
                $descendants = array_merge($descendants, self::getAllDescendants($child));
            }
        }
        
        return $descendants;
    }
    
    /**
     * Получает прямых детей
     */
    private static function getDirectChildren($node) {
        $children = [];
        
        if (!$node->hasChildren()) {
            return $children;
        }
        
        foreach ($node->getChildren() as $child) {
            if ($child instanceof WbElement) {
                $children[] = $child;
            }
        }
        
        return $children;
    }
    
    /**
     * Получает следующего соседа
     */
    private static function getNextSibling($node) {
        if (!($node instanceof WbElement)) {
            return [];
        }
        
        $parent = $node->parent();
        if (!$parent) {
            return [];
        }
        
        $siblings = $parent->getChildren();
        $found = false;
        
        foreach ($siblings as $sibling) {
            if ($found && $sibling instanceof WbElement) {
                return [$sibling];
            }
            if ($sibling === $node) {
                $found = true;
            }
        }
        
        return [];
    }
    
    /**
     * Получает всех следующих соседей
     */
    private static function getFollowingSiblings($node) {
        if (!($node instanceof WbElement)) {
            return [];
        }
        
        $parent = $node->parent();
        if (!$parent) {
            return [];
        }
        
        $siblings = $parent->getChildren();
        $found = false;
        $result = [];
        
        foreach ($siblings as $sibling) {
            if ($found && $sibling instanceof WbElement) {
                $result[] = $sibling;
            }
            if ($sibling === $node) {
                $found = true;
            }
        }
        
        return $result;
    }
}

