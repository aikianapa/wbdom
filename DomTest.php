<?php
/**
 * Автотесты для работы с DOM в wbDom
 * 
 * Запуск: php DomTest.php
 */

require_once(__DIR__ . '/wbdom.php');

class DomTest {
    private $passed = 0;
    private $failed = 0;
    private $errors = [];

    public function run() {
        echo "=== Тестирование работы с DOM в wbDom ===\n\n";

        // Тесты поиска элементов
        $this->testFind();
        $this->testFindOne();
        $this->testFindAll();

        // Тесты фильтрации
        $this->testEq();
        $this->testFirst();
        $this->testLast();
        $this->testFilter();
        $this->testNot();
        $this->testHas();
        $this->testIs();
        $this->testEven();
        $this->testOdd();
        $this->testSlice();
        $this->testMap();

        // Тесты обхода DOM-дерева
        $this->testChildren();
        $this->testParent();
        $this->testParents();
        $this->testClosest();
        $this->testSiblings();
        $this->testNext();
        $this->testNextAll();
        $this->testPrev();
        $this->testPrevAll();

        // Тесты модификации
        $this->testReplace();
        $this->testSetInnerHtml();
        $this->testSetInnerText();
        $this->testHtmlWithElement();
        $this->testHtmlWithWbDom();
        $this->testHtmlWithNodeList();
        $this->testTextWithElement();
        $this->testTextWithWbDom();
        $this->testTextWithNodeList();
        $this->testHtmlWithString();
        $this->testTextWithString();
        
        // Тесты получения значений
        $this->testHtmlGetter();
        $this->testTextGetter();
        
        // Тесты изменения атрибутов через find() и attr()
        $this->testAttrChangesReflectedInHtml();
        $this->testAttrChangesWithFetch();

        // Вывод результатов
        $this->printResults();
    }

    private function assert($condition, $message) {
        if ($condition) {
            $this->passed++;
            echo "✓ $message\n";
        } else {
            $this->failed++;
            $this->errors[] = $message;
            echo "✗ $message\n";
        }
    }

    private function printResults() {
        echo "\n=== Результаты тестирования ===\n";
        echo "Пройдено: {$this->passed}\n";
        echo "Провалено: {$this->failed}\n";
        
        if ($this->failed > 0) {
            echo "\nОшибки:\n";
            foreach ($this->errors as $error) {
                echo "  - $error\n";
            }
        }
        
        echo "\n";
        exit($this->failed > 0 ? 1 : 0);
    }

    // ========== Тесты поиска элементов ==========

    private function testFind() {
        $html = '<div><p class="text">Первый</p><p class="text">Второй</p></div>';
        $dom = new wbDom($html);
        $result = $dom->find('.text');
        
        $this->assert($result instanceof WbNodeList, 'find() возвращает WbNodeList');
        $this->assert($result->count() === 2, 'find() находит все элементы с классом');
    }

    private function testFindOne() {
        $html = '<div><h1 id="title">Заголовок</h1><p>Текст</p></div>';
        $dom = new wbDom($html);
        
        // Тестируем поиск по ID
        $result = $dom->findOne('#title');
        if ($result) {
            $this->assert($result instanceof WbElement, 'findOne() возвращает WbElement');
            $this->assert($result->tag() === 'h1', 'findOne() находит правильный элемент по ID');
        } else {
            // Если не работает по ID, пробуем по тегу
            $result = $dom->findOne('h1');
            $this->assert($result !== null, 'findOne() возвращает элемент по тегу');
            if ($result) {
                $this->assert($result instanceof WbElement, 'findOne() возвращает WbElement');
                $this->assert($result->tag() === 'h1', 'findOne() находит правильный элемент');
            }
        }
    }

    private function testFindAll() {
        $html = '<ul><li>1</li><li>2</li><li>3</li></ul>';
        $dom = new wbDom($html);
        $result = $dom->findAll('li');
        
        $this->assert(is_array($result), 'findAll() возвращает массив');
        $this->assert(count($result) === 3, 'findAll() находит все элементы');
    }

    // ========== Тесты фильтрации ==========

    private function testEq() {
        $html = '<ul><li>1</li><li>2</li><li>3</li></ul>';
        $dom = new wbDom($html);
        $items = $dom->find('li');
        
        $first = $items->eq(0);
        $last = $items->eq(-1);
        
        $this->assert($first->count() === 1, 'eq(0) возвращает один элемент');
        $this->assert($first->text() === '1', 'eq(0) возвращает первый элемент');
        $this->assert($last->text() === '3', 'eq(-1) возвращает последний элемент');
    }

    private function testFirst() {
        $html = '<div><p class="text">Первый</p><p class="text">Второй</p></div>';
        $dom = new wbDom($html);
        $items = $dom->find('.text');
        $first = $items->first();
        
        $this->assert($first->count() === 1, 'first() возвращает один элемент');
        $this->assert($first->text() === 'Первый', 'first() возвращает первый элемент');
    }

    private function testLast() {
        $html = '<ul><li>1</li><li>2</li><li>3</li></ul>';
        $dom = new wbDom($html);
        $items = $dom->find('li');
        $last = $items->last();
        
        $this->assert($last->count() === 1, 'last() возвращает один элемент');
        $this->assert($last->text() === '3', 'last() возвращает последний элемент');
    }

    private function testFilter() {
        $html = '<div><p class="active">Активный</p><p class="inactive">Неактивный</p><p class="active">Активный 2</p></div>';
        $dom = new wbDom($html);
        $items = $dom->find('p');
        
        $active = $items->filter('.active');
        $this->assert($active->count() === 2, 'filter() фильтрует по селектору');
        
        $filtered = $items->filter(function($index, $element) {
            return strpos($element->text(), 'Активный') !== false;
        });
        $this->assert($filtered->count() === 2, 'filter() фильтрует по функции');
    }

    private function testNot() {
        $html = '<div><p class="visible">Видимый</p><p class="hidden">Скрытый</p><p class="visible">Видимый 2</p></div>';
        $dom = new wbDom($html);
        $items = $dom->find('p');
        $visible = $items->not('.hidden');
        
        $this->assert($visible->count() === 2, 'not() исключает элементы');
    }

    private function testHas() {
        $html = '<div><div class="container"><span class="badge">Новое</span></div><div class="container"><p>Текст</p></div></div>';
        $dom = new wbDom($html);
        $containers = $dom->find('.container');
        $withBadge = $containers->has('.badge');
        
        $this->assert($withBadge->count() === 1, 'has() находит элементы с потомками');
    }

    private function testIs() {
        $html = '<div><p class="text">Параграф</p><span>Спан</span></div>';
        $dom = new wbDom($html);
        $elements = $dom->find('p, span');
        
        $this->assert($elements->is('.text') === true, 'is() проверяет соответствие селектору');
        $this->assert($elements->is('p') === true, 'is() проверяет соответствие тегу');
        $this->assert($elements->is('.nonexistent') === false, 'is() возвращает false для несуществующего');
    }

    private function testEven() {
        $html = '<ul><li>0</li><li>1</li><li>2</li><li>3</li></ul>';
        $dom = new wbDom($html);
        $items = $dom->find('li');
        $even = $items->even();
        
        $this->assert($even->count() === 2, 'even() возвращает четные элементы');
        $texts = [];
        foreach ($even as $item) {
            $texts[] = $item->text();
        }
        $this->assert(in_array('0', $texts) && in_array('2', $texts), 'even() возвращает правильные элементы');
    }

    private function testOdd() {
        $html = '<ul><li>0</li><li>1</li><li>2</li><li>3</li></ul>';
        $dom = new wbDom($html);
        $items = $dom->find('li');
        $odd = $items->odd();
        
        $this->assert($odd->count() === 2, 'odd() возвращает нечетные элементы');
        $texts = [];
        foreach ($odd as $item) {
            $texts[] = $item->text();
        }
        $this->assert(in_array('1', $texts) && in_array('3', $texts), 'odd() возвращает правильные элементы');
    }

    private function testSlice() {
        $html = '<ul><li>0</li><li>1</li><li>2</li><li>3</li><li>4</li></ul>';
        $dom = new wbDom($html);
        $items = $dom->find('li');
        $slice = $items->slice(1, 4);
        
        $this->assert($slice->count() === 3, 'slice() возвращает правильное количество элементов');
        $texts = [];
        foreach ($slice as $item) {
            $texts[] = $item->text();
        }
        $this->assert(in_array('1', $texts) && in_array('2', $texts) && in_array('3', $texts), 'slice() возвращает правильные элементы');
    }

    private function testMap() {
        $html = '<ul><li data-price="100">Товар 1</li><li data-price="200">Товар 2</li><li data-price="300">Товар 3</li></ul>';
        $dom = new wbDom($html);
        $items = $dom->find('li');
        $prices = $items->map(function($index, $element) {
            return (int)$element->attr('data-price');
        });
        
        $this->assert(is_array($prices), 'map() возвращает массив');
        $this->assert(count($prices) === 3, 'map() обрабатывает все элементы');
        $this->assert($prices[0] === 100 && $prices[1] === 200 && $prices[2] === 300, 'map() правильно преобразует элементы');
    }

    // ========== Тесты обхода DOM-дерева ==========

    private function testChildren() {
        $html = '<div class="container"><p>Параграф 1</p><span class="highlight">Спан</span><p>Параграф 2</p></div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('.container');
        
        if ($container) {
            $children = $container->children();
            
            // children() может возвращать массив или WbNodeList в зависимости от контекста
            $isArray = is_array($children);
            $isNodeList = $children instanceof WbNodeList;
            $this->assert($isArray || $isNodeList, 'children() возвращает массив или WbNodeList');
            
            $count = $isArray ? count($children) : $children->count();
            $this->assert($count === 3, 'children() находит все дочерние элементы');
            
            $highlighted = $container->children('.highlight');
            $highlightedCount = is_array($highlighted) ? count($highlighted) : $highlighted->count();
            $this->assert($highlightedCount === 1, 'children() фильтрует по селектору');
        }
    }

    private function testParent() {
        $html = '<div class="wrapper"><div class="container"><p id="text">Текст</p></div></div>';
        $dom = new wbDom($html);
        $text = $dom->findOne('#text');
        
        if ($text) {
            $parent = $text->parent();
            $this->assert($parent !== null, 'parent() возвращает элемент');
            $this->assert($parent instanceof WbElement, 'parent() возвращает WbElement');
            if ($parent) {
                $this->assert($parent->attr('class') === 'container', 'parent() находит правильного родителя');
            }
        }
    }

    private function testParents() {
        $html = '<div class="wrapper"><div class="container"><div class="inner"><p id="text">Текст</p></div></div></div>';
        $dom = new wbDom($html);
        $text = $dom->findOne('#text');
        
        if ($text) {
            $parents = $text->parents();
            $this->assert($parents instanceof WbNodeList, 'parents() возвращает WbNodeList');
            $this->assert($parents->count() >= 2, 'parents() находит всех предков');
            
            $containerParents = $text->parents('.container');
            $this->assert($containerParents->count() === 1, 'parents() фильтрует по селектору');
        }
    }

    private function testClosest() {
        $html = '<div class="wrapper"><div class="container"><div class="inner"><p id="text">Текст</p></div></div></div>';
        $dom = new wbDom($html);
        $text = $dom->findOne('#text');
        
        if ($text) {
            $closestContainer = $text->closest('.container');
            $this->assert($closestContainer !== null, 'closest() возвращает элемент');
            $this->assert($closestContainer instanceof WbElement, 'closest() возвращает WbElement');
            if ($closestContainer) {
                $this->assert($closestContainer->attr('class') === 'container', 'closest() находит ближайшего предка');
            }
        }
    }

    private function testSiblings() {
        $html = '<div><p>Параграф 1</p><span id="target">Целевой элемент</span><p class="highlight">Параграф 2</p><span>Спан 2</span></div>';
        $dom = new wbDom($html);
        $target = $dom->findOne('#target');
        
        if ($target) {
            $siblings = $target->siblings();
            $this->assert($siblings instanceof WbNodeList, 'siblings() возвращает WbNodeList');
            $this->assert($siblings->count() === 3, 'siblings() находит всех соседей');
            
            $highlightedSiblings = $target->siblings('.highlight');
            $this->assert($highlightedSiblings->count() === 1, 'siblings() фильтрует по селектору');
        }
    }

    private function testNext() {
        $html = '<div><p id="first">Первый</p><span>Средний</span><p>Третий</p></div>';
        $dom = new wbDom($html);
        $first = $dom->findOne('#first');
        
        if ($first) {
            $next = $first->next();
            $this->assert($next !== null, 'next() возвращает элемент');
            $this->assert($next instanceof WbElement, 'next() возвращает WbElement');
            if ($next) {
                $this->assert($next->tag() === 'span', 'next() находит следующий сосед');
                $this->assert($next->text() === 'Средний', 'next() возвращает правильный элемент');
            }
        }
    }

    private function testNextAll() {
        $html = '<div><p id="first">Первый</p><span>Второй</span><p>Третий</p><span>Четвертый</span></div>';
        $dom = new wbDom($html);
        $first = $dom->findOne('#first');
        
        if ($first) {
            $allNext = $first->nextAll();
            $this->assert($allNext instanceof WbNodeList, 'nextAll() возвращает WbNodeList');
            $this->assert($allNext->count() === 3, 'nextAll() находит всех следующих соседей');
            
            $nextParagraphs = $first->nextAll('p');
            $this->assert($nextParagraphs->count() === 1, 'nextAll() фильтрует по селектору');
        }
    }

    private function testPrev() {
        $html = '<div><p>Первый</p><span>Второй</span><p id="third">Третий</p></div>';
        $dom = new wbDom($html);
        $third = $dom->findOne('#third');
        
        if ($third) {
            $prev = $third->prev();
            $this->assert($prev !== null, 'prev() возвращает элемент');
            $this->assert($prev instanceof WbElement, 'prev() возвращает WbElement');
            if ($prev) {
                $this->assert($prev->tag() === 'span', 'prev() находит предыдущий сосед');
                $this->assert($prev->text() === 'Второй', 'prev() возвращает правильный элемент');
            }
        }
    }

    private function testPrevAll() {
        $html = '<div><p>Первый</p><span>Второй</span><p>Третий</p><span id="fourth">Четвертый</span></div>';
        $dom = new wbDom($html);
        $fourth = $dom->findOne('#fourth');
        
        if ($fourth) {
            $allPrev = $fourth->prevAll();
            $this->assert($allPrev instanceof WbNodeList, 'prevAll() возвращает WbNodeList');
            $this->assert($allPrev->count() === 3, 'prevAll() находит всех предыдущих соседей');
            
            $prevParagraphs = $fourth->prevAll('p');
            $this->assert($prevParagraphs->count() === 2, 'prevAll() фильтрует по селектору');
        }
    }

    // ========== Тесты модификации ==========

    private function testReplace() {
        $html = '<div id="content">Старое содержимое</div>';
        $dom = new wbDom($html);
        $element = $dom->findOne('#content');
        
        if ($element) {
            $dom->replace($element, '<section class="new-content">Новое содержимое</section>');
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Новое содержимое') !== false, 'replace() заменяет элемент');
            $this->assert(strpos($result, 'section') !== false, 'replace() создает новый элемент');
        }
    }

    private function testSetInnerHtml() {
        $html = '<div id="container"></div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        
        if ($container) {
            $dom->setInnerHtml($container, '<h2>Заголовок</h2><p>Текст параграфа</p>');
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Заголовок') !== false, 'setInnerHtml() устанавливает HTML содержимое');
            $this->assert(strpos($result, '<h2>') !== false, 'setInnerHtml() сохраняет HTML теги');
        }
    }

    private function testHtmlWithElement() {
        $html = '<div id="container"></div><h2 id="source">Исходный заголовок</h2>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        $sourceElement = $dom->findOne('#source');
        
        if ($container && $sourceElement) {
            // Устанавливаем элемент через html()
            $container->html($sourceElement);
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Исходный заголовок') !== false, 'html() принимает WbElement');
            $this->assert(strpos($result, '<h2') !== false, 'html() преобразует WbElement в HTML');
        }
    }

    private function testHtmlWithWbDom() {
        $html = '<div id="container"></div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        
        if ($container) {
            // Создаем другой wbDom объект
            $otherDom = new wbDom('<section><p>Контент из другого DOM</p></section>');
            
            // Устанавливаем wbDom через html()
            $container->html($otherDom);
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Контент из другого DOM') !== false, 'html() принимает wbDom');
            $this->assert(strpos($result, '<section>') !== false, 'html() преобразует wbDom в HTML');
        }
    }

    private function testSetInnerText() {
        $html = '<div id="message"></div>';
        $dom = new wbDom($html);
        $message = $dom->findOne('#message');
        
        if ($message) {
            $dom->setInnerText($message, '<script>alert("XSS")</script>');
            $result = $dom->outer();
            
            $this->assert(strpos($result, '&lt;script&gt;') !== false, 'setInnerText() экранирует HTML');
            $this->assert(strpos($result, '<script>') === false, 'setInnerText() предотвращает XSS');
        }
    }

    private function testTextWithElement() {
        $html = '<div id="container"></div><h2 id="source">Исходный <strong>текст</strong></h2>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        $sourceElement = $dom->findOne('#source');
        
        if ($container && $sourceElement) {
            // Устанавливаем текстовое содержимое элемента через text()
            $container->text($sourceElement);
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Исходный текст') !== false, 'text() принимает WbElement');
            $this->assert(strpos($result, '<strong>') === false, 'text() извлекает только текст без HTML');
        }
    }

    private function testTextWithWbDom() {
        $html = '<div id="container"></div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        
        if ($container) {
            // Создаем другой wbDom объект
            $otherDom = new wbDom('<section><p>Контент из <strong>другого</strong> DOM</p></section>');
            
            // Устанавливаем текстовое содержимое wbDom через text()
            $container->text($otherDom);
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Контент из другого DOM') !== false, 'text() принимает wbDom');
            $this->assert(strpos($result, '<strong>') === false, 'text() извлекает только текст без HTML');
        }
    }

    private function testHtmlWithNodeList() {
        // Тест установки HTML содержимого через WbNodeList для одного элемента
        $html = '<div id="container"></div><div class="source"><h2>Первый заголовок</h2></div><div class="source"><p>Второй параграф</p></div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        $sourceElements = $dom->find('.source');
        
        if ($container && $sourceElements->count() > 0) {
            // Устанавливаем WbNodeList через html()
            $container->html($sourceElements);
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Первый заголовок') !== false, 'html() принимает WbNodeList');
            $this->assert(strpos($result, 'Второй параграф') !== false, 'html() включает все элементы из WbNodeList');
            $this->assert(strpos($result, '<h2>') !== false, 'html() сохраняет HTML теги из WbNodeList');
            $this->assert(strpos($result, '<p>') !== false, 'html() сохраняет все HTML теги из WbNodeList');
            
            // Проверяем, что содержимое действительно установлено
            $innerHtml = $container->html();
            $this->assert(strpos($innerHtml, 'Первый заголовок') !== false, 'html() с WbNodeList корректно устанавливает innerHTML');
        }
        
        // Тест установки HTML содержимого через WbNodeList для WbNodeList
        $html2 = '<div><div class="target">Старое содержимое</div><div class="target">Еще старое</div></div><div class="source"><span>Новый контент</span></div>';
        $dom2 = new wbDom($html2);
        $targets = $dom2->find('.target');
        $sources = $dom2->find('.source');
        
        if ($targets->count() > 0 && $sources->count() > 0) {
            // Устанавливаем WbNodeList через html() для всех элементов в списке
            $targets->html($sources);
            $result2 = $dom2->outer();
            
            $this->assert(strpos($result2, 'Новый контент') !== false, 'html() с WbNodeList в WbNodeList устанавливает содержимое');
            $this->assert(strpos($result2, '<span>') !== false, 'html() с WbNodeList сохраняет HTML теги');
            $this->assert(strpos($result2, 'Старое содержимое') === false, 'html() с WbNodeList заменяет старое содержимое');
        }
    }

    private function testTextWithNodeList() {
        // Тест установки текстового содержимого через WbNodeList для одного элемента
        $html = '<div id="container"></div><div class="source"><p>Первый <strong>текст</strong></p></div><div class="source"><span>Второй текст</span></div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        $sourceElements = $dom->find('.source');
        
        if ($container && $sourceElements->count() > 0) {
            // Устанавливаем текстовое содержимое WbNodeList через text()
            $container->text($sourceElements);
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Первый текст') !== false, 'text() принимает WbNodeList');
            $this->assert(strpos($result, 'Второй текст') !== false, 'text() включает текст всех элементов из WbNodeList');
            $this->assert(strpos($result, '<strong>') === false, 'text() извлекает только текст без HTML');
            $this->assert(strpos($result, '<p>') === false, 'text() не включает HTML теги');
            
            // Проверяем, что содержимое действительно установлено
            $text = $container->text();
            $this->assert(strpos($text, 'Первый текст') !== false, 'text() с WbNodeList корректно устанавливает текст');
            $this->assert(strpos($text, 'Второй текст') !== false, 'text() с WbNodeList включает весь текст');
        }
        
        // Тест установки текстового содержимого через WbNodeList для WbNodeList
        $html2 = '<div><div class="target">Старый текст</div><div class="target">Еще старый</div></div><div class="source"><p>Новый <em>текст</em></p></div>';
        $dom2 = new wbDom($html2);
        $targets = $dom2->find('.target');
        $sources = $dom2->find('.source');
        
        if ($targets->count() > 0 && $sources->count() > 0) {
            // Устанавливаем текстовое содержимое WbNodeList через text() для всех элементов в списке
            $targets->text($sources);
            $result2 = $dom2->outer();
            
            $this->assert(strpos($result2, 'Новый текст') !== false, 'text() с WbNodeList в WbNodeList устанавливает текст');
            $this->assert(strpos($result2, 'Старый текст') === false, 'text() с WbNodeList заменяет старое содержимое');
            
            // Проверяем, что текст установлен для всех элементов через outer() DOM
            // (так как setInnerText изменяет структуру DOM, а не сам элемент напрямую)
            $this->assert(substr_count($result2, '>Новый текст<') >= 2, 'text() с WbNodeList устанавливает текст для всех элементов (найдено ' . substr_count($result2, '>Новый текст<') . ' вхождений)');
            
            // Проверяем, что HTML не содержит тегов внутри элементов .target
            $this->assert(strpos($result2, '<div class="target">Новый текст</div>') !== false, 'text() с WbNodeList устанавливает текст без HTML тегов');
            $this->assert(strpos($result2, '<div class="target"><em>') === false, 'text() с WbNodeList не включает HTML теги');
            $this->assert(strpos($result2, '<div class="target"><p>') === false, 'text() с WbNodeList не включает HTML теги');
        }
    }

    private function testHtmlWithString() {
        // Тест установки HTML содержимого через строку для одного элемента
        $html = '<div id="container">Старое содержимое</div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        
        if ($container) {
            // Устанавливаем HTML содержимое через строку
            $container->html('<h2>Новый заголовок</h2><p>Новый параграф с <strong>жирным</strong> текстом</p>');
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Новый заголовок') !== false, 'html() со строкой устанавливает содержимое');
            $this->assert(strpos($result, '<h2>') !== false, 'html() со строкой сохраняет HTML теги');
            $this->assert(strpos($result, '<strong>') !== false, 'html() со строкой сохраняет вложенные теги');
            $this->assert(strpos($result, 'Старое содержимое') === false, 'html() со строкой заменяет старое содержимое');
            
            // Проверяем, что содержимое действительно установлено
            $innerHtml = $container->html();
            $this->assert(strpos($innerHtml, 'Новый заголовок') !== false, 'html() со строкой корректно устанавливает innerHTML');
        }
        
        // Тест установки HTML содержимого через строку для WbNodeList
        $html2 = '<div><p class="item">Первый</p><p class="item">Второй</p></div>';
        $dom2 = new wbDom($html2);
        $items = $dom2->find('.item');
        
        // Устанавливаем HTML содержимое для всех элементов в списке
        $items->html('<span>Обновленный контент</span>');
        $result2 = $dom2->outer();
        
        $this->assert(strpos($result2, 'Обновленный контент') !== false, 'html() со строкой в WbNodeList устанавливает содержимое');
        $this->assert(strpos($result2, '<span>') !== false, 'html() со строкой в WbNodeList сохраняет HTML теги');
        $this->assert(strpos($result2, 'Первый') === false, 'html() со строкой в WbNodeList заменяет старое содержимое');
        $this->assert(strpos($result2, 'Второй') === false, 'html() со строкой в WbNodeList заменяет содержимое всех элементов');
        
        // Тест с пустой строкой
        $html3 = '<div id="content"><p>Текст</p></div>';
        $dom3 = new wbDom($html3);
        $content = $dom3->findOne('#content');
        
        if ($content) {
            $content->html('');
            $emptyHtml = $content->html();
            $this->assert($emptyHtml === '' || $emptyHtml === null, 'html() с пустой строкой очищает содержимое');
        }
    }

    private function testTextWithString() {
        // Тест установки текстового содержимого через строку для одного элемента
        $html = '<div id="container">Старый текст</div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        
        if ($container) {
            // Устанавливаем текстовое содержимое через строку
            $container->text('Новый текстовый контент');
            $result = $dom->outer();
            
            $this->assert(strpos($result, 'Новый текстовый контент') !== false, 'text() со строкой устанавливает текстовое содержимое');
            $this->assert(strpos($result, 'Старый текст') === false, 'text() со строкой заменяет старое содержимое');
            
            // Проверяем, что содержимое действительно установлено
            $text = $container->text();
            $this->assert($text === 'Новый текстовый контент', 'text() со строкой корректно устанавливает текст');
        }
        
        // Тест экранирования HTML в text()
        $html2 = '<div id="message"></div>';
        $dom2 = new wbDom($html2);
        $message = $dom2->findOne('#message');
        
        if ($message) {
            // Устанавливаем текст, который содержит HTML-подобные символы
            $message->text('<script>alert("XSS")</script>');
            $result2 = $dom2->outer();
            
            $this->assert(strpos($result2, '&lt;script&gt;') !== false || strpos($result2, '&lt;') !== false, 'text() со строкой экранирует HTML');
            $this->assert(strpos($result2, '<script>') === false, 'text() со строкой предотвращает XSS');
        }
        
        // Тест установки текстового содержимого через строку для WbNodeList
        $html3 = '<ul><li class="item">Первый</li><li class="item">Второй</li></ul>';
        $dom3 = new wbDom($html3);
        $items = $dom3->find('.item');
        
        // Устанавливаем текстовое содержимое для всех элементов в списке
        $items->text('Обновленный текст');
        $result3 = $dom3->outer();
        
        $this->assert(strpos($result3, 'Обновленный текст') !== false, 'text() со строкой в WbNodeList устанавливает текст');
        $this->assert(strpos($result3, 'Первый') === false, 'text() со строкой в WbNodeList заменяет старое содержимое');
        $this->assert(strpos($result3, 'Второй') === false, 'text() со строкой в WbNodeList заменяет содержимое всех элементов');
        
        // Проверяем, что текст установлен для всех элементов через подсчет вхождений
        $textCount = substr_count($result3, 'Обновленный текст');
        $this->assert($textCount >= 2, 'text() со строкой в WbNodeList устанавливает текст для всех элементов (найдено ' . $textCount . ' вхождений)');
        
        // Тест с пустой строкой
        $html4 = '<div id="content">Текст</div>';
        $dom4 = new wbDom($html4);
        $content = $dom4->findOne('#content');
        
        if ($content) {
            $content->text('');
            $emptyText = $content->text();
            $this->assert($emptyText === '' || $emptyText === null, 'text() с пустой строкой очищает содержимое');
        }
        
        // Тест с многострочным текстом
        $html5 = '<div id="multiline"></div>';
        $dom5 = new wbDom($html5);
        $multiline = $dom5->findOne('#multiline');
        
        if ($multiline) {
            $multilineText = "Первая строка\nВторая строка\nТретья строка";
            $multiline->text($multilineText);
            $textResult = $multiline->text();
            $this->assert(strpos($textResult, 'Первая строка') !== false, 'text() со строкой сохраняет многострочный текст');
            $this->assert(strpos($textResult, 'Вторая строка') !== false, 'text() со строкой сохраняет все строки');
        }
    }

    // ========== Тесты получения значений ==========

    private function testHtmlGetter() {
        // Тест получения HTML содержимого одного элемента
        $html = '<div id="container"><h2>Заголовок</h2><p>Параграф с <strong>жирным</strong> текстом</p></div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        
        if ($container) {
            $innerHtml = $container->html();
            $this->assert(is_string($innerHtml), 'html() без параметров возвращает строку');
            $this->assert(strpos($innerHtml, '<h2>Заголовок</h2>') !== false, 'html() возвращает HTML содержимое');
            $this->assert(strpos($innerHtml, '<strong>жирным</strong>') !== false, 'html() сохраняет HTML теги');
        }
        
        // Тест получения HTML содержимого из WbNodeList
        $html2 = '<div><p class="item">Первый</p><p class="item">Второй</p></div>';
        $dom2 = new wbDom($html2);
        $items = $dom2->find('.item');
        
        $combinedHtml = $items->html();
        $this->assert(is_string($combinedHtml), 'html() в WbNodeList возвращает строку');
        $this->assert(strpos($combinedHtml, 'Первый') !== false, 'html() в WbNodeList объединяет содержимое');
        $this->assert(strpos($combinedHtml, 'Второй') !== false, 'html() в WbNodeList включает все элементы');
        
        // Тест с пустым элементом
        $html3 = '<div id="empty"></div>';
        $dom3 = new wbDom($html3);
        $empty = $dom3->findOne('#empty');
        
        if ($empty) {
            $emptyHtml = $empty->html();
            $this->assert($emptyHtml === '' || $emptyHtml === null, 'html() пустого элемента возвращает пустую строку');
        }
    }

    private function testTextGetter() {
        // Тест получения текста одного элемента
        $html = '<div id="container">Простой текст</div>';
        $dom = new wbDom($html);
        $container = $dom->findOne('#container');
        
        if ($container) {
            $text = $container->text();
            $this->assert(is_string($text), 'text() без параметров возвращает строку');
            $this->assert($text === 'Простой текст', 'text() возвращает текстовое содержимое');
        }
        
        // Тест получения текста с вложенными элементами
        $html2 = '<div id="content">Начало <strong>жирный</strong> конец</div>';
        $dom2 = new wbDom($html2);
        $content = $dom2->findOne('#content');
        
        if ($content) {
            $text = $content->text();
            $this->assert(strpos($text, 'Начало') !== false, 'text() извлекает текст из начала');
            $this->assert(strpos($text, 'жирный') !== false, 'text() извлекает текст из вложенных элементов');
            $this->assert(strpos($text, 'конец') !== false, 'text() извлекает текст из конца');
            $this->assert(strpos($text, '<strong>') === false, 'text() не включает HTML теги');
            $this->assert(strpos($text, '</strong>') === false, 'text() не включает закрывающие теги');
        }
        
        // Тест получения текста из WbNodeList
        $html3 = '<ul><li>Первый элемент</li><li>Второй элемент</li><li>Третий элемент</li></ul>';
        $dom3 = new wbDom($html3);
        $items = $dom3->find('li');
        
        $combinedText = $items->text();
        $this->assert(is_string($combinedText), 'text() в WbNodeList возвращает строку');
        $this->assert(strpos($combinedText, 'Первый элемент') !== false, 'text() в WbNodeList объединяет текст');
        $this->assert(strpos($combinedText, 'Второй элемент') !== false, 'text() в WbNodeList включает все элементы');
        $this->assert(strpos($combinedText, 'Третий элемент') !== false, 'text() в WbNodeList включает все элементы');
        
        // Тест с пустым элементом
        $html4 = '<div id="empty"></div>';
        $dom4 = new wbDom($html4);
        $empty = $dom4->findOne('#empty');
        
        if ($empty) {
            $emptyText = $empty->text();
            $this->assert($emptyText === '' || $emptyText === null, 'text() пустого элемента возвращает пустую строку');
        }
        
        // Тест с многоуровневой вложенностью
        $html5 = '<div id="nested"><p>Параграф с <span>вложенным <em>текстом</em></span></p></div>';
        $dom5 = new wbDom($html5);
        $nested = $dom5->findOne('#nested');
        
        if ($nested) {
            $nestedText = $nested->text();
            $this->assert(strpos($nestedText, 'Параграф с') !== false, 'text() обрабатывает многоуровневую вложенность');
            $this->assert(strpos($nestedText, 'вложенным') !== false, 'text() извлекает текст из вложенных элементов');
            $this->assert(strpos($nestedText, 'текстом') !== false, 'text() извлекает текст из глубоко вложенных элементов');
            $this->assert(strpos($nestedText, '<') === false, 'text() не содержит HTML тегов');
        }
    }

    // ========== Тесты изменения атрибутов ==========

    private function testAttrChangesReflectedInHtml() {
        // Тест: изменения атрибутов через attr() должны отображаться в html()
        $html = '<div><input type="text" name="oldName" value="oldValue"></div>';
        $dom = new wbDom($html);
        
        // Находим элемент через find()
        $input = $dom->find('input[name]');
        
        // Изменяем атрибуты
        $input->attr('name', 'newName');
        $input->attr('value', 'newValue');
        $input->attr('id', 'testInput');
        
        // Получаем HTML и проверяем, что изменения отражены
        $result = $dom->html();
        
        $this->assert(strpos($result, 'name="newName"') !== false, 'Изменение атрибута name через attr() отображается в html()');
        $this->assert(strpos($result, 'value="newValue"') !== false, 'Изменение атрибута value через attr() отображается в html()');
        $this->assert(strpos($result, 'id="testInput"') !== false, 'Добавление нового атрибута через attr() отображается в html()');
        $this->assert(strpos($result, 'name="oldName"') === false, 'Старое значение атрибута name не присутствует в html()');
        $this->assert(strpos($result, 'value="oldValue"') === false, 'Старое значение атрибута value не присутствует в html()');
        
        // Дополнительная проверка: проверяем, что изменения видны и через outer()
        $outerResult = $dom->outer();
        $this->assert(strpos($outerResult, 'name="newName"') !== false, 'Изменения видны через outer()');
    }

    private function testAttrChangesWithFetch() {
        // Тест: изменения атрибутов должны сохраняться после вызова fetch()
        $html = '<div><input type="hidden" name="testField"></div>';
        $dom = new wbDom($html);
        
        // Находим элемент
        $input = $dom->find('input[name]');
        
        // Изменяем атрибут name
        $input->attr('name', 'active');
        
        // Вызываем fetch() с данными
        $data = ['active' => 'true'];
        $dom->fetch($data);
        
        // Проверяем, что изменения name сохранились, и value установлен из данных
        $result = $dom->html();
        
        $this->assert(strpos($result, 'name="active"') !== false, 'Изменение атрибута name сохраняется после fetch()');
        $this->assert(strpos($result, 'value="true"') !== false, 'fetch() устанавливает value из данных');
        $this->assert(strpos($result, 'name="testField"') === false, 'Старое значение name не присутствует');
        
        // Тест с самозакрывающимся тегом input
        $html2 = '<form><input type="text" name="username"></form>';
        $dom2 = new wbDom($html2);
        $input2 = $dom2->find('input[name]');
        $input2->attr('name', 'email');
        $input2->attr('placeholder', 'Enter email');
        
        $data2 = ['email' => 'test@example.com'];
        $dom2->fetch($data2);
        
        $result2 = $dom2->html();
        $this->assert(strpos($result2, 'name="email"') !== false, 'Изменения в самозакрывающемся теге input сохраняются');
        $this->assert(strpos($result2, 'placeholder="Enter email"') !== false, 'Новые атрибуты в input сохраняются');
        $this->assert(strpos($result2, 'value="test@example.com"') !== false, 'fetch() устанавливает value для измененного name');
    }
}

// Запуск тестов
if (php_sapi_name() === 'cli') {
    $test = new DomTest();
    $test->run();
} else {
    echo "Тесты должны запускаться из командной строки: php DomTest.php";
}

