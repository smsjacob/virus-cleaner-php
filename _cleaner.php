<?php
$directory = new RecursiveDirectoryIterator(__DIR__);
$iterator = new RecursiveIteratorIterator($directory);
$maliciousString = "ads-house.com"; // The unique identifier for this malware

foreach ($iterator as $file) {
    if ($file->isFile() && in_array($file->getExtension(), ['js', 'php'])) {
        $content = file_get_contents($file->getPathname());
        if (strpos($content, $maliciousString) !== false) {
            // Remove the specific line containing the malware
            $lines = explode("\n", $content);
            $newLines = array_filter($lines, function($line) use ($maliciousString) {
                return strpos($line, $maliciousString) === false;
            });
            file_put_contents($file->getPathname(), implode("\n", $newLines));
            echo "Cleaned: " . $file->getPathname() . "<br>";
        }
    }
}
echo "Cleanup Complete.";
?>