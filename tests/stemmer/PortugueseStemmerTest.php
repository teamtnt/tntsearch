<?php

use TeamTNT\TNTSearch\Stemmer\PortugueseStemmer;

class PortugueseStemmerTest extends PHPUnit\Framework\TestCase
{

    public function testStem()
    {
        $stemmer = new PortugueseStemmer;
        $this->assertEquals("gost", $stemmer->stem("gostou"));
        $this->assertEquals("gost", $stemmer->stem("gosto"));
        $this->assertEquals("gost", $stemmer->stem("gostaram"));
    }

    /**
     * Words in which the region RV is empty, expected values from the Snowball vocabulary
     */
    public function testStemWordsWithoutRv()
    {
        $stemmer = new PortugueseStemmer;

        foreach (['a', 'o', 'e', 'de', 'em', 'os', 'uau', 'html'] as $word) {
            $this->assertSame($word, $stemmer->stem($word));
        }
    }
}
