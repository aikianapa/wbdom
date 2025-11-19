<?php

class tagIf extends tagBase
{
    public function getTagName()
    {
        return 'if';
    }

    public function render($element, $data)
    {
        $attrs = $element->attrs();
        $trueCondition = $this->normalizeCondition($attrs['true'] ?? null, $data);
        $falseCondition = $this->normalizeCondition($attrs['false'] ?? null, $data);

        $isTrue = $trueCondition !== null;
        $isFalse = $falseCondition !== null;
        $condition = $isTrue ? $trueCondition : $falseCondition;

        $content = $element->getInnerContent();
        $parts = $this->splitElse($content);
        $ifBlock = $parts['if'];
        $elseBlock = $parts['else'];

        $conditionResult = $this->evaluateCondition($condition, $data);
        if ($isFalse) {
            $conditionResult = !$conditionResult;
        }

        $selectedBlock = $conditionResult ? $ifBlock : $elseBlock;
        $result = $this->compileContent($selectedBlock, $data);

        if ($element->wbdom()) {
            $element->wbdom()->replace($element, $result);
        }

        return $result;
    }

    private function splitElse($content)
    {
        $depth = 0;
        $pos = 0;
        $elsePos = false;
        $length = strlen($content);

        while ($pos < $length) {
            if (preg_match('/<if\s/i', $content, $m, PREG_OFFSET_CAPTURE, $pos)) {
                if ($m[0][1] === $pos) {
                    $depth++;
                    $pos = $m[0][1] + strlen($m[0][0]);
                    continue;
                }
            }

            if (preg_match('/<\/if>/i', $content, $m, PREG_OFFSET_CAPTURE, $pos)) {
                if ($m[0][1] === $pos) {
                    $depth--;
                    $pos = $m[0][1] + strlen($m[0][0]);
                    continue;
                }
            }

            if ($depth === 0 && preg_match('/<else>/i', $content, $m, PREG_OFFSET_CAPTURE, $pos)) {
                if ($m[0][1] === $pos) {
                    $elsePos = $m[0][1];
                    break;
                }
            }

            $pos++;
        }

        if ($elsePos !== false) {
            $ifBlock = substr($content, 0, $elsePos);
            $elseBlock = substr($content, $elsePos + 6);
            $elseBlock = preg_replace('/<\/else>\s*$/is', '', $elseBlock);
        } else {
            $ifBlock = $content;
            $elseBlock = '';
        }

        return ['if' => $ifBlock, 'else' => $elseBlock];
    }

    private function normalizeCondition($value, $data)
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        // Если весь атрибут заключен в {{ }}, оставляем выражение как есть
        if ($trimmed !== '' && preg_match('/^\{\{.*\}\}$/s', $trimmed)) {
            return $trimmed;
        }

        // Иначе компилируем вложенные переменные (поддержка {{idx}}==2)
        return $this->compileContent($value, $data);
    }
}
