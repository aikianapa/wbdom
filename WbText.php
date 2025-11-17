<?php

if (!class_exists('WbNode', false)) {
    require_once(__DIR__ . '/WbNode.php');
}

/**
 * Текстовый узел
 */
class WbText extends WbNode {
    public $content;
    
    public function __construct($content) {
        $this->content = $content;
    }
    
    /**
     * Возвращает тип узла
     */
    public function getNodeType() {
        return 'text';
    }
    
    /**
     * Получает содержимое текстового узла
     */
    public function getContent() {
        return $this->content;
    }
    
    /**
     * Устанавливает содержимое текстового узла
     */
    public function setContent($content) {
        $this->content = $content;
    }
    
    /**
     * Преобразует узел в строку
     */
    public function toString() {
        return $this->content;
    }
}

