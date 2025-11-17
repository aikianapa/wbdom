<?php

if (!class_exists('WbElement', false)) {
    require_once(__DIR__ . '/WbElement.php');
}

/**
 * Коллекция DOM-элементов с jQuery-подобными методами, применяемыми ко всем элементам
 */
class WbNodeList implements \IteratorAggregate, \Countable {
    /** @var WbElement[] */
    private $elements = [];
    private $wbdom = null;

    public function __construct(array $elements, $wbdom = null) {
        $this->elements = $elements;
        $this->wbdom = $wbdom;
        // Проставим wbdom ссылку на каждый элемент для DOM-операций
        if ($this->wbdom) {
            foreach ($this->elements as $el) {
                if ($el instanceof WbElement) {
                    $el->setWbdom($this->wbdom);
                }
            }
        }
    }

    public function getIterator() {
        return new ArrayIterator($this->elements);
    }

    public function count(): int {
        return count($this->elements);
    }

    /**
     * Возвращает массив внутренних HTML или устанавливает HTML всем элементам
     */
    public function html($content = null) {
        if (func_num_args() === 0) {
            $out = '';
            foreach ($this->elements as $el) {
                $out .= $el->html();
            }
            return $out;
        }
        foreach ($this->elements as $el) {
            $el->html($content);
        }
        return $this;
    }

    /**
     * Возвращает массив текстов или устанавливает текст всем элементам
     */
    public function text($content = null) {
        if (func_num_args() === 0) {
            $out = '';
            foreach ($this->elements as $el) {
                $out .= $el->text();
            }
            return $out;
        }
        foreach ($this->elements as $el) {
            $el->text($content);
        }
        return $this;
    }

    /**
     * Поиск внутри каждого элемента, возвращает объединенную коллекцию найденных
     */
    public function find($selector) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $found = $el->findAll($selector);
            foreach ($found as $f) {
                $hash = spl_object_hash($f);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $f;
                }
            }
        }
        return new self($all, $this->wbdom);
    }

    /**
     * Алиас для find
     */
    public function findAll($selector) {
        return $this->find($selector);
    }

    /**
     * Дети всех элементов, опционально отфильтрованные по селектору
     * @param string|null $selector - optional CSS selector
     */
    public function children($selector = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $children = $el->children($selector);
            // children() всегда возвращает массив или WbNodeList, оба итерируемы
            foreach ($children as $c) {
                if ($c instanceof WbElement) {
                    $hash = spl_object_hash($c);
                    if (!isset($seen[$hash])) {
                        $seen[$hash] = true;
                        $all[] = $c;
                    }
                }
            }
        }
        return new self($all, $this->wbdom);
    }

    /**
     * Родители всех элементов (уникальные), опционально отфильтрованные по селектору
     * @param string|null $selector - optional CSS selector
     */
    public function parent($selector = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $p = $el->parent($selector);
            if ($p instanceof WbElement) {
                $hash = spl_object_hash($p);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $p;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Tree Traversal Methods (jQuery API compatibility)
     * https://api.jquery.com/category/traversing/tree-traversal/
     */
    
    /**
     * Get the first element that matches the selector by traversing up through ancestors
     */
    public function closest($selector) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $closest = $el->closest($selector);
            if ($closest instanceof WbElement) {
                $hash = spl_object_hash($closest);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $closest;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get the immediately following sibling, optionally filtered by a selector
     */
    public function next($selector = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $next = $el->next($selector);
            if ($next instanceof WbElement) {
                $hash = spl_object_hash($next);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $next;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get all following siblings, optionally filtered by a selector
     */
    public function nextAll($selector = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $nextAll = $el->nextAll($selector);
            foreach ($nextAll as $sibling) {
                $hash = spl_object_hash($sibling);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $sibling;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get all following siblings up to but not including the element matched by selector
     */
    public function nextUntil($selector = null, $filter = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $nextUntil = $el->nextUntil($selector, $filter);
            foreach ($nextUntil as $sibling) {
                $hash = spl_object_hash($sibling);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $sibling;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get the closest ancestor element that is positioned
     */
    public function offsetParent() {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $offsetParent = $el->offsetParent();
            if ($offsetParent instanceof WbElement) {
                $hash = spl_object_hash($offsetParent);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $offsetParent;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get the ancestors of each element, optionally filtered by a selector
     */
    public function parents($selector = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $parents = $el->parents($selector);
            foreach ($parents as $parent) {
                $hash = spl_object_hash($parent);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $parent;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get the ancestors up to but not including the element matched by selector
     */
    public function parentsUntil($selector = null, $filter = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $parentsUntil = $el->parentsUntil($selector, $filter);
            foreach ($parentsUntil as $parent) {
                $hash = spl_object_hash($parent);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $parent;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get the immediately preceding sibling, optionally filtered by a selector
     */
    public function prev($selector = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $prev = $el->prev($selector);
            if ($prev instanceof WbElement) {
                $hash = spl_object_hash($prev);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $prev;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get all preceding siblings, optionally filtered by a selector
     */
    public function prevAll($selector = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $prevAll = $el->prevAll($selector);
            foreach ($prevAll as $sibling) {
                $hash = spl_object_hash($sibling);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $sibling;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get all preceding siblings up to but not including the element matched by selector
     */
    public function prevUntil($selector = null, $filter = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $prevUntil = $el->prevUntil($selector, $filter);
            foreach ($prevUntil as $sibling) {
                $hash = spl_object_hash($sibling);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $sibling;
                }
            }
        }
        return new self($all, $this->wbdom);
    }
    
    /**
     * Get the siblings of each element, optionally filtered by a selector
     */
    public function siblings($selector = null) {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $siblings = $el->siblings($selector);
            foreach ($siblings as $sibling) {
                $hash = spl_object_hash($sibling);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $sibling;
                }
            }
        }
        return new self($all, $this->wbdom);
    }

    public function append($content) {
        foreach ($this->elements as $el) {
            $el->append($content);
        }
        return $this;
    }

    public function prepend($content) {
        foreach ($this->elements as $el) {
            $el->prepend($content);
        }
        return $this;
    }

    public function before($content) {
        foreach ($this->elements as $el) {
            $el->before($content);
        }
        return $this;
    }

    public function after($content) {
        foreach ($this->elements as $el) {
            $el->after($content);
        }
        return $this;
    }

    /**
     * Получает или устанавливает атрибут для всех элементов
     * - attr('name') => array значений
     * - attr('name','value') => устанавливает всем и возвращает $this
     */
    public function attr($name, $value = null) {
        if (func_num_args() === 1) {
            $values = [];
            foreach ($this->elements as $el) {
                $values[] = $el->attr($name);
            }
            return $values;
        }
        foreach ($this->elements as $el) {
            $el->attr($name, $value);
        }
        return $this;
    }

    public function removeAttr($name) {
        foreach ($this->elements as $el) {
            $el->removeAttr($name);
        }
        return $this;
    }

    public function addClass($className) {
        foreach ($this->elements as $el) {
            $el->addClass($className);
        }
        return $this;
    }

    public function removeClass($className) {
        foreach ($this->elements as $el) {
            $el->removeClass($className);
        }
        return $this;
    }

    public function toggleClass($className) {
        foreach ($this->elements as $el) {
            $el->toggleClass($className);
        }
        return $this;
    }

    public function replace($replacement) {
        foreach ($this->elements as $el) {
            $el->replace($replacement);
        }
        return $this;
    }

    /**
     * Конкатенированный outerHTML всех элементов
     */
    public function outer() {
        $out = '';
        $repl = null;
        if ($this->wbdom && method_exists($this->wbdom, 'getReplacements')) {
            $repl = $this->wbdom->getReplacements();
        }
        foreach ($this->elements as $el) {
            $html = $el->outer();
            if (is_array($repl)) {
                $key = $el->toString();
                if (isset($repl[$key])) {
                    $html = $repl[$key];
                }
            }
            $out .= $html;
        }
        return $out;
    }

    /**
     * Конкатенированный innerHTML всех элементов
     */
    public function inner() {
        $out = '';
        foreach ($this->elements as $el) {
            $out .= $el->inner();
        }
        return $out;
    }

    /**
     * Вызов произвольного метода WbElement для каждого элемента
     */
    public function __call($name, $arguments) {
        if (method_exists('WbElement', $name)) {
            // Если без аргументов — собираем результаты
            if (empty($arguments)) {
                $results = [];
                foreach ($this->elements as $el) {
                    $results[] = call_user_func([$el, $name]);
                }
                return $results;
            }
            foreach ($this->elements as $el) {
                call_user_func_array([$el, $name], $arguments);
            }
            return $this;
        }
        return $this;
    }

    public function __toString() {
        return $this->outer();
    }
    
    /**
     * Filtering Methods (jQuery API compatibility)
     * https://api.jquery.com/category/traversing/filtering/
     */
    
    /**
     * Reduce the set of matched elements to the one at the specified index
     * @param int $index - zero-based index
     * @return WbNodeList
     */
    public function eq($index) {
        $index = (int)$index;
        if ($index < 0) {
            $index = count($this->elements) + $index;
        }
        if (isset($this->elements[$index])) {
            return new self([$this->elements[$index]], $this->wbdom);
        }
        return new self([], $this->wbdom);
    }
    
    /**
     * Reduce the set of matched elements to the even ones in the set, numbered from zero
     * @return WbNodeList
     */
    public function even() {
        $filtered = [];
        foreach ($this->elements as $index => $el) {
            if ($index % 2 === 0) {
                $filtered[] = $el;
            }
        }
        return new self($filtered, $this->wbdom);
    }
    
    /**
     * Reduce the set of matched elements to those that match the selector or pass the function's test
     * @param string|callable $selector - CSS selector or callback function
     * @return WbNodeList
     */
    public function filter($selector) {
        $filtered = [];
        
        if (is_callable($selector)) {
            // Callback function
            foreach ($this->elements as $index => $el) {
                if (call_user_func($selector, $index, $el)) {
                    $filtered[] = $el;
                }
            }
        } else {
            // CSS selector
            foreach ($this->elements as $el) {
                if ($el->is($selector)) {
                    $filtered[] = $el;
                }
            }
        }
        
        return new self($filtered, $this->wbdom);
    }
    
    /**
     * Reduce the set of matched elements to the first in the set
     * @return WbNodeList
     */
    public function first() {
        if (empty($this->elements)) {
            return new self([], $this->wbdom);
        }
        return new self([$this->elements[0]], $this->wbdom);
    }
    
    /**
     * Reduce the set of matched elements to those that have a descendant that matches the selector
     * @param string|WbElement $selector - CSS selector or element
     * @return WbNodeList
     */
    public function has($selector) {
        $filtered = [];
        
        foreach ($this->elements as $el) {
            $hasMatch = false;
            
            if ($selector instanceof WbElement) {
                // Check if element contains the specified element
                foreach ($el->descendants() as $descendant) {
                    if ($descendant === $selector) {
                        $hasMatch = true;
                        break;
                    }
                }
            } else {
                // Check if element has descendant matching selector
                $found = $el->findAll($selector);
                if (!empty($found)) {
                    $hasMatch = true;
                }
            }
            
            if ($hasMatch) {
                $filtered[] = $el;
            }
        }
        
        return new self($filtered, $this->wbdom);
    }
    
    /**
     * Check the current matched set of elements against a selector and return true if at least one matches
     * @param string|WbElement $selector - CSS selector or element
     * @return bool
     */
    public function is($selector) {
        foreach ($this->elements as $el) {
            if ($el->is($selector)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Reduce the set of matched elements to the final one in the set
     * @return WbNodeList
     */
    public function last() {
        if (empty($this->elements)) {
            return new self([], $this->wbdom);
        }
        $lastIndex = count($this->elements) - 1;
        return new self([$this->elements[$lastIndex]], $this->wbdom);
    }
    
    /**
     * Pass each element through a function, producing a new array containing the return values
     * @param callable $callback - function(index, element) => value
     * @return array
     */
    public function map($callback) {
        $results = [];
        foreach ($this->elements as $index => $el) {
            $result = call_user_func($callback, $index, $el);
            if ($result !== null) {
                $results[] = $result;
            }
        }
        return $results;
    }
    
    /**
     * Remove elements from the set of matched elements
     * @param string|callable|WbElement $selector - CSS selector, callback function, or element to exclude
     * @return WbNodeList
     */
    public function not($selector) {
        $filtered = [];
        
        if ($selector instanceof WbElement) {
            // Exclude specific element
            foreach ($this->elements as $el) {
                if ($el !== $selector) {
                    $filtered[] = $el;
                }
            }
        } elseif (is_callable($selector)) {
            // Callback function - exclude elements that return true
            foreach ($this->elements as $index => $el) {
                if (!call_user_func($selector, $index, $el)) {
                    $filtered[] = $el;
                }
            }
        } else {
            // CSS selector - exclude elements that match
            foreach ($this->elements as $el) {
                if (!$el->is($selector)) {
                    $filtered[] = $el;
                }
            }
        }
        
        return new self($filtered, $this->wbdom);
    }
    
    /**
     * Reduce the set of matched elements to the odd ones in the set, numbered from zero
     * @return WbNodeList
     */
    public function odd() {
        $filtered = [];
        foreach ($this->elements as $index => $el) {
            if ($index % 2 === 1) {
                $filtered[] = $el;
            }
        }
        return new self($filtered, $this->wbdom);
    }
    
    /**
     * Reduce the set of matched elements to a subset specified by a range of indices
     * @param int $start - start index (inclusive)
     * @param int|null $end - end index (exclusive), if null goes to end
     * @return WbNodeList
     */
    public function slice($start, $end = null) {
        $start = (int)$start;
        if ($start < 0) {
            $start = max(0, count($this->elements) + $start);
        }
        
        if ($end === null) {
            $filtered = array_slice($this->elements, $start);
        } else {
            $end = (int)$end;
            if ($end < 0) {
                $end = max(0, count($this->elements) + $end);
            }
            $filtered = array_slice($this->elements, $start, $end - $start);
        }
        
        return new self($filtered, $this->wbdom);
    }
}


