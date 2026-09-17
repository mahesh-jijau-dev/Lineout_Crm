<?php
// Script to update all blade files with the new color scheme

// Define the replacements
$replacements = [
    'text-gray-500' => 'text-slate-500',
    'text-gray-700' => 'text-slate-700',
    'text-gray-900' => 'text-slate-900',
    'bg-gray-50' => 'bg-slate-50',
    'bg-gray-100' => 'bg-slate-100',
    'bg-gray-200' => 'bg-slate-200',
    'bg-gray-300' => 'bg-slate-300',
    'bg-gray-600' => 'bg-slate-600',
    'bg-gray-700' => 'bg-slate-700',
    'bg-blue-600' => 'bg-primary-600',
    'bg-blue-700' => 'bg-primary-700',
    'hover:bg-blue-100' => 'hover:bg-primary-100',
    'hover:bg-blue-600' => 'hover:bg-primary-600',
    'hover:bg-blue-700' => 'hover:bg-primary-700',
    'text-blue-600' => 'text-primary-600',
    'text-blue-800' => 'text-primary-800',
    'text-blue-900' => 'text-primary-900',
    'bg-green-100' => 'bg-success-100',
    'text-green-600' => 'text-success-600',
    'text-green-700' => 'text-success-700',
    'text-green-800' => 'text-success-800',
    'text-green-900' => 'text-success-900',
    'bg-red-100' => 'bg-danger-100',
    'text-red-500' => 'text-danger-500',
    'text-red-600' => 'text-danger-600',
    'text-red-700' => 'text-danger-700',
    'text-red-800' => 'text-danger-800',
    'text-red-900' => 'text-danger-900',
    'bg-yellow-100' => 'bg-warning-100',
    'text-yellow-600' => 'text-warning-600',
    'text-yellow-800' => 'text-warning-800',
    'bg-purple-600' => 'bg-info-600',
    'hover:bg-purple-700' => 'hover:bg-info-700',
    'bg-purple-100' => 'bg-info-100',
    'text-purple-800' => 'text-info-800',
    'focus:ring-2 focus:ring-blue-500' => 'focus:ring-2 focus:ring-primary-500',
    'rounded-lg' => 'rounded-xl',
    'shadow-lg' => 'shadow-xl',
    'shadow-md' => 'shadow-xl',
    'shadow' => 'shadow-xl',
    'border-gray-200' => 'border-slate-200',
    'border-gray-300' => 'border-slate-300',
    'divide-y divide-gray-200' => 'divide-y divide-slate-200',
    'hover:bg-gray-50' => 'hover:bg-slate-50',
    'hover:bg-gray-200' => 'hover:bg-slate-200',
    'bg-green-600' => 'bg-success-600',
    'hover:bg-green-700' => 'hover:bg-success-700',
    'px-3 py-2' => 'px-4 py-3',
];

// Get all blade files
$directory = __DIR__ . '/resources/views';
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($files as $file) {
    if ($file->isFile() && pathinfo($file->getPathname(), PATHINFO_EXTENSION) === 'blade.php') {
        $content = file_get_contents($file->getPathname());
        $newContent = str_replace(array_keys($replacements), array_values($replacements), $content);
        
        if ($content !== $newContent) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Updated: " . $file->getPathname() . "\n";
        }
    }
}

echo "Color scheme update complete!\n";
