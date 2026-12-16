<?php
use App\Core\View;

/** @var array $plans  @var array $stories  @var array $posts */
$vars = ['plans' => $plans, 'stories' => $stories, 'posts' => $posts];
foreach (['hero', 'ticker', 'problem', 'inventory', 'who', 'how', 'challenge', 'calculator', 'pricing', 'stories', 'faq'] as $section) {
    echo View::make('home/' . $section, $vars);
}
echo partial('cta');
