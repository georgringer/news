<?php

declare(strict_types=1);

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\Tests\Functional\ViewHelpers;

use GeorgRinger\News\ViewHelpers\Category\CountViewHelper as CategoryCountViewHelper;
use GeorgRinger\News\ViewHelpers\Tag\CountViewHelper as TagCountViewHelper;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class CountViewHelperTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['typo3conf/ext/news'];
    protected array $coreExtensionsToLoad = ['fluid', 'install'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tx_news_fe_group_counts.csv');
    }

    #[Test]
    public function categoryCountIgnoresRecordsRestrictedToFrontendGroup(): void
    {
        $viewHelper = new CategoryCountViewHelper();
        $viewHelper->setArguments(['categoryUid' => 1]);

        self::assertSame(1, (int)$viewHelper->render());
    }

    #[Test]
    public function tagCountIgnoresRecordsRestrictedToFrontendGroup(): void
    {
        $viewHelper = new TagCountViewHelper();
        $viewHelper->setArguments(['tagUid' => 1]);

        self::assertSame(1, (int)$viewHelper->render());
    }
}
