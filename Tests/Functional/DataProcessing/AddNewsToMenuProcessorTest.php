<?php

declare(strict_types=1);

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\Tests\Functional\DataProcessing;

use GeorgRinger\News\DataProcessing\AddNewsToMenuProcessor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class AddNewsToMenuProcessorTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];
    protected array $testExtensionsToLoad = ['typo3conf/ext/news'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tx_news_sitemap.csv');
    }

    public static function newsUidDataProvider(): array
    {
        return [
            'public record is appended' => [1, 1],
            'record restricted to a frontend group is not appended' => [3, 0],
        ];
    }

    #[Test]
    #[DataProvider('newsUidDataProvider')]
    public function newsRecordIsAppendedToMenuOnlyIfVisible(int $newsUid, int $expectedItems): void
    {
        $arguments = ['tx_news_pi1' => ['news' => $newsUid]];
        $GLOBALS['TYPO3_REQUEST'] = (new ServerRequest())
            ->withAttribute('normalizedParams', NormalizedParams::createFromServerParams([
                'HTTPS' => 'on',
                'HTTP_HOST' => 'example.org',
                'REQUEST_URI' => '/news/detail?news=' . $newsUid,
            ]))
            ->withAttribute('routing', new PageArguments(1, '0', $arguments));

        $result = $this->get(AddNewsToMenuProcessor::class)->process(
            $this->get(ContentObjectRenderer::class),
            [],
            ['menus' => 'menu'],
            ['menu' => []]
        );

        self::assertCount($expectedItems, $result['menu']);
        if ($expectedItems === 1) {
            self::assertSame('https://example.org/news/detail?news=1', $result['menu'][0]['link']);
        }
    }
}
