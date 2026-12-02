<?php
use App\Core\View;

/** @var array $plans  @var array $stories  @var array $posts */
$vars = ['plans' => $plans, 'stories' => $stories, 'posts' => $posts];
foreach (['hero', 'ticker', 'problem', 'showcase', 'challenge', 'bento', 'who', 'how', 'calculator', 'pricing', 'stories', 'faq'] as $section) {
    echo View::make('home/' . $section, $vars);
}
echo partial('cta');
