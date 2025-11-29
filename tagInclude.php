<?php

class tagInclude extends tagBase
{
    public $app;

    public function render($element, $data)
    {
        $this->app = $this->app ?? $this->dom->app ?? null;
        $conditionalResult = $this->processGlobalIf($element, $data);
        if ($conditionalResult !== null) {
            if ($element->wbdom()) {
                $element->wbdom()->replace($element, $conditionalResult);
            }
            return $conditionalResult;
        }

        $attributes = $this->compileAttributes($element, $data);
        $html = $this->renderInclude($attributes, $data);

        if ($element->wbdom()) {
            $element->wbdom()->replace($element, $html);
        }

        return $html;
    }

    private function renderInclude(array $attributes, array $context)
    {
        $tpl = $attributes['tpl'] ?? '';
        $form = $attributes['form'] ?? '';
        $module = $attributes['mod'] ?? $attributes['module'] ?? '';
        $source = $attributes['src'] ?? '';

        if ($tpl !== '') {
            $rendered = $this->renderFromTpl($tpl, $attributes, $context);
            if ($rendered !== null) {
                return $rendered;
            }
        }

        if ($form !== '') {
            $rendered = $this->renderFromForm($form, $attributes, $context);
            if ($rendered !== null) {
                return $rendered;
            }
        }

        if ($module !== '') {
            $file = $this->resolveModulePath($module);
            if ($file) {
                return $this->renderFile($file, $attributes, $context);
            }
        }

        if ($source !== '') {
            if ($this->isHttpUrl($source)) {
                return $this->loadRemoteContent($source, $context);
            }

            $file = $this->resolvePath($source);
            if ($file) {
                return $this->renderFile($file, $attributes, $context);
            }
        }

        return '<!-- include: источник не найден -->';
    }

    private function renderFromTpl(string $tpl, array $attributes, array $context)
    {
        $tpl = trim($tpl);
        $app = $this->app;
        if ($tpl === '' || !$app) {
            return null;
        }

        if ($tpl[0] !== '/' && strpos($tpl, DIRECTORY_SEPARATOR) === false && strpos($tpl, '\\') === false) {
            $tplDom = $app->getTpl($tpl);
            if ($tplDom) {
                $tplDom->app = $app;
                $tplDom->variables = $this->dom->variables;
                $tplDom->fetch($this->buildPayload($attributes, $context));
                return $tplDom->outer();
            }
        }

        $file = $this->resolvePath($tpl);
        if ($file) {
            return $this->renderFile($file, $attributes, $context);
        }

        return null;
    }

    private function renderFromForm(string $form, array $attributes, array $context)
    {
        $form = trim($form);
        $app = $this->app;
        if ($form === '' || !$app) {
            return null;
        }

        $mode = $attributes['mode'] ?? null;

        // Поддержка формата /pages/dashboard
        if ($form[0] === '/') {
            $form = ltrim($form, '/');
            $parts = explode('/', $form, 2);
            $formName = $parts[0];
            $mode = $mode ?? ($parts[1] ?? 'list');
            $form = $formName;
        } else {
            $mode = $mode ?? 'list';
        }

        // Пробуем использовать getForm если доступен
        if (method_exists($app, 'getForm')) {
            $formDom = $app->getForm($form, $mode);
            if ($formDom) {
                $formDom->app = $app;
                $formDom->variables = $this->dom->variables;
                $formDom->fetch($this->buildPayload($attributes, $context));
                return $formDom->outer();
            }
        }

        // Fallback: ищем файл формы вручную
        $appPath = rtrim($app->vars('_route.path_app') ?? '', '/');
        $enginePath = rtrim($app->vars('_route.path_engine') ?? '', '/');
        
        $formname = $form;
        if ($form === '_settings') {
            $formname = substr($form, 1);
        }

        $modename = $mode;
        if (!in_array(strtolower(substr($modename, -4)), ['.php', '.ini', '.htm', '.tpl'])) {
            $modename = $modename . '.php';
        }

        $candidates = [
            $appPath . '/forms/' . $form . '/' . $formname . '_' . $modename,
            $appPath . '/forms/' . $form . '/' . $modename,
            $enginePath . '/forms/' . $form . '/' . $formname . '_' . $modename,
            $enginePath . '/forms/' . $form . '/' . $modename,
        ];

        foreach ($candidates as $file) {
            if ($file && is_file($file)) {
                return $this->renderFile($file, $attributes, $context);
            }
        }

        return null;
    }

    private function renderFile(string $file, array $attributes, array $context)
    {
        try {
            $includeDom = new wbDom();
            $includeDom->app = $this->app;
            $includeDom->variables = $this->dom->variables;
            $includeDom->fromFile($file);
            $includeDom->fetch($this->buildPayload($attributes, $context));
            return $includeDom->outer();
        } catch (Throwable $e) {
            return '<!-- include error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' -->';
        }
    }

    private function resolvePath(string $path): ?string
    {
        $path = trim($path);
        if ($path === '') {
            return null;
        }

        if (is_file($path)) {
            return $path;
        }

        $appPath = rtrim($this->app->vars('_route.path_app') ?? '', '/');
        $enginePath = rtrim($this->app->vars('_route.path_engine') ?? '', '/');

        if ($path[0] === '/') {
            $normalized = ltrim($path, '/');

            if (strpos($normalized, 'module/') === 0) {
                $modulePath = substr($normalized, strlen('module/'));
                $file = $this->resolveModulePath($modulePath);
                if ($file) {
                    return $file;
                }
            }

            if ($appPath && is_file($appPath . '/' . $normalized)) {
                return $appPath . '/' . $normalized;
            }
            if ($enginePath && is_file($enginePath . '/' . $normalized)) {
                return $enginePath . '/' . $normalized;
            }
        } else {
            if ($appPath && is_file($appPath . '/' . $path)) {
                return $appPath . '/' . $path;
            }
            if ($enginePath && is_file($enginePath . '/' . $path)) {
                return $enginePath . '/' . $path;
            }
        }

        return null;
    }

    private function resolveModulePath(string $module): ?string
    {
        $module = trim($module);
        if ($module === '') {
            return null;
        }

        $module = ltrim($module, '/');
        $parts = explode('/', $module, 2);
        $moduleName = $parts[0];
        $relative = $parts[1] ?? '';
        $appPath = rtrim($this->app->vars('_route.path_app') ?? '', '/');
        $enginePath = rtrim($this->app->vars('_route.path_engine') ?? '', '/');
        $candidates = [];

        if ($appPath) {
            $candidates[] = $appPath . '/modules/' . $moduleName . '/' . $relative;
        }
        if ($enginePath) {
            $candidates[] = $enginePath . '/modules/' . $moduleName . '/' . $relative;
        }

        foreach ($candidates as $candidate) {
            if ($candidate && is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function buildPayload(array $attributes, array $context): array
    {
        if (isset($attributes['with']) && $attributes['with'] !== '') {
            $data = $this->decodeDataPayload($attributes['with'], $context);
            if ($data !== null) {
                return is_array($data) ? $data : ['value' => $data];
            }
        }

        return $context;
    }

    private function decodeDataPayload(string $value, array $context)
    {
        $json = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $json;
        }

        if (isset($context[$value])) {
            return $context[$value];
        }

        $global = $this->dom->vars($value);
        if ($global !== null) {
            return $global;
        }

        return null;
    }

    private function isHttpUrl(string $path): bool
    {
        return (bool)preg_match('/^https?:\/\//i', $path);
    }

    private function loadRemoteContent(string $url, array $context)
    {
        if (!$this->app) {
            return '<!-- include: невозможно загрузить ' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . ' -->';
        }

        $response = $this->app->getContents($url);
        if ($response === false || $response === null) {
            return '<!-- include: не удалось загрузить ' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . ' -->';
        }

        $tempDom = new wbDom();
        $tempDom->app = $this->app;
        $tempDom->variables = $this->dom->variables;
        $tempDom->fromText($response);
        $tempDom->fetch($this->buildPayload([], $context));
        return $tempDom->outer();
    }
}
