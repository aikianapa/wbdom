<?php

/**
 * Базовый класс для всех узлов DOM-дерева
 */
abstract class DomNode {
    public $parent = null;
    public $children = [];
    
    /**
     * Добавляет дочерний узел
     */
    public function appendChild(DomNode $child) {
        $child->parent = $this;
        $this->children[] = $child;
        return $child;
    }
    
    /**
     * Получает все дочерние узлы
     */
    public function getChildren() {
        return $this->children;
    }
    
    /**
     * Проверяет наличие дочерних узлов
     */
    public function hasChildren() {
        return count($this->children) > 0;
    }
    
    /**
     * Удаляет все дочерние узлы
     */
    public function clearChildren() {
        $this->children = [];
    }
    
    /**
     * Возвращает тип узла
     */
    abstract public function getNodeType();
    
    /**
     * Преобразует узел в строку
     */
    abstract public function toString();
}

