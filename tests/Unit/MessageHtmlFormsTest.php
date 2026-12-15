<?php

namespace Aurora\Modules\Mail\Tests\Unit;

use Aurora\System\Utils;
use MailSo\Base\HtmlUtils;
use PHPUnit\Framework\TestCase;

class MessageHtmlFormsTest extends TestCase
{
    public function testFormContentRemainsVisibleWithoutSubmission(): void
    {
        $html = '<form action="/feedback" style="padding: 8px"><label>Feedback '
            . '<input name="feedback"></label><button type="submit">Send</button></form>'
            . '<button form="outside" formaction="/other">Other action</button>'
            . '<a href="https://example.test/help">Help</a>';

        $result = Utils::DisableHtmlForms(HtmlUtils::ClearHtmlSimple($html));
        $xpath = new \DOMXPath(HtmlUtils::GetDomFromText($result));

        self::assertSame(0, $xpath->query('//form | //@action | //@formaction | //@form')->length);
        self::assertSame(2, $xpath->query('//button[@disabled]')->length);
        self::assertSame('Send', $xpath->evaluate('string((//button)[1])'));
        self::assertSame(1, $xpath->query('//div[contains(@style, "padding")]')->length);
        self::assertSame(1, $xpath->query('//a[@href="https://example.test/help"]')->length);
    }

    public function testHtmlWithoutFormsKeepsItsMarkup(): void
    {
        $html = '<div><p>Message text</p><img data-x-src-cid="image-1"></div>';

        self::assertSame($html, Utils::DisableHtmlForms($html));
    }
}
