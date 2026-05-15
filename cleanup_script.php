<?php
set_time_limit(0);
ini_set('memory_limit', '512M');

// The exact start and end of your specific malware block
$startMarker = "function isU(){const a=navigator.language";
$endMarker = "atob('L2Fkcy1ob3VzZS5jb20v')));";

$directory = new RecursiveDirectoryIterator(__DIR__);
$iterator = new RecursiveIteratorIterator($directory);

echo "<h3>Scanning for Exact Malware Block...</h3>";

foreach ($iterator as $file) {
    if ($file->isFile() && in_array($file->getExtension(), ['js', 'php'])) {
        $filePath = $file->getPathname();
        
        if (basename($filePath) == basename(__FILE__)) continue;

        $content = file_get_contents($filePath);

        // Check if the specific malware exists in this file
        if (strpos($content, $startMarker) !== false && strpos($content, $endMarker) !== false) {
            
            // Extract the content before and after the malware
            $posStart = strpos($content, $startMarker);
            $posEnd = strpos($content, $endMarker) + strlen($endMarker);
            
            $malwareBlock = substr($content, $posStart, $posEnd - $posStart);
            $cleanContent = str_replace($malwareBlock, '', $content);

            // Attempt to fix permissions locally before writing
            chmod($filePath, 0666);

            if (file_put_contents($filePath, $cleanContent)) {
                echo "<span style='color:green;'>REMOVED:</span> $filePath<br>";
                chmod($filePath, 0644); // Restore safe permissions
            } else {
                echo "<b style='color:red;'>PERMISSION DENIED:</b> $filePath. Manual delete required via File Manager.<br>";
            }
        }
    }
}
echo "<h3>Cleanup Complete.</h3>";
?>