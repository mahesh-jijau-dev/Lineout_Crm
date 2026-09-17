<?php
// Comprehensive script to update all blade files with new color scheme

$replacements = [
    // Gray → Slate
    'text-gray-50' => 'text-slate-50',
    'text-gray-100' => 'text-slate-100',
    'text-gray-200' => 'text-slate-200',
    'text-gray-300' => 'text-slate-300',
    'text-gray-400' => 'text-slate-400',
    'text-gray-500' => 'text-slate-500',
    'text-gray-600' => 'text-slate-600',
    'text-gray-700' => 'text-slate-700',
    'text-gray-800' => 'text-slate-800',
    'text-gray-900' => 'text-slate-900',
    'text-gray-950' => 'text-slate-950',
    
    'bg-gray-50' => 'bg-slate-50',
    'bg-gray-100' => 'bg-slate-100',
    'bg-gray-200' => 'bg-slate-200',
    'bg-gray-300' => 'bg-slate-300',
    'bg-gray-400' => 'bg-slate-400',
    'bg-gray-500' => 'bg-slate-500',
    'bg-gray-600' => 'bg-slate-600',
    'bg-gray-700' => 'bg-slate-700',
    'bg-gray-800' => 'bg-slate-800',
    'bg-gray-900' => 'bg-slate-900',
    'bg-gray-950' => 'bg-slate-950',
    
    'border-gray-200' => 'border-slate-200',
    'border-gray-300' => 'border-slate-300',
    'border-gray-400' => 'border-slate-400',
    
    'ring-gray-200' => 'ring-slate-200',
    'ring-gray-300' => 'ring-slate-300',
    
    'placeholder-gray-400' => 'placeholder-slate-400',
    'placeholder-gray-500' => 'placeholder-slate-500',
    
    // Blue → Primary
    'text-blue-50' => 'text-primary-50',
    'text-blue-100' => 'text-primary-100',
    'text-blue-200' => 'text-primary-200',
    'text-blue-300' => 'text-primary-300',
    'text-blue-400' => 'text-primary-400',
    'text-blue-500' => 'text-primary-500',
    'text-blue-600' => 'text-primary-600',
    'text-blue-700' => 'text-primary-700',
    'text-blue-800' => 'text-primary-800',
    'text-blue-900' => 'text-primary-900',
    'text-blue-950' => 'text-primary-950',
    
    'bg-blue-50' => 'bg-primary-50',
    'bg-blue-100' => 'bg-primary-100',
    'bg-blue-200' => 'bg-primary-200',
    'bg-blue-300' => 'bg-primary-300',
    'bg-blue-400' => 'bg-primary-400',
    'bg-blue-500' => 'bg-primary-500',
    'bg-blue-600' => 'bg-primary-600',
    'bg-blue-700' => 'bg-primary-700',
    'bg-blue-800' => 'bg-primary-800',
    'bg-blue-900' => 'bg-primary-900',
    'bg-blue-950' => 'bg-primary-950',
    
    'border-blue-200' => 'border-primary-200',
    'border-blue-300' => 'border-primary-300',
    
    'ring-blue-200' => 'ring-primary-200',
    'ring-blue-300' => 'ring-primary-300',
    'ring-blue-400' => 'ring-primary-400',
    'ring-blue-500' => 'ring-primary-500',
    
    // Green → Success
    'text-green-50' => 'text-success-50',
    'text-green-100' => 'text-success-100',
    'text-green-200' => 'text-success-200',
    'text-green-300' => 'text-success-300',
    'text-green-400' => 'text-success-400',
    'text-green-500' => 'text-success-500',
    'text-green-600' => 'text-success-600',
    'text-green-700' => 'text-success-700',
    'text-green-800' => 'text-success-800',
    'text-green-900' => 'text-success-900',
    'text-green-950' => 'text-success-950',
    
    'bg-green-50' => 'bg-success-50',
    'bg-green-100' => 'bg-success-100',
    'bg-green-200' => 'bg-success-200',
    'bg-green-300' => 'bg-success-300',
    'bg-green-400' => 'bg-success-400',
    'bg-green-500' => 'bg-success-500',
    'bg-green-600' => 'bg-success-600',
    'bg-green-700' => 'bg-success-700',
    'bg-green-800' => 'bg-success-800',
    'bg-green-900' => 'bg-success-900',
    'bg-green-950' => 'bg-success-950',
    
    // Red → Danger
    'text-red-50' => 'text-danger-50',
    'text-red-100' => 'text-danger-100',
    'text-red-200' => 'text-danger-200',
    'text-red-300' => 'text-danger-300',
    'text-red-400' => 'text-danger-400',
    'text-red-500' => 'text-danger-500',
    'text-red-600' => 'text-danger-600',
    'text-red-700' => 'text-danger-700',
    'text-red-800' => 'text-danger-800',
    'text-red-900' => 'text-danger-900',
    'text-red-950' => 'text-danger-950',
    
    'bg-red-50' => 'bg-danger-50',
    'bg-red-100' => 'bg-danger-100',
    'bg-red-200' => 'bg-danger-200',
    'bg-red-300' => 'bg-danger-300',
    'bg-red-400' => 'bg-danger-400',
    'bg-red-500' => 'bg-danger-500',
    'bg-red-600' => 'bg-danger-600',
    'bg-red-700' => 'bg-danger-700',
    'bg-red-800' => 'bg-danger-800',
    'bg-red-900' => 'bg-danger-900',
    'bg-red-950' => 'bg-danger-950',
    
    'border-red-200' => 'border-danger-200',
    'border-red-300' => 'border-danger-300',
    'ring-red-500' => 'ring-danger-500',
    
    // Yellow → Warning
    'text-yellow-50' => 'text-warning-50',
    'text-yellow-100' => 'text-warning-100',
    'text-yellow-200' => 'text-warning-200',
    'text-yellow-300' => 'text-warning-300',
    'text-yellow-400' => 'text-warning-400',
    'text-yellow-500' => 'text-warning-500',
    'text-yellow-600' => 'text-warning-600',
    'text-yellow-700' => 'text-warning-700',
    'text-yellow-800' => 'text-warning-800',
    'text-yellow-900' => 'text-warning-900',
    'text-yellow-950' => 'text-warning-950',
    
    'bg-yellow-50' => 'bg-warning-50',
    'bg-yellow-100' => 'bg-warning-100',
    'bg-yellow-200' => 'bg-warning-200',
    'bg-yellow-300' => 'bg-warning-300',
    'bg-yellow-400' => 'bg-warning-400',
    'bg-yellow-500' => 'bg-warning-500',
    'bg-yellow-600' => 'bg-warning-600',
    'bg-yellow-700' => 'bg-warning-700',
    'bg-yellow-800' => 'bg-warning-800',
    'bg-yellow-900' => 'bg-warning-900',
    'bg-yellow-950' => 'bg-warning-950',
    
    // Purple → Info
    'text-purple-50' => 'text-info-50',
    'text-purple-100' => 'text-info-100',
    'text-purple-200' => 'text-info-200',
    'text-purple-300' => 'text-info-300',
    'text-purple-400' => 'text-info-400',
    'text-purple-500' => 'text-info-500',
    'text-purple-600' => 'text-info-600',
    'text-purple-700' => 'text-info-700',
    'text-purple-800' => 'text-info-800',
    'text-purple-900' => 'text-info-900',
    'text-purple-950' => 'text-info-950',
    
    'bg-purple-50' => 'bg-info-50',
    'bg-purple-100' => 'bg-info-100',
    'bg-purple-200' => 'bg-info-200',
    'bg-purple-300' => 'bg-info-300',
    'bg-purple-400' => 'bg-info-400',
    'bg-purple-500' => 'bg-info-500',
    'bg-purple-600' => 'bg-info-600',
    'bg-purple-700' => 'bg-info-700',
    'bg-purple-800' => 'text-info-800',
    'bg-purple-900' => 'bg-info-900',
    'bg-purple-950' => 'bg-info-950',
    
    // Border and Shadow updates
    'rounded-lg' => 'rounded-xl',
    'shadow-lg' => 'shadow-xl',
    'shadow-md' => 'shadow-xl',
    'shadow' => 'shadow-xl',
    'divide-y divide-gray-200' => 'divide-y divide-slate-200',
    'hover:bg-gray-50' => 'hover:bg-slate-50',
    'hover:bg-gray-200' => 'hover:bg-slate-200',
    'hover:bg-gray-100' => 'hover:bg-slate-100',
    'px-3 py-2' => 'px-4 py-3',
];

$directory = __DIR__ . '/resources/views';
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

$updatedCount = 0;
foreach ($files as $file) {
    if ($file->isFile() && pathinfo($file->getPathname(), PATHINFO_EXTENSION) === 'blade.php') {
        $content = file_get_contents($file->getPathname());
        $originalContent = $content;
        
        foreach ($replacements as $old => $new) {
            if (strpos($content, $old) !== false) {
                $content = str_replace($old, $new, $content);
            }
        }
        
        if ($content !== $originalContent) {
            file_put_contents($file->getPathname(), $content);
            echo "Updated: " . $file->getPathname() . "\n";
            $updatedCount++;
        }
    }
}

echo "\nTotal files updated: " . $updatedCount . "\n";
echo "Color scheme update complete!\n";
