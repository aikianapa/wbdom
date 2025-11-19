<?php

class tagForeach extends tagBase
{
    public function getTagName()
    {
        return 'foreach';
    }

    public function render($element, $data)
    {
        $conditional = $this->processGlobalIf($element, $data);
        if ($conditional !== null) {
            if ($element->wbdom()) {
                $element->wbdom()->replace($element, $conditional);
            }
            return $conditional;
        }

        $attributes = $this->compileAttributes($element, $data);
        $from = $attributes['from'] ?? '';
        $itemName = $attributes['item'] ?? 'item';
        $keyName = $attributes['key'] ?? 'key';

        $items = $this->getIterable($from, $data);
        $innerTemplate = $element->getInnerContent();
        $result = '';

        if ($items !== null) {
            foreach ($items as $key => $item) {
                $localData = $data;
                $localData[$itemName] = $item;
                $localData[$keyName] = $key;
                $result .= $this->compileContent($innerTemplate, $localData);
            }
        }

        if ($element->wbdom()) {
            $element->wbdom()->replace($element, $result);
        }

        return $result;
    }

    private function getIterable($source, $data)
    {
        if ($source === '' || $source === null) {
            return null;
        }

        $value = $this->getValue($source, $data);

        if (is_array($value)) {
            return $value;
        }

        if ($value instanceof \Traversable) {
            return $value;
        }

        if (is_object($value) && method_exists($value, 'toArray')) {
            $array = $value->toArray();
            return is_array($array) ? $array : null;
        }

        return null;
    }
}
