<?php

namespace Overtrue\LaravelPinyin;

use Overtrue\Pinyin\Collection;
use Overtrue\Pinyin\Pinyin;
use Overtrue\Pinyin\ToneStyle;

/**
 * Bridge the legacy Laravel instance API to the upstream static converter API.
 *
 * @internal
 */
class PinyinAdapter extends Pinyin
{
    public function __call(string $name, array $arguments)
    {
        if ($name === 'convert') {
            return $this->convertWithTone(...$arguments);
        }

        return parent::__callStatic($name, $arguments);
    }

    private function convertWithTone(string $string, string|ToneStyle $toneStyle = ToneStyle::NONE): Collection
    {
        return parent::sentence($string, $toneStyle);
    }
}
