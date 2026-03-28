<?php
declare(strict_types=1);

function loadCodeLabEntries(string $entriesPath): array
{
    if (!is_dir($entriesPath)) {
        return [];
    }

    $entries = [];
    $directories = array_filter(glob($entriesPath . '/*'), 'is_dir');

    foreach ($directories as $directory) {
        $metaFile = $directory . '/meta.json';

        if (!is_file($metaFile)) {
            continue;
        }

        $metaRaw = file_get_contents($metaFile);
        if ($metaRaw === false) {
            continue;
        }

        $meta = json_decode($metaRaw, true);
        if (!is_array($meta)) {
            continue;
        }

        if (($meta['status'] ?? 'draft') !== 'published') {
            continue;
        }

        $slug = basename($directory);
        $title = trim((string)($meta['title'] ?? 'Untitled Entry'));
        $description = trim((string)($meta['description'] ?? ''));
        $category = trim((string)($meta['category'] ?? 'general'));
        $type = trim((string)($meta['type'] ?? 'source'));
        $order = (int)($meta['order'] ?? 9999);
        $tags = array_values(array_filter(array_map(
            static fn($tag) => trim((string)$tag),
            is_array($meta['tags'] ?? null) ? $meta['tags'] : []
        )));

        $previewHtml = '';
        $previewFile = trim((string)($meta['preview'] ?? ''));
        if ($previewFile !== '') {
            $previewPath = $directory . '/' . ltrim($previewFile, '/');
            if (is_file($previewPath)) {
                $previewRaw = file_get_contents($previewPath);
                if ($previewRaw !== false) {
                    $previewHtml = $previewRaw;
                }
            }
        }

        $codeParts = [];
        $files = is_array($meta['files'] ?? null) ? $meta['files'] : [];

        foreach ($files as $fileName) {
            $fileName = trim((string)$fileName);
            if ($fileName === '') {
                continue;
            }

            $filePath = $directory . '/' . ltrim($fileName, '/');
            if (!is_file($filePath)) {
                continue;
            }

            $fileContent = file_get_contents($filePath);
            if ($fileContent === false) {
                continue;
            }

            $codeParts[] = '// File: ' . $fileName . PHP_EOL . $fileContent;
        }

        $codeText = trim(implode(PHP_EOL . PHP_EOL, $codeParts));

        $filterGroups = array_unique(array_filter(array_map(
            static fn($value) => strtolower(trim((string)$value)),
            array_merge([$type, $category], $tags)
        )));

        $entries[] = [
            'slug' => $slug,
            'title' => $title,
            'description' => $description,
            'category' => $category,
            'type' => $type,
            'order' => $order,
            'tags' => $tags,
            'filter_groups' => $filterGroups,
            'preview_html' => $previewHtml,
            'code_text' => $codeText,
        ];
    }

    usort($entries, static function (array $a, array $b): int {
        return [$a['order'], $a['title']] <=> [$b['order'], $b['title']];
    });

    return $entries;
}