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
    'container type' => $app->make('pinyin') instanceof Pinyin,
    'container conversion' => $app->make('pinyin')->convert('你好')->toArray() === ['ni', 'hao'],
    'helper conversion' => pinyin('你好')->toArray() === ['ni', 'hao'],
    'facade conversion' => PinyinFacade::convert('你好', ToneStyle::NONE)->toArray() === ['ni', 'hao'],
    'facade default tone' => PinyinFacade::convert('你好')->toArray() === ['ni', 'hao'],
    'helper symbol tone' => pinyin('你好', ToneStyle::SYMBOL)->toArray() === Pinyin::sentence('你好', ToneStyle::SYMBOL)->toArray(),
    'facade number tone' => PinyinFacade::convert('你好', 'number')->toArray() === Pinyin::sentence('你好', ToneStyle::NUMBER)->toArray(),
    'facade fluent conversion' => PinyinFacade::noTone()->convert('你好')->toArray() === ['ni', 'hao'],
    'permalink' => pinyin_permalink('你好') === 'ni-hao',
    'legacy permalink' => pinyin_permlink('你好') === 'ni-hao',
    'abbreviation' => pinyin_abbr('你好') === 'nh',
];

foreach ($checks as $name => $passed) {
    if (!$passed) {
        throw new RuntimeException("Failed: $name");
    }
    echo "Passed: $name\n";
}
