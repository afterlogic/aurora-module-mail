<?php

namespace Aurora\Modules\Mail\Tests\Unit;

use Aurora\Modules\Mail\Managers\Main\Manager;
use Aurora\System\Exceptions\ApiException;
use Aurora\System\Notifications;
use PHPUnit\Framework\TestCase;

class MessageSearchTest extends TestCase
{
    private function parseSearch(string $search): array
    {
        $class = new \ReflectionClass(Manager::class);

        return $class->getMethod('_parseSearchString')->invoke($class->newInstanceWithoutConstructor(), $search);
    }

    public function testPlainSearch(): void
    {
        $this->assertSame(['OTHER' => 'quarterly report'], $this->parseSearch('quarterly report'));
    }

    public function testQuotedFieldsDecodeOnlyQuoteAndBackslashEscapes(): void
    {
        $search = <<<'SEARCH'
subject:"a \"quoted\" value C:\\team" body:'it\'s under \temp'
SEARCH;

        $this->assertSame(
            ['OTHER' => '', 'SUBJECT' => 'a "quoted" value C:\team', 'BODY' => 'it\'s under \temp'],
            $this->parseSearch($search)
        );
    }

    /** @dataProvider invalidCharacters */
    public function testRejectsControlCharacters(string $character): void
    {
        $this->expectException(ApiException::class);
        $this->expectExceptionCode(Notifications::InvalidInputParameter);

        $this->parseSearch('subject:"example' . $character . 'test"');
    }

    public static function invalidCharacters(): array
    {
        return [["\r"], ["\n"], ["\0"]];
    }
}
