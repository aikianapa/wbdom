<?php

/**
 * Базовый класс для всех кастомных тегов
 */
abstract class tagBase {
    public $dom;
    public $app;
    
    public function __construct($dom=null) {
        $this->dom = &$dom;
        $this->app = &$dom->app;
    }
    
    /**
     * Возвращает имя тега (без префикса tag)
     */
    /**
     * Возвращает имя тега
     */
    public function getTagName() {
        // получить имя класса, убрать tag вначале и перевести в нижний регистр
        $className = get_class($this);
        $className = str_replace('tag', '', $className);
        $className = strtolower($className);
        return $className;
    }
    
    /**
     * Обрабатывает элемент DOM
     * @param WbElement $element - DOM-элемент
     * @param array $data - данные для шаблона
     * @return string - результат обработки тега
     */
    abstract public function render($element, $data);
    
    /**
     * Глобальная обработка if/else для всех тегов
     * @param WbElement $element - DOM-элемент
     * @param array $data - данные для шаблона
     * @return string|null - результат обработки или null если тег не должен рендериться
     */
    protected function processGlobalIf($element, $data) {
        $attributes = $element->attrs();
        
        // Проверяем наличие атрибута if
        if (!isset($attributes['if'])) {
            return null; // Нет условия if, продолжаем обычную обработку
        }
        
        $condition = $this->compileContent($attributes['if'], $data);
        $conditionResult = $this->evaluateCondition($condition, $data);
        
        if (!$conditionResult) {
            // Условие false - проверяем есть ли else
            if (isset($attributes['else'])) {
                $elseValue = $this->compileContent($attributes['else'], $data);
                return $elseValue;
            }
            
            // Проверяем есть ли дочерний элемент <else>
            $children = $element->getChildren();
            foreach ($children as $child) {
                if ($child instanceof WbElement && strtolower($child->tag()) === 'else') {
                    // Компилируем содержимое else
                    return $this->compileContent($child->getInnerContent(), $data);
                }
            }
            
            // Нет else - тег не рендерится
            return '';
        }
        
        // Условие true - продолжаем обычную обработку
        return null;
    }
    
    /**
     * Вычисляет условное выражение (глобальная функция)
     */
    protected function evaluateCondition($condition, $data) {
        // Удаляем обрамляющие {{ }}
        $condition = trim($condition);
        $condition = preg_replace('/^\{\{|\}\}$/i', '', $condition);
        $condition = trim($condition);
        
        // Если пустое условие, возвращаем false
        if (empty($condition)) {
            return false;
        }
        
        // Заменяем переменные на их значения
        $condition = $this->replaceVariables($condition, $data);
        
        // Заменяем операторы сравнения на PHP-синтаксис
        $condition = str_replace('===', '==', $condition); // Сначала убираем тройные
        $condition = str_replace('!==', '!=', $condition);
        $condition = str_replace('==', '===', $condition);
        $condition = str_replace('!=', '!==', $condition);
        
        // Безопасное вычисление условия
        try {
            // Проверяем, что выражение содержит только безопасные символы
            if (preg_match('/^[\w\s\+\-\*\/\%\(\)<>=!&|\'"\.\,]+$/i', $condition)) {
                $result = @eval('return (' . $condition . ');');
                return (bool)$result;
            }
        } catch (Exception $e) {
            return false;
        }
        
        return false;
    }
    
    /**
     * Заменяет переменные в условии на их значения (глобальная функция)
     */
    protected function replaceVariables($condition, $data) {
        // Заменяем переменные вида: idx, person.age, arr[0], etc.
        $condition = preg_replace_callback('/\b([a-zA-Z_][a-zA-Z0-9_\.]*(?:\[[^\]]+\])?)\b/', function($matches) use ($data) {
            $varName = $matches[1];
            
            // Пропускаем зарезервированные слова
            $reserved = ['true', 'false', 'null', 'and', 'or', 'not'];
            if (in_array(strtolower($varName), $reserved)) {
                return $varName;
            }
            
            $value = $this->getValue($varName, $data);
            
            // Преобразуем значение в строку для вставки в условие
            if (is_null($value)) {
                return 'null';
            } elseif (is_bool($value)) {
                return $value ? 'true' : 'false';
            } elseif (is_numeric($value)) {
                return $value;
            } elseif (is_string($value)) {
                return "'" . addslashes($value) . "'";
            } elseif (is_array($value)) {
                // Массив считается истинным если не пустой
                return count($value) > 0 ? 'true' : 'false';
            } else {
                return 'null';
            }
        }, $condition);
        
        return $condition;
    }
    
    /**
     * Получает доступ к методам DOM
     */
    protected function getValue($key, $data) {
        return $this->dom->getValuePublic($key, $data);
    }
    
    protected function compileContent($content, $data) {
        return $this->dom->compileContent($content, $data);
    }

    /**
     * Компилирует все атрибуты элемента с учетом текущего контекста данных
     * Возвращает массив имя => скомпилированное_значение
     */
    protected function compileAttributes($element, $data) {
        $compiled = [];
        foreach ($element->attrs() as $name => $value) {
            $compiled[$name] = $this->compileContent($value, $data);
        }
        return $compiled;
    }
}

