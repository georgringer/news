<?php

declare(strict_types=1);

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\Tests\Functional\Frontend;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class NewsICalendarTest extends AbstractFrontendTestCase
{
    /**
     * @return array<string, array{int, string, string, string|null, string, string}>
     */
    public static function dateTimeProvider(): array
    {
        $cases = [
            'standard time' => ['Europe/Berlin', '2026-10-27 14:00', '2026-10-28', '20261027T130000Z', '20261027T230000Z'],
            'daylight saving time' => ['Europe/Berlin', '2026-07-01 00:30', '2026-07-02', '20260630T223000Z', '20260701T220000Z'],
            'evening before the clock change' => ['America/New_York', '2026-03-07 22:00', '2026-03-08', '20260308T030000Z', '20260308T050000Z'],
            'no archive date' => ['Europe/Berlin', '2026-10-27 14:00', null, '20261027T130000Z', '20261027T130000Z'],
        ];

        $provider = [];
        foreach (['list' => 2, 'detail' => 3] as $view => $pageUid) {
            foreach ($cases as $name => $case) {
                $provider[$view . ', ' . $name] = [$pageUid, ...$case];
            }
        }
        return $provider;
    }

    #[Test]
    #[DataProvider('dateTimeProvider')]
    public function dateTimesAreRenderedInUtc(int $pageUid, string $timeZone, string $datetime, ?string $archive, string $expectedStart, string $expectedEnd): void
    {
        $zone = new \DateTimeZone($timeZone);
        $start = (new \DateTimeImmutable($datetime, $zone))->getTimestamp();
        $this->getConnectionPool()
            ->getConnectionForTable('tx_news_domain_model_news')
            ->update('tx_news_domain_model_news', [
                'tstamp' => $start,
                'datetime' => $start,
                'archive' => $archive === null ? 0 : (new \DateTimeImmutable($archive, $zone))->getTimestamp(),
            ], ['pid' => 2]);

        $lines = explode("\r\n", $this->renderICalendar($pageUid, $timeZone));

        self::assertContains('DTSTAMP:' . $expectedStart, $lines);
        self::assertContains('DTSTART:' . $expectedStart, $lines);
        self::assertContains('DTEND:' . $expectedEnd, $lines);
    }

    private function renderICalendar(int $pageUid, string $timeZone): string
    {
        $this->setUpFrontend();
        $this->addTypoScriptToTemplateRecord(self::ROOT_PAGE_ID, 'plugin.tx_news.settings.format = ical');

        $originalTimeZone = date_default_timezone_get();
        date_default_timezone_set($timeZone);
        try {
            return $this->assertRendersWithoutError($this->renderPage($pageUid));
        } finally {
            date_default_timezone_set($originalTimeZone);
        }
    }
}
