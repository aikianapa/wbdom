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
     * Дети всех элементов
     */
    public function children() {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $children = $el->children();
            foreach ($children as $c) {
                $hash = spl_object_hash($c);
                if (!isset($seen[$hash])) {
                    $seen[$hash] = true;
                    $all[] = $c;
                }
            }
        }
        return new self($all, $this->wbdom);
    }

    /**
     * Родители всех элементов (уникальные)
     */
    public function parent() {
        $all = [];
        $seen = [];
        foreach ($this->elements as $el) {
            $p = $el->parent();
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
}


