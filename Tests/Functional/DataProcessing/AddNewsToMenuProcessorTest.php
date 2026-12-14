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
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Information\Typo3Version;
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

    /**
     * @test
     * @dataProvider newsUidDataProvider
     */
    public function newsRecordIsAppendedToMenuOnlyIfVisible(int $newsUid, int $expectedItems): void
    {
        if ((new Typo3Version())->getMajorVersion() >= 12) {
            self::markTestSkipped('The processor reads GeneralUtility::_GET() on this branch, which is deprecated in TYPO3 12.');
        }

        $_GET['tx_news_pi1'] = ['news' => $newsUid];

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
