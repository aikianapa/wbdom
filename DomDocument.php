<?php

require_once(__DIR__ . '/DomNode.php');
require_once(__DIR__ . '/DomElement.php');
require_once(__DIR__ . '/DomText.php');

/**
 * Корневой документ DOM-дерева
 */
class DomDocument extends DomNode {
    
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
     * Находит все элементы по имени тега
     */
    public function getElementsByTagName($tagName) {
        $result = [];
        $this->findElementsByTagName($this, $tagName, $result);
        return $result;
    }
    
    /**
     * Рекурсивно ищет элементы по имени тега
     */
    private function findElementsByTagName($node, $tagName, &$result) {
        foreach ($node->children as $child) {
            if ($child instanceof DomElement && $child->is($tagName)) {
                $result[] = $child;
            }
            
            if ($child->hasChildren()) {
                $this->findElementsByTagName($child, $tagName, $result);
            }
        }
    }
    
    /**
     * Обходит дерево с callback-функцией
     */
    public function walk($callback, $node = null) {
        if ($node === null) {
            $node = $this;
        }
        
        foreach ($node->children as $child) {
            $callback($child);
            
            if ($child->hasChildren()) {
                $this->walk($callback, $child);
            }
        }
    }
}

