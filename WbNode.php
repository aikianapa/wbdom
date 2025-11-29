<?php

/**
 * Базовый класс для всех узлов DOM-дерева
 */
abstract class WbNode {
    protected $parent = null;
    protected $children = [];
    
    public function getParent() {
        return $this->parent;
    }
    
    public function setParent($parent) {
        $this->parent = $parent;
    }
    
    public function addChild($child) {
        $child->setParent($this);
        $this->children[] = $child;
    }
    
    public function removeChild($child) {
        $index = array_search($child, $this->children, true);
        if ($index !== false) {
            unset($this->children[$index]);
            $child->setParent(null);
            $this->children = array_values($this->children);
        }
    }
    
    public function hasChildren() {
        return !empty($this->children);
    }
    
    public function getChildren() {
        return $this->children;
    }
    
    public function setChildren($children) {
        // Удаляем старых детей
        foreach ($this->children as $child) {
            $child->setParent(null);
        }
        
        // Устанавливаем новых детей напрямую
        $this->children = $children;
        
        // Устанавливаем родителя для новых детей
        foreach ($this->children as $child) {
            $child->setParent($this);
        }
    }
    
    /**
     * Генератор для обхода всех потомков
     */
    public function descendants() {
        foreach ($this->children as $child) {
            yield $child;
            
            if ($child->hasChildren()) {
                yield from $child->descendants();
            }
        }
    }

    /**
     * Проверяет наличие атрибута у текущего узла или его потомков
     * По умолчанию перебирает всех детей и делегирует проверку, если узел не поддерживает атрибуты
     * @param string $attributeName
     * @return bool
     */
    public function hasAttribute($attributeName) {
        foreach ($this->children as $child) {
            if (method_exists($child, 'hasAttribute') && $child->hasAttribute($attributeName)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Получает или устанавливает атрибут всем дочерним элементам (аналог jQuery attr)
     * - attr('name') -> возвращает массив значений атрибута у дочерних элементов
     * - attr('name', 'value') -> устанавливает атрибут всем дочерним элементам
     *
     * Возвращает $this для цепочек при установке.
     *
     * @param string $name
     * @param mixed $value
     * @return array|$this
     */
    public function attr($name, $value = null) {
        if (func_num_args() === 1) {
            $values = [];
            foreach ($this->children as $child) {
                if (!method_exists($child, 'attr')) {
                    continue;
                }
                $childValue = $child->attr($name);
                if (is_array($childValue)) {
                    $values = array_merge($values, $childValue);
                } else {
                    $values[] = $childValue;
                }
            }
            return $values;
        }

        foreach ($this->children as $child) {
            if (method_exists($child, 'attr')) {
                $child->attr($name, $value);
            }
        }

        return $this;
    }

    /**
     * Добавляет класс всем дочерним элементам (аналог jQuery addClass)
     * Если узел является элементом (WbElement), вызовется реализация элемента
     */
    public function addClass($className) {
        $this->applyClassOperation('addClass', $className);
        return $this;
    }

    /**
     * Удаляет класс у всех дочерних элементов (аналог jQuery removeClass)
     */
    public function removeClass($className) {
        $this->applyClassOperation('removeClass', $className);
        return $this;
    }

    /**
     * Переключает класс у всех дочерних элементов (аналог jQuery toggleClass)
     */
    public function toggleClass($className) {
        $this->applyClassOperation('toggleClass', $className);
        return $this;
    }

    /**
     * Применяет операцию с классами ко всем дочерним элементам
     */
    protected function applyClassOperation($method, $className) {
        foreach ($this->children as $child) {
            if (method_exists($child, $method)) {
                $child->$method($className);
            } elseif ($child instanceof WbNode) {
                $child->applyClassOperation($method, $className);
            }
        }
    }
    
    abstract public function toString();
    
    public function is($tagName) {
        return false;
    }
}