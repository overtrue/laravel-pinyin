<?php

require $argv[1];

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;
use Overtrue\LaravelPinyin\Facades\Pinyin as PinyinFacade;
use Overtrue\LaravelPinyin\ServiceProvider;
use Overtrue\Pinyin\Pinyin;
use Overtrue\Pinyin\ToneStyle;

$app = new Application(dirname(__DIR__));
$app->register(ServiceProvider::class);
Facade::setFacadeApplication($app);

$checks = [
    'container alias' => $app->make('pinyin') === $app->make(Pinyin::class),
    'helper conversion' => pinyin('你好')->toArray() === ['ni', 'hao'],
    'facade conversion' => PinyinFacade::convert('你好', ToneStyle::NONE)->toArray() === ['ni', 'hao'],
    'abbreviation' => pinyin_abbr('你好') === 'nh',
];

foreach ($checks as $name => $passed) {
    if (!$passed) {
        throw new RuntimeException("Failed: $name");
    }
    echo "Passed: $name\n";
}
