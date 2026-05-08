<?php

$dir = new RecursiveDirectoryIterator('c:\Users\u\Documents\manajemen-sekolah\resources\views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

foreach($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    
    // Replace required attribute in input, select, textarea
    // This regex looks for `<input ... required>` or `<select ... required>` etc.
    // A simpler way: just replace ` required>` with `>` and ` required ` with ` `
    // Let's use regex: look for ' required' right before '>' or inside tags
    $newContent = preg_replace('/(\<[^>]+\b)required(\b[^>]*\>)/i', '$1$2', $content);
    
    // Clean up possible double spaces before closing tag
    $newContent = str_replace('  >', ' >', $newContent);
    $newContent = str_replace(' >', '>', $newContent);
    
    if ($content !== $newContent) {
        file_put_contents($path, $newContent);
        echo "Updated: $path\n";
    }
}
