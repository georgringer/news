<?php

declare(strict_types=1);

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\Tests\Functional\Seo;

use GeorgRinger\News\Seo\NewsAvailability;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class NewsAvailabilityTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['typo3conf/ext/news'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tx_news_fe_group_counts.csv');
    }

    public static function newsUidDataProvider(): array
    {
        return [
            'public record is found' => [1, true],
            'record restricted to a frontend group is not found' => [2, false],
        ];
    }

    #[IgnoreDeprecations]
    #[Test]
    #[DataProvider('newsUidDataProvider')]
    public function newsRecordIsFoundOnlyIfVisible(int $newsUid, bool $expected): void
    {
        $subject = new class () extends NewsAvailability {
            public function find(int $newsId): mixed
            {
                return $this->getNewsRecord($newsId, 0);
            }
        };

        self::assertSame($expected, is_array($subject->find($newsUid)));
    }
}
