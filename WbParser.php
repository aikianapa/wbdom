<?php

if (!class_exists('WbDocument', false)) {
    require_once(__DIR__ . '/WbDocument.php');
}
if (!class_exists('WbElement', false)) {
    require_once(__DIR__ . '/WbElement.php');
}
if (!class_exists('WbText', false)) {
    require_once(__DIR__ . '/WbText.php');
}

/**
 * Парсер для построения DOM-дерева из строки шаблона
 */
class WbParser {
    private $html;
    private $pos = 0;
    private $length = 0;
    
    // Список стандартных самозакрывающихся тегов HTML
    private static $selfClosingTags = [
        'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input',
        'link', 'meta', 'param', 'source', 'track', 'wbr'
    ];
    
    /**
     * Парсит HTML-строку и возвращает WbDocument
     */
    public function parse($html) {
        $this->html = $html;
        $this->pos = 0;
        $this->length = strlen($html);
        
        $document = new WbDocument();
        $this->parseChildren($document);
        
        return $document;
    }
    
    /**
     * Парсит дочерние узлы для родительского узла
     */
    private function parseChildren($parent) {
        while ($this->pos < $this->length) {
            // Проверяем на закрывающий тег
            if ($this->peekClosingTag($parent)) {
                break;
            }
            
            // Ищем следующий тег
            $nextTagPos = strpos($this->html, '<', $this->pos);
            
            if ($nextTagPos === false) {
                // Больше тегов нет, остался только текст
                $text = substr($this->html, $this->pos);
                if (trim($text) !== '' || $text !== '') {
                    $parent->appendChild(new WbText($text));
                }
                break;
            }
            
            // Добавляем текст перед тегом
            if ($nextTagPos > $this->pos) {
                $text = substr($this->html, $this->pos, $nextTagPos - $this->pos);
                if (trim($text) !== '' || $text !== '') {
                    $parent->appendChild(new WbText($text));
                }
            }
            
            $this->pos = $nextTagPos;
            
            // Проверяем на комментарий
            if (substr($this->html, $this->pos, 4) === '<!--') {
                $this->skipComment();
                continue;
            }
            
            // Проверяем на закрывающий тег
            if ($this->html[$this->pos + 1] === '/') {
                // Это закрывающий тег, выходим из рекурсии
                break;
            }
            
            // Парсим открывающий тег
            $element = $this->parseElement();
            if ($element) {
                $parent->appendChild($element);
                
                // Если тег не самозакрывающийся, парсим его содержимое
                if (!$element->isSelfClosing) {
                    $this->parseChildren($element);
                    
                    // Пропускаем закрывающий тег
                    $this->skipClosingTag($element->tag());
                }
            }
        }
    }
    
    /**
     * Парсит один элемент (тег с атрибутами)
     */
    private function parseElement() {
        // Позиция на '<'
        $this->pos++; // Пропускаем '<'
        
        // Читаем имя тега
        $tagName = '';
        while ($this->pos < $this->length && !ctype_space($this->html[$this->pos]) && $this->html[$this->pos] !== '>' && $this->html[$this->pos] !== '/') {
            $tagName .= $this->html[$this->pos];
            $this->pos++;
        }
        
        if (empty($tagName)) {
            return null;
        }
        
        $element = new WbElement($tagName);
        
        // Парсим атрибуты
        $this->parseAttributes($element);
        
        // Проверяем на самозакрывающийся тег
        // Либо явно указан '/' перед '>', либо это стандартный самозакрывающийся тег HTML
        if ($this->pos < $this->length && $this->html[$this->pos] === '/') {
            $element->isSelfClosing = true;
            $this->pos++; // Пропускаем '/'
        } elseif (in_array(strtolower($tagName), self::$selfClosingTags)) {
            // Стандартные самозакрывающиеся теги HTML (input, img, br и т.д.)
            $element->isSelfClosing = true;
        }
        
        // Пропускаем '>'
        if ($this->pos < $this->length && $this->html[$this->pos] === '>') {
            $this->pos++;
        }
        
        return $element;
    }
    
    /**
     * Парсит атрибуты элемента
     */
    private function parseAttributes($element) {
        while ($this->pos < $this->length) {
            // Пропускаем пробелы
            while ($this->pos < $this->length && ctype_space($this->html[$this->pos])) {
                $this->pos++;
            }
            
            // Проверяем конец тега
            if ($this->pos >= $this->length || $this->html[$this->pos] === '>' || $this->html[$this->pos] === '/') {
                break;
            }
            
            // Читаем имя атрибута
            $attrName = '';
            while ($this->pos < $this->length && !ctype_space($this->html[$this->pos]) && $this->html[$this->pos] !== '=' && $this->html[$this->pos] !== '>' && $this->html[$this->pos] !== '/') {
                $attrName .= $this->html[$this->pos];
                $this->pos++;
            }
            
            if (empty($attrName)) {
                break;
            }
            
            // Пропускаем пробелы
            while ($this->pos < $this->length && ctype_space($this->html[$this->pos])) {
                $this->pos++;
            }
            
            // Проверяем на '='
            $attrValue = '';
            if ($this->pos < $this->length && $this->html[$this->pos] === '=') {
                $this->pos++; // Пропускаем '='
                
                // Пропускаем пробелы
                while ($this->pos < $this->length && ctype_space($this->html[$this->pos])) {
                    $this->pos++;
                }
                
                // Читаем значение атрибута
                if ($this->pos < $this->length) {
                    $quote = $this->html[$this->pos];
                    
                    if ($quote === '"' || $quote === "'") {
                        $this->pos++; // Пропускаем открывающую кавычку
                        
                        while ($this->pos < $this->length && $this->html[$this->pos] !== $quote) {
                            $attrValue .= $this->html[$this->pos];
                            $this->pos++;
                        }
                        
                        if ($this->pos < $this->length) {
                            $this->pos++; // Пропускаем закрывающую кавычку
                        }
                    } else {
                        // Значение без кавычек
                        while ($this->pos < $this->length && !ctype_space($this->html[$this->pos]) && $this->html[$this->pos] !== '>') {
                            $attrValue .= $this->html[$this->pos];
                            $this->pos++;
                        }
                    }
                }
            }
            
            $element->setAttribute($attrName, $attrValue);
        }
    }
    
    /**
     * Проверяет, является ли следующий тег закрывающим для родителя
     */
    private function peekClosingTag($parent) {
        if (!($parent instanceof WbElement)) {
            return false;
        }
        
        $pattern = '</' . $parent->tag() . '>';
        return substr($this->html, $this->pos, strlen($pattern)) === $pattern;
    }
    
    /**
     * Пропускает закрывающий тег
     */
    private function skipClosingTag($tagName) {
        $pattern = '</' . $tagName . '>';
        if (substr($this->html, $this->pos, strlen($pattern)) === $pattern) {
            $this->pos += strlen($pattern);
        }
    }
    
    /**
     * Пропускает комментарий
     */
    private function skipComment() {
        $endPos = strpos($this->html, '-->', $this->pos);
        if ($endPos !== false) {
            $this->pos = $endPos + 3;
        } else {
            $this->pos = $this->length;
        }
    }
}

