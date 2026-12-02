<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Selector reveal di CSS (yang menyembunyikan elemen) harus sama persis dengan di JS
 * (yang memunculkannya). Kalau berbeda, ada elemen yang tersembunyi selamanya.
 */
class MotionSelectorSyncTest extends TestCase
{
    public function test_reveal_selectors_in_css_and_js_match(): void
    {
        $root = dirname(__DIR__, 2);
        $js = file_get_contents($root.'/resources/js/motion.js');
        $css = file_get_contents($root.'/resources/css/app.css');

        preg_match('/const REVEAL_SELECTOR = \[(.*?)\]\.join/s', $js, $m);
        preg_match_all("/^\s*'([^']+)',/m", $m[1], $jsSelectors);
        $this->assertCount(4, $jsSelectors[1], 'Selector JS tidak terbaca');

        preg_match_all('/\.js-motion :is\((.*?)\):not\(\[data-no-reveal\] \*\)/s', $css, $blocks);
        $this->assertCount(2, $blocks[1], 'Harus ada blok transisi dan blok tersembunyi');

        foreach ($blocks[1] as $block) {
            $cssSelectors = array_values(array_filter(array_map('trim', preg_split('/,\s*\n/', trim($block)))));
            $this->assertSame($jsSelectors[1], $cssSelectors);
        }
    }
}
