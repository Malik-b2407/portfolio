<?php
function startAutoVer() {
    ob_start(function ($buffer) {
        return preg_replace_callback(
            '/(src|href)="([^"]+\.(?:css|js|png|jpg|jpeg|gif|webp|svg))"/i',
            function ($matches) {
                $file = $_SERVER['DOCUMENT_ROOT'] . $matches[2];
                if (file_exists($file)) {
                    return $matches[1] . '="' . $matches[2] . '?v=' . filemtime($file) . '"';
                }
                return $matches[0];
            },
            $buffer
        );
    });
}
