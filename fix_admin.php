<?php
$files = [
    'index' => 'Admin Dashboard',
    'users' => 'User Management',
    'influencers' => 'Influencers',
    'approvals' => 'Approvals',
    'messages' => 'Messages'
];

foreach ($files as $k => $t) {
    $f = __DIR__ . '/resources/views/admin/' . $k . '.blade.php';
    if (file_exists($f)) {
        $c = file_get_contents($f);
        
        // Ensure it doesn't already have @extends to prevent double application
        if (strpos($c, "@extends('admin.layouts.app')") === false) {
            $c = preg_replace('/^.*?<div class="max-w-7xl/is', "@extends('admin.layouts.app')\n@section('title', 'InfluenceX - $t')\n@section('content')\n<div class=\"max-w-7xl", $c, 1);
            $c = preg_replace('/<\/main>\s*<\/body>\s*<\/html>/is', "@endsection\n", $c);
            // Also handle if script tags or other things are at the bottom
            $c = preg_replace('/<\/div>\s*<\/main>.*?<\/html>/is', "\n</div>\n    </main>\n@endsection\n", $c);
            
            file_put_contents($f, $c);
            echo "Fixed $k\n";
        } else {
            echo "Already fixed $k\n";
        }
    }
}
echo "Done.\n";
