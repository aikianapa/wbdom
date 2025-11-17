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
    
    abstract public function toString();
    
    public function is($tagName) {
        return false;
    }
}