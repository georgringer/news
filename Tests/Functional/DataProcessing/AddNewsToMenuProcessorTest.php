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
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\Controller\TypoScriptFrontendController;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class AddNewsToMenuProcessorTest extends FunctionalTestCase
{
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

    #[IgnoreDeprecations]
    #[Test]
    #[DataProvider('newsUidDataProvider')]
    public function newsRecordIsAppendedToMenuOnlyIfVisible(int $newsUid, int $expectedItems): void
    {
        $arguments = ['tx_news_pi1' => ['news' => $newsUid]];
        $GLOBALS['TYPO3_REQUEST'] = (new ServerRequest())
            ->withAttribute('routing', new PageArguments(1, '0', $arguments));

        $tsfe = $this->createMock(TypoScriptFrontendController::class);
        $tsfe->sys_page = GeneralUtility::makeInstance(PageRepository::class);
        $GLOBALS['TSFE'] = $tsfe;

        $result = GeneralUtility::makeInstance(AddNewsToMenuProcessor::class)->process(
            new ContentObjectRenderer(),
            [],
            ['menus' => 'menu'],
            ['menu' => []]
        );

        self::assertCount($expectedItems, $result['menu']);
    }
}
