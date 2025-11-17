<?php

require_once(__DIR__ . '/DomNode.php');

/**
 * Узел-элемент (тег с атрибутами)
 */
class DomElement extends DomNode {
    public $tagName;
    public $attributes = [];
    public $isSelfClosing = false;
    
    public function __construct($tagName) {
        $this->tagName = strtolower($tagName);
    }
    
    /**
     * Устанавливает атрибут
     */
    public function setAttribute($name, $value) {
        $this->attributes[$name] = $value;
    }
    
    /**
     * Получает значение атрибута
     */
    public function getAttribute($name, $default = null) {
        return isset($this->attributes[$name]) ? $this->attributes[$name] : $default;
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
     * Возвращает имя тега
     */
    public function tag() {
        return $this->tagName;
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
    public function getNodeType() {
        return 'element';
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
     * Получает внутреннее содержимое как строку
     */
    public function getInnerContent() {
        $content = '';
        foreach ($this->children as $child) {
            $content .= $child->toString();
        }
        return $content;
    }
}

