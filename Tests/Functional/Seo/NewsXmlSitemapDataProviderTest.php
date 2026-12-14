<?php

declare(strict_types=1);

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\Tests\Functional\Seo;

use GeorgRinger\News\Seo\NewsXmlSitemapDataProvider;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class NewsXmlSitemapDataProviderTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['seo'];
    protected array $testExtensionsToLoad = ['typo3conf/ext/news'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tx_news_sitemap.csv');
    }

    #[IgnoreDeprecations]
    #[Test]
    public function recordsRestrictedToFrontendGroupAreNotListed(): void
    {
        $provider = new class (new ServerRequest(), 'news', []) extends NewsXmlSitemapDataProvider {
            public function getRawItems(): array
            {
                return $this->items;
            }
        };

        self::assertSame(
            [1, 2],
            array_map(static fn(array $item): int => (int)$item['data']['uid'], $provider->getRawItems())
        );
    }
}
